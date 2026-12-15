@extends('layouts.app')

@section('title', $post->seo_title_text)
@section('meta_description', $post->meta_description_text)
@section('og_image', $post->og_image_url ?: '')

@section('content')
<main class="pt-[80px] lg:pt-[96px]">

<x-page-hero
    :image="$post->cover_image_url ?: asset('assets/images/harvest-season.webp')"
    :alt="$post->cover_image_alt ?: $post->title"
    :title="$post->title"
    :crumbs="['Blog' => route('blog'), \Illuminate\Support\Str::limit($post->title, 32) => null]" />

<article class="bs-section !pt-10 md:!pt-14">
<div class="bs-container">
<div class="mx-auto max-w-3xl">

<div class="flex flex-wrap items-center justify-between gap-4 border-b bs-hairline pb-6 reveal">
<div class="flex flex-wrap items-center gap-x-3 gap-y-1 bs-label text-on-surface-variant">
@if($post->category)
<span class="text-primary">{{ $post->category->name }}</span>
<span class="h-1 w-1 rounded-[999px] bg-outline-variant" aria-hidden="true"></span>
@endif
@if($post->author_name)
<span>{{ $post->author_name }}</span>
<span class="h-1 w-1 rounded-[999px] bg-outline-variant" aria-hidden="true"></span>
@endif
<time datetime="{{ $post->published_at?->toDateString() }}">{{ $post->published_at?->format('F j, Y') }}</time>
</div>
<button type="button" data-share data-share-title="{{ $post->title }}" data-share-url="{{ route('blog.show', $post) }}" data-share-note="Link copied" class="inline-flex h-10 w-10 items-center justify-center rounded-[999px] border border-outline-variant/70 text-on-surface transition-colors hover:border-primary hover:text-primary" aria-label="Share this post">
<span class="material-symbols-outlined text-[20px]" aria-hidden="true">{{ icon('share') }}</span>
</button>
</div>

@if($post->excerpt)
<p class="mt-8 font-serif font-light text-[1.35rem] md:text-[1.6rem] leading-[1.4] text-on-surface reveal">{{ $post->excerpt }}</p>
@endif

@if($post->body)
<div class="prose-orhues mt-8 reveal">{!! $post->body !!}</div>
@endif

<div class="mt-12 border-t bs-hairline pt-6">
<a href="{{ route('blog') }}" class="group inline-flex items-center gap-2 text-sm font-semibold text-primary">
<span class="material-symbols-outlined text-[18px] transition-transform duration-300 group-hover:-translate-x-1" aria-hidden="true">{{ icon('arrow_back') }}</span>
{{ setting('blog.back_label') ?: 'All journal entries' }}
</a>
</div>

</div>
</div>
</article>

@if($relatedPosts->count())
<section class="bs-section bs-band bg-cream-warm" id="related">
<div class="bs-container">
<header class="mx-auto mb-10 md:mb-14 max-w-2xl text-center reveal">
<span class="kicker">{{ setting('blog.related_eyebrow') ?: 'Journal' }}</span>
<h2 class="h-serif mt-4">{{ setting('blog.related_heading') ?: 'Keep Reading' }}</h2>
</header>
<div class="grid grid-cols-1 gap-x-6 gap-y-10 md:grid-cols-2 lg:grid-cols-3">
@foreach($relatedPosts as $related)
<a href="{{ route('blog.show', $related) }}" class="group block reveal stagger-{{ min($loop->iteration, 4) }} @if($loop->last && $loop->count === 3) md:col-span-2 lg:col-span-1 @endif">
<div class="bs-tile aspect-[4/3] @if($loop->last && $loop->count === 3) md:aspect-[16/7] lg:aspect-[4/3] @endif">
<img loading="lazy" decoding="async" alt="{{ $related->title }}" src="{{ $related->cover_image_url ?: asset('assets/images/kerala-indoor-saffron.webp') }}"/>
</div>
<div class="mt-5">
@if($related->category)
<span class="bs-label text-primary">{{ $related->category->name }}</span>
@endif
<h3 class="mt-1.5 font-serif text-[1.45rem] leading-snug text-on-surface transition-colors group-hover:text-primary">{{ $related->title }}</h3>
@if($related->excerpt)
<p class="mt-2 leading-relaxed text-on-surface-variant line-clamp-2">{{ $related->excerpt }}</p>
@endif
</div>
</a>
@endforeach
</div>
</div>
</section>
@endif

</main>
@endsection
