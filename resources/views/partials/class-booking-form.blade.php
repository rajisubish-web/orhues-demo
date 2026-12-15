{{-- "Book Your Seat" — one form, rendered on the Class page (#book) and in the
     header popup (partials/class-enquiry). main.js initBookingForms() posts it
     with fetch, shows field errors or the thank-you panel, and opens WhatsApp
     with the details typed out.

     Params:
       $prefix   id prefix, unique per copy on the page ('page', 'hdr')
       $formats  Collection<ClassFormat>
       $batches  Collection<ClassBatch> (upcoming)
       $inline   true on the page (thank-you offers "Book another seat"), false in the popup --}}
@php
    $p = $prefix;
    $inline = $inline ?? false;
    $bag = $errors->getBag('booking');
    // After a no-JS post, only the copy that was submitted shows the result.
    $mine = old('_source') === $p;
    $err = $mine ? $bag : new \Illuminate\Support\MessageBag;
    $done = session('booking_success') && session('booking_source') === $p;
    $whatsappDone = $done ? session('booking_success_whatsapp') : null;
    $val = fn (string $key, $default = '') => $mine ? old($key, $default) : $default;

    $field = 'w-full rounded-[14px] border border-outline-variant/70 bg-white px-4 py-3 text-[0.98rem] text-on-surface placeholder:text-on-surface-variant/50 transition-colors focus:border-primary focus:outline-none focus:ring-0';
    $selectTrigger = 'rounded-[14px] border border-outline-variant/70 bg-white pl-4 pr-3.5 py-3 text-[0.98rem]';
    $label = 'bs-label text-on-surface-variant';
    $req = '<span class="text-primary" aria-hidden="true">*</span>';

    $formatOptions = ['' => 'Select a format'] + $formats->mapWithKeys(fn ($f) => [
        $f->key => $f->title.' — '.$f->formatted_price.($f->price_note ? ' '.$f->price_note : ''),
    ])->all();
    $bookable = $batches->filter(fn ($b) => $b->is_bookable);
    $batchOptions = ['' => 'Any upcoming batch'] + $bookable->mapWithKeys(fn ($b) => [$b->id => $b->option_label])->all();
    $batchFormats = $bookable->mapWithKeys(fn ($b) => [$b->id => $b->format])->all();
@endphp
<div data-booking>

{{-- Thank-you state --}}
<div class="{{ $done ? '' : 'hidden' }} flex flex-col items-center py-6 text-center" data-booking-done role="status" aria-live="polite">
<span class="flex h-14 w-14 items-center justify-center rounded-[999px] bg-primary/[0.08] text-primary"><span class="material-symbols-outlined text-[28px]" aria-hidden="true">{{ icon('check_circle') }}</span></span>
<p class="mt-4 font-serif text-[1.35rem] text-on-surface">{{ setting('booking.success_title') ?: 'Seat request received' }}</p>
<p class="mt-1 max-w-[36ch] text-sm leading-relaxed text-on-surface-variant" data-booking-done-text>{{ $done ? session('booking_success') : (setting('booking.success_body') ?: 'Thank you — our team will call you to confirm your seat.') }}</p>
<a href="{{ $whatsappDone ?: '#' }}" target="_blank" rel="noopener" class="{{ $whatsappDone ? '' : 'hidden' }} cta mt-6 w-full sm:w-auto !bg-[#1f9d55] !border-[#1f9d55] hover:!bg-[#17803f]" data-booking-whatsapp>
{!! social_svg('whatsapp', 'w-4 h-4') !!} {{ setting('booking.whatsapp_label') ?: 'Continue on WhatsApp' }}
</a>
@if($inline)
<button type="button" class="cta cta-sm cta-ghost mt-3" data-booking-reset>{{ setting('booking.another_label') ?: 'Book another seat' }}</button>
@else
<button type="button" class="cta cta-sm cta-ghost mt-3" data-modal-close>{{ setting('ui.close_label') ?: 'Close' }}</button>
@endif
</div>

<form action="{{ route('class-booking.store') }}" method="POST" class="{{ $done ? 'hidden' : '' }} flex flex-col gap-4" data-booking-form data-batch-formats='@json((object) $batchFormats)' novalidate>
@csrf
<input type="hidden" name="_source" value="{{ $p }}"/>

<div class="{{ $err->any() ? '' : 'hidden' }} flex items-start gap-2 rounded-[14px] border border-error/40 bg-error/[0.06] px-4 py-3 text-sm text-error" role="alert" data-booking-alert>
<span class="material-symbols-outlined text-[20px]" aria-hidden="true">{{ icon('error') }}</span>
<span data-booking-alert-text>{{ setting('form.error_message') ?: 'Please check the highlighted fields and try again.' }}</span>
</div>

{{-- Honeypot: real visitors never see this, bots fill it in and are rejected. --}}
<div class="hidden" aria-hidden="true">
<label for="{{ $p }}-website">Website</label>
<input id="{{ $p }}-website" name="website" type="text" tabindex="-1" autocomplete="off"/>
</div>

<div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
@foreach([
    ['name', 'Full Name', 'text', 'name', 'Your full name', 'sm:col-span-2'],
    ['phone', 'Phone Number', 'tel', 'tel', '+91 98765 43210', ''],
    ['email', 'Email Address', 'email', 'email', 'you@example.com', ''],
] as [$key, $text, $type, $auto, $placeholder, $span])
<div class="flex flex-col gap-1.5 {{ $span }}">
<label class="{{ $label }}" for="{{ $p }}-{{ $key }}">{{ $text }} {!! $req !!}</label>
<input class="{{ $field }} {{ $err->has($key) ? '!border-error' : '' }}" id="{{ $p }}-{{ $key }}" name="{{ $key }}" type="{{ $type }}" autocomplete="{{ $auto }}" placeholder="{{ $placeholder }}" value="{{ $val($key) }}" required aria-describedby="{{ $p }}-{{ $key }}-error" @if($err->has($key)) aria-invalid="true" @endif/>
<p id="{{ $p }}-{{ $key }}-error" class="text-sm text-error {{ $err->has($key) ? '' : 'hidden' }}" data-error-for="{{ $key }}">{{ $err->first($key) }}</p>
</div>
@endforeach

<div class="flex flex-col gap-1.5 sm:col-span-2">
<label class="{{ $label }}" for="{{ $p }}-format-trigger">Preferred Training Format {!! $req !!}</label>
@include('partials.theme-select', [
    'id' => $p.'-format',
    'name' => 'format',
    'options' => $formatOptions,
    'selected' => $val('format', ''),
    'triggerClass' => $selectTrigger,
    'invalid' => $err->has('format'),
])
<p class="text-sm text-error {{ $err->has('format') ? '' : 'hidden' }}" data-error-for="format">{{ $err->first('format') }}</p>
</div>

<div class="flex flex-col gap-1.5 sm:col-span-2">
<label class="{{ $label }}" for="{{ $p }}-batch-trigger">Preferred Batch</label>
@include('partials.theme-select', [
    'id' => $p.'-batch',
    'name' => 'class_batch_id',
    'options' => $batchOptions,
    'selected' => (string) $val('class_batch_id', ''),
    'triggerClass' => $selectTrigger,
    'invalid' => $err->has('class_batch_id'),
])
<p class="text-sm text-error {{ $err->has('class_batch_id') ? '' : 'hidden' }}" data-error-for="class_batch_id">{{ $err->first('class_batch_id') }}</p>
</div>

<div class="flex flex-col gap-1.5">
<label class="{{ $label }}" for="{{ $p }}-seats">Number of Seats {!! $req !!}</label>
<div class="seat-stepper flex items-stretch overflow-hidden rounded-[14px] border border-outline-variant/70 bg-white transition-colors focus-within:border-primary {{ $err->has('seats') ? '!border-error' : '' }}" data-seat-stepper>
<button type="button" class="flex w-12 shrink-0 items-center justify-center text-on-surface-variant transition-colors hover:bg-primary/[0.06] hover:text-primary" data-seat-step="-1" aria-label="Fewer seats"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">{{ icon('remove') }}</span></button>
<input class="w-full min-w-0 border-0 bg-transparent px-2 py-3 text-center text-[0.98rem] font-semibold text-on-surface focus:outline-none focus:ring-0" id="{{ $p }}-seats" name="seats" type="number" inputmode="numeric" min="1" max="{{ \App\Http\Requests\StoreClassBookingRequest::MAX_SEATS }}" value="{{ $val('seats', 1) }}" required aria-describedby="{{ $p }}-seats-error"/>
<button type="button" class="flex w-12 shrink-0 items-center justify-center text-on-surface-variant transition-colors hover:bg-primary/[0.06] hover:text-primary" data-seat-step="1" aria-label="More seats"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">{{ icon('add') }}</span></button>
</div>
<p id="{{ $p }}-seats-error" class="text-sm text-error {{ $err->has('seats') ? '' : 'hidden' }}" data-error-for="seats">{{ $err->first('seats') }}</p>
</div>

<div class="flex flex-col gap-1.5">
<label class="{{ $label }}" for="{{ $p }}-city">City / Location {!! $req !!}</label>
<input class="{{ $field }} {{ $err->has('city') ? '!border-error' : '' }}" id="{{ $p }}-city" name="city" type="text" autocomplete="address-level2" placeholder="e.g. Thrissur" value="{{ $val('city') }}" required aria-describedby="{{ $p }}-city-error" @if($err->has('city')) aria-invalid="true" @endif/>
<p id="{{ $p }}-city-error" class="text-sm text-error {{ $err->has('city') ? '' : 'hidden' }}" data-error-for="city">{{ $err->first('city') }}</p>
</div>

<div class="flex flex-col gap-1.5 sm:col-span-2">
<label class="{{ $label }}" for="{{ $p }}-message">Message <span class="normal-case tracking-normal text-on-surface-variant/70">{{ setting('ui.optional_label') ?: '(optional)' }}</span></label>
<textarea class="{{ $field }} min-h-[96px] resize-y {{ $err->has('message') ? '!border-error' : '' }}" id="{{ $p }}-message" name="message" rows="3" placeholder="Questions, preferred dates, anything we should know…" aria-describedby="{{ $p }}-message-error">{{ $val('message') }}</textarea>
<p id="{{ $p }}-message-error" class="text-sm text-error {{ $err->has('message') ? '' : 'hidden' }}" data-error-for="message">{{ $err->first('message') }}</p>
</div>
</div>

<button class="cta mt-1 w-full" type="submit" data-booking-submit>
<span data-booking-submit-label>{{ setting('booking.submit_label') ?: 'Book Your Seat' }}</span>
<span class="material-symbols-outlined text-[18px]" aria-hidden="true">{{ icon('event_seat') }}</span>
</button>
</form>
</div>
