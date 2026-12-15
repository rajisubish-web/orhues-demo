@extends('layouts.app')

@section('title', 'Testimonials')

@section('content')
<main class="pt-[80px] lg:pt-[96px]">

<x-page-hero
    :image="$hero?->background_image_url ?: asset('assets/images/grade-a-sample.webp')"
    :alt="$hero?->background_image_alt ?: 'Premium saffron'"
    :title="$hero?->headline ?: 'Testimonials'"
    :subtitle="$hero?->subheadline ?: 'Real stories from the connoisseurs, chefs, and home cooks who make our saffron part of their everyday craft.'"
    :crumbs="['Testimonials' => null]">
@if($hero?->cta_primary_label)
<a href="{{ $hero->cta_primary_url ?: '#testimonials' }}" class="cta cta-light mt-8">{{ $hero->cta_primary_label }}</a>
@endif
</x-page-hero>

@include('partials.page-intro')

@if($testimonials->count())
<section id="testimonials" class="bs-section scroll-mt-24">
<div class="bs-container">
<div class="grid grid-cols-1 gap-4 md:gap-5 md:grid-cols-2 lg:grid-cols-3 reveal-stagger">
@foreach($testimonials as $testimonial)
@include('partials.testimonial-card', ['testimonial' => $testimonial, 'class' => $loop->last && $loop->count % 2 === 1 ? 'md:col-span-2 lg:col-span-1' : ''])
@endforeach
</div>
</div>
</section>
@endif

@include('partials.cta-band', ['section' => null, 'eyebrow' => 'Taste the difference', 'heading' => 'Experience It for Yourself', 'ctaLabel' => 'Shop Saffron', 'ctaUrl' => route('shop'), 'whatsapp' => false])

</main>
@endsection
