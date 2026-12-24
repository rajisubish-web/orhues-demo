@extends('layouts.app')

@section('title', 'Shop')

@section('content')
@php
    $heroBgUrl = $hero?->background_image_url
        ?: asset('assets/images/kerala-indoor-saffron.webp');

    $collection = $pageSections?->get('collection');
    $collectionHeading    = $collection?->heading
        ?: 'Premium Saffron Collection';
    $collectionSubheading = $collection?->subheading
        ?: 'Discover our carefully selected saffron products, crafted to deliver exceptional quality, aroma, and purity.';

    $trustFallback = collect([
        (object) ['icon' => 'verified',        'title' => '100% Pure'],
        (object) ['icon' => 'science',         'title' => 'Quality Tested'],
        (object) ['icon' => 'lock',            'title' => 'Secure Checkout'],
        (object) ['icon' => 'local_shipping',  'title' => 'Fast Delivery'],
        (object) ['icon' => 'redeem',          'title' => 'Premium Packaging'],
    ]);
    $trustItems = $trustBadges->count() ? $trustBadges : $trustFallback;

    // Only offer pills for categories that actually have products on show.
    $usedCategories = $products->pluck('category.slug')->filter()->unique();
    $filterCategories = $categories->filter(fn ($c) => $usedCategories->contains($c->slug));
@endphp

<main class="pt-[80px] lg:pt-[96px] pb-20 md:pb-28">

{{-- Hero: one image card with the title centred on it --}}
<x-page-hero :image="$heroBgUrl" :alt="$hero?->background_image_alt ?: 'Kerala indoor saffron cultivation'" :title="$collectionHeading" :subtitle="$collectionSubheading" :crumbs="['Shop' => null]" />

{{-- Trust row --}}
<section class="bs-container mt-10 md:mt-14">
<div class="flex flex-wrap justify-center gap-x-8 gap-y-6 md:gap-x-16 py-8 border-y border-outline-variant/30 reveal">
@foreach($trustItems as $badge)
<div class="flex flex-col items-center gap-2 text-center group">
<span class="material-symbols-outlined text-secondary text-3xl group-hover:scale-110 group-hover:text-primary transition-all duration-300" data-weight="fill">{{ $badge->icon ?: 'verified' }}</span>
<span class="font-label-sm text-label-sm text-on-surface uppercase tracking-widest">{{ $badge->title }}</span>
</div>
@endforeach
</div>
</section>

{{-- Products --}}
<section class="bs-container mt-14 md:mt-20 scroll-mt-28 md:scroll-mt-32" id="shop">
<div id="products" class="scroll-mt-28 md:scroll-mt-32" aria-hidden="true"></div>

<div class="relative z-20 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between reveal">
@if($filterCategories->count() > 1)
<div class="scroll-row -mx-5 px-5 md:-mx-8 md:px-8 lg:mx-0 lg:px-0 min-w-0" role="group" aria-label="Filter by category">
<div class="flex w-max gap-2">
<button type="button" data-filter="" aria-pressed="true" class="shop-pill">{{ setting('shop.filter_all_label') ?: 'All' }}</button>
@foreach($filterCategories as $category)
<button type="button" data-filter="{{ $category->slug }}" aria-pressed="false" class="shop-pill">{{ $category->name }}</button>
@endforeach
</div>
</div>
@else
<p class="bs-label text-on-surface-variant">{{ $products->count() }} {{ \Illuminate\Support\Str::plural('product', $products->count()) }}</p>
@endif

<div class="flex items-center gap-3">
<label for="shopSortSelect-trigger" class="sr-only">Sort products</label>
@include('partials.theme-select', [
    'id' => 'shopSortSelect',
    'class' => 'w-full lg:w-60',
    {{-- The keys are an enum the sort JS depends on, so only the labels are
         editable. See the shop.sort_* settings on the Shop admin screen. --}}
    'options' => [
        'featured' => setting('shop.sort_featured_label') ?: 'Sort: Featured',
        'popularity' => setting('shop.sort_popular_label') ?: 'Sort: Most Popular',
        'price-asc' => setting('shop.sort_price_asc_label') ?: 'Price: Low to High',
        'price-desc' => setting('shop.sort_price_desc_label') ?: 'Price: High to Low',
    ],
])
</div>
</div>

<div class="mt-8 md:mt-10 grid grid-cols-1 gap-x-6 gap-y-12 sm:grid-cols-2 lg:grid-cols-3" id="shopProductGrid">
@foreach($products as $product)
@include('partials.product-card', ['product' => $product, 'stagger' => min($loop->iteration, 4)])
@endforeach
</div>

<p class="{{ $products->count() ? 'hidden' : '' }} py-16 text-center text-on-surface-variant" id="shopEmptyState">
{{ $products->count()
    ? (setting('shop.empty_category_message') ?: 'No products in this category yet.')
    : (setting('shop.empty_message') ?: 'New products are on their way. Please check back soon.') }}
</p>
</section>
{{-- Products without a listed price --}}
<section class="bs-container mt-14 md:mt-20">
<h2 class="h-serif text-center">More from ORHUES</h2>
<div class="mt-8 md:mt-10 grid grid-cols-1 gap-x-6 gap-y-12 sm:grid-cols-2 lg:grid-cols-3">
@foreach(['saffron-soap' => 'ORHUES Saffron Soap', 'baby-oil' => 'ORHUES Saffron Baby Oil', 'saffron-drink' => 'ORHUES Saffron Drink', 'gift-box' => 'ORHUES Saffron Gift Box'] as $file => $name)
<article class="flex flex-col">
<div class="bs-tile aspect-[5/4] lg:aspect-[10/9]">
<img loading="lazy" decoding="async" src="{{ asset('assets/images/orhues/'.$file.'.webp') }}" alt="{{ $name }}">
</div>
<h3 class="mt-4 font-serif text-[1.45rem] leading-snug text-on-surface">{{ $name }}</h3>
<div class="mt-auto pt-4">
<a class="cta cta-sm" target="_blank" rel="noopener" href="https://wa.me/919847763936?text={{ rawurlencode('Hi, I would like to know the price of '.$name) }}">Enquire on WhatsApp</a>
</div>
</article>
@endforeach
</div>
</section>

</main>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var grid  = document.getElementById('shopProductGrid');
    var empty = document.getElementById('shopEmptyState');
    var sort  = document.getElementById('shopSortSelect');
    var pills = Array.prototype.slice.call(document.querySelectorAll('[data-filter]'));
    if (!grid) return;

    var cards = Array.prototype.slice.call(grid.querySelectorAll('[data-product-card]'));
    cards.forEach(function (card, i) { card.dataset.order = i; });

    function filter(slug) {
        var shown = 0;
        cards.forEach(function (card) {
            var match = !slug || card.dataset.category === slug;
            card.classList.toggle('hidden', !match);
            if (match) { card.classList.add('active'); shown++; }
        });
        pills.forEach(function (p) { p.setAttribute('aria-pressed', p.dataset.filter === slug ? 'true' : 'false'); });
        if (cards.length) empty.classList.toggle('hidden', shown !== 0);
    }

    function applySort() {
        var mode = sort.value;
        cards.slice().sort(function (a, b) {
            if (mode === 'price-asc')  return parseFloat(a.dataset.price) - parseFloat(b.dataset.price);
            if (mode === 'price-desc') return parseFloat(b.dataset.price) - parseFloat(a.dataset.price);
            if (mode === 'popularity') return parseInt(b.dataset.popularity, 10) - parseInt(a.dataset.popularity, 10);
            return a.dataset.order - b.dataset.order;
        }).forEach(function (card) { grid.appendChild(card); });
    }

    pills.forEach(function (p) {
        p.addEventListener('click', function () { filter(p.dataset.filter); });
    });
    if (sort) sort.addEventListener('change', applySort);
});
</script>
@endpush
