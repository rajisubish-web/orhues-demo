{{-- Closing call-to-action band shared by the inner pages.
     Params: $section (PageSection|null) with eyebrow/heading/subheading/cta_label/cta_url,
     plus fallbacks $eyebrow, $heading, $text, $ctaLabel, $ctaUrl, and $whatsapp (bool). --}}
@php($waLink = ($whatsapp ?? true) ? $socialLinks->first(fn ($link) => strtolower((string) ($link->icon ?: $link->platform)) === 'whatsapp') : null)
<section class="bs-section bs-band bg-primary text-white !border-primary overflow-hidden relative" id="{{ $id ?? 'get-started' }}">
<div class="pointer-events-none absolute inset-0" style="background:radial-gradient(60% 90% at 85% 10%, rgba(230,126,34,0.45), transparent 70%);" aria-hidden="true"></div>
<div class="bs-container relative">
<div class="mx-auto max-w-2xl text-center reveal">
<span class="kicker !text-secondary-fixed">{{ $section?->eyebrow ?: ($eyebrow ?? 'Get in touch') }}</span>
<h2 class="h-serif mt-4 !text-white">{{ $section?->heading ?: ($heading ?? 'Let’s Grow Something Precious') }}</h2>
@php($ctaText = $section?->subheading ?: ($text ?? null))
@if($ctaText)
<p class="sub mx-auto mt-5 !text-white/85">{{ $ctaText }}</p>
@endif
<div class="mt-9 flex flex-col sm:flex-row items-center justify-center gap-3 sm:gap-4">
<a href="{{ $section?->cta_url ?: ($ctaUrl ?? route('contact')) }}" class="cta cta-light w-full sm:w-auto">{{ $section?->cta_label ?: ($ctaLabel ?? 'Contact Us') }}</a>
@if($waLink?->url)
<a href="{{ $waLink->url }}" target="_blank" rel="noopener" class="cta cta-outline-light w-full sm:w-auto">
{!! social_svg('whatsapp', 'w-4 h-4') !!} WhatsApp Us
</a>
@endif
</div>
</div>
</div>
</section>
