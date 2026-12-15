@extends('layouts.app')

@section('title', 'Our Story')

@section('content')
@php
    $story = $pageSections?->get('story');
    $milestonesSection = $pageSections?->get('milestones');
    $kerala = $pageSections?->get('kerala');
    $founder = $pageSections?->get('founder');
    $team = $pageSections?->get('team');
@endphp

<main class="pt-[80px] lg:pt-[96px]">

<x-page-hero
    :image="$hero?->background_image_url ?: asset('assets/images/kerala-landscape.webp')"
    :alt="$hero?->background_image_alt ?: 'Kerala landscape at dawn'"
    :title="$hero?->headline ?: 'Rooted in Tradition, Driven by Excellence'"
    :subtitle="$hero?->subheadline"
    :crumbs="['Our Story' => null]" />

{{-- Story --}}
<section id="story" class="bs-section scroll-mt-24">
<div class="bs-container grid items-center gap-10 lg:grid-cols-2 lg:gap-16">
<div class="bs-tile aspect-[4/3] md:aspect-[16/10] lg:aspect-[5/4] reveal-zoom">
<img loading="lazy" decoding="async" alt="Macro saffron close-up" src="{{ $story?->image_url ?: asset('assets/images/saffron-threads.webp') }}"/>
</div>
<div class="reveal-right">
@if($story?->eyebrow)
<span class="kicker">{{ $story->eyebrow }}</span>
@endif
@if($story?->heading)
<h2 class="h-serif mt-4">{{ $story->heading }}</h2>
@endif
<div class="mt-6 space-y-4 leading-relaxed text-on-surface-variant">
@if($story?->subheading)
<p class="sub">{{ $story->subheading }}</p>
@endif
@if($story?->body)
@foreach(preg_split('/\R\s*\R/', trim($story->body)) as $paragraph)
<p>{{ $paragraph }}</p>
@endforeach
@endif
</div>
</div>
</div>
</section>

{{-- Milestones --}}
@if($milestones->count())
<section class="bs-section bs-band bg-surface-container-low" id="milestones">
<div class="bs-container">
<header class="mx-auto mb-10 md:mb-14 max-w-2xl text-center reveal">
@if($milestonesSection?->eyebrow)
<span class="kicker">{{ $milestonesSection->eyebrow }}</span>
@endif
<h2 class="h-serif mt-4">{{ $milestonesSection?->heading ?: 'Milestones of Our Journey' }}</h2>
</header>

<ol class="relative mx-auto max-w-4xl">
<span class="absolute left-[19px] md:left-1/2 top-2 bottom-2 w-px -translate-x-1/2 bg-primary/20" aria-hidden="true"></span>
@foreach($milestones as $milestone)
@php($isOdd = $loop->iteration % 2 === 1)
<li class="relative grid grid-cols-[40px_1fr] gap-4 md:grid-cols-2 md:gap-14 {{ $loop->last ? '' : 'pb-8 md:pb-12' }} {{ $isOdd ? 'reveal-left' : 'reveal-right' }}">
<span class="relative z-10 mt-6 flex h-[14px] w-[14px] justify-self-center rounded-[999px] border-2 border-background bg-primary md:absolute md:left-1/2 md:top-0 md:-translate-x-1/2" aria-hidden="true"></span>
<div class="{{ $isOdd ? 'md:text-right md:pr-4' : 'md:order-2 md:pl-4' }} md:pt-3">
<span class="font-serif italic text-[2rem] md:text-[2.75rem] leading-none text-primary">{{ $milestone->year }}</span>
</div>
<div class="col-start-2 md:col-start-auto bs-card p-5 md:p-6 {{ $isOdd ? '' : 'md:order-1' }}">
<h3 class="font-serif text-[1.3rem] leading-snug text-on-surface">{{ $milestone->title }}</h3>
<p class="mt-2 leading-relaxed text-on-surface-variant">{{ $milestone->description }}</p>
</div>
</li>
@endforeach
</ol>
</div>
</section>
@endif

{{-- Kerala heritage: the headline figures, laid out like the home page's Our Story band --}}
<section class="bs-section bs-band bg-white" id="kerala">
<div class="bs-container text-center">
<div class="mx-auto max-w-3xl reveal">
<span class="kicker">{{ $kerala?->eyebrow ?: 'Kerala Heritage' }}</span>
<h2 class="h-serif mt-4">{{ $kerala?->heading ?: 'Inspired by Kerala, Crafted for the World' }}</h2>
@if($kerala?->subheading)
<p class="sub mx-auto mt-5">{{ $kerala->subheading }}</p>
@endif
</div>

@if($keralaStats->count())
@php($statCols = [1 => 'max-w-xs', 2 => 'sm:grid-cols-2 max-w-2xl'][$keralaStats->count()] ?? 'sm:grid-cols-3 max-w-4xl')
<ul class="mx-auto mt-10 md:mt-12 grid gap-4 md:gap-5 {{ $statCols }}">
@foreach($keralaStats as $stat)
<li class="bs-card flex flex-col items-center justify-center gap-1.5 px-5 py-5 md:py-6 reveal stagger-{{ min($loop->iteration, 4) }}">
{{-- Only numbers count up; a word such as "ISO" is shown as-is. --}}
@if(is_numeric($stat->value))
<span class="stat-number font-serif italic font-medium text-primary text-[2.2rem] md:text-[2.5rem] leading-none" data-count-target="{{ $stat->value }}" data-count-suffix="{{ $stat->suffix }}">{{ $stat->value }}{{ $stat->suffix }}</span>
<span class="stat-label text-sm text-on-surface-variant">{{ $stat->label }}</span>
@else
<span class="font-serif italic font-medium text-primary text-[2.2rem] md:text-[2.5rem] leading-none">{{ $stat->value }}{{ $stat->suffix }}</span>
<span class="text-sm text-on-surface-variant">{{ $stat->label }}</span>
@endif
</li>
@endforeach
</ul>
@endif
</div>
</section>

{{-- Founder --}}
<section class="bs-section" id="founder">
<div class="bs-container grid items-center gap-10 lg:grid-cols-2 lg:gap-16">
<div class="order-2 lg:order-1 reveal-left">
@if($founder?->eyebrow)
<span class="kicker">{{ $founder->eyebrow }}</span>
@endif
@if($founder?->heading)
<h2 class="h-serif mt-4">{{ $founder->heading }}</h2>
@endif
@if($founder?->body)
<div class="mt-6 space-y-4 leading-relaxed text-on-surface-variant">
@foreach(preg_split('/\R\s*\R/', trim($founder->body)) as $paragraph)
<p>{{ $paragraph }}</p>
@endforeach
</div>
@endif
<div class="mt-8 flex items-center gap-4">
<span class="h-px w-12 bg-primary" aria-hidden="true"></span>
<span class="font-serif italic text-[1.35rem] text-primary">{{ $founder?->body2 ?: 'orhues Founder' }}</span>
</div>
</div>
<div class="order-1 lg:order-2 bs-tile aspect-[4/3] sm:aspect-[16/11] lg:aspect-[4/5] reveal-zoom">
<img loading="lazy" decoding="async" alt="orhues founder portrait" src="{{ $founder?->image_url ?: asset('assets/images/kerala-landscape.webp') }}"/>
</div>
</div>
</section>

{{-- Team --}}
@if($members->count())
<section class="bs-section bs-band bg-white" id="team">
<div class="bs-container">
<header class="mx-auto mb-10 md:mb-14 max-w-2xl text-center reveal">
<span class="kicker">{{ $team?->eyebrow ?: 'Our Team' }}</span>
<h2 class="h-serif mt-4">{{ $team?->heading ?: 'The People Behind Orhues' }}</h2>
@if($team?->subheading)
<p class="sub mx-auto mt-5">{{ $team->subheading }}</p>
@endif
</header>
<div class="grid grid-cols-1 gap-4 md:gap-5 sm:grid-cols-2 {{ $members->count() === 3 ? 'lg:grid-cols-3' : 'lg:grid-cols-4' }} reveal-stagger">
@foreach($members as $member)
@include('partials.team-card', ['member' => $member])
@endforeach
</div>
</div>
</section>
@endif

</main>
@endsection
