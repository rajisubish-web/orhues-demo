@extends('layouts.app')

@section('title', $hero?->headline ?: 'Our Services')
@section('meta_description', $hero?->subheadline ?: 'Saffron cultivation classes and indoor grow-room infrastructure from Orhues, Kerala.')

@section('content')
@php
    $offerings = $pageSections?->get('offerings');
    $why = $pageSections?->get('why');
@endphp

<main class="pt-[80px] lg:pt-[96px]">

<x-page-hero
    :image="$hero?->background_image_url ?: asset('assets/images/growing-chamber.webp')"
    :alt="$hero?->background_image_alt ?: 'Saffron growing chamber'"
    :title="$hero?->headline ?: 'Our Services'"
    :subtitle="$hero?->subheadline ?: 'Training and grow-room infrastructure to help you cultivate premium saffron indoors.'"
    :crumbs="['Our Services' => null]" />

{{-- The two services --}}
<section class="bs-section" id="services">
<div class="bs-container">
<header class="mx-auto mb-10 md:mb-14 max-w-2xl text-center reveal">
<span class="kicker">{{ $offerings?->eyebrow ?: 'What We Offer' }}</span>
<h2 class="h-serif mt-4">{{ $offerings?->heading ?: 'Two Ways to Grow With Us' }}</h2>
@if($offerings?->subheading)
<p class="sub mx-auto mt-5">{{ $offerings->subheading }}</p>
@endif
</header>

@if($services->count())
<div class="grid grid-cols-1 gap-4 md:gap-6 md:grid-cols-2 {{ $services->count() === 1 ? 'max-w-2xl mx-auto' : '' }}">
@foreach($services as $service)
@include('partials.service-card', ['service' => $service, 'tall' => true, 'class' => 'stagger-'.min($loop->iteration, 4)])
@endforeach
</div>
@else
<p class="text-center text-on-surface-variant">{{ setting('services.empty_message') ?: 'Our services will be listed here shortly.' }}</p>
@endif
</div>
</section>

{{-- Why us, backed by the technology we install --}}
@if($technology->count())
<section class="bs-section bs-band bg-white" id="why-orhues">
<div class="bs-container">
<div class="grid gap-10 lg:grid-cols-[0.9fr_1.6fr] lg:gap-16 lg:items-center">
<div class="text-center lg:text-left reveal-left">
<span class="kicker">{{ $why?->eyebrow ?: 'Why Orhues' }}</span>
<h2 class="h-serif mt-4">{{ $why?->heading ?: 'Built on Our Own Harvests' }}</h2>
@if($why?->subheading)
<p class="sub mx-auto lg:mx-0 mt-5">{{ $why->subheading }}</p>
@endif
<a href="{{ $why?->cta_url ?: route('technology') }}" class="cta cta-ghost mt-8">{{ $why?->cta_label ?: 'Explore Our Technology' }}</a>
</div>
<div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 reveal-stagger">
@foreach($technology as $card)
@include('partials.icon-card', ['card' => $card, 'class' => $loop->last && $loop->count === 3 ? 'sm:col-span-2 lg:col-span-1' : ''])
@endforeach
</div>
</div>
</div>
</section>
@endif

@include('partials.cta-band', ['section' => $pageSections?->get('cta'), 'heading' => 'Not Sure Where to Begin?'])

</main>
@endsection
