@extends('layouts.app')

@section('title', 'Benefits')

@section('content')
@php($benefitsCta = $pageSections?->get('cta'))
@php($benefitsSection = $pageSections?->get('benefits'))

<main class="pt-[80px] lg:pt-[96px]">

<x-page-hero
    :image="$hero?->background_image_url ?: asset('assets/images/saffron-threads.webp')"
    :alt="$hero?->background_image_alt ?: 'Pure saffron threads'"
    :title="$hero?->headline ?: 'The Natural Power of Pure Saffron'"
    :subtitle="$hero?->subheadline ?: 'For centuries, saffron has been treasured around the world for its unique properties, rich heritage, and remarkable versatility.'"
    :crumbs="['Benefits' => null]" />

@if($benefits->count())
<section class="bs-section" id="benefits">
<div class="bs-container">
<header class="mx-auto mb-10 md:mb-14 max-w-2xl text-center reveal">
<span class="kicker">{{ $benefitsSection?->eyebrow ?: ($hero?->eyebrow ?: "Nature's Gold") }}</span>
<h2 class="h-serif mt-4">{{ $benefitsSection?->heading ?: 'Why Saffron Matters' }}</h2>
@if($benefitsSection?->subheading)
<p class="sub mx-auto mt-5">{{ $benefitsSection->subheading }}</p>
@endif
</header>
<div class="grid grid-cols-1 gap-4 md:gap-5 sm:grid-cols-2 lg:grid-cols-3 reveal-stagger">
@foreach($benefits as $card)
@php($cardTag = $card->slug ? 'a' : 'div')
<{{ $cardTag }} @if($card->slug) href="{{ route('benefit.show', $card->slug) }}" @endif class="icon-card group bs-card flex h-full flex-col overflow-hidden {{ $loop->last && $loop->count % 2 === 1 ? 'sm:col-span-2 lg:col-span-1' : '' }}">
@if($card->image_src)
<div class="bs-tile !rounded-none aspect-[16/9]">
<img loading="lazy" decoding="async" alt="{{ $card->title }}" src="{{ $card->image_src }}"/>
</div>
@endif
<div class="flex flex-1 flex-col p-6 md:p-7">
<span class="icon-dot flex h-12 w-12 shrink-0 items-center justify-center rounded-[999px] bg-primary/[0.08] text-primary">
<span class="material-symbols-outlined text-[24px]" aria-hidden="true">{{ $card->icon ?: 'spa' }}</span>
</span>
<h3 class="mt-8 font-serif text-[1.45rem] leading-snug text-on-surface transition-colors group-hover:text-primary">{{ $card->title }}</h3>
@if($card->description)
<p class="mt-2.5 flex-1 leading-relaxed text-on-surface-variant">{{ $card->description }}</p>
@endif
@if($card->slug)
<span class="mt-5 inline-flex items-center gap-1.5 text-sm font-semibold text-primary">
Read more
<span class="material-symbols-outlined text-[18px] transition-transform duration-300 group-hover:translate-x-1" aria-hidden="true">{{ icon('arrow_forward') }}</span>
</span>
@endif
</div>
</{{ $cardTag }}>
@endforeach
</div>
</div>
</section>
@endif

<section class="bs-section bs-band bg-cream-warm" id="get-started">
<div class="bs-container">
<div class="mx-auto max-w-2xl text-center reveal">
<h2 class="h-serif">{{ $benefitsCta?->heading ?: 'Ready to Experience Premium Saffron?' }}</h2>
@if($benefitsCta?->subheading)
<p class="sub mx-auto mt-5">{{ $benefitsCta->subheading }}</p>
@endif
<div class="mt-9 flex flex-col sm:flex-row items-center justify-center gap-3 sm:gap-4">
<a class="cta w-full sm:w-auto" href="{{ $benefitsCta?->cta_url ?: route('shop') }}">{{ $benefitsCta?->cta_label ?: 'Shop Now' }}</a>
<a class="cta cta-ghost w-full sm:w-auto" href="{{ route('heritage') }}">{{ $benefitsCta?->body2 ?: 'Learn More' }}</a>
</div>
</div>
</div>
</section>

</main>
@endsection
