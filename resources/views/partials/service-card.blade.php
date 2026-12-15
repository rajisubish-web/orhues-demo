{{-- One of the two service tiles (home + Our Services).
     Name bottom-left, arrow top-right; the short description slides up on hover
     (always shown on touch screens). Expects $service (FeatureCard). --}}
@php($serviceUrl = $service->link_url ?: route('services'))
<a href="{{ $serviceUrl }}" class="svc-card group bs-tile block aspect-[4/3] sm:aspect-[16/11] {{ $tall ?? false ? 'lg:aspect-[5/4]' : '' }} reveal-zoom {{ $class ?? '' }}">
<img loading="lazy" decoding="async" alt="{{ $service->title }}" src="{{ $service->image_src ?: asset('assets/images/growing-chamber.webp') }}"/>
<div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/25 to-black/10" aria-hidden="true"></div>
<span class="svc-arrow absolute right-4 top-4 md:right-5 md:top-5 inline-flex h-11 w-11 md:h-12 md:w-12 items-center justify-center rounded-[999px] border border-white/60 text-white" aria-hidden="true">
<span class="material-symbols-outlined text-[22px]">{{ icon('arrow_outward') }}</span>
</span>
<div class="absolute inset-x-0 bottom-0 p-5 sm:p-6 md:p-8 text-white">
@if($service->eyebrow)
<span class="bs-label text-white/75">{{ $service->eyebrow }}</span>
@endif
<h3 class="mt-1 font-serif font-light text-[2rem] md:text-[2.6rem] leading-[1.05]">{{ $service->title }}</h3>
@if($service->description)
<div class="svc-desc"><p class="max-w-[46ch] text-[0.95rem] md:text-base leading-relaxed text-white/85">{{ $service->description }}</p></div>
@endif
</div>
</a>
