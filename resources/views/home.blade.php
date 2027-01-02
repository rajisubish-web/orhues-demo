@extends('layouts.app')

@section('content')

@php($fallbackImage = asset('assets/images/kerala-indoor-saffron.webp'))

{{-- ============================================================
     1. Hero — three crossfading slides: the brand banner, the best
        seller, and the class. main.js initHeroSlider() runs it.
     ============================================================ --}}
{{-- One-line php statements only: a multi-line php block here would swallow the one-liners above it. --}}
@php($heroBgUrl = $hero?->background_image_url ?: $fallbackImage)
@php($showProductSlide = (bool) $heroProduct)
@php($showClassSlide = $heroCourse && \Illuminate\Support\Facades\Route::has('training'))
@php($heroSlideCount = 1 + (int) $showProductSlide + (int) $showClassSlide)
@php($heroTitle = 'mt-5 font-serif font-light text-white text-[2.5rem] leading-[1.06] sm:text-[3.25rem] lg:text-[4.5rem] tracking-[-0.01em]')
@php($heroSub = 'mt-6 max-w-[40ch] text-[1.05rem] md:text-lg leading-relaxed text-white/85')
<section class="relative isolate flex min-h-[640px] h-[100svh] max-h-[1000px] items-center justify-center overflow-hidden bg-on-surface" id="hero"
         @if($heroSlideCount > 1) data-hero-slider aria-roledescription="carousel" aria-label="Highlights" @endif>

{{-- Slide 1: the banner image full-bleed, copy centred over it --}}
<div class="hero-slide is-active" data-hero-slide @if($heroSlideCount > 1) role="group" aria-roledescription="slide" aria-label="1 of {{ $heroSlideCount }}" @endif>
<img src="{{ $heroBgUrl }}" alt="{{ $hero?->background_image_alt ?: '' }}" class="absolute inset-0 -z-20 h-full w-full object-cover" fetchpriority="high" decoding="async"/>
{{-- Even wash, heavier at the foot, so light type reads on any photo. --}}
<div class="absolute inset-0 -z-10 bg-black/35" aria-hidden="true"></div>
<div class="absolute inset-0 -z-10 bg-gradient-to-t from-black/60 via-black/10 to-black/30" aria-hidden="true"></div>

<div class="bs-container pt-[80px] lg:pt-[96px]">
<div class="mx-auto flex max-w-[760px] flex-col items-center text-center">
@if($hero?->eyebrow)
<span class="kicker !text-secondary-fixed reveal">{{ $hero->eyebrow }}</span>
@endif
<h1 class="{{ $heroTitle }} reveal stagger-1">
{{ $hero?->headline ?: "Experience the World's Most Precious Spice" }}
</h1>
@if($hero?->subheadline)
<p class="{{ $heroSub }} reveal stagger-2">{{ $hero->subheadline }}</p>
@endif
@if($hero?->cta_primary_label)
<a href="{{ $hero->cta_primary_url ?: '#' }}" class="cta cta-light mt-9 reveal stagger-3">{{ $hero->cta_primary_label }}</a>
@endif
</div>
</div>
</div>

{{-- Slide 2: the best seller, straight to its product page --}}
@if($showProductSlide)
@php($heroProductInStock = $heroProduct->stock === null || $heroProduct->stock > 0)
<div class="hero-slide" data-hero-slide role="group" aria-roledescription="slide" aria-label="2 of {{ $heroSlideCount }}" aria-hidden="true" inert>
<img src="{{ $heroProduct->image_url ?: $fallbackImage }}" alt="" class="absolute inset-0 -z-20 h-full w-full object-cover" decoding="async" fetchpriority="low"/>
<div class="absolute inset-0 -z-10 bg-black/45" aria-hidden="true"></div>
<div class="absolute inset-0 -z-10 bg-gradient-to-t from-black/65 via-black/10 to-black/30" aria-hidden="true"></div>

<div class="bs-container pt-[80px] lg:pt-[96px]">
<div class="mx-auto flex max-w-[760px] flex-col items-center text-center">
<span class="kicker !text-secondary-fixed hero-rise">{{ $heroProduct->is_best_seller ? 'Best Seller' : 'From Our Collection' }}</span>
<h2 class="{{ $heroTitle }} hero-rise">{{ $heroProduct->name }}</h2>
@if($heroProduct->short_description)
<p class="{{ $heroSub }} hero-rise">{{ $heroProduct->short_description }}</p>
@endif
<p class="mt-5 flex items-baseline gap-3 hero-rise">
<span class="font-serif italic text-[1.9rem] md:text-[2.2rem] leading-none text-secondary-fixed">{{ $heroProduct->formatted_price }}</span>
@if($heroProduct->weight)
<span class="bs-label text-white/75">{{ $heroProduct->weight }}</span>
@endif
</p>
<div class="mt-8 flex w-full flex-col items-center justify-center gap-3 sm:w-auto sm:flex-row hero-rise">
<a href="{{ route('shop.show', $heroProduct) }}" class="cta cta-light w-full sm:w-auto">Shop Now <span class="material-symbols-outlined text-[18px]" aria-hidden="true">{{ icon('arrow_forward') }}</span></a>
@if($heroProductInStock)
<button type="button" class="cta cta-outline-light w-full sm:w-auto" data-add-to-cart data-name="{{ $heroProduct->name }}" data-price="{{ number_format((float) $heroProduct->price, 2, '.', '') }}">Add to Cart <span class="material-symbols-outlined text-[18px]" aria-hidden="true">{{ icon('add_shopping_cart') }}</span></button>
@endif
</div>
</div>
</div>
</div>
@endif

{{-- Slide 3: the class --}}
@if($showClassSlide)
<div class="hero-slide" data-hero-slide role="group" aria-roledescription="slide" aria-label="{{ $heroSlideCount }} of {{ $heroSlideCount }}" aria-hidden="true" inert>
<img src="{{ $heroCourse->preview_image_url ?: asset('assets/images/growing-chamber.webp') }}" alt="" class="absolute inset-0 -z-20 h-full w-full object-cover" decoding="async" fetchpriority="low"/>
<div class="absolute inset-0 -z-10 bg-black/45" aria-hidden="true"></div>
<div class="absolute inset-0 -z-10 bg-gradient-to-t from-black/65 via-black/10 to-black/30" aria-hidden="true"></div>

<div class="bs-container pt-[80px] lg:pt-[96px]">
<div class="mx-auto flex max-w-[760px] flex-col items-center text-center">
<span class="kicker !text-secondary-fixed hero-rise">Now Enrolling @if($nextBatch ?? null) · {{ $nextBatch->name }} · {{ $nextBatch->seats_left }} {{ Str::plural('seat', $nextBatch->seats_left) }} left @endif</span>
<h2 class="{{ $heroTitle }} hero-rise">{{ $heroCourse->title ?: 'Indoor Saffron Cultivation' }}</h2>
@if($heroCourse->tagline)
<p class="{{ $heroSub }} hero-rise">{{ $heroCourse->tagline }}</p>
@endif
<div class="mt-9 flex w-full flex-col items-center justify-center gap-3 sm:w-auto sm:flex-row hero-rise">
<a href="{{ route('training') }}" class="cta cta-light w-full sm:w-auto">View Training <span class="material-symbols-outlined text-[18px]" aria-hidden="true">{{ icon('arrow_forward') }}</span></a>
<a href="{{ route('contact') }}" data-enquiry-open aria-controls="enquiryModal" aria-haspopup="dialog" class="cta cta-outline-light w-full sm:w-auto">Book Your Seat</a>
</div>
</div>
</div>
</div>
@endif

@if($heroSlideCount > 1)
<div class="absolute inset-x-0 bottom-7 md:bottom-9 z-10 flex justify-center gap-2.5" data-hero-dots>
@for($i = 0; $i < $heroSlideCount; $i++)
<button type="button" class="hero-dot {{ $i === 0 ? 'is-current' : '' }}" data-hero-dot="{{ $i }}" aria-label="Show slide {{ $i + 1 }}" aria-current="{{ $i === 0 ? 'true' : 'false' }}"></button>
@endfor
</div>
@endif
</section>

{{-- ============================================================
     2. The collection — full-bleed product tiles
     ============================================================ --}}
@if($featuredProducts->count())
<section class="bs-section bg-background" id="shop-preview">
<div class="bs-container">
<header class="mx-auto mb-10 md:mb-14 max-w-2xl text-center reveal">
<span class="kicker">{{ setting('home.shop_eyebrow') ?: 'Our Collection' }}</span>
<h2 class="h-serif mt-4">{{ setting('home.shop_heading') ?: 'Premium Saffron, Ready to Ship' }}</h2>
<p class="sub mx-auto mt-5">{{ setting('home.shop_description') ?: 'A selection of our finest hand-harvested saffron. Explore the full collection in our shop.' }}</p>
</header>

@php($productGrid = [1 => 'max-w-md mx-auto', 2 => 'sm:grid-cols-2 max-w-4xl mx-auto'][$featuredProducts->count()] ?? 'sm:grid-cols-2 lg:grid-cols-3')
<div class="grid grid-cols-1 gap-4 md:gap-6 {{ $productGrid }}">
@foreach($featuredProducts as $product)
@php($inStock = $product->stock === null || $product->stock > 0)
{{-- The name's link stretches over the tile; the Add button sits above it. --}}
<article class="group relative flex flex-col bg-white reveal stagger-{{ min($loop->iteration, 4) }}" style="border-radius:24px;padding:12px;box-shadow:0 6px 24px rgba(80,50,20,.08)">
<div class="bs-tile" style="aspect-ratio:1/1">
<img loading="lazy" decoding="async" alt="{{ $product->name }}" src="{{ $product->image_url ?: $fallbackImage }}"/>
@if($product->tags || ! $inStock)
<div class="absolute left-4 top-4 flex flex-wrap gap-1.5">
@if($product->is_best_seller)
<span class="rounded-[999px] bg-white/90 px-3 py-1 bs-label !text-[0.62rem] text-primary">{{ setting('shop.badge_best_seller') ?: 'Best Seller' }}</span>
@endif
@if($product->is_latest)
<span class="rounded-[999px] bg-primary px-3 py-1 bs-label !text-[0.62rem] text-white">{{ setting('shop.badge_latest') ?: 'Latest' }}</span>
@endif
@unless($inStock)
<span class="rounded-[999px] bg-on-surface/80 px-3 py-1 bs-label !text-[0.62rem] text-white">{{ setting('shop.badge_sold_out') ?: 'Sold Out' }}</span>
@endunless
</div>
@endif
</div>
<div class="flex flex-col flex-1 p-3 md:p-4">
@if($product->weight)
<span class="bs-label text-on-surface-variant">{{ $product->weight }}</span>
@endif
<h3 class="mt-1 font-serif text-[1.25rem] leading-snug text-on-surface">
<a href="{{ route('shop.show', $product) }}" class="after:absolute after:inset-0 after:z-[1] after:content-['']">{{ $product->name }}</a>
</h3>
<div class="flex items-center justify-between gap-3" style="margin-top:auto;padding-top:14px">
<span class="font-serif italic text-xl text-primary">{{ $product->formatted_price }}</span>
<button type="button" class="cta cta-sm relative z-[2] shrink-0"
        data-add-to-cart
        data-name="{{ $product->name }}"
        data-price="{{ number_format((float) $product->price, 2, '.', '') }}"
        aria-label="{{ $inStock ? 'Add '.$product->name.' to cart' : $product->name.' is sold out' }}"
        @disabled(! $inStock)>
{{ $inStock ? 'Add to Cart' : 'Sold Out' }}
@if($inStock)<span class="material-symbols-outlined text-[16px]" aria-hidden="true">{{ icon('add_shopping_cart') }}</span>@endif
</button>
</div>
</div>
</article>
@endforeach
</div>

<div class="mt-10 md:mt-12 text-center reveal">
<a href="{{ route('shop', [], false) }}#products" class="cta">{{ setting('home.shop_cta_label') ?: 'Shop All Products' }}</a>
@if($trustBadges->count())
<ul class="mt-6 flex flex-wrap items-center justify-center gap-x-4 gap-y-2 text-sm text-on-surface-variant">
@foreach($trustBadges as $badge)
@unless($loop->first)
<li class="hidden sm:block text-primary/40" aria-hidden="true">·</li>
@endunless
<li class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-[18px] text-primary" aria-hidden="true">{{ $badge->icon ?: 'check_circle' }}</span>
<span class="whitespace-nowrap">{{ $badge->title }}</span>
</li>
@endforeach
</ul>
@endif
</div>
</div>
</section>
@endif

{{-- ============================================================
     3. Legacy — who we are, with the headline numbers
     ============================================================ --}}
@php($whoWeAre = $pageSections?->get('who_we_are'))
<section class="bs-section bs-band bg-white" id="our-story">
<div class="bs-container text-center">
<div class="mx-auto max-w-3xl reveal">
<span class="kicker">{{ $whoWeAre?->eyebrow ?: 'Who We Are' }}</span>
<h2 class="h-serif mt-4">{{ $whoWeAre?->heading ?: 'Crafted with Passion, Defined by Excellence' }}</h2>
@if($whoWeAre?->subheading)
<p class="sub mx-auto mt-5">{{ $whoWeAre->subheading }}</p>
@endif
</div>

@if($heroCounters->count())
@php($counterCols = [1 => 'max-w-xs', 2 => 'sm:grid-cols-2 max-w-2xl'][$heroCounters->count()] ?? 'sm:grid-cols-3 max-w-4xl')
<ul class="mx-auto mt-10 md:mt-14 grid gap-4 md:gap-5 {{ $counterCols }}">
@foreach($heroCounters as $counter)
<li class="bs-card flex flex-col items-center justify-center gap-2 px-5 py-8 reveal stagger-{{ min($loop->iteration, 4) }}">
<span class="stat-number font-serif italic font-medium text-primary text-[2.4rem] md:text-[2.8rem] leading-none" data-count-target="{{ $counter->value }}" data-count-suffix="{{ $counter->suffix }}" @if($counter->pad) data-count-pad="{{ $counter->pad }}" @endif>{{ $counter->value }}{{ $counter->suffix }}</span>
<span class="stat-label text-sm text-on-surface-variant">{{ $counter->label }}</span>
</li>
@endforeach
</ul>
@endif

<div class="mt-10 md:mt-12 flex flex-col sm:flex-row items-center justify-center gap-3 sm:gap-4 reveal">
<a href="{{ route('heritage') }}" class="cta w-full sm:w-auto">Our Story</a>
</div>
</div>
</section>

{{-- ============================================================
     3b. Video — a look inside the grow room
     ============================================================ --}}
<section class="bs-section bg-background" id="farm-video">
<style>
.fv-frame{position:relative;max-width:1040px;margin:44px auto 0;border-radius:28px;overflow:hidden;background:#1b1208;aspect-ratio:16/9;box-shadow:0 40px 80px -40px rgba(60,30,0,.65)}
.fv-video{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;display:block}
.fv-frame::after{content:"";position:absolute;inset:auto 0 0 0;height:38%;background:linear-gradient(180deg,rgba(20,10,0,0),rgba(20,10,0,.55));pointer-events:none}
.fv-controls{position:absolute;z-index:2;right:18px;bottom:18px;display:flex;gap:10px}
.fv-btn{display:flex;align-items:center;justify-content:center;width:46px;height:46px;border:0;border-radius:50%;background:rgba(255,255,255,.92);color:#944a00;cursor:pointer;transition:transform .25s,background .25s}
.fv-btn:hover{transform:scale(1.08);background:#fff}
.fv-btn:focus-visible{outline:3px solid #e67e22;outline-offset:2px}
.fv-btn svg{width:20px;height:20px}
.fv-btn .fv-i-play,.fv-btn .fv-i-off{display:none}
.fv-frame.is-paused .fv-i-pause{display:none}
.fv-frame.is-paused .fv-i-play{display:block}
.fv-frame.is-muted .fv-i-on{display:none}
.fv-frame.is-muted .fv-i-off{display:block}
.fv-badge{position:absolute;z-index:2;left:20px;bottom:22px;color:#fff;font:600 .7rem/1 Inter,sans-serif;letter-spacing:.2em;text-transform:uppercase;text-shadow:0 1px 8px rgba(0,0,0,.5)}
@media (max-width:640px){.fv-frame{border-radius:18px;margin-top:30px}.fv-btn{width:40px;height:40px}.fv-controls{right:12px;bottom:12px}.fv-badge{left:14px;bottom:18px}}
</style>
<div class="bs-container">
<div class="mx-auto max-w-3xl text-center reveal">
<span class="kicker">See It Grow</span>
<h2 class="h-serif mt-4">Inside the ORHUES Grow Room</h2>
<p class="sub mx-auto mt-5">A short look inside our climate-controlled room in Puthur, Thrissur, and the saffron it produces.</p>
</div>

<div class="fv-frame is-muted reveal" id="fvFrame">
<video class="fv-video" id="fvVideo" muted loop playsinline preload="metadata" poster="{{ asset('assets/video/plucking-saffron-poster.jpg') }}" aria-label="Video: inside the ORHUES indoor saffron grow room">
<source src="{{ asset('assets/video/plucking-saffron.mp4') }}" type="video/mp4">
</video>
<span class="fv-badge">Grown indoors in Kerala</span>
<div class="fv-controls">
<button type="button" class="fv-btn" id="fvPlay" aria-label="Play or pause video">
<svg class="fv-i-pause" viewBox="0 0 24 24" fill="currentColor"><path d="M6 5h4v14H6zM14 5h4v14h-4z"/></svg>
<svg class="fv-i-play" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>
</button>
<button type="button" class="fv-btn" id="fvSound" aria-label="Turn sound on or off">
<svg class="fv-i-on" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 5L6 9H2v6h4l5 4V5z"/><path d="M15.5 8.5a5 5 0 010 7M18.5 5.5a9 9 0 010 13"/></svg>
<svg class="fv-i-off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 5L6 9H2v6h4l5 4V5z"/><path d="M22 9l-6 6M16 9l6 6"/></svg>
</button>
</div>
</div>
</div>
<script>
(function () {
    var frame = document.getElementById('fvFrame');
    var v = document.getElementById('fvVideo');
    if (!frame || !v) return;
    var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var userPaused = reduce;

    function sync() {
        frame.classList.toggle('is-paused', v.paused);
        frame.classList.toggle('is-muted', v.muted);
    }
    function play() { var p = v.play(); if (p && p.catch) { p.catch(function () {}); } }

    document.getElementById('fvPlay').addEventListener('click', function () {
        if (v.paused) { userPaused = false; play(); } else { userPaused = true; v.pause(); }
    });
    document.getElementById('fvSound').addEventListener('click', function () {
        v.muted = !v.muted;
        if (!v.muted && v.paused) { userPaused = false; play(); }
        sync();
    });
    v.addEventListener('play', sync);
    v.addEventListener('pause', sync);

    if ('IntersectionObserver' in window) {
        new IntersectionObserver(function (entries) {
            entries.forEach(function (e) {
                if (e.isIntersecting && !userPaused) { play(); }
                else if (!e.isIntersecting && !v.paused) { v.pause(); }
            });
        }, { threshold: 0.35 }).observe(frame);
    } else if (!reduce) {
        play();
    }
    sync();
})();
</script>
</section>

{{-- ============================================================
     4. Our Services — Class and Infrastructure
     ============================================================ --}}
@php($servicesSection = $pageSections?->get('services'))
@if($services->count())
<section class="bs-section bg-background" id="services">
<div class="bs-container">
<header class="mx-auto mb-10 md:mb-14 max-w-2xl text-center reveal">
<span class="kicker">{{ $servicesSection?->eyebrow ?: 'Our Services' }}</span>
<h2 class="h-serif mt-4">{{ $servicesSection?->heading ?: 'Grow With Orhues' }}</h2>
@if($servicesSection?->subheading)
<p class="sub mx-auto mt-5">{{ $servicesSection->subheading }}</p>
@endif
</header>

<div class="grid grid-cols-1 gap-4 md:gap-6 md:grid-cols-2 {{ $services->count() === 1 ? 'max-w-2xl mx-auto' : '' }}">
@foreach($services as $service)
@include('partials.service-card', ['service' => $service, 'class' => 'stagger-'.min($loop->iteration, 4)])
@endforeach
</div>

<div class="mt-10 md:mt-12 text-center reveal">
<a href="{{ route('services') }}" class="cta cta-ghost">{{ $servicesSection?->cta_label ?: 'View All Services' }}</a>
</div>
</div>
</section>
@endif

{{-- ============================================================
     5. Technology — three highlights, then a link to the full page
     ============================================================ --}}
@php($technologySection = $pageSections?->get('technology'))
@if($technology->count())
<section class="bs-section bs-band bg-white" id="technology">
<div class="bs-container">
<header class="mx-auto mb-10 md:mb-14 max-w-2xl text-center reveal">
<span class="kicker">{{ $technologySection?->eyebrow ?: 'Technology' }}</span>
<h2 class="h-serif mt-4">{{ $technologySection?->heading ?: 'The Science Behind Every Strand' }}</h2>
@if($technologySection?->subheading)
<p class="sub mx-auto mt-5">{{ $technologySection->subheading }}</p>
@endif
</header>

<div class="grid grid-cols-1 gap-4 md:gap-5 md:grid-cols-2 lg:grid-cols-3 reveal-stagger">
@foreach($technology as $card)
@include('partials.icon-card', ['card' => $card, 'class' => $loop->last && $loop->count === 3 ? 'md:col-span-2 lg:col-span-1' : ''])
@endforeach
</div>

<div class="mt-10 md:mt-12 text-center reveal">
<a href="{{ route('technology') }}" class="cta">{{ $technologySection?->cta_label ?: 'View All' }}</a>
</div>
</div>
</section>
@endif

{{-- ============================================================
     6. Voices — testimonials
     ============================================================ --}}
@php($testimonialsSection = $pageSections?->get('testimonials'))
@if($testimonials->count())
<section class="bs-section bs-band bg-surface-container-low" id="testimonials">
<div class="bs-container">
<header class="mx-auto mb-10 md:mb-14 max-w-2xl text-center reveal">
<span class="kicker">{{ $testimonialsSection?->eyebrow ?: 'WHAT PEOPLE SAY' }}</span>
<h2 class="h-serif mt-4">{{ $testimonialsSection?->heading ?: 'Client Testimonials' }}</h2>
@if($testimonialsSection?->subheading)
<p class="sub mx-auto mt-5">{{ $testimonialsSection->subheading }}</p>
@endif
</header>

@if($testimonials->count() > 3)
{{-- More than three: a scroll-snap slider (1 / 2 / 3 per view). --}}
<div data-slider class="reveal">
<div data-slider-track class="scroll-row flex snap-x snap-mandatory scroll-px-5 md:scroll-px-0 gap-4 md:gap-5 -mx-5 px-5 md:mx-0 md:px-0" tabindex="0" aria-label="Testimonials" role="region">
@foreach($testimonials as $testimonial)
<div class="snap-start shrink-0 w-[86%] sm:w-[calc((100%-1.25rem)/2)] lg:w-[calc((100%-2.5rem)/3)]">
@include('partials.testimonial-card', ['testimonial' => $testimonial])
</div>
@endforeach
</div>
<div class="mt-8 flex items-center justify-center gap-4">
<button type="button" data-slider-prev class="flex h-11 w-11 items-center justify-center rounded-[999px] border border-primary/30 text-primary transition-colors hover:bg-primary hover:text-white disabled:pointer-events-none disabled:opacity-35" aria-label="Previous testimonials"><span class="material-symbols-outlined" aria-hidden="true">{{ icon('chevron_left') }}</span></button>
<div data-slider-dots class="flex items-center gap-2"></div>
<button type="button" data-slider-next class="flex h-11 w-11 items-center justify-center rounded-[999px] border border-primary/30 text-primary transition-colors hover:bg-primary hover:text-white disabled:pointer-events-none disabled:opacity-35" aria-label="Next testimonials"><span class="material-symbols-outlined" aria-hidden="true">{{ icon('chevron_right') }}</span></button>
</div>
</div>
@else
<div class="grid gap-4 md:gap-5 md:grid-cols-2 lg:grid-cols-3">
@foreach($testimonials as $testimonial)
@include('partials.testimonial-card', ['testimonial' => $testimonial, 'class' => 'reveal stagger-'.min($loop->iteration, 4).($loop->last && $loop->count % 2 === 1 ? ' md:col-span-2 lg:col-span-1' : '')])
@endforeach
</div>
@endif
</div>
</section>
@endif

{{-- ============================================================
     7. Stories from the Fields — latest journal posts
     ============================================================ --}}
@php($journalSection = $pageSections?->get('journal'))
@if($journalPosts->count())
<section class="bs-section bs-band bg-cream-warm" id="blog">
<div class="bs-container">
<header class="mx-auto mb-10 md:mb-14 max-w-2xl text-center reveal">
<span class="kicker">{{ $journalSection?->eyebrow ?: 'Blog' }}</span>
<h2 class="h-serif mt-4">{{ $journalSection?->heading ?: 'Saffron Journal' }}</h2>
@if($journalSection?->subheading)
<p class="sub mx-auto mt-5">{{ $journalSection->subheading }}</p>
@endif
</header>

<div class="grid gap-x-6 gap-y-10 md:grid-cols-2 lg:grid-cols-3">
@foreach($journalPosts as $post)
<a href="{{ route('blog.show', $post) }}" class="group block reveal stagger-{{ min($loop->iteration, 4) }} @if($loop->last && $loop->count === 3) md:col-span-2 lg:col-span-1 @endif">
<div class="bs-tile aspect-[4/3] @if($loop->last && $loop->count === 3) md:aspect-[16/7] lg:aspect-[4/3] @endif">
<img loading="lazy" decoding="async" alt="{{ $post->title }}" src="{{ $post->cover_image_url ?: $fallbackImage }}"/>
</div>
<div class="mt-5">
@if($post->category)
<span class="bs-label text-primary">{{ $post->category->name }}</span>
@endif
<h3 class="mt-1.5 font-serif text-[1.45rem] leading-snug text-on-surface transition-colors group-hover:text-primary">{{ $post->title }}</h3>
@if($post->excerpt)
<p class="mt-2 leading-relaxed text-on-surface-variant line-clamp-3">{{ $post->excerpt }}</p>
@endif
<span class="mt-3 inline-flex items-center gap-1.5 text-sm font-semibold text-primary">
Read Article
<span class="material-symbols-outlined text-[18px] transition-transform duration-300 group-hover:translate-x-1" aria-hidden="true">{{ icon('arrow_forward') }}</span>
</span>
</div>
</a>
@endforeach
</div>

<div class="mt-12 text-center reveal">
<a href="{{ route('blog') }}" class="cta cta-ghost">Read the Blog</a>
</div>
</div>
</section>
@endif

{{-- ============================================================
     8. A Glimpse Into Our World — gallery mosaic
     ============================================================ --}}
@php($gallerySection = $pageSections?->get('gallery'))
@if($homeGallery->count())
@php($galleryCount = $homeGallery->count())
<section class="bs-section bg-background" id="gallery">
<div class="bs-container">
<header class="mx-auto mb-10 md:mb-14 max-w-2xl text-center reveal">
<div class="max-w-2xl">
<span class="kicker">{{ $gallerySection?->eyebrow ?: 'Gallery' }}</span>
<h2 class="h-serif mt-4">{{ $gallerySection?->heading ?: 'A Glimpse Into Our World' }}</h2>
@if($gallerySection?->subheading)
<p class="sub mx-auto mt-5">{{ $gallerySection->subheading }}</p>
@endif
</div>
</header>

<div class="grid grid-cols-2 gap-3 md:gap-5 auto-rows-[150px] sm:auto-rows-[210px] {{ $galleryCount >= 5 ? 'lg:grid-cols-4 lg:auto-rows-[250px]' : 'lg:grid-cols-3 lg:auto-rows-[260px]' }}">
@foreach($homeGallery as $item)
@php($span = $loop->first && $galleryCount > 2 ? 'col-span-2 row-span-2' : ($loop->last && $galleryCount % 2 === 0 && $galleryCount < 5 ? 'col-span-2 lg:col-span-1' : ''))
<figure class="group bs-tile h-full {{ $span }} reveal stagger-{{ min($loop->iteration, 4) }}">
<img loading="lazy" decoding="async" alt="{{ $item->alt_text ?: $item->title }}" src="{{ $item->image_url }}"/>
@if($item->title || $item->caption)
<figcaption class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/70 to-transparent p-4 md:p-5 text-white opacity-100 lg:opacity-0 lg:translate-y-2 transition duration-500 group-hover:opacity-100 group-hover:translate-y-0">
@if($item->title)
<span class="block font-serif text-base md:text-lg leading-tight">{{ $item->title }}</span>
@endif
@if($item->caption && $loop->first)
<span class="mt-1 hidden sm:block text-xs text-white/80">{{ $item->caption }}</span>
@endif
</figcaption>
@endif
</figure>
@endforeach
</div>

<div class="mt-10 md:mt-12 text-center reveal">
<a href="{{ route('gallery') }}" class="cta cta-ghost">Explore Our Gallery</a>
</div>
</div>
</section>
@endif

{{-- ============================================================
     9. Good to know — FAQ
     ============================================================ --}}
@php($faqSection = $pageSections?->get('faq'))
@if($faqs->count())
<section class="bs-section bs-band bg-white" id="faq">
<div class="bs-container">
<header class="mx-auto mb-8 md:mb-12 max-w-2xl text-center reveal">
<span class="kicker">{{ $faqSection?->eyebrow ?: 'Good to know' }}</span>
<h2 class="h-serif mt-4">{{ $faqSection?->heading ?: 'Questions, answered.' }}</h2>
@if($faqSection?->subheading)
<p class="sub mx-auto mt-5">{{ $faqSection->subheading }}</p>
@endif
</header>

<div class="mx-auto max-w-[820px] border-t bs-hairline reveal">
@foreach($faqs as $faq)
<details class="faq-item border-b bs-hairline" name="home-faq" @if($loop->first) open @endif>
<summary class="flex items-center justify-between gap-5 py-5 md:py-6 px-1">
<span class="faq-q font-serif font-medium text-[1.08rem] md:text-[1.2rem] leading-snug text-on-surface transition-colors">{{ $faq->question }}</span>
<span class="faq-icon flex h-8 w-8 shrink-0 items-center justify-center rounded-[999px] bg-primary/[0.08] text-primary" aria-hidden="true">
<span class="material-symbols-outlined text-[20px]">{{ icon('add') }}</span>
</span>
</summary>
<div class="px-1 pb-6 pr-12 leading-relaxed text-on-surface-variant">{!! nl2br(e($faq->answer)) !!}</div>
</details>
@endforeach
</div>
</div>
</section>
@endif

@endsection
