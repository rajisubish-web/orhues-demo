@extends('layouts.app')

@section('title', $product->name)
@section('meta_description', $product->short_description ?: \Illuminate\Support\Str::limit((string) $product->description, 155))

@section('content')
@php
    $rating     = (float) ($product->rating ?: 0);
    $fullStars  = (int) floor($rating);
    $hasHalf    = ($rating - $fullStars) >= 0.5;
    $emptyStars = 5 - $fullStars - ($hasHalf ? 1 : 0);
    $inStock    = $product->stock === null || $product->stock > 0;
    $maxQty     = $product->stock !== null ? max(1, (int) $product->stock) : 99;
    $price      = number_format((float) $product->price, 2, '.', '');
    $galleryUrls = $product->gallery_urls ?: [asset('assets/images/kerala-indoor-saffron.webp')];
    $howToUse    = $product->how_to_use_steps;

    // This template's own wording, edited from the "Product page" band on the
    // Shop screen. Every heading below falls back to what it has always said.
    $quality = $productSections?->get('quality');
    $about   = $productSections?->get('about');
    $howTo   = $productSections?->get('how_to_use');
    $related = $productSections?->get('related');

    $trustFallback = collect([
        (object) ['icon' => 'verified',        'title' => '100% Pure'],
        (object) ['icon' => 'science',         'title' => 'Quality Tested'],
        (object) ['icon' => 'lock',            'title' => 'Secure Checkout'],
        (object) ['icon' => 'local_shipping',  'title' => 'Fast Delivery'],
        (object) ['icon' => 'redeem',          'title' => 'Premium Packaging'],
    ]);
    $trustItems = $trustBadges->count() ? $trustBadges : $trustFallback;

    // Same lookup as components/whatsapp-float, with the order pre-typed.
    $whatsapp = $socialLinks->first(fn ($link) => strtolower((string) ($link->icon ?: $link->platform)) === 'whatsapp');
    $whatsappUrl = null;
    if ($whatsapp?->url) {
        $message = 'Hi, I would like to order '.$product->name.($product->weight ? ' ('.$product->weight.')' : '').'.';
        $whatsappUrl = $whatsapp->url.(str_contains($whatsapp->url, '?') ? '&' : '?').'text='.rawurlencode($message);
    }

    $paragraphs = collect(preg_split('/\R\s*\R/', trim((string) $product->description)))
        ->map(fn ($p) => trim($p))
        ->filter();
@endphp

<main class="pt-[80px] lg:pt-[96px]">

<section class="bs-container pt-6 md:pt-10">
{{-- Breadcrumb --}}
<div class="flex items-center justify-between gap-4">
<nav aria-label="Breadcrumb" class="min-w-0">
<ol class="flex min-w-0 items-center gap-2 bs-label text-on-surface-variant">
<li class="shrink-0"><a href="{{ route('home') }}" class="transition-colors hover:text-primary">Home</a></li>
<li class="shrink-0" aria-hidden="true"><span class="material-symbols-outlined text-[16px] align-middle text-primary/60">{{ icon('chevron_right') }}</span></li>
<li class="shrink-0"><a href="{{ route('shop') }}" class="transition-colors hover:text-primary">Shop</a></li>
<li class="shrink-0" aria-hidden="true"><span class="material-symbols-outlined text-[16px] align-middle text-primary/60">{{ icon('chevron_right') }}</span></li>
<li class="truncate text-primary" aria-current="page">{{ $product->name }}</li>
</ol>
</nav>
</div>

<div class="mt-6 md:mt-10 grid grid-cols-1 items-start gap-10 lg:grid-cols-12 lg:gap-14">
{{-- Gallery: main photo with hover magnify, thumbnails underneath --}}
<div class="mx-auto w-full max-w-[520px] lg:col-span-5 lg:max-w-none lg:sticky lg:top-[120px] reveal">
<div class="bs-tile aspect-square cursor-zoom-in" data-zoom role="button" tabindex="0" aria-label="View larger image">
<img loading="eager" fetchpriority="high" decoding="async" alt="{{ $product->name }}" src="{{ $galleryUrls[0] }}" data-zoom-img/>
@if($product->tags)
<div class="absolute left-4 top-4 flex flex-wrap gap-1.5">
@if($product->is_best_seller)
<span class="rounded-[999px] bg-white/90 px-3 py-1 bs-label !text-[0.62rem] text-primary">{{ setting('shop.badge_best_seller') ?: 'Best Seller' }}</span>
@endif
@if($product->is_latest)
<span class="rounded-[999px] bg-primary px-3 py-1 bs-label !text-[0.62rem] text-white">{{ setting('shop.badge_latest') ?: 'Latest' }}</span>
@endif
</div>
@endif
<span class="pointer-events-none absolute bottom-4 right-4 hidden items-center gap-1 rounded-[999px] bg-white/90 px-3 py-1.5 text-[0.7rem] font-semibold text-on-surface-variant transition-opacity [@media(hover:hover)]:inline-flex" aria-hidden="true" data-zoom-hint>
<span class="material-symbols-outlined text-[16px]">{{ icon('zoom_in') }}</span> Hover to zoom
</span>
</div>

@if(count($galleryUrls) > 1)
<div class="mt-3 grid grid-cols-3 gap-3" role="group" aria-label="Product photos">
@foreach($galleryUrls as $url)
<button type="button" class="bs-tile aspect-square outline-offset-2 transition-opacity hover:opacity-100 {{ $loop->first ? 'outline outline-2 outline-primary' : 'opacity-70' }}"
        data-thumb="{{ $url }}" aria-label="Show photo {{ $loop->iteration }} of {{ $loop->count }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">
<img loading="lazy" decoding="async" alt="" src="{{ $url }}"/>
</button>
@endforeach
</div>
@endif
</div>

{{-- Details --}}
<div class="lg:col-span-7 reveal stagger-1">
@if($product->category)
<span class="kicker">{{ $product->category->name }}</span>
@endif
<h1 class="h-serif mt-3">{{ $product->name }}</h1>

@if($rating > 0)
<div class="mt-4 flex items-center gap-0.5 text-primary-container" aria-label="Rated {{ $rating }} out of 5">
@for($i = 0; $i < $fullStars; $i++)
<span class="material-symbols-outlined text-[20px]" data-weight="fill" aria-hidden="true">{{ icon('star') }}</span>
@endfor
@if($hasHalf)
<span class="material-symbols-outlined text-[20px]" data-weight="fill" aria-hidden="true">{{ icon('star_half') }}</span>
@endif
@for($i = 0; $i < $emptyStars; $i++)
<span class="material-symbols-outlined text-[20px] text-outline-variant" aria-hidden="true">{{ icon('star') }}</span>
@endfor
<span class="ml-2 text-sm text-on-surface-variant">{{ number_format($rating, 1) }} · {{ (int) $product->review_count }} {{ \Illuminate\Support\Str::plural('review', (int) $product->review_count) }}</span>
</div>
@endif

<div class="mt-6 flex flex-wrap items-baseline gap-x-4 gap-y-1">
<span class="font-serif text-[2.25rem] leading-none text-primary">{{ $product->formatted_price }}</span>
@if($product->weight)
<span class="bs-label text-on-surface-variant">Net weight · {{ $product->weight }}</span>
@endif
</div>

@if($product->short_description)
<p class="sub mt-6">{{ $product->short_description }}</p>
@endif

<p class="mt-6 flex items-center gap-2 text-sm font-semibold {{ $inStock ? 'text-tertiary' : 'text-error' }}">
<span class="h-2 w-2 rounded-[999px] {{ $inStock ? 'bg-tertiary' : 'bg-error' }}" aria-hidden="true"></span>
{{ $inStock ? 'In stock, ready to ship' : 'Sold out' }}
</p>

<div class="mt-8 border-t bs-hairline pt-8">
<div class="flex flex-wrap items-stretch gap-3">
<div class="inline-flex h-[52px] shrink-0 items-center rounded-[999px] border border-outline-variant/70">
<button type="button" class="flex h-full w-12 items-center justify-center text-on-surface-variant transition-colors hover:text-primary disabled:opacity-40" data-qty-step="-1" aria-label="Decrease quantity" @disabled(! $inStock)>
<span class="material-symbols-outlined text-[18px]" aria-hidden="true">{{ icon('remove') }}</span>
</button>
<label for="productQty" class="sr-only">Quantity</label>
<input id="productQty" type="number" inputmode="numeric" min="1" max="{{ $maxQty }}" value="1"
       class="h-full w-12 border-0 bg-transparent p-0 text-center font-semibold text-on-surface focus:ring-0 [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none" @disabled(! $inStock)/>
<button type="button" class="flex h-full w-12 items-center justify-center text-on-surface-variant transition-colors hover:text-primary disabled:opacity-40" data-qty-step="1" aria-label="Increase quantity" @disabled(! $inStock)>
<span class="material-symbols-outlined text-[18px]" aria-hidden="true">{{ icon('add') }}</span>
</button>
</div>
<button type="button" class="cta min-w-[10rem] flex-1 whitespace-nowrap" data-add-to-cart data-name="{{ $product->name }}" data-price="{{ $price }}" data-qty-input="#productQty" @disabled(! $inStock)>
<span class="material-symbols-outlined text-[18px]" aria-hidden="true">{{ icon('shopping_bag') }}</span>
{{ setting('shop.add_to_cart_label') ?: 'Add to Cart' }}
</button>
<button type="button" class="cta cta-ghost min-w-[10rem] flex-1 whitespace-nowrap" disabled title="Online payment is coming soon">
Buy Now
</button>
</div>
</div>

{{-- Assured quality --}}
<div class="bs-card mt-8 p-6 md:p-7">
<h2 class="bs-label text-primary">{{ $quality?->heading ?: 'Assured quality' }}</h2>
<ul class="mt-5 grid grid-cols-1 gap-4 min-[420px]:grid-cols-2">
@foreach($trustItems as $badge)
<li class="flex items-center gap-3">
<span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-[999px] bg-primary/[0.08] text-primary">
<span class="material-symbols-outlined text-[20px]" data-weight="fill" aria-hidden="true">{{ $badge->icon ?: 'verified' }}</span>
</span>
<span class="text-[0.95rem] font-medium text-on-surface">{{ $badge->title }}</span>
</li>
@endforeach
</ul>
</div>

{{-- Enquire + share --}}
<div class="mt-4 grid {{ $whatsappUrl ? 'grid-cols-2' : 'grid-cols-1' }} gap-2.5">
@if($whatsappUrl)
<a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" class="flex h-11 min-w-0 items-center justify-center gap-2 rounded-[999px] border border-outline-variant/70 px-3 text-[0.8rem] font-semibold text-on-surface transition-colors hover:border-primary hover:text-primary">
{!! social_svg('whatsapp', 'w-[18px] h-[18px] shrink-0') !!}
{{-- Two labels, like the Training page's Modules button: the short one keeps
     the button readable beside Share on a narrow screen. --}}
<span class="truncate"><span class="sm:hidden">{{ setting('shop.whatsapp_label_short') ?: 'WhatsApp' }}</span><span class="hidden sm:inline">{{ setting('shop.whatsapp_label') ?: 'Enquire on WhatsApp' }}</span></span>
</a>
@endif
<button type="button" data-share data-share-title="{{ $product->name }}" data-share-url="{{ route('shop.show', $product) }}" data-share-note="Link copied" class="flex h-11 min-w-0 items-center justify-center gap-2 rounded-[999px] border border-outline-variant/70 px-3 text-[0.8rem] font-semibold text-on-surface transition-colors hover:border-primary hover:text-primary" aria-label="Share this product">
<span class="material-symbols-outlined text-[18px]" aria-hidden="true">{{ icon('share') }}</span>
<span>{{ setting('shop.share_label') ?: 'Share' }}</span>
</button>
</div>
</div>
</div>
</section>

@if($paragraphs->isNotEmpty())
<section class="bs-container mt-16 md:mt-24">
<div class="grid grid-cols-1 gap-6 border-t bs-hairline pt-12 md:pt-16 lg:grid-cols-12 lg:gap-16">
<div class="lg:col-span-4 reveal">
<span class="kicker">{{ $about?->eyebrow ?: 'The details' }}</span>
<h2 class="h-serif mt-3 !text-[clamp(1.75rem,3vw,2.5rem)]">{{ $about?->heading ?: 'About this product' }}</h2>
</div>
<div class="space-y-5 text-[1.0625rem] leading-relaxed text-on-surface-variant lg:col-span-8 reveal stagger-1">
@foreach($paragraphs as $paragraph)
<p>{!! nl2br(e($paragraph)) !!}</p>
@endforeach
</div>
</div>
</section>
@endif

@if($howToUse)
<section class="bs-container mt-16 md:mt-24" id="how-to-use">
<div class="grid grid-cols-1 gap-8 border-t bs-hairline pt-12 md:pt-16 lg:grid-cols-12 lg:gap-16">
<div class="lg:col-span-4 reveal">
<span class="kicker">{{ $howTo?->eyebrow ?: 'Step by step' }}</span>
<h2 class="h-serif mt-3 !text-[clamp(1.75rem,3vw,2.5rem)]">{{ $howTo?->heading ?: 'How to use' }}</h2>
</div>
<ol class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:col-span-8">
@foreach($howToUse as $step)
<li class="bs-card flex gap-4 p-5 md:p-6 reveal stagger-{{ min($loop->iteration, 4) }}">
<span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-[999px] bg-primary font-serif text-[1.05rem] text-white" aria-hidden="true">{{ $loop->iteration }}</span>
<p class="pt-1 leading-relaxed text-on-surface-variant">{{ $step }}</p>
</li>
@endforeach
</ol>
</div>
</section>
@endif

@if($relatedProducts->isNotEmpty())
<section class="bs-container mt-16 md:mt-24 pb-20 md:pb-28">
<div class="border-t bs-hairline pt-12 md:pt-16">
<header class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between reveal">
<div>
<span class="kicker">{{ $related?->eyebrow ?: 'Keep exploring' }}</span>
<h2 class="h-serif mt-3 !text-[clamp(1.75rem,3vw,2.5rem)]">{{ $related?->heading ?: 'You may also like' }}</h2>
</div>
<a href="{{ route('shop') }}" class="cta cta-ghost cta-sm self-start sm:self-auto">{{ $related?->cta_label ?: 'View all products' }}</a>
</header>
<div class="mt-8 md:mt-10 grid grid-cols-1 gap-x-6 gap-y-12 sm:grid-cols-2 lg:grid-cols-3">
@foreach($relatedProducts as $related)
@include('partials.product-card', ['product' => $related, 'stagger' => min($loop->iteration, 4)])
@endforeach
</div>
</div>
</section>
@else
<div class="pb-20 md:pb-28"></div>
@endif

</main>

{{-- Full-screen photo viewer (touch screens, keyboard, or a click on the photo) --}}
<div class="fixed inset-0 z-[80] hidden items-center justify-center bg-black/90 p-4 md:p-10" id="photoViewer" role="dialog" aria-modal="true" aria-label="{{ $product->name }} photo">
<button type="button" class="absolute right-4 top-4 flex h-11 w-11 items-center justify-center rounded-[999px] bg-white/10 text-white transition-colors hover:bg-white/20" data-viewer-close aria-label="Close">
<span class="material-symbols-outlined" aria-hidden="true">{{ icon('close') }}</span>
</button>
@if(count($galleryUrls) > 1)
<button type="button" class="absolute left-3 top-1/2 flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-[999px] bg-white/10 text-white transition-colors hover:bg-white/20" data-viewer-step="-1" aria-label="Previous photo">
<span class="material-symbols-outlined" aria-hidden="true">{{ icon('chevron_left') }}</span>
</button>
<button type="button" class="absolute right-3 top-1/2 flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-[999px] bg-white/10 text-white transition-colors hover:bg-white/20" data-viewer-step="1" aria-label="Next photo">
<span class="material-symbols-outlined" aria-hidden="true">{{ icon('chevron_right') }}</span>
</button>
@endif
<img class="max-h-full max-w-full rounded-[16px] object-contain" alt="{{ $product->name }}" src="{{ $galleryUrls[0] }}" id="photoViewerImg"/>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // --- Quantity stepper ---
    var input = document.getElementById('productQty');
    if (input) {
        var min = parseInt(input.min, 10) || 1;
        var max = parseInt(input.max, 10) || 99;
        var clamp = function (value) {
            value = parseInt(value, 10);
            if (isNaN(value)) value = min;
            return Math.min(max, Math.max(min, value));
        };
        document.querySelectorAll('[data-qty-step]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                input.value = clamp(parseInt(input.value, 10) + parseInt(btn.dataset.qtyStep, 10));
            });
        });
        input.addEventListener('change', function () { input.value = clamp(input.value); });
    }

    // --- Gallery ---
    var stage  = document.querySelector('[data-zoom]');
    var img    = document.querySelector('[data-zoom-img]');
    var hint   = document.querySelector('[data-zoom-hint]');
    var thumbs = Array.prototype.slice.call(document.querySelectorAll('[data-thumb]'));
    var viewer = document.getElementById('photoViewer');
    var viewerImg = document.getElementById('photoViewerImg');
    if (!stage || !img) return;

    var urls = thumbs.length ? thumbs.map(function (t) { return t.dataset.thumb; }) : [img.src];
    var current = 0;

    function show(index) {
        current = (index + urls.length) % urls.length;
        img.src = urls[current];
        viewerImg.src = urls[current];
        thumbs.forEach(function (t, i) {
            var on = i === current;
            t.setAttribute('aria-pressed', on ? 'true' : 'false');
            t.classList.toggle('outline', on);
            t.classList.toggle('outline-2', on);
            t.classList.toggle('outline-primary', on);
            t.classList.toggle('opacity-70', !on);
        });
    }
    thumbs.forEach(function (t, i) {
        t.addEventListener('click', function () { show(i); });
    });

    // Hover magnify: the photo scales around the pointer (mouse / pen only).
    var ZOOM = 2.2;
    function zoomAt(e) {
        var r = stage.getBoundingClientRect();
        var x = Math.min(100, Math.max(0, (e.clientX - r.left) / r.width * 100));
        var y = Math.min(100, Math.max(0, (e.clientY - r.top) / r.height * 100));
        img.style.transformOrigin = x + '% ' + y + '%';
    }
    stage.addEventListener('pointerenter', function (e) {
        if (e.pointerType === 'touch') return;
        img.style.transition = 'transform .3s ease-out';
        zoomAt(e);
        img.style.transform = 'scale(' + ZOOM + ')';
        if (hint) hint.style.opacity = '0';
    });
    stage.addEventListener('pointermove', function (e) {
        if (e.pointerType !== 'touch') zoomAt(e);
    });
    stage.addEventListener('pointerleave', function () {
        img.style.transform = '';
        if (hint) hint.style.opacity = '';
    });

    // Full-screen viewer: the only zoom on touch screens, and available by click / keyboard too.
    var lastFocus = null;
    function openViewer() {
        lastFocus = document.activeElement;
        viewerImg.src = urls[current];
        viewer.classList.remove('hidden');
        viewer.classList.add('flex');
        document.documentElement.style.overflow = 'hidden';
        viewer.querySelector('[data-viewer-close]').focus();
    }
    function closeViewer() {
        viewer.classList.add('hidden');
        viewer.classList.remove('flex');
        document.documentElement.style.overflow = '';
        if (lastFocus) lastFocus.focus();
    }
    stage.addEventListener('click', openViewer);
    stage.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); openViewer(); }
    });
    viewer.addEventListener('click', function (e) {
        if (e.target === viewer || e.target.closest('[data-viewer-close]')) closeViewer();
        var step = e.target.closest('[data-viewer-step]');
        if (step) show(current + parseInt(step.dataset.viewerStep, 10));
    });
    document.addEventListener('keydown', function (e) {
        if (viewer.classList.contains('hidden')) return;
        if (e.key === 'Escape') closeViewer();
        if (e.key === 'ArrowRight') show(current + 1);
        if (e.key === 'ArrowLeft') show(current - 1);
    });
});
</script>
@endpush
