@extends('layouts.app')

@section('title', $title)

@section('content')
<main class="pt-[80px] lg:pt-[96px]">

<x-page-hero
    :image="$intro?->image_url ?: asset('assets/images/kerala-landscape.webp')"
    :alt="$intro?->body2 ?: 'Kerala landscape'"
    :title="$intro?->heading ?: $title"
    :subtitle="$intro?->subheading"
    :crumbs="[$title => null]" />

<section class="bs-section">
<div class="bs-container">
<div class="mx-auto max-w-3xl">
@if($sections->isEmpty())
<div class="bs-card p-8 md:p-12 text-center reveal">
<span class="kicker">{{ setting('legal.empty_title') ?: 'Coming Soon' }}</span>
<p class="mt-4 text-on-surface-variant">{{ setting('legal.empty_body') ?: 'This page is being prepared. Please check back soon.' }}</p>
</div>
@else
<article class="space-y-10 md:space-y-12">
@foreach($sections as $section)
<section class="reveal {{ $loop->first ? '' : 'border-t bs-hairline pt-10 md:pt-12' }}">
@if($section->heading)
<h2 class="font-serif text-[1.6rem] md:text-[1.9rem] leading-tight text-on-surface">{{ $section->heading }}</h2>
@endif
@if($section->subheading)
<p class="sub mt-3">{{ $section->subheading }}</p>
@endif
@if($section->body)
<div class="mt-4 whitespace-pre-line leading-relaxed text-on-surface-variant">{{ $section->body }}</div>
@endif
@if($section->body2)
<div class="mt-4 whitespace-pre-line leading-relaxed text-on-surface-variant">{{ $section->body2 }}</div>
@endif
@if($section->cta_label && $section->cta_url)
<a href="{{ $section->cta_url }}" class="cta cta-sm mt-6">{{ $section->cta_label }}</a>
@endif
</section>
@endforeach
</article>
@endif

<div class="mt-12 border-t bs-hairline pt-6">
<a href="{{ url('/') }}" class="group inline-flex items-center gap-2 text-sm font-semibold text-primary">
<span class="material-symbols-outlined text-[18px] transition-transform duration-300 group-hover:-translate-x-1" aria-hidden="true">{{ icon('arrow_back') }}</span>
Back to Home
</a>
</div>
</div>
</div>
</section>

</main>
@endsection
