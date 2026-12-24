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
@php($groups = $galleryItems->filter(fn ($i) => $i->category)->groupBy('category'))
<style>
.og{background:#eef1e8}
.og-cats{display:grid;grid-template-columns:repeat(auto-fit,minmax(140px,1fr));gap:14px;margin-bottom:28px}
.og-cat{background:#fff;padding:8px;border:2px solid transparent;text-transform:capitalize;cursor:pointer}
.og-cat img{width:100%;aspect-ratio:4/3;object-fit:cover;display:block;margin-bottom:8px}
.og-cat[aria-pressed=true]{border-color:#476643;background:#476643;color:#fff}
.og-grid{display:grid;grid-template-columns:repeat(2,1fr);grid-auto-rows:160px;grid-auto-flow:dense;gap:10px}
.og-item{position:relative;overflow:hidden;cursor:zoom-in;padding:0}
.og-item[hidden]{display:none}
.og-item img{width:100%;height:100%;object-fit:cover;transition:transform .5s}
.og-item:hover img,.og-item:focus-visible img{transform:scale(1.06)}
.og-item:nth-child(6n+1){grid-column:span 2;grid-row:span 2}
@media(min-width:900px){.og-grid{grid-template-columns:repeat(4,1fr);grid-auto-rows:230px;gap:16px}}
.og-box{margin:auto;border:0;padding:0;background:transparent;max-width:92vw;color:#fff;text-align:center}
.og-box::backdrop{background:rgba(20,30,18,.92)}
.og-box img{max-width:92vw;max-height:80vh;display:block;margin:auto}
.og-box button{margin:12px 8px 0;padding:8px 18px;border:1px solid #fff}
@media(prefers-reduced-motion:reduce){.og-item img{transition:none}}
</style>
<section class="bs-section og" id="gallery">
<div class="bs-container">
<header class="mx-auto mb-10 max-w-2xl text-center">
<h2 class="h-serif">{{ $galleryIntro?->heading ?: 'A Glimpse Into Our World' }}</h2>
</header>

@if($groups->count() > 1)
<div class="og-cats">
<button type="button" class="og-cat" data-cat="" aria-pressed="true"><img src="{{ $galleryItems->first()->image_url }}" alt="">All photos</button>
@foreach($groups as $cat => $items)
<button type="button" class="og-cat" data-cat="{{ $cat }}" aria-pressed="false"><img src="{{ $items->last()->image_url }}" alt="">{{ $cat }}</button>
@endforeach
</div>
@endif

<div class="og-grid">
@foreach($galleryItems as $item)
<button type="button" class="og-item" data-cat="{{ $item->category }}" data-title="{{ $item->title ?: $item->alt_text }}">
<img loading="lazy" decoding="async" src="{{ $item->image_url }}" alt="{{ $item->alt_text ?: $item->title }}">
</button>
@endforeach
</div>
</div>

<dialog class="og-box" aria-label="Photo viewer">
<img src="" alt="">
<p></p>
<button type="button" data-step="-1">Previous</button><button type="button" data-step="0">Close</button><button type="button" data-step="1">Next</button>
</dialog>
</section>
<script>
(() => {
    const root = document.getElementById('gallery'), box = root.querySelector('dialog');
    const items = [...root.querySelectorAll('.og-item')], cats = [...root.querySelectorAll('.og-cat')];
    let current;
    const show = el => {
        current = el;
        const img = box.querySelector('img');
        img.src = el.querySelector('img').src;
        img.alt = el.dataset.title;
        box.querySelector('p').textContent = el.dataset.title;
    };
    const step = n => {
        const list = items.filter(i => !i.hidden);
        show(list[(list.indexOf(current) + n + list.length) % list.length]);
    };
    cats.forEach(c => c.onclick = () => {
        cats.forEach(x => x.setAttribute('aria-pressed', x === c));
        items.forEach(i => i.hidden = !!c.dataset.cat && i.dataset.cat !== c.dataset.cat);
    });
    items.forEach(i => i.onclick = () => { show(i); box.showModal(); });
    box.querySelectorAll('button').forEach(b => b.onclick = () => +b.dataset.step ? step(+b.dataset.step) : box.close());
    box.onkeydown = e => { if (e.key === 'ArrowRight') step(1); if (e.key === 'ArrowLeft') step(-1); };
})();
</script>
@endif

</main>
@endsection
