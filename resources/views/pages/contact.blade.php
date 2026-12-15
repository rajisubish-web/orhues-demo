@extends('layouts.app')

@section('title', 'Contact')

@section('content')
@php
    $contactHero   = $pageSections?->get('hero');
    $contactPhone  = $pageSections?->get('phone');
    $contactEmail  = $pageSections?->get('email');
    $contactSocial = $pageSections?->get('social');
    $contactForm   = $pageSections?->get('form');
    $phone = setting('contact.phone', '+91 0000 000 000');
    $email = setting('contact.email', 'hello@orhues.com');
    $field = 'w-full rounded-[14px] border border-outline-variant/70 bg-white px-4 py-3.5 text-[0.98rem] text-on-surface placeholder:text-on-surface-variant/50 transition-colors focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15';
@endphp

<main class="pt-[80px] lg:pt-[96px]">

<x-page-hero
    :image="$hero?->background_image_url ?: asset('assets/images/kerala-indoor-saffron.webp')"
    :alt="$hero?->background_image_alt ?: 'Indoor saffron cultivation in Kerala'"
    :title="$contactHero?->heading ?: ($hero?->headline ?: 'Get in Touch')"
    :subtitle="$contactHero?->subheading ?: ($hero?->subheadline ?: 'We\'re here to answer your questions, assist with orders, and share our passion for premium saffron.')"
    :crumbs="['Contact' => null]" />

<section class="bs-section" id="contact">
<div class="bs-container grid items-start gap-6 lg:grid-cols-12 lg:items-stretch lg:gap-8">

{{-- Details --}}
<div class="flex flex-col gap-5 lg:col-span-5 reveal-left">
<div class="bs-tile aspect-[16/9] sm:aspect-[16/7] lg:aspect-[16/9]">
<img loading="lazy" decoding="async" alt="Close up of premium saffron flowers" src="{{ setting_image('contact.facility_image_path', asset('assets/images/growing-chamber.webp')) }}"/>
<div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/20 to-transparent" aria-hidden="true"></div>
<div class="absolute inset-x-0 bottom-0 p-5 md:p-6 text-white">
<h2 class="font-serif text-[1.5rem] leading-tight">{{ setting('contact.facility_heading', 'Our Cultivation Facility') }}</h2>
<p class="mt-1.5 flex items-center gap-1.5 text-sm text-white/85">
<span class="material-symbols-outlined text-[18px]" aria-hidden="true">{{ icon('location_on') }}</span>
{{ setting('contact.address_line_1', 'Thrissur, Kerala,') }} {{ setting('contact.address_line_2', 'India') }}
</p>
</div>
</div>

{{-- One card, four rows: phone, email, hours, social --}}
<div class="bs-card flex flex-col divide-y bs-hairline lg:flex-1">
<div class="flex flex-1 items-center gap-4 px-5 py-4 md:px-6">
<span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-[999px] bg-primary/[0.08] text-primary"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">{{ icon('call') }}</span></span>
<div class="min-w-0">
<h3 class="bs-label text-on-surface-variant">{{ $contactPhone?->heading ?: 'Business Phone' }}</h3>
<a class="mt-0.5 block font-serif text-[1.2rem] text-on-surface transition-colors hover:text-primary" href="tel:{{ preg_replace('/[^\d+]/', '', $phone) }}">{{ $phone }}</a>
</div>
</div>
<div class="flex flex-1 items-center gap-4 px-5 py-4 md:px-6">
<span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-[999px] bg-primary/[0.08] text-primary"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">{{ icon('mail') }}</span></span>
<div class="min-w-0">
<h3 class="bs-label text-on-surface-variant">{{ $contactEmail?->heading ?: 'Business Email' }}</h3>
<a class="mt-0.5 block break-all font-serif text-[1.2rem] text-on-surface transition-colors hover:text-primary" href="mailto:{{ $email }}">{{ $email }}</a>
</div>
</div>
<div class="flex flex-1 items-center gap-4 px-5 py-4 md:px-6">
<span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-[999px] bg-primary/[0.08] text-primary"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">{{ icon('schedule') }}</span></span>
<div class="min-w-0">
<h3 class="bs-label text-on-surface-variant">{{ setting('contact.hours_heading') ?: 'Business Hours' }}</h3>
<p class="mt-0.5 font-serif text-[1.2rem] text-on-surface">{{ setting('contact.business_hours', 'Mon-Sat 9AM - 6PM IST') }}</p>
</div>
</div>
@if($socialLinks->count())
<div class="flex flex-1 flex-col justify-center px-5 py-4 md:px-6">
<h3 class="bs-label text-on-surface-variant">{{ $contactSocial?->heading ?: 'Connect' }}</h3>
{{-- Icon-only buttons sharing the card's full width. --}}
<div class="mt-3 flex gap-2">
@foreach($socialLinks as $social)
<a aria-label="{{ $social->label ?: ucfirst($social->platform) }}" title="{{ $social->label ?: ucfirst($social->platform) }}" target="_blank" rel="noopener" class="flex h-11 min-w-0 flex-1 items-center justify-center rounded-[999px] border border-primary/20 text-primary/80 transition-colors hover:border-primary hover:bg-primary hover:text-white" href="{{ $social->url }}">
{!! social_svg($social->icon ?? $social->platform, 'w-5 h-5') ?? '<span class="material-symbols-outlined text-[20px]" aria-hidden="true">'.e($social->icon ?: 'link').'</span>' !!}
</a>
@endforeach
</div>
</div>
@endif
</div>
</div>

{{-- Form --}}
<div class="bs-card flex flex-col p-6 sm:p-8 md:p-10 lg:col-span-7 scroll-mt-28 reveal-right" id="send-message">
<span class="kicker">{{ $contactForm?->eyebrow ?: 'Send a message' }}</span>
<h2 class="h-serif mt-3 !text-[clamp(1.75rem,3vw,2.4rem)]">{{ $contactForm?->heading ?: 'How can we help?' }}</h2>

<form action="{{ route('contact.send') }}" method="POST" class="mt-7 flex flex-1 flex-col gap-5">
@csrf

@if(session('contact_success'))
<div class="flex items-start gap-2 rounded-[14px] border border-primary/30 bg-primary/[0.06] px-4 py-3 text-primary" role="status">
<span class="material-symbols-outlined text-[20px]" aria-hidden="true">{{ icon('check_circle') }}</span>
<span>{{ session('contact_success') }}</span>
</div>
@endif

@if($errors->any())
<div class="flex items-start gap-2 rounded-[14px] border border-error/40 bg-error/[0.06] px-4 py-3 text-error" role="alert">
<span class="material-symbols-outlined text-[20px]" aria-hidden="true">{{ icon('error') }}</span>
<span>{{ setting('form.error_message') ?: 'Please check the highlighted fields and try again.' }}</span>
</div>
@endif

{{-- Honeypot: real visitors never see this, bots fill it in and are rejected. --}}
<div class="hidden" aria-hidden="true">
<label for="website">Website</label>
<input id="website" name="website" type="text" tabindex="-1" autocomplete="off"/>
</div>

<div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
<div class="flex flex-col gap-2">
<label class="bs-label text-on-surface-variant" for="name">{{ setting('contact.form.full_name_label', 'Full Name') }}</label>
<input class="{{ $field }} @error('name') !border-error @enderror" id="name" name="name" value="{{ old('name') }}" placeholder="{{ setting('contact.form.full_name_placeholder', 'Jane Doe') }}" type="text" autocomplete="name" @error('name') aria-invalid="true" aria-describedby="name-error" @enderror/>
@error('name')<p id="name-error" class="text-sm text-error">{{ $message }}</p>@enderror
</div>
<div class="flex flex-col gap-2">
<label class="bs-label text-on-surface-variant" for="email">{{ setting('contact.form.email_label', 'Email Address') }}</label>
<input class="{{ $field }} @error('email') !border-error @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="{{ setting('contact.form.email_placeholder', 'jane@example.com') }}" type="email" autocomplete="email" @error('email') aria-invalid="true" aria-describedby="email-error" @enderror/>
@error('email')<p id="email-error" class="text-sm text-error">{{ $message }}</p>@enderror
</div>
<div class="flex flex-col gap-2">
<label class="bs-label text-on-surface-variant" for="phone">{{ setting('contact.form.phone_label', 'Phone Number') }}</label>
<input class="{{ $field }} @error('phone') !border-error @enderror" id="phone" name="phone" value="{{ old('phone') }}" placeholder="{{ setting('contact.form.phone_placeholder', '+1 (555) 000-0000') }}" type="tel" autocomplete="tel" @error('phone') aria-invalid="true" aria-describedby="phone-error" @enderror/>
@error('phone')<p id="phone-error" class="text-sm text-error">{{ $message }}</p>@enderror
</div>
<div class="flex flex-col gap-2">
<label class="bs-label text-on-surface-variant" for="subject-trigger">{{ setting('contact.form.subject_label', 'Subject') }}</label>
@include('partials.theme-select', [
    'id' => 'subject',
    'name' => 'subject',
    'options' => $contactSubjects->pluck('label', 'label')->all(),
    'selected' => old('subject', request('subject')),
    'triggerClass' => 'rounded-[14px] border border-outline-variant/70 bg-white pl-4 pr-3.5 py-3.5 text-[0.98rem]',
    'invalid' => $errors->has('subject'),
])
@error('subject')<p class="text-sm text-error">{{ $message }}</p>@enderror
</div>
</div>
<div class="flex flex-1 flex-col gap-2">
<label class="bs-label text-on-surface-variant" for="message">{{ setting('contact.form.message_label', 'Message') }}</label>
<textarea class="{{ $field }} flex-1 resize-y min-h-[140px] @error('message') !border-error @enderror" id="message" name="message" placeholder="{{ setting('contact.form.message_placeholder', 'How can we help you?') }}" rows="5" @error('message') aria-invalid="true" aria-describedby="message-error" @enderror>{{ old('message', request('message')) }}</textarea>
@error('message')<p id="message-error" class="text-sm text-error">{{ $message }}</p>@enderror
</div>
<button class="cta mt-2 w-full sm:w-auto sm:self-start" type="submit">
{{ setting('contact.form.submit_label', 'Send Message') }} <span class="material-symbols-outlined text-[18px]" aria-hidden="true">{{ icon('send') }}</span>
</button>
</form>
</div>

</div>

{{-- Map: full container width under the two columns. An exact embed can be
     set as contact.map_embed_url; otherwise the address is looked up. --}}
@php
    $mapAddress = trim(setting('contact.address_line_1', 'Thrissur, Kerala,').' '.setting('contact.address_line_2', 'India'));
    $mapUrl = setting('contact.map_embed_url') ?: 'https://www.google.com/maps?q='.urlencode($mapAddress).'&output=embed';
@endphp
<div class="bs-container mt-6 lg:mt-8 reveal">
<div class="bs-tile aspect-[4/3] sm:aspect-[16/9] lg:aspect-[21/8]">
<iframe class="absolute inset-0 h-full w-full border-0" src="{{ $mapUrl }}" title="Map showing {{ $mapAddress }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
</div>
<a href="https://www.google.com/maps/search/?api=1&amp;query={{ urlencode($mapAddress) }}" target="_blank" rel="noopener" class="mt-4 inline-flex items-center gap-1.5 text-sm font-semibold text-primary transition-colors hover:text-[#7a3c00]">
<span class="material-symbols-outlined text-[18px]" aria-hidden="true">{{ icon('directions') }}</span>
Get directions<span class="sr-only"> {{ setting('contact.map_link_note') ?: '(opens Google Maps in a new tab)' }}</span>
</a>
</div>
</section>

</main>
@endsection

@if(session('contact_success') || $errors->any())
@push('scripts')
<script>
// After a submit the page reloads at the top; bring the result into view.
document.addEventListener('DOMContentLoaded', function () {
    var form = document.getElementById('send-message');
    if (form) form.scrollIntoView({ block: 'start' });
});
</script>
@endpush
@endif
