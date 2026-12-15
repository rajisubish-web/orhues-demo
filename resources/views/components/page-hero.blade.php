@props([
    'image' => null,
    'alt' => '',
    'title',
    'subtitle' => null,
    'eyebrow' => null,
    // [label => url, ...]; the last entry is the current page and is not linked.
    'crumbs' => [],
])
{{-- Inner-page hero: one rounded image card with the title centred on it.
     The Shop page's hero, shared by every inner page. --}}
@php($heroImage = $image ?: asset('assets/images/kerala-indoor-saffron.webp'))
<section class="bs-container pt-4 md:pt-6">
<div class="bs-tile flex min-h-[340px] md:min-h-[420px] lg:min-h-[460px] items-center justify-center reveal-clip">
<img loading="eager" fetchpriority="high" decoding="async" class="hero-parallax absolute inset-0 -z-10" alt="{{ $alt }}" src="{{ $heroImage }}"/>
<div class="absolute inset-0 -z-10 bg-gradient-to-t from-black/80 via-black/55 to-black/45" aria-hidden="true"></div>
<div class="w-full max-w-3xl px-6 py-14 md:px-10 md:py-20 text-center text-white">
@if(count($crumbs))
<nav aria-label="Breadcrumb">
<ol class="flex flex-wrap items-center justify-center gap-2 bs-label text-white/80">
<li><a href="{{ route('home') }}" class="transition-colors hover:text-white">{{ setting('nav.home_label') ?: 'Home' }}</a></li>
@foreach($crumbs as $label => $url)
<li aria-hidden="true"><span class="material-symbols-outlined text-[16px] align-middle">{{ icon('chevron_right') }}</span></li>
@if($loop->last)
<li><span class="text-white" aria-current="page">{{ $label }}</span></li>
@else
<li><a href="{{ $url }}" class="transition-colors hover:text-white">{{ $label }}</a></li>
@endif
@endforeach
</ol>
</nav>
@elseif($eyebrow)
<span class="kicker !text-secondary-fixed">{{ $eyebrow }}</span>
@endif
<h1 class="h-serif mt-5 text-white">{{ $title }}</h1>
@if($subtitle)
<p class="sub mx-auto mt-5 max-w-2xl text-white/85">{{ $subtitle }}</p>
@endif
{{ $slot }}
</div>
</div>
</section>
