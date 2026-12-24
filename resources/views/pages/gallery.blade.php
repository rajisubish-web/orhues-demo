@extends('layouts.app')

@section('title', 'Gallery')

@section('content')
@php
    $featuredVideoIntro = $pageSections?->get('featured_video_intro');
    $galleryIntro       = $pageSections?->get('gallery_intro');

    $labels = [
        'farm' => 'Indoor Farm', 'cultivation' => 'Cultivation', 'lab' => 'Lab & Quality',
        'products' => 'Products', 'harvest' => 'Harvest', 'product' => 'Products',
    ];
    $labelFor = fn ($c) => $labels[$c] ?? \Illuminate\Support\Str::headline((string) $c);

    $cats = $galleryItems->pluck('category')->filter()->unique()->values();
    // Bento rhythm: one hero tile, tall and wide tiles, then plain squares. Repeats.
    $shapes = ['gx-big', '', 'gx-tall', '', '', 'gx-wide', '', 'gx-tall', '', ''];
@endphp

<style>
.gx-wrap{max-width:1240px;margin:0 auto;padding:0 20px}
.gx-head{text-align:center;max-width:680px;margin:0 auto 34px}
.gx-head .gx-kicker{display:inline-flex;align-items:center;gap:10px;font:700 .72rem/1 Inter,sans-serif;letter-spacing:.22em;text-transform:uppercase;color:#944a00}
.gx-head .gx-kicker::before,.gx-head .gx-kicker::after{content:"";width:28px;height:1px;background:currentColor;opacity:.55}
.gx-head h2{font-family:Newsreader,Georgia,serif;font-weight:400;font-size:clamp(2rem,4.4vw,3.1rem);line-height:1.1;margin:16px 0 0;color:#2a1706}
.gx-head p{margin:14px auto 0;color:#6b5a48;font-size:1rem;line-height:1.7}

/* ---------- videos ---------- */
.gx-videos{background:radial-gradient(1200px 500px at 15% -10%,#4a2a0c 0%,transparent 60%),#241405;padding:84px 0 92px}
.gx-videos .gx-head h2{color:#fff6e9}
.gx-videos .gx-head p{color:#d9c3a8}
.gx-videos .gx-head .gx-kicker{color:#ffb783}
.gx-vgrid{display:grid;grid-template-columns:1fr;grid-auto-rows:230px;gap:14px}
.gx-vcard{position:relative;display:block;overflow:hidden;border-radius:24px;background:#3a2410;text-decoration:none;color:#fff;isolation:isolate;box-shadow:0 24px 50px -28px rgba(0,0,0,.8)}
.gx-vcard img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;transition:transform 1s cubic-bezier(.2,.7,.2,1),filter .6s}
.gx-vcard::after{content:"";position:absolute;inset:0;background:linear-gradient(180deg,rgba(20,10,0,.05) 35%,rgba(20,10,0,.82) 100%);z-index:1}
.gx-vcard:hover img{transform:scale(1.07);filter:saturate(1.08)}
.gx-play{position:absolute;z-index:2;left:50%;top:46%;width:68px;height:68px;margin:-34px 0 0 -34px;border-radius:50%;background:rgba(255,255,255,.94);color:#944a00;display:flex;align-items:center;justify-content:center;transition:transform .4s}
.gx-play::before{content:"";position:absolute;inset:-9px;border-radius:50%;border:1.5px solid rgba(255,255,255,.55);animation:gxPulse 2.4s ease-out infinite}
.gx-vcard:hover .gx-play{transform:scale(1.12)}
.gx-play svg{width:26px;height:26px;margin-left:3px}
.gx-vmeta{position:absolute;z-index:2;left:0;right:0;bottom:0;padding:20px 22px}
.gx-vmeta b{display:block;font:500 1.3rem/1.2 Newsreader,Georgia,serif}
.gx-vmeta span{display:block;margin-top:5px;font:600 .68rem/1 Inter,sans-serif;letter-spacing:.16em;text-transform:uppercase;color:#ffcba0}
.gx-vbig .gx-vmeta b{font-size:1.7rem}
@keyframes gxPulse{0%{transform:scale(.9);opacity:.9}80%,100%{transform:scale(1.45);opacity:0}}

/* ---------- photos ---------- */
.gx-photos{background:linear-gradient(180deg,#fffaf3 0%,#fbf1e3 100%);padding:84px 0 96px}
.gx-filters{display:flex;flex-wrap:wrap;gap:10px;justify-content:center;margin:0 0 34px}
.gx-pill{appearance:none;border:1px solid rgba(148,74,0,.28);background:rgba(255,255,255,.85);color:#713700;padding:10px 18px;border-radius:999px;font:600 .8rem/1 Inter,sans-serif;letter-spacing:.03em;cursor:pointer;transition:all .3s}
.gx-pill:hover{border-color:#944a00;transform:translateY(-1px)}
.gx-pill small{margin-left:7px;font-size:.72rem;opacity:.6}
.gx-pill[aria-pressed="true"]{background:#944a00;border-color:#944a00;color:#fff;box-shadow:0 10px 22px -10px rgba(148,74,0,.75)}
.gx-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));grid-auto-rows:150px;grid-auto-flow:dense;gap:12px}
.gx-item{position:relative;display:block;padding:0;border:0;overflow:hidden;border-radius:22px;background:#e8d9c6;cursor:zoom-in;box-shadow:0 14px 30px -20px rgba(70,35,0,.55);opacity:0;transform:translateY(20px);transition:opacity .6s ease,transform .7s cubic-bezier(.2,.7,.2,1),box-shadow .4s}
.gx-item.is-in{opacity:1;transform:none}
.gx-item[hidden]{display:none}
.gx-item:hover{box-shadow:0 26px 44px -22px rgba(70,35,0,.7)}
.gx-item:focus-visible{outline:3px solid #e67e22;outline-offset:3px}
.gx-big{grid-column:span 2;grid-row:span 2}
.gx-tall{grid-row:span 2}
.gx-wide{grid-column:span 2}
.gx-item img{width:100%;height:100%;object-fit:cover;display:block;transition:transform 1.1s cubic-bezier(.2,.7,.2,1)}
.gx-item:hover img{transform:scale(1.09)}
.gx-item::after{content:"";position:absolute;inset:0;background:linear-gradient(180deg,rgba(30,14,0,0) 45%,rgba(30,14,0,.78) 100%);opacity:.0;transition:opacity .5s}
.gx-item:hover::after,.gx-item:focus-visible::after{opacity:1}
.gx-chip{position:absolute;z-index:2;top:12px;left:12px;background:rgba(255,255,255,.92);color:#713700;font:700 .6rem/1 Inter,sans-serif;letter-spacing:.14em;text-transform:uppercase;padding:7px 11px;border-radius:999px;backdrop-filter:blur(6px)}
.gx-zoom{position:absolute;z-index:2;top:12px;right:12px;width:36px;height:36px;border-radius:50%;background:rgba(255,255,255,.92);color:#944a00;display:flex;align-items:center;justify-content:center;opacity:0;transform:scale(.7);transition:all .4s}
.gx-zoom svg{width:18px;height:18px}
.gx-item:hover .gx-zoom,.gx-item:focus-visible .gx-zoom{opacity:1;transform:none}
.gx-cap{position:absolute;z-index:2;left:0;right:0;bottom:0;padding:18px 20px;text-align:left;color:#fff;font:500 1.05rem/1.25 Newsreader,Georgia,serif;opacity:0;transform:translateY(10px);transition:all .5s}
.gx-item:hover .gx-cap,.gx-item:focus-visible .gx-cap{opacity:1;transform:none}
@media (hover:none){.gx-item::after{opacity:1;background:linear-gradient(180deg,rgba(30,14,0,0) 60%,rgba(30,14,0,.7) 100%)}.gx-cap{opacity:1;transform:none;font-size:.92rem;padding:12px 14px}.gx-zoom{display:none}}

@media (min-width:768px){
  .gx-grid{grid-template-columns:repeat(3,minmax(0,1fr));grid-auto-rows:190px;gap:16px}
  .gx-vgrid{grid-template-columns:repeat(3,1fr);grid-auto-rows:200px;gap:18px}
  .gx-vbig{grid-column:span 2;grid-row:span 2}
}
@media (min-width:1100px){
  .gx-grid{grid-template-columns:repeat(4,minmax(0,1fr));grid-auto-rows:210px;gap:18px}
}

/* ---------- lightbox ---------- */
.gx-lb{position:fixed;inset:0;z-index:9999;background:rgba(18,9,0,.94);display:flex;align-items:center;justify-content:center;opacity:0;visibility:hidden;transition:opacity .35s,visibility .35s}
.gx-lb.is-open{opacity:1;visibility:visible}
.gx-lb figure{margin:0;max-width:min(1100px,92vw);text-align:center}
.gx-lb img{max-width:100%;max-height:76vh;border-radius:16px;box-shadow:0 40px 90px -30px #000;transform:scale(.96);transition:transform .45s cubic-bezier(.2,.7,.2,1)}
.gx-lb.is-open img{transform:none}
.gx-lb figcaption{margin-top:16px;color:#f4e3cc;font:400 1.15rem/1.4 Newsreader,Georgia,serif}
.gx-lb figcaption em{display:block;margin-top:6px;font:600 .68rem/1 Inter,sans-serif;letter-spacing:.18em;text-transform:uppercase;color:#ffb783;font-style:normal}
.gx-lb button{position:absolute;display:flex;align-items:center;justify-content:center;width:48px;height:48px;border:0;border-radius:50%;background:rgba(255,255,255,.12);color:#fff;cursor:pointer;transition:background .25s,transform .25s}
.gx-lb button:hover{background:#fff;color:#944a00;transform:scale(1.07)}
.gx-lb button svg{width:22px;height:22px}
.gx-lb-close{top:18px;right:18px}
.gx-lb-prev{left:16px;top:50%;margin-top:-24px}
.gx-lb-next{right:16px;top:50%;margin-top:-24px}
@media (max-width:640px){.gx-lb-prev{left:8px;top:auto;bottom:22px;margin:0}.gx-lb-next{right:8px;top:auto;bottom:22px;margin:0}}
@media (prefers-reduced-motion:reduce){.gx-item,.gx-item img,.gx-vcard img,.gx-play::before{transition:none;animation:none}.gx-item{opacity:1;transform:none}}
</style>
<noscript><style>.gx-item{opacity:1!important;transform:none!important}</style></noscript>

<main class="pt-[80px] lg:pt-[96px]">

<x-page-hero
    :image="$hero?->background_image_url ?: asset('assets/images/grade-a-sample.webp')"
    :alt="$hero?->background_image_alt ?: 'Saffron gallery'"
    :title="$hero?->headline ?: 'Experience Our Journey Through Every Frame'"
    :subtitle="$hero?->subheadline ?: 'Step inside Kerala\'s pioneering indoor saffron farm, where tradition meets futuristic agriculture to cultivate the world\'s finest spice.'"
    :crumbs="['Gallery' => null]" />

{{-- Videos --}}
@if($featuredVideos->count())
<section class="gx-videos" id="videos">
<div class="gx-wrap">
<header class="gx-head">
<span class="gx-kicker">{{ $featuredVideoIntro?->eyebrow ?: 'Watch' }}</span>
<h2>{{ $featuredVideoIntro?->heading ?: "Inside Kerala's First Premium Indoor Saffron Farm" }}</h2>
@if($featuredVideoIntro?->subheading)
<p>{{ $featuredVideoIntro->subheading }}</p>
@endif
</header>

<div class="gx-vgrid">
@foreach($featuredVideos as $video)
@php
    $embed = $video->embed_url;
    $thumb = $video->thumbnail_url ?: ($video->image_url ?: asset('assets/images/cultivation-process.webp'));
@endphp
@if($embed)
<button type="button" class="gx-vcard {{ $loop->first ? 'gx-vbig' : '' }}" data-video-embed="{{ $embed }}" data-video-title="{{ $video->title }}" style="border:0;padding:0;text-align:left;cursor:pointer">
@else
<a class="gx-vcard {{ $loop->first ? 'gx-vbig' : '' }}" @if($video->video_url) href="{{ $video->video_url }}" target="_blank" rel="noopener" @endif>
@endif
<img loading="lazy" decoding="async" alt="{{ $video->alt_text ?: $video->title }}" src="{{ $thumb }}"/>
<span class="gx-play" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg></span>
<span class="gx-vmeta"><b>{{ $video->title }}</b>@if($video->caption)<span>{{ $video->caption }}</span>@endif</span>
@if($embed)
</button>
@else
</a>
@endif
@endforeach
</div>
</div>
</section>
@endif

{{-- Photos --}}
@if($galleryItems->count())
<section class="gx-photos" id="gallery">
<div class="gx-wrap">
<header class="gx-head">
<span class="gx-kicker">{{ $galleryIntro?->eyebrow ?: 'Our Gallery' }}</span>
<h2>{{ $galleryIntro?->heading ?: 'A Glimpse Into Our World' }}</h2>
<p>Tap any photo to view it full size.</p>
</header>

@if($cats->count() > 1)
<div class="gx-filters" role="group" aria-label="Filter photos">
<button type="button" class="gx-pill" data-filter="all" aria-pressed="true">All<small>{{ $galleryItems->count() }}</small></button>
@foreach($cats as $c)
<button type="button" class="gx-pill" data-filter="{{ $c }}" aria-pressed="false">{{ $labelFor($c) }}<small>{{ $galleryItems->where('category', $c)->count() }}</small></button>
@endforeach
</div>
@endif

<div class="gx-grid" id="gxGrid">
@foreach($galleryItems as $item)
@php
    $c = (string) $item->category;
    $text = $item->title ?: ($item->caption ?: $item->alt_text);
@endphp
<button type="button" class="gx-item {{ $shapes[$loop->index % count($shapes)] }}" data-cat="{{ $c }}" data-full="{{ $item->image_url }}" data-title="{{ $text }}" data-label="{{ $c ? $labelFor($c) : '' }}" aria-label="Open photo: {{ $text }}">
<img loading="lazy" decoding="async" alt="{{ $item->alt_text ?: $item->title }}" src="{{ $item->image_url }}"/>
@if($c)<span class="gx-chip">{{ $labelFor($c) }}</span>@endif
<span class="gx-zoom" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3M11 8v6M8 11h6"/></svg></span>
@if($text)<span class="gx-cap">{{ $text }}</span>@endif
</button>
@endforeach
</div>
</div>
</section>
@endif

</main>

<div class="gx-lb" id="gxLb" role="dialog" aria-modal="true" aria-label="Photo viewer" aria-hidden="true">
<button type="button" class="gx-lb-close" aria-label="Close"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
<button type="button" class="gx-lb-prev" aria-label="Previous photo"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 5l-7 7 7 7"/></svg></button>
<figure>
<img alt="" src="about:blank"/>
<figcaption><span class="gx-lb-title"></span><em class="gx-lb-meta"></em></figcaption>
</figure>
<button type="button" class="gx-lb-next" aria-label="Next photo"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 5l7 7-7 7"/></svg></button>
</div>

@include('partials.video-lightbox')
@endsection

@push('scripts')
<script>
(function () {
    var grid = document.getElementById('gxGrid');
    if (!grid) return;

    var items = [].slice.call(grid.querySelectorAll('.gx-item'));
    var pills = [].slice.call(document.querySelectorAll('.gx-pill'));
    var shapes = ['gx-big', '', 'gx-tall', '', '', 'gx-wide', '', 'gx-tall', '', ''];

    function visible() { return items.filter(function (el) { return !el.hidden; }); }

    function layout() {
        visible().forEach(function (el, i) {
            el.classList.remove('gx-big', 'gx-tall', 'gx-wide');
            var s = shapes[i % shapes.length];
            if (s) el.classList.add(s);
        });
    }

    function reveal(list) {
        list.forEach(function (el, i) {
            el.classList.remove('is-in');
            el.style.transitionDelay = Math.min(i * 45, 500) + 'ms';
            requestAnimationFrame(function () { requestAnimationFrame(function () { el.classList.add('is-in'); }); });
        });
    }

    pills.forEach(function (pill) {
        pill.addEventListener('click', function () {
            var f = pill.getAttribute('data-filter');
            pills.forEach(function (p) { p.setAttribute('aria-pressed', p === pill ? 'true' : 'false'); });
            items.forEach(function (el) { el.hidden = !(f === 'all' || el.getAttribute('data-cat') === f); });
            layout();
            reveal(visible());
        });
    });

    if ('IntersectionObserver' in window) {
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (e) {
                if (e.isIntersecting) { e.target.classList.add('is-in'); io.unobserve(e.target); }
            });
        }, { rootMargin: '0px 0px -8% 0px', threshold: 0.05 });
        items.forEach(function (el) { io.observe(el); });
    } else {
        items.forEach(function (el) { el.classList.add('is-in'); });
    }

    /* ---- lightbox ---- */
    var lb = document.getElementById('gxLb');
    var img = lb.querySelector('img');
    var title = lb.querySelector('.gx-lb-title');
    var meta = lb.querySelector('.gx-lb-meta');
    var current = 0, list = [], startX = null;

    function show(i) {
        list = visible();
        if (!list.length) return;
        current = (i + list.length) % list.length;
        var el = list[current];
        img.src = el.getAttribute('data-full');
        img.alt = el.getAttribute('data-title') || '';
        title.textContent = el.getAttribute('data-title') || '';
        var label = el.getAttribute('data-label');
        meta.textContent = (label ? label + '  ·  ' : '') + (current + 1) + ' / ' + list.length;
        var next = list[(current + 1) % list.length];
        if (next) { (new Image()).src = next.getAttribute('data-full'); }
    }

    function open(i) {
        show(i);
        lb.classList.add('is-open');
        lb.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }

    function close() {
        lb.classList.remove('is-open');
        lb.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }

    items.forEach(function (el) {
        el.addEventListener('click', function () { open(visible().indexOf(el)); });
    });

    lb.querySelector('.gx-lb-close').addEventListener('click', close);
    lb.querySelector('.gx-lb-prev').addEventListener('click', function () { show(current - 1); });
    lb.querySelector('.gx-lb-next').addEventListener('click', function () { show(current + 1); });
    lb.addEventListener('click', function (e) { if (e.target === lb) close(); });

    document.addEventListener('keydown', function (e) {
        if (!lb.classList.contains('is-open')) return;
        if (e.key === 'Escape') close();
        if (e.key === 'ArrowLeft') show(current - 1);
        if (e.key === 'ArrowRight') show(current + 1);
    });

    lb.addEventListener('touchstart', function (e) { startX = e.touches[0].clientX; }, { passive: true });
    lb.addEventListener('touchend', function (e) {
        if (startX === null) return;
        var dx = e.changedTouches[0].clientX - startX;
        if (Math.abs(dx) > 50) show(current + (dx < 0 ? 1 : -1));
        startX = null;
    });
})();
</script>
@endpush
