{{-- Site-wide "Book Your Seat" popup (included once, from layouts/app).

     Opened by any [data-enquiry-open] button (the header icon, the home class
     slide, the Class page buttons). It holds the same booking form as the
     Class page (partials/class-booking-form); main.js initBookingForms() posts
     it. Without JS it posts normally and reopens on return.

     A bottom sheet on phones, a centred card from 640px up. --}}
@php
    $booking = \Illuminate\Support\Facades\Cache::remember('layout.class_booking', \App\Support\PageCache::ttl(), fn () => [
        // Dated formats only: the booking form reserves a seat in a batch, and an
        // enquiry-only offer such as the Internship has none.
        'formats' => \App\Models\ClassFormat::active()->dated()->ordered()->get(),
        'batches' => \App\Models\ClassBatch::upcoming()->get(),
    ]);
    $nextBatch = $booking['batches']->first(fn ($b) => $b->is_bookable);
    $enquiryOpen = (session('booking_success') && session('booking_source') === 'hdr')
        || ($errors->getBag('booking')->any() && old('_source') === 'hdr');
@endphp
<div class="site-modal {{ $enquiryOpen ? 'open' : '' }}" id="enquiryModal" role="dialog" aria-modal="true" aria-labelledby="enquiryTitle" aria-hidden="{{ $enquiryOpen ? 'false' : 'true' }}" data-modal @if($enquiryOpen) data-modal-autoopen @endif>
<div class="site-modal-backdrop" data-modal-close></div>

<div class="site-modal-panel max-w-xl">
<div class="flex justify-center pt-3 sm:hidden" aria-hidden="true"><span class="h-1 w-10 rounded-[999px] bg-outline-variant/70"></span></div>

<div class="flex items-start justify-between gap-4 px-6 pt-4 sm:px-8 sm:pt-8">
<div class="min-w-0">
<span class="kicker">{{ setting('booking.eyebrow') ?: 'Indoor Saffron Cultivation Training' }}</span>
<h2 id="enquiryTitle" class="mt-2 font-serif text-[1.6rem] sm:text-[1.9rem] leading-tight text-on-surface">{{ setting('booking.title') ?: 'Book Your Training Seat' }}</h2>
@if($nextBatch)
<p class="mt-2 inline-flex flex-wrap items-center gap-x-2 gap-y-1 text-sm text-on-surface-variant">
<span class="h-2 w-2 rounded-[999px] {{ $nextBatch->availability === 'few' ? 'bg-primary-container' : 'bg-tertiary' }}" aria-hidden="true"></span>
Next: {{ $nextBatch->name }} · {{ $nextBatch->format_label }} · {{ $nextBatch->date_label }} · <strong class="font-semibold text-on-surface">{{ $nextBatch->seats_left }} {{ Str::plural('seat', $nextBatch->seats_left) }} left</strong>
</p>
@endif
</div>
<button type="button" class="-mr-2 -mt-1 flex h-10 w-10 shrink-0 items-center justify-center rounded-[999px] text-on-surface-variant transition-colors hover:bg-surface-container" data-modal-close aria-label="Close booking form">
<span class="material-symbols-outlined" aria-hidden="true">{{ icon('close') }}</span>
</button>
</div>

<div class="px-6 pb-[max(1.5rem,env(safe-area-inset-bottom))] pt-5 sm:px-8 sm:pb-8">
@include('partials.class-booking-form', ['prefix' => 'hdr', 'formats' => $booking['formats'], 'batches' => $booking['batches'], 'inline' => false])
</div>
</div>
</div>
