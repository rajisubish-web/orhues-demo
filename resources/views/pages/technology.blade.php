@extends('layouts.app')

@section('title', $hero?->headline ?: 'Technology')
@section('meta_description', $hero?->subheadline ?: 'The climate, lighting and monitoring systems behind Orhues indoor saffron.')

@section('content')
@php($intro = $pageSections?->get('intro'))

<main class="pt-[80px] lg:pt-[96px]">

<x-page-hero
    :image="$hero?->background_image_url ?: asset('assets/images/quality-testing.webp')"
    :alt="$hero?->background_image_alt ?: 'Saffron quality testing'"
    :title="$hero?->headline ?: 'Technology'"
    :subtitle="$hero?->subheadline"
    :crumbs="['Technology' => null]" />

<section class="bs-section" id="technology">
<div class="bs-container">
<header class="mx-auto mb-10 md:mb-14 max-w-2xl text-center reveal">
<span class="kicker">{{ $intro?->eyebrow ?: 'How We Grow' }}</span>
<h2 class="h-serif mt-4">{{ $intro?->heading ?: 'Engineered for Purity' }}</h2>
@if($intro?->subheading)
<p class="sub mx-auto mt-5">{{ $intro->subheading }}</p>
@endif
</header>

@if($technologies->count())
<div class="grid grid-cols-1 gap-4 md:gap-5 sm:grid-cols-2 lg:grid-cols-3 reveal-stagger">
@foreach($technologies as $card)
@include('partials.icon-card', ['card' => $card, 'class' => $loop->last && $loop->count % 2 === 1 ? 'sm:col-span-2 lg:col-span-1' : ''])
@endforeach
</div>
@else
<p class="text-center text-on-surface-variant">{{ setting('technology.empty_message') ?: 'Details of our technology will be shared here shortly.' }}</p>
@endif
</div>
</section>

@include('partials.cta-band', [
    'section' => $pageSections?->get('cta'),
    'heading' => 'Bring This Technology Home',
    'ctaLabel' => 'Explore Infrastructure',
    'ctaUrl' => route('infrastructure'),
])

</main>
@endsection
