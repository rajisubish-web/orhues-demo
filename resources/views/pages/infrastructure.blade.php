@extends('layouts.app')

@section('title', $hero?->headline ?: 'Infrastructure')
@section('meta_description', $hero?->subheadline ?: 'Climate-controlled indoor saffron grow rooms designed, built and commissioned by Orhues.')

@section('content')
@php
    $intro = $pageSections?->get('intro');
    $featuresSection = $pageSections?->get('features');
    $processSection = $pageSections?->get('process');
    $introParagraphs = collect(preg_split('/\R\s*\R/', trim((string) $intro?->body)))->filter();
@endphp

<main class="pt-[80px] lg:pt-[96px]">

<x-page-hero
    :image="$hero?->background_image_url ?: asset('assets/images/cultivation-process.webp')"
    :alt="$hero?->background_image_alt ?: 'Indoor saffron cultivation racks'"
    :title="$hero?->headline ?: 'Infrastructure'"
    :subtitle="$hero?->subheadline"
    :crumbs="['Our Services' => route('services'), 'Infrastructure' => null]" />

{{-- Intro: image beside the copy --}}
<section class="bs-section" id="overview">
<div class="bs-container grid items-center gap-10 lg:grid-cols-2 lg:gap-16">
<div class="bs-tile aspect-[4/3] md:aspect-[16/10] lg:aspect-[5/4] reveal-zoom">
<img loading="lazy" decoding="async" alt="{{ $intro?->heading ?: 'Saffron grow room' }}" src="{{ $intro?->image_url ?: asset('assets/images/growing-chamber.webp') }}"/>
</div>
<div class="reveal-right">
<span class="kicker">{{ $intro?->eyebrow ?: 'Grow-Room Set-Up' }}</span>
<h2 class="h-serif mt-4">{{ $intro?->heading ?: 'A Kashmir Climate, Built Indoors' }}</h2>
@if($intro?->subheading)
<p class="sub mt-5">{{ $intro->subheading }}</p>
@endif
@foreach($introParagraphs as $paragraph)
<p class="mt-4 leading-relaxed text-on-surface-variant">{{ $paragraph }}</p>
@endforeach
<div class="mt-8 flex flex-col sm:flex-row gap-3">
<a href="{{ $intro?->cta_url ?: '#get-started' }}" class="cta w-full sm:w-auto">{{ $intro?->cta_label ?: 'Plan Your Grow Room' }}</a>
{{-- The second button always points at Training; only its label is editable,
     via the band's "Second button text" field. --}}
<a href="{{ route('training') }}" class="cta cta-ghost w-full sm:w-auto">{{ $intro?->body2 ?: 'Learn in Our Training' }}</a>
</div>
</div>
</div>
</section>

{{-- What we build --}}
@if($features->count())
<section class="bs-section bs-band bg-white" id="what-we-build">
<div class="bs-container">
<header class="mx-auto mb-10 md:mb-14 max-w-2xl text-center reveal">
<span class="kicker">{{ $featuresSection?->eyebrow ?: 'What We Build' }}</span>
<h2 class="h-serif mt-4">{{ $featuresSection?->heading ?: 'Everything Your Grow Room Needs' }}</h2>
@if($featuresSection?->subheading)
<p class="sub mx-auto mt-5">{{ $featuresSection->subheading }}</p>
@endif
</header>
<div class="grid grid-cols-1 gap-4 md:gap-5 sm:grid-cols-2 lg:grid-cols-3 reveal-stagger">
@foreach($features as $card)
@include('partials.icon-card', ['card' => $card])
@endforeach
</div>
</div>
</section>
@endif

{{-- How it works --}}
@if($steps->count())
<section class="bs-section" id="process">
<div class="bs-container">
<header class="mx-auto mb-10 md:mb-14 max-w-2xl text-center reveal">
<span class="kicker">{{ $processSection?->eyebrow ?: 'How It Works' }}</span>
<h2 class="h-serif mt-4">{{ $processSection?->heading ?: 'From First Call to First Harvest' }}</h2>
@if($processSection?->subheading)
<p class="sub mx-auto mt-5">{{ $processSection->subheading }}</p>
@endif
</header>
<ol class="grid grid-cols-1 gap-4 md:gap-5 sm:grid-cols-2 lg:grid-cols-4 reveal-stagger">
@foreach($steps as $step)
<li class="bs-card relative flex h-full flex-col p-6 md:p-7">
<div class="flex items-center justify-between">
<span class="flex h-12 w-12 items-center justify-center rounded-[999px] bg-primary/[0.08] text-primary">
<span class="material-symbols-outlined text-[24px]" aria-hidden="true">{{ $step->icon ?: 'check' }}</span>
</span>
<span class="font-serif italic text-[2.4rem] leading-none text-primary/25" aria-hidden="true">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
</div>
<h3 class="mt-8 font-serif text-[1.35rem] leading-snug text-on-surface"><span class="sr-only">Step {{ $loop->iteration }}: </span>{{ $step->title }}</h3>
@if($step->description)
<p class="mt-2 leading-relaxed text-on-surface-variant">{{ $step->description }}</p>
@endif
</li>
@endforeach
</ol>
</div>
</section>
@endif

@include('partials.cta-band', ['section' => $pageSections?->get('cta'), 'heading' => 'Ready to Build?', 'ctaLabel' => 'Request a Quote'])

</main>
@endsection
