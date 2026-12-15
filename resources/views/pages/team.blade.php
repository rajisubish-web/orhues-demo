@extends('layouts.app')

@section('title', 'Our Team')

@section('content')
<main class="pt-[80px] lg:pt-[96px]">

<x-page-hero
    :image="$hero?->background_image_url ?: asset('assets/images/harvest-season.webp')"
    :alt="$hero?->background_image_alt ?: 'Saffron harvest'"
    :title="$hero?->headline ?: 'Our Team'"
    :subtitle="$hero?->subheadline ?: 'The people behind our saffron — cultivating, curating, and sharing it with the world.'"
    :crumbs="['Our Team' => null]">
@if($hero?->cta_primary_label)
<a href="{{ $hero->cta_primary_url ?: '#team' }}" class="cta cta-light mt-8">{{ $hero->cta_primary_label }}</a>
@endif
</x-page-hero>

@include('partials.page-intro')

@if($members->count())
<section id="team" class="bs-section scroll-mt-24">
<div class="bs-container">
<div class="grid grid-cols-1 gap-4 md:gap-5 sm:grid-cols-2 lg:grid-cols-4 reveal-stagger">
@foreach($members as $member)
@include('partials.team-card', ['member' => $member])
@endforeach
</div>
</div>
</section>
@endif

</main>
@endsection
