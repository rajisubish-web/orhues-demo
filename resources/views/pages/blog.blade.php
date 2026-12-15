@extends('layouts.app')

@section('title', 'Blog')

@section('content')
@php($blogHero = $pageSections?->get('hero'))

<main class="pt-[80px] lg:pt-[96px]">

<x-page-hero
    :image="$blogHero?->image_url ?: asset('assets/images/harvest-season.webp')"
    alt="Saffron harvest"
    :title="$blogHero?->heading ?: 'Stories from the Fields'"
    :subtitle="$blogHero?->subheading ?: 'Insights into cultivation, recipes, wellness, and the global saffron trade.'"
    :crumbs="['Blog' => null]" />

<section class="bs-section" id="posts">
<div class="bs-container">
@if($posts->count())
<div class="grid grid-cols-1 gap-x-6 gap-y-10 md:grid-cols-2 lg:grid-cols-3">
@foreach($posts as $post)
<a href="{{ route('blog.show', $post) }}" class="group block reveal stagger-{{ min($loop->iteration % 3 ?: 3, 4) }}">
<div class="bs-tile aspect-[4/3]">
<img loading="lazy" decoding="async" alt="{{ $post->title }}" src="{{ $post->cover_image_url ?: asset('assets/images/kerala-indoor-saffron.webp') }}"/>
</div>
<div class="mt-5">
<div class="flex flex-wrap items-center gap-x-3 gap-y-1 bs-label text-on-surface-variant">
@if($post->category)
<span class="text-primary">{{ $post->category->name }}</span>
<span class="h-1 w-1 rounded-[999px] bg-outline-variant" aria-hidden="true"></span>
@endif
<time datetime="{{ $post->published_at?->toDateString() }}">{{ $post->published_at?->format('M j, Y') }}</time>
</div>
<h2 class="mt-2 font-serif text-[1.45rem] leading-snug text-on-surface transition-colors group-hover:text-primary line-clamp-2">{{ $post->title }}</h2>
@if($post->excerpt)
<p class="mt-2 leading-relaxed text-on-surface-variant line-clamp-3">{{ $post->excerpt }}</p>
@endif
<span class="mt-3 inline-flex items-center gap-1.5 text-sm font-semibold text-primary">
Read Article
<span class="material-symbols-outlined text-[18px] transition-transform duration-300 group-hover:translate-x-1" aria-hidden="true">{{ icon('arrow_forward') }}</span>
</span>
</div>
</a>
@endforeach
</div>

@if($posts->hasPages())
<div class="mt-12 flex justify-center">{{ $posts->links('partials.pagination') }}</div>
@endif
@else
<p class="py-10 text-center text-on-surface-variant">{{ setting('blog.empty_message') ?: 'New stories are on their way.' }}</p>
@endif
</div>
</section>

</main>
@endsection
