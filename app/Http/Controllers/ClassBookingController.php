<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCeoCallRequest;
use App\Http\Requests\StoreClassBookingRequest;
use App\Http\Requests\StoreClassCallbackRequest;
use App\Models\ClassBatch;
use App\Models\ClassBooking;
use App\Models\ClassFormat;
use App\Models\SocialLink;
use Carbon\Carbon;
use Illuminate\Http\Request;

/**
 * Seat bookings (Training page form + header popup), call-back requests and paid
 * 1-on-1 CEO calls — all three land in class_bookings, told apart by `type`.
 * All are stored for the admin; a seat booking also hands the visitor a WhatsApp
 * link with their details typed out. Seat counts are not touched — the admin
 * confirms a booking and updates the batch.
 */
class ClassBookingController extends Controller
{
    public function store(StoreClassBookingRequest $request)
    {
        $data = $request->validated();

        $booking = ClassBooking::create([
            'type' => 'booking',
            'class_batch_id' => $data['class_batch_id'] ?? null,
            'format' => $data['format'],
            'name' => $data['name'],
            'phone' => $data['phone'],
            'email' => $data['email'],
            'seats' => $data['seats'],
            'city' => $data['city'],
            'message' => filled($data['message'] ?? null) ? trim($data['message']) : null,
        ] + $this->client($request));

        $thanks = 'Thank you, '.strtok($booking->name, ' ').'! Your seat request is in — our team will call you to confirm it and share payment details.';

        return $this->respond($request, $thanks, $this->whatsappUrl($booking), 'booking_success');
    }

    public function callback(StoreClassCallbackRequest $request)
    {
        $data = $request->validated();

        ClassBooking::create([
            'type' => 'callback',
            'name' => $data['name'],
            'phone' => $data['phone'],
            'preferred_time' => $data['preferred_time'],
            'message' => filled($data['message'] ?? null) ? trim($data['message']) : null,
        ] + $this->client($request));

        $when = $data['preferred_time'] === 'Anytime'
            ? 'as soon as we can'
            : 'in the '.strtolower(strtok($data['preferred_time'], ' '));
        $thanks = 'Thank you — our team will call you on '.$data['phone'].' '.$when.' (working days).';

        return $this->respond($request, $thanks, null, 'callback_success');
    }

    /** A paid 30-minute 1-on-1 slot with the CEO, requested from the Training page. */
    public function ceoCall(StoreCeoCallRequest $request)
    {
        $data = $request->validated();

        ClassBooking::create([
            'type' => 'ceo_call',
            'name' => $data['name'],
            'phone' => $data['phone'],
            'email' => $data['email'],
            'preferred_date' => $data['preferred_date'],
            'preferred_time' => $data['preferred_time'],
            // Which card they came from, kept with their note so the admin has the context.
            'message' => collect([
                filled($data['context'] ?? null) ? 'Interested in: '.$data['context'] : null,
                filled($data['message'] ?? null) ? trim($data['message']) : null,
            ])->filter()->implode(' — ') ?: null,
        ] + $this->client($request));

        $when = Carbon::parse($data['preferred_date'])->format('D, d M Y');
        $thanks = 'Thank you — your '.ClassBooking::CEO_CALL_MINUTES.'-minute call is requested for '
            .$when.', '.$data['preferred_time'].'. We will confirm the slot and share the ₹'
            .number_format(ClassBooking::CEO_CALL_FEE).' payment details on '.$data['phone'].'.';

        return $this->respond($request, $thanks, null, 'ceo_call_success');
    }

    private function client(Request $request): array
    {
        return [
            'status' => 'new',
            'ip_address' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 255),
        ];
    }

    private function respond(Request $request, string $message, ?string $whatsappUrl, string $flashKey)
    {
        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => $message, 'whatsapp_url' => $whatsappUrl]);
        }

        // Without JS: back to the page, where the copy of the form that was sent
        // (page or header popup, see partials/class-booking-form) shows the result.
        return back()
            ->with($flashKey, $message)
            ->with($flashKey.'_whatsapp', $whatsappUrl)
            ->with('booking_source', $request->input('_source'));
    }

    /** The site's WhatsApp link (Social links) with the booking typed out, or null if there is none. */
    private function whatsappUrl(ClassBooking $booking): ?string
    {
        $link = SocialLink::query()->get()
            ->first(fn ($l) => strtolower((string) ($l->icon ?: $l->platform)) === 'whatsapp');
        if (! $link?->url) {
            return null;
        }

        $format = ClassFormat::query()->where('key', $booking->format)->value('title') ?: ucfirst((string) $booking->format);
        $batch = $booking->class_batch_id ? ClassBatch::find($booking->class_batch_id) : null;

        $lines = array_filter([
            'Hello Orhues, I would like to book the Indoor Saffron Cultivation Training.',
            '',
            'Name: '.$booking->name,
            'Phone: '.$booking->phone,
            'Email: '.$booking->email,
            'Format: '.$format,
            'Batch: '.($batch ? $batch->name.' ('.$batch->date_label.')' : 'Any upcoming batch'),
            'Seats: '.$booking->seats,
            'City: '.$booking->city,
            $booking->message ? 'Message: '.$booking->message : null,
        ], fn ($line) => $line !== null);

        return $link->url.(str_contains($link->url, '?') ? '&' : '?').'text='.rawurlencode(implode("\n", $lines));
    }
}
