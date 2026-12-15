@extends('layouts.app')

@section('title', $hero?->headline ?: 'Press Release')
@section('meta_description', $hero?->subheadline ?: 'Orhues in the news: features, interviews and coverage from the press.')

@section('content')
@php
    $intro = $pageSections?->get('intro');
    $videoCount = $items->filter(fn ($item) => $item->is_video && $item->embed_url)->count();
    $showFilters = $videoCount > 0 && $videoCount < $items->count();
@endphp
<main class="pt-[80px] lg:pt-[96px]">

<x-page-hero
    :image="$hero?->background_image_url ?: asset('assets/images/saffron-threads.webp')"
    :alt="$hero?->background_image_alt ?: 'Saffron threads'"
    :title="$hero?->headline ?: 'Press Release'"
    :subtitle="$hero?->subheadline ?: 'Orhues in the news: features, interviews and coverage from the press.'"
    :crumbs="['Press Release' => null]" />

<section class="bs-section" id="press">
<div class="bs-container">
@if($items->count())
<header class="mx-auto mb-8 md:mb-12 max-w-2xl text-center reveal">
<span class="kicker">{{ $intro?->eyebrow ?: 'As Seen In' }}</span>
<h2 class="h-serif mt-4">{{ $intro?->heading ?: 'Orhues in the News' }}</h2>
@if($intro?->subheading)
<p class="sub mx-auto mt-5">{{ $intro->subheading }}</p>
@endif
</header>

@if($showFilters)
<div class="mb-8 md:mb-10 flex flex-wrap justify-center gap-2 reveal" role="group" aria-label="Filter press coverage" data-press-filters>
<button type="button" class="shop-pill" data-press-filter="all" aria-pressed="true">{{ setting('shop.filter_all_label') ?: 'All' }}</button>
<button type="button" class="shop-pill" data-press-filter="news" aria-pressed="false"><span class="material-symbols-outlined mr-1.5 text-[18px]" aria-hidden="true">{{ icon('newspaper') }}</span>News</button>
<button type="button" class="shop-pill" data-press-filter="video" aria-pressed="false"><span class="material-symbols-outlined mr-1.5 text-[18px]" aria-hidden="true">{{ icon('play_circle') }}</span>Videos</button>
</div>
@endif

<div class="grid grid-cols-1 gap-5 md:grid-cols-2 md:gap-6 lg:grid-cols-3" data-press-grid>
@foreach($items as $item)
@php
    $playable = $item->is_video && $item->embed_url;
    // A video on a host the lightbox can't embed still opens in a new tab.
    $href = $item->link_url ?: (! $playable ? $item->video_url : null);
    $thumb = $item->thumbnail_url;
@endphp
<article class="group relative flex flex-col overflow-hidden bs-card transition-colors duration-300 hover:border-primary/35 reveal stagger-{{ ($loop->index % 3) + 1 }}" data-press-item="{{ $playable ? 'video' : 'news' }}">
@if($thumb)
<div class="bs-tile aspect-video !rounded-none !rounded-t-[19px]">
<img loading="lazy" decoding="async" alt="" src="{{ $thumb }}"/>
@if($playable)
<div class="absolute inset-0 bg-black/25 transition-colors duration-300 group-hover:bg-black/35" aria-hidden="true"></div>
<span class="absolute inset-0 flex items-center justify-center" aria-hidden="true">
<span class="flex h-16 w-16 items-center justify-center rounded-[999px] bg-white/90 text-primary transition-transform duration-300 group-hover:scale-110">
<span class="material-symbols-outlined ml-0.5 text-[34px]" data-weight="fill">{{ icon('play_arrow') }}</span>
</span>
</span>
<span class="absolute left-4 top-4 inline-flex items-center gap-1.5 rounded-[999px] bg-white/90 px-3 py-1 bs-label !text-[0.62rem] text-primary" aria-hidden="true">
<span class="material-symbols-outlined text-[14px]" data-weight="fill">{{ icon('videocam') }}</span>Video
</span>
@endif
</div>
@endif

<div class="flex flex-1 flex-col p-5 md:p-6">
<div class="flex min-h-7 flex-wrap items-center justify-between gap-x-3 gap-y-1">
@if($item->logo_url)
<img loading="lazy" decoding="async" src="{{ $item->logo_url }}" alt="{{ $item->publication }}" class="h-7 w-auto max-w-[9rem] object-contain object-left"/>
@else
<span class="bs-label text-primary">{{ $item->publication }}</span>
@endif
@if($item->published_on)
<time class="text-[0.8rem] text-on-surface-variant" datetime="{{ $item->published_on->toDateString() }}">{{ $item->published_on->format('M j, Y') }}</time>
@endif
</div>

<h3 class="mt-3 font-serif text-[1.35rem] md:text-[1.45rem] leading-snug text-on-surface transition-colors group-hover:text-primary">
@if($playable)
<button type="button" class="text-left after:absolute after:inset-0 after:content-['']" data-video-embed="{{ $item->embed_url }}" data-video-title="{{ $item->title }}">{{ $item->title }}</button>
@elseif($href)
<a href="{{ $href }}" target="_blank" rel="noopener" class="after:absolute after:inset-0">{{ $item->title }}<span class="sr-only"> (opens in a new tab)</span></a>
@else
{{ $item->title }}
@endif
</h3>

@if($item->excerpt)
<p class="mt-2 leading-relaxed text-on-surface-variant line-clamp-3">{{ $item->excerpt }}</p>
@endif

@if($playable || $href)
<span class="mt-auto inline-flex items-center gap-1.5 pt-5 text-sm font-semibold text-primary" aria-hidden="true">
{{ $item->link_label ?: ($playable ? 'Watch video' : 'Read more') }}
<span class="material-symbols-outlined text-[18px] transition-transform duration-300 {{ $playable ? 'group-hover:scale-110' : 'group-hover:translate-x-0.5 group-hover:-translate-y-0.5' }}">{{ $playable ? 'play_circle' : 'arrow_outward' }}</span>
</span>
@endif
</div>
</article>
@endforeach
</div>
@else
<div class="mx-auto max-w-md text-center py-10">
<span class="mx-auto flex h-14 w-14 items-center justify-center rounded-[999px] bg-primary/[0.08] text-primary"><span class="material-symbols-outlined" aria-hidden="true">{{ icon('newspaper') }}</span></span>
<p class="mt-4 font-serif text-2xl text-on-surface">{{ setting('press.empty_title') ?: 'Press coverage is on its way' }}</p>
<p class="mt-2 text-on-surface-variant">{{ setting('press.empty_body') ?: 'In the meantime, browse stories from our journal.' }}</p>
<a href="{{ route('blog') }}" class="cta cta-ghost mt-6">{{ setting('press.empty_cta') ?: 'Read the Blog' }}</a>
</div>
@endif
</div>
</section>

</main>

@include('partials.video-lightbox')
@endsection
