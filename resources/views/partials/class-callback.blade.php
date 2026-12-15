{{-- "Call Us Back" popup (included once, from layouts/app). Opened by any
     [data-callback-open]; main.js initBookingForms() posts it like the booking
     form, minus WhatsApp. --}}
@php
    $cbErrors = $errors->getBag('callback');
    $cbDone = (bool) session('callback_success');
    $cbOpen = $cbDone || $cbErrors->any();
    $cbField = 'w-full rounded-[14px] border border-outline-variant/70 bg-white px-4 py-3 text-[0.98rem] text-on-surface placeholder:text-on-surface-variant/50 transition-colors focus:border-primary focus:outline-none focus:ring-0';
    $cbVal = fn (string $key, $default = '') => $cbErrors->any() ? old($key, $default) : $default;
    $cbTimes = \App\Models\ClassBooking::CALLBACK_TIMES;
@endphp
<div class="site-modal {{ $cbOpen ? 'open' : '' }}" id="callbackModal" role="dialog" aria-modal="true" aria-labelledby="callbackTitle" aria-hidden="{{ $cbOpen ? 'false' : 'true' }}" data-modal @if($cbOpen) data-modal-autoopen @endif>
<div class="site-modal-backdrop" data-modal-close></div>

<div class="site-modal-panel max-w-md">
<div class="flex justify-center pt-3 sm:hidden" aria-hidden="true"><span class="h-1 w-10 rounded-[999px] bg-outline-variant/70"></span></div>

<div class="flex items-start justify-between gap-4 px-6 pt-4 sm:px-8 sm:pt-8">
<div class="min-w-0">
<span class="kicker">{{ setting('callback.eyebrow') ?: 'Call Us Back' }}</span>
<h2 id="callbackTitle" class="mt-2 font-serif text-[1.6rem] sm:text-[1.8rem] leading-tight text-on-surface">{{ setting('callback.title') ?: 'Talk to our team first' }}</h2>
<p class="mt-1 text-sm text-on-surface-variant">{{ setting('callback.body') ?: "Leave your number and we'll call you about the training." }}</p>
</div>
<button type="button" class="-mr-2 -mt-1 flex h-10 w-10 shrink-0 items-center justify-center rounded-[999px] text-on-surface-variant transition-colors hover:bg-surface-container" data-modal-close aria-label="Close call back form">
<span class="material-symbols-outlined" aria-hidden="true">{{ icon('close') }}</span>
</button>
</div>

<div class="px-6 pb-[max(1.5rem,env(safe-area-inset-bottom))] pt-5 sm:px-8 sm:pb-8" data-booking>
<div class="{{ $cbDone ? '' : 'hidden' }} flex flex-col items-center py-6 text-center" data-booking-done role="status" aria-live="polite">
<span class="flex h-14 w-14 items-center justify-center rounded-[999px] bg-primary/[0.08] text-primary"><span class="material-symbols-outlined text-[28px]" aria-hidden="true">{{ icon('phone_in_talk') }}</span></span>
<p class="mt-4 font-serif text-[1.35rem] text-on-surface">{{ setting('callback.success_title') ?: 'Request received' }}</p>
<p class="mt-1 max-w-[34ch] text-sm leading-relaxed text-on-surface-variant" data-booking-done-text>{{ session('callback_success') ?: (setting('callback.success_body') ?: 'Thank you — our team will call you shortly.') }}</p>
<button type="button" class="cta cta-sm cta-ghost mt-6" data-modal-close>{{ setting('ui.close_label') ?: 'Close' }}</button>
</div>

<form action="{{ route('class-callback.store') }}" method="POST" class="{{ $cbDone ? 'hidden' : '' }} flex flex-col gap-4" data-booking-form data-booking-kind="callback" novalidate>
@csrf

<div class="{{ $cbErrors->any() ? '' : 'hidden' }} flex items-start gap-2 rounded-[14px] border border-error/40 bg-error/[0.06] px-4 py-3 text-sm text-error" role="alert" data-booking-alert>
<span class="material-symbols-outlined text-[20px]" aria-hidden="true">{{ icon('error') }}</span>
<span data-booking-alert-text>{{ setting('form.error_message') ?: 'Please check the highlighted fields and try again.' }}</span>
</div>

<div class="hidden" aria-hidden="true">
<label for="cb-website">Website</label>
<input id="cb-website" name="website" type="text" tabindex="-1" autocomplete="off"/>
</div>

@foreach([
    ['name', 'Full Name', 'text', 'name', 'Your full name'],
    ['phone', 'Phone Number', 'tel', 'tel', '+91 98765 43210'],
] as [$key, $text, $type, $auto, $placeholder])
<div class="flex flex-col gap-1.5">
<label class="bs-label text-on-surface-variant" for="cb-{{ $key }}">{{ $text }} <span class="text-primary" aria-hidden="true">*</span></label>
<input class="{{ $cbField }} {{ $cbErrors->has($key) ? '!border-error' : '' }}" id="cb-{{ $key }}" name="{{ $key }}" type="{{ $type }}" autocomplete="{{ $auto }}" placeholder="{{ $placeholder }}" value="{{ $cbVal($key) }}" required aria-describedby="cb-{{ $key }}-error" @if($cbErrors->has($key)) aria-invalid="true" @endif/>
<p id="cb-{{ $key }}-error" class="text-sm text-error {{ $cbErrors->has($key) ? '' : 'hidden' }}" data-error-for="{{ $key }}">{{ $cbErrors->first($key) }}</p>
</div>
@endforeach

<div class="flex flex-col gap-1.5">
<label class="bs-label text-on-surface-variant" for="cb-time-trigger">Best Time to Call <span class="text-primary" aria-hidden="true">*</span></label>
@include('partials.theme-select', [
    'id' => 'cb-time',
    'name' => 'preferred_time',
    'options' => array_combine($cbTimes, $cbTimes),
    'selected' => $cbVal('preferred_time', $cbTimes[0]),
    'triggerClass' => 'rounded-[14px] border border-outline-variant/70 bg-white pl-4 pr-3.5 py-3 text-[0.98rem]',
])
<p class="text-sm text-error {{ $cbErrors->has('preferred_time') ? '' : 'hidden' }}" data-error-for="preferred_time">{{ $cbErrors->first('preferred_time') }}</p>
</div>

<div class="flex flex-col gap-1.5">
<label class="bs-label text-on-surface-variant" for="cb-message">Question <span class="normal-case tracking-normal text-on-surface-variant/70">{{ setting('ui.optional_label') ?: '(optional)' }}</span></label>
<textarea class="{{ $cbField }} min-h-[80px] resize-y" id="cb-message" name="message" rows="2" placeholder="What would you like to know?">{{ $cbVal('message') }}</textarea>
<p class="text-sm text-error {{ $cbErrors->has('message') ? '' : 'hidden' }}" data-error-for="message">{{ $cbErrors->first('message') }}</p>
</div>

<button class="cta mt-1 w-full" type="submit" data-booking-submit>
<span data-booking-submit-label>{{ setting('callback.submit_label') ?: 'Request a Call Back' }}</span>
<span class="material-symbols-outlined text-[18px]" aria-hidden="true">{{ icon('call') }}</span>
</button>
</form>
</div>
</div>
</div>
