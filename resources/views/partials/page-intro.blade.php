{{-- The optional "intro" page section (eyebrow, heading, body paragraphs)
     used by the FAQ, Team and Testimonials pages. Expects $pageSections. --}}
@php($intro = $pageSections?->get('intro'))
@if($intro && ($intro->heading || $intro->body))
<section id="intro" class="bs-section !pb-0">
<div class="bs-container">
<div class="mx-auto max-w-3xl text-center reveal">
@if($intro->eyebrow)
<span class="kicker">{{ $intro->eyebrow }}</span>
@endif
@if($intro->heading)
<h2 class="h-serif mt-4">{{ $intro->heading }}</h2>
@endif
@if($intro->body)
<div class="mt-6 space-y-4 leading-relaxed text-on-surface-variant">
@foreach(preg_split('/\R\s*\R/', trim($intro->body)) as $paragraph)
<p>{{ $paragraph }}</p>
@endforeach
</div>
@endif
</div>
</div>
</section>
@endif
