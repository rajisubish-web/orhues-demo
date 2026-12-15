{{-- "Talk with CEO" popup (included once, from layouts/app). Opened by any
     [data-ceo-call-open]; main.js initBookingForms() posts it like the call-back
     form. An optional data-ceo-context="…" on the trigger records which card the
     visitor came from, so the admin sees what the call is about.

     The anchor/button that opens it keeps a real href as the no-JS fallback; on a
     no-JS post the popup reopens on the result via data-modal-autoopen. --}}
@php
    $ceoErrors = $errors->getBag('ceo_call');
    $ceoDone = (bool) session('ceo_call_success');
    $ceoOpen = $ceoDone || $ceoErrors->any();
    $ceoField = 'w-full rounded-[14px] border border-outline-variant/70 bg-white px-4 py-3 text-[0.98rem] text-on-surface placeholder:text-on-surface-variant/50 transition-colors focus:border-primary focus:outline-none focus:ring-0';
    $ceoVal = fn (string $key, $default = '') => $ceoErrors->any() ? old($key, $default) : $default;
    // A blank first option, so "required" means something: theme-select falls back
    // to the first option, and a paid fixed slot must be chosen on purpose.
    $ceoSlotList = \App\Models\ClassBooking::CEO_SLOTS;
    $ceoSlots = ['' => 'Select a slot'] + array_combine($ceoSlotList, $ceoSlotList);
    $ceoMinDate = now()->addDay()->toDateString();
    $ceoMaxDate = now()->addDays(\App\Http\Requests\StoreCeoCallRequest::WINDOW_DAYS)->toDateString();
    $ceoMinutes = \App\Models\ClassBooking::CEO_CALL_MINUTES;
    $ceoFee = '₹'.number_format(\App\Models\ClassBooking::CEO_CALL_FEE);
@endphp
<div class="site-modal {{ $ceoOpen ? 'open' : '' }}" id="ceoCallModal" role="dialog" aria-modal="true" aria-labelledby="ceoCallTitle" aria-hidden="{{ $ceoOpen ? 'false' : 'true' }}" data-modal @if($ceoOpen) data-modal-autoopen @endif>
<div class="site-modal-backdrop" data-modal-close></div>

<div class="site-modal-panel max-w-md">
<div class="flex justify-center pt-3 sm:hidden" aria-hidden="true"><span class="h-1 w-10 rounded-[999px] bg-outline-variant/70"></span></div>

<div class="flex items-start justify-between gap-4 px-6 pt-4 sm:px-8 sm:pt-8">
<div class="min-w-0">
<span class="kicker">{{ setting('ceo_call.eyebrow') ?: 'Talk with CEO' }}</span>
<h2 id="ceoCallTitle" class="mt-2 font-serif text-[1.6rem] sm:text-[1.8rem] leading-tight text-on-surface">{{ setting('ceo_call.title') ?: 'Book a one-to-one call' }}</h2>
<p class="mt-2.5 inline-flex flex-wrap items-center gap-x-2 gap-y-1 rounded-[999px] border border-primary/25 bg-primary/[0.06] px-3.5 py-1.5 text-[0.7rem] font-bold uppercase tracking-[0.1em] text-primary">
<span class="inline-flex items-center gap-1"><span class="material-symbols-outlined text-[16px]" aria-hidden="true">{{ icon('schedule') }}</span>{{ $ceoMinutes }} minutes</span>
<span class="text-primary/40" aria-hidden="true">·</span>
<span class="inline-flex items-center gap-1"><span class="material-symbols-outlined text-[16px]" aria-hidden="true">{{ icon('payments') }}</span>{{ $ceoFee }}</span>
</p>
<p class="mt-2.5 text-sm text-on-surface-variant">{{ setting('ceo_call.body') ?: 'Pick a date and a slot. We confirm it and share the payment details before the call.' }}</p>
</div>
<button type="button" class="-mr-2 -mt-1 flex h-10 w-10 shrink-0 items-center justify-center rounded-[999px] text-on-surface-variant transition-colors hover:bg-surface-container" data-modal-close aria-label="Close the CEO call form">
<span class="material-symbols-outlined" aria-hidden="true">{{ icon('close') }}</span>
</button>
</div>

<div class="px-6 pb-[max(1.5rem,env(safe-area-inset-bottom))] pt-5 sm:px-8 sm:pb-8" data-booking>
<div class="{{ $ceoDone ? '' : 'hidden' }} flex flex-col items-center py-6 text-center" data-booking-done role="status" aria-live="polite">
<span class="flex h-14 w-14 items-center justify-center rounded-[999px] bg-primary/[0.08] text-primary"><span class="material-symbols-outlined text-[28px]" aria-hidden="true">{{ icon('event_available') }}</span></span>
<p class="mt-4 font-serif text-[1.35rem] text-on-surface">{{ setting('ceo_call.success_title') ?: 'Slot requested' }}</p>
<p class="mt-1 max-w-[34ch] text-sm leading-relaxed text-on-surface-variant" data-booking-done-text>{{ session('ceo_call_success') ?: (setting('ceo_call.success_body') ?: 'Thank you — we will confirm your slot shortly.') }}</p>
<button type="button" class="cta cta-sm cta-ghost mt-6" data-modal-close>{{ setting('ui.close_label') ?: 'Close' }}</button>
</div>

<form action="{{ route('ceo-call.store') }}" method="POST" class="{{ $ceoDone ? 'hidden' : '' }} flex flex-col gap-4" data-booking-form data-booking-kind="ceo_call" novalidate>
@csrf
{{-- Set by main.js preselect() from the trigger's data-ceo-context. --}}
<input type="hidden" name="context" value="{{ $ceoVal('context') }}"/>

<div class="{{ $ceoErrors->any() ? '' : 'hidden' }} flex items-start gap-2 rounded-[14px] border border-error/40 bg-error/[0.06] px-4 py-3 text-sm text-error" role="alert" data-booking-alert>
<span class="material-symbols-outlined text-[20px]" aria-hidden="true">{{ icon('error') }}</span>
<span data-booking-alert-text>{{ setting('form.error_message') ?: 'Please check the highlighted fields and try again.' }}</span>
</div>

{{-- Honeypot: real visitors never see this, bots fill it in and are rejected. --}}
<div class="hidden" aria-hidden="true">
<label for="ceo-website">Website</label>
<input id="ceo-website" name="website" type="text" tabindex="-1" autocomplete="off"/>
</div>

@foreach([
    ['name', 'Full Name', 'text', 'name', 'Your full name'],
    ['phone', 'Phone Number', 'tel', 'tel', '+91 98765 43210'],
    ['email', 'Email Address', 'email', 'email', 'you@example.com'],
] as [$key, $text, $type, $auto, $placeholder])
<div class="flex flex-col gap-1.5">
<label class="bs-label text-on-surface-variant" for="ceo-{{ $key }}">{{ $text }} <span class="text-primary" aria-hidden="true">*</span></label>
<input class="{{ $ceoField }} {{ $ceoErrors->has($key) ? '!border-error' : '' }}" id="ceo-{{ $key }}" name="{{ $key }}" type="{{ $type }}" autocomplete="{{ $auto }}" placeholder="{{ $placeholder }}" value="{{ $ceoVal($key) }}" required aria-describedby="ceo-{{ $key }}-error" @if($ceoErrors->has($key)) aria-invalid="true" @endif/>
<p id="ceo-{{ $key }}-error" class="text-sm text-error {{ $ceoErrors->has($key) ? '' : 'hidden' }}" data-error-for="{{ $key }}">{{ $ceoErrors->first($key) }}</p>
</div>
@endforeach

<div class="flex flex-col gap-1.5">
<label class="bs-label text-on-surface-variant" for="ceo-date">Preferred Date <span class="text-primary" aria-hidden="true">*</span></label>
<input class="{{ $ceoField }} {{ $ceoErrors->has('preferred_date') ? '!border-error' : '' }}" id="ceo-date" name="preferred_date" type="date" min="{{ $ceoMinDate }}" max="{{ $ceoMaxDate }}" value="{{ $ceoVal('preferred_date') }}" required aria-describedby="ceo-date-error" @if($ceoErrors->has('preferred_date')) aria-invalid="true" @endif/>
<p id="ceo-date-error" class="text-sm text-error {{ $ceoErrors->has('preferred_date') ? '' : 'hidden' }}" data-error-for="preferred_date">{{ $ceoErrors->first('preferred_date') }}</p>
</div>

<div class="flex flex-col gap-1.5">
<label class="bs-label text-on-surface-variant" for="ceo-slot-trigger">Preferred Slot <span class="text-primary" aria-hidden="true">*</span></label>
@include('partials.theme-select', [
    'id' => 'ceo-slot',
    'name' => 'preferred_time',
    'options' => $ceoSlots,
    'selected' => $ceoVal('preferred_time', ''),
    'triggerClass' => 'rounded-[14px] border border-outline-variant/70 bg-white pl-4 pr-3.5 py-3 text-[0.98rem]',
    'invalid' => $ceoErrors->has('preferred_time'),
])
<p class="text-sm text-error {{ $ceoErrors->has('preferred_time') ? '' : 'hidden' }}" data-error-for="preferred_time">{{ $ceoErrors->first('preferred_time') }}</p>
</div>

<div class="flex flex-col gap-1.5">
<label class="bs-label text-on-surface-variant" for="ceo-message">What would you like to discuss? <span class="normal-case tracking-normal text-on-surface-variant/70">{{ setting('ui.optional_label') ?: '(optional)' }}</span></label>
<textarea class="{{ $ceoField }} min-h-[80px] resize-y {{ $ceoErrors->has('message') ? '!border-error' : '' }}" id="ceo-message" name="message" rows="2" placeholder="Your plans, your space, your budget — anything we should know.">{{ $ceoVal('message') }}</textarea>
<p class="text-sm text-error {{ $ceoErrors->has('message') ? '' : 'hidden' }}" data-error-for="message">{{ $ceoErrors->first('message') }}</p>
</div>

<button class="cta mt-1 w-full" type="submit" data-booking-submit>
<span data-booking-submit-label>{{ setting('ceo_call.submit_label') ?: 'Request This Slot' }}</span>
<span class="material-symbols-outlined text-[18px]" aria-hidden="true">{{ icon('event_available') }}</span>
</button>
</form>
</div>
</div>
</div>
