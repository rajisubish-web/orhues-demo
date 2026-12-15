@extends('layouts.app')

@section('title', 'Gallery')

@section('content')
@php
    $featuredVideoIntro = $pageSections?->get('featured_video_intro');
    $galleryIntro       = $pageSections?->get('gallery_intro');
@endphp

<main class="pt-[80px] lg:pt-[96px]">

<x-page-hero
    :image="$hero?->background_image_url ?: asset('assets/images/grade-a-sample.webp')"
    :alt="$hero?->background_image_alt ?: 'Saffron gallery'"
    :title="$hero?->headline ?: 'Experience Our Journey Through Every Frame'"
    :subtitle="$hero?->subheadline ?: 'Step inside Kerala\'s pioneering indoor saffron farm, where tradition meets futuristic agriculture to cultivate the world\'s finest spice.'"
    :crumbs="['Gallery' => null]" />

{{-- Videos --}}
@if($featuredVideos->count())
<section class="bs-section" id="videos">
<div class="bs-container">
<header class="mx-auto mb-10 md:mb-14 max-w-2xl text-center reveal">
<span class="kicker">{{ $featuredVideoIntro?->eyebrow ?: 'Watch' }}</span>
<h2 class="h-serif mt-4">{{ $featuredVideoIntro?->heading ?: "Inside Kerala's First Premium Indoor Saffron Farm" }}</h2>
@if($featuredVideoIntro?->subheading)
<p class="sub mx-auto mt-5">{{ $featuredVideoIntro->subheading }}</p>
@endif
</header>

<div class="grid grid-cols-1 gap-x-5 gap-y-8 sm:grid-cols-2 lg:grid-cols-3 reveal-stagger">
@foreach($featuredVideos as $video)
@php($tag = $video->video_url ? 'a' : 'div')
<{{ $tag }} @if($video->video_url) href="{{ $video->video_url }}" target="_blank" rel="noopener" @endif class="group block">
<div class="bs-tile aspect-video">
<img loading="lazy" decoding="async" alt="{{ $video->alt_text ?: $video->title }}" src="{{ $video->thumbnail_url ?: ($video->image_url ?: asset('assets/images/cultivation-process.webp')) }}"/>
<span class="absolute inset-0 flex items-center justify-center bg-black/20" aria-hidden="true">
<span class="flex h-14 w-14 items-center justify-center rounded-[999px] bg-white/90 text-primary transition-transform duration-300 group-hover:scale-110">
<span class="material-symbols-outlined text-3xl ml-0.5" data-weight="fill">{{ icon('play_arrow') }}</span>
</span>
</span>
</div>
<h3 class="mt-4 font-serif text-[1.25rem] leading-snug text-on-surface transition-colors group-hover:text-primary">{{ $video->title }}</h3>
@if($video->caption)
<p class="mt-1 text-sm leading-relaxed text-on-surface-variant">{{ $video->caption }}</p>
@endif
</{{ $tag }}>
@endforeach
</div>
</div>
</section>
@endif

{{-- Photos --}}
@if($galleryItems->count())
<section class="bs-section bs-band bg-white" id="gallery">
<div class="bs-container">
<header class="mx-auto mb-10 md:mb-14 max-w-2xl text-center reveal">
<span class="kicker">{{ $galleryIntro?->eyebrow ?: 'Our Gallery' }}</span>
<h2 class="h-serif mt-4">{{ $galleryIntro?->heading ?: 'A Glimpse Into Our World' }}</h2>
</header>

<div class="columns-2 lg:columns-3 gap-3 md:gap-5">
@foreach($galleryItems as $item)
<figure class="group bs-tile mb-3 md:mb-5 break-inside-avoid reveal">
<img loading="lazy" decoding="async" alt="{{ $item->alt_text ?: $item->title }}" class="!h-auto" src="{{ $item->image_url }}"/>
@if($item->title || $item->caption)
<figcaption class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/70 to-transparent p-4 md:p-5 text-white opacity-100 lg:opacity-0 lg:translate-y-2 transition duration-500 group-hover:opacity-100 group-hover:translate-y-0">
<span class="block font-serif text-base md:text-lg leading-tight">{{ $item->title ?: $item->caption }}</span>
</figcaption>
@endif
</figure>
@endforeach
</div>
</div>
</section>
@endif

</main>
@endsection
