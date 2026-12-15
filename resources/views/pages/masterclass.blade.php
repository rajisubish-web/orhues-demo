@extends('layouts.app')

@section('title', 'Training')
@section('meta_description', $hero?->subheadline ?: ($course?->description ?: 'Hands-on indoor saffron cultivation training by Orhues, Kerala.'))

@section('content')
@php
    $section = fn (string $key) => $pageSections->get($key);
    // Headings end on an italic, saffron-coloured word, as elsewhere on the site.
    $em = fn (?string $text) => preg_replace('/(\S+)$/u', '<em>$1</em>', e(trim((string) $text)));

    $batchesDone = (int) setting('masterclass.batches_completed', 21);
    $studentsTrained = (int) setting('masterclass.students_trained', 100);
    $bookable = $batches->filter(fn ($b) => $b->is_bookable);
    $nextBatch = $bookable->first();
    $moduleCount = $curriculum->count() ?: ($course?->modules_count ?: 7);

    $whatsapp = $socialLinks->first(fn ($link) => strtolower((string) ($link->icon ?: $link->platform)) === 'whatsapp');
    $phone = setting('contact.phone');
    $phone = $phone && preg_match('/[1-9]/', preg_replace('/^\+?91/', '', preg_replace('/\D/', '', $phone))) ? $phone : null;

    // Quoted under both format cards and inside the "Talk with CEO" popup.
    $ceoMinutes = \App\Models\ClassBooking::CEO_CALL_MINUTES;
    $ceoFee = '₹'.number_format(\App\Models\ClassBooking::CEO_CALL_FEE);

    $availabilityPill = [
        'open' => 'bg-tertiary/10 text-tertiary',
        'few' => 'bg-primary-container/15 text-primary',
        'full' => 'bg-error/10 text-error',
        'closed' => 'bg-on-surface/5 text-on-surface-variant',
    ];
@endphp

<main class="pt-[80px] lg:pt-[96px]">

<x-page-hero
    :image="$hero?->background_image_url ?: ($course?->preview_image_url ?: asset('assets/images/growing-chamber.webp'))"
    :alt="$hero?->background_image_alt ?: 'Indoor saffron growing room'"
    :title="$hero?->headline ?: ($course?->tagline ?: ($course?->title ?: 'Saffron Cultivation Training'))"
    :subtitle="$hero?->subheadline"
    :crumbs="['Our Services' => route('services'), 'Training' => null]" />

{{-- 1. Introduction + the two training formats --}}
<section class="bs-section scroll-mt-28" id="formats">
<div class="bs-container">
<header class="mx-auto max-w-3xl text-center reveal">
<span class="kicker">{{ $section('intro')?->eyebrow ?: 'Training Program' }}</span>
<h2 class="h-serif mt-4">{!! $em($section('intro')?->heading ?: 'Indoor Saffron Cultivation Training') !!}</h2>
@if($section('intro')?->body)
<p class="sub mx-auto mt-5">{{ $section('intro')->body }}</p>
@endif
</header>

@if($formats->count())
<div class="mx-auto mt-12 max-w-5xl md:mt-16">
<div class="mb-6 flex items-center gap-4 md:mb-8 reveal" aria-hidden="true">
<span class="h-px flex-1 bg-primary/15"></span>
<span class="bs-label text-primary">{{ $section('formats')?->heading ?: 'Choose Your Training Format' }}</span>
<span class="h-px flex-1 bg-primary/15"></span>
</div>
<h3 class="sr-only">{{ $section('formats')?->heading ?: 'Choose Your Training Format' }}</h3>
<div class="grid grid-cols-1 gap-5 md:grid-cols-2 md:gap-6 reveal-stagger">
@foreach($formats as $format)
@php($formatBatch = $bookable->firstWhere('format', $format->key))
<article class="group flex flex-col overflow-hidden rounded-[24px] border bs-hairline bg-white transition duration-300 hover:-translate-y-1 hover:border-primary/30 hover:shadow-[0_28px_56px_-28px_rgba(148,74,0,0.4)]">
<div class="relative aspect-[16/9] overflow-hidden bg-cream-warm">
<img loading="lazy" decoding="async" src="{{ $format->image_url ?: asset('assets/images/growing-chamber.webp') }}" alt="{{ $format->title }}" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105"/>
<div class="absolute inset-0 bg-gradient-to-t from-black/35 via-transparent to-transparent" aria-hidden="true"></div>
@if($format->duration_label)
<span class="absolute left-4 top-4 inline-flex items-center gap-1.5 rounded-[999px] bg-white/95 px-3.5 py-1.5 bs-label !text-[0.62rem] text-on-surface">
<span class="material-symbols-outlined text-[16px] text-primary" aria-hidden="true">{{ $format->key === 'online' ? 'videocam' : 'groups' }}</span>
{{ $format->duration_label }}
</span>
@endif
</div>
<div class="flex flex-1 flex-col p-6 md:p-7">
<h4 class="font-serif text-[1.5rem] md:text-[1.7rem] leading-tight text-on-surface">{{ $format->title }}</h4>
<ul class="mt-4 flex flex-col gap-2.5 text-[0.95rem] text-on-surface-variant">
@if($format->time_label)
<li class="flex items-center gap-2.5"><span class="material-symbols-outlined text-[20px] text-primary" aria-hidden="true">{{ icon('schedule') }}</span>{{ $format->time_label }}</li>
@endif
@if($format->summary)
<li class="flex items-center gap-2.5"><span class="material-symbols-outlined text-[20px] text-primary" aria-hidden="true">{{ icon('menu_book') }}</span>{{ $format->summary }}</li>
@endif
@if($formatBatch)
<li class="flex items-center gap-2.5"><span class="material-symbols-outlined text-[20px] text-primary" aria-hidden="true">{{ icon('event') }}</span>Next: {{ $formatBatch->name }} · {{ $formatBatch->date_label }}</li>
@endif
</ul>
<div class="mt-auto pt-6">
<div class="flex items-baseline gap-2 border-t bs-hairline pt-5">
<span class="font-serif text-[2rem] md:text-[2.25rem] leading-none text-primary">{{ $format->formatted_price }}</span>
@if($format->price_note)
<span class="text-sm font-semibold text-on-surface-variant">{{ $format->price_note }}</span>
@endif
</div>
{{-- Book (solid) then Talk with CEO (ghost), stacked: the .cta pills are
     uppercase and letter-spaced, so two of them side by side wrap badly in a
     half-width card. The terms read as a footnote to the second button. --}}
<div class="mt-5 flex flex-col gap-2.5">
<a href="#book" data-book-format="{{ $format->key }}" class="cta w-full">Book {{ $format->title }}</a>
<a href="{{ route('contact') }}" data-ceo-call-open data-ceo-context="{{ $format->title }}" aria-controls="ceoCallModal" aria-haspopup="dialog" class="cta cta-ghost w-full">
<span class="material-symbols-outlined text-[18px]" aria-hidden="true">{{ icon('support_agent') }}</span> Talk with CEO
</a>
<p class="flex flex-wrap items-center justify-center gap-x-2 gap-y-1 text-[0.82rem] text-on-surface-variant">
<span class="inline-flex items-center gap-1"><span class="material-symbols-outlined text-[16px] text-primary" aria-hidden="true">{{ icon('schedule') }}</span>{{ $ceoMinutes }} minutes</span>
<span class="text-primary/40" aria-hidden="true">·</span>
<span class="inline-flex items-center gap-1"><span class="material-symbols-outlined text-[16px] text-primary" aria-hidden="true">{{ icon('payments') }}</span>{{ $ceoFee }}</span>
</p>
</div>
</div>
</div>
</article>
@endforeach
</div>
</div>
@endif
</div>
</section>

{{-- 2. Training at a glance --}}
<section class="bs-section bs-band bg-white">
<div class="bs-container grid grid-cols-1 items-center gap-10 lg:grid-cols-12 lg:gap-16">
<div class="lg:col-span-5 reveal">
<span class="kicker">{{ $section('glance')?->eyebrow ?: 'Our Track Record' }}</span>
<h2 class="h-serif mt-4">{!! $em($section('glance')?->heading ?: 'Training at a Glance') !!}</h2>
<dl class="mt-8 grid grid-cols-2 gap-3 md:gap-4">
<div class="rounded-[20px] bg-cream-warm p-5 md:p-6">
<dt class="sr-only">Batches completed</dt>
<dd class="stat-number font-serif text-[2.6rem] md:text-[3.2rem] leading-none text-primary" data-count-target="{{ $batchesDone }}">{{ $batchesDone }}</dd>
<dd class="mt-2 text-sm font-semibold text-on-surface">Batches successfully completed</dd>
</div>
<div class="rounded-[20px] bg-cream-warm p-5 md:p-6">
<dt class="sr-only">Students trained</dt>
<dd class="stat-number font-serif text-[2.6rem] md:text-[3.2rem] leading-none text-primary" data-count-target="{{ $studentsTrained }}" data-count-suffix="+">{{ $studentsTrained }}+</dd>
<dd class="mt-2 text-sm font-semibold text-on-surface">Students trained</dd>
</div>
</dl>
</div>
@if($glance->count())
<ul class="grid grid-cols-1 gap-3 sm:grid-cols-2 md:gap-4 lg:col-span-7 reveal-stagger">
@foreach($glance as $item)
<li class="flex items-center gap-4 rounded-[18px] border bs-hairline bg-background p-4 md:p-5 {{ $loop->last && $loop->count % 2 === 1 ? 'sm:col-span-2' : '' }}">
<span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-[14px] bg-primary/[0.08] text-primary">
<span class="material-symbols-outlined text-[22px]" aria-hidden="true">{{ $item->icon ?: 'check' }}</span>
</span>
<span class="text-[0.98rem] font-medium leading-snug text-on-surface">{{ $item->title }}</span>
</li>
@endforeach
</ul>
@endif
</div>
</section>

{{-- 3. Upcoming batches, with seat availability --}}
<section class="bs-section relative overflow-hidden scroll-mt-28" id="batches">
<div class="absolute inset-y-0 right-0 hidden w-[38%] lg:block" aria-hidden="true">
<img loading="lazy" decoding="async" src="{{ asset('assets/images/growing-chamber.webp') }}" alt="" class="h-full w-full object-cover"/>
<div class="absolute inset-0 bg-[#3a1d02]/75"></div>
</div>
<div class="bs-container relative grid grid-cols-1 items-center gap-10 lg:grid-cols-12 lg:gap-12">
<div class="lg:col-span-5 reveal">
<span class="kicker flex items-center gap-3"><span class="h-4 w-[3px] rounded-[999px] bg-primary" aria-hidden="true"></span>{{ $section('batches')?->eyebrow ?: 'Upcoming Training Batch' }}</span>
<h2 class="h-serif mt-4">{!! $em($section('batches')?->heading ?: 'Upcoming Batches') !!}</h2>
@if($section('batches')?->body)
<p class="sub mt-5">{{ $section('batches')->body }}</p>
@endif
<div class="mt-8 flex flex-col gap-3 sm:flex-row sm:flex-wrap">
<a href="#book" class="cta w-full sm:w-auto">{{ setting('training.book_seat_label') ?: 'Book Your Seat' }}</a>
<a href="{{ route('contact') }}" data-callback-open aria-controls="callbackModal" aria-haspopup="dialog" class="cta cta-ghost w-full sm:w-auto">Call Us Back</a>
</div>
</div>

<div class="lg:col-span-7 reveal-right">
<div class="rounded-[24px] border bs-hairline bg-white p-2 shadow-[0_32px_64px_-32px_rgba(28,28,26,0.35)] sm:p-3">
@if($batches->count())
<ul class="divide-y divide-primary/10">
@foreach($batches as $batch)
<li class="flex gap-4 p-4 sm:gap-5 md:p-5">
<div class="flex h-[72px] w-[68px] shrink-0 flex-col items-center justify-center rounded-[14px] bg-primary text-white sm:h-[96px] sm:w-[92px] sm:rounded-[18px]" aria-hidden="true">
<span class="font-serif text-[1.9rem] leading-none sm:text-[2.6rem]">{{ $batch->starts_on->format('d') }}</span>
<span class="mt-1 text-[0.68rem] font-bold uppercase tracking-[0.2em] sm:text-xs">{{ $batch->starts_on->format('M') }}</span>
</div>
<div class="min-w-0 flex-1">
<div class="flex flex-wrap items-center gap-x-3 gap-y-1.5">
<h3 class="font-serif text-[1.2rem] leading-snug text-on-surface sm:text-[1.4rem]">{{ $batch->name }} — {{ $batch->format_label }} Training</h3>
<span class="inline-flex items-center gap-1.5 rounded-[999px] px-2.5 py-1 text-[0.7rem] font-bold uppercase tracking-[0.08em] {{ $availabilityPill[$batch->availability] }}">
@if($batch->is_bookable)<span class="h-1.5 w-1.5 rounded-[999px] bg-current animate-pulse" aria-hidden="true"></span>@endif
{{ $batch->availability_label }}
</span>
</div>
<ul class="mt-2.5 flex flex-wrap gap-x-5 gap-y-1.5 text-sm text-on-surface-variant">
<li class="flex items-center gap-1.5"><span class="material-symbols-outlined text-[18px] text-primary" aria-hidden="true">{{ icon('calendar_month') }}</span>{{ $batch->date_label }}</li>
@if($batch->time_label)
<li class="flex items-center gap-1.5"><span class="material-symbols-outlined text-[18px] text-primary" aria-hidden="true">{{ icon('schedule') }}</span>{{ $batch->time_label }}</li>
@endif
@if($batch->location)
<li class="flex items-center gap-1.5"><span class="material-symbols-outlined text-[18px] text-primary" aria-hidden="true">{{ $batch->format === 'online' ? 'videocam' : 'location_on' }}</span>{{ $batch->location }}</li>
@endif
</ul>
<div class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:gap-5">
<div class="min-w-0 flex-1">
<div class="h-2 overflow-hidden rounded-[999px] bg-primary/10" role="img" aria-label="{{ $batch->seats_booked }} of {{ $batch->total_seats }} seats booked">
<span class="block h-full rounded-[999px] {{ $batch->availability === 'few' ? 'bg-primary-container' : ($batch->is_bookable ? 'bg-primary' : 'bg-on-surface-variant/40') }}" style="width: {{ $batch->filled_percent }}%"></span>
</div>
<p class="mt-1.5 text-[0.82rem] font-semibold text-on-surface">{{ $batch->seats_text }}</p>
</div>
@if($batch->is_bookable)
<a href="#book" data-book-batch="{{ $batch->id }}" class="cta cta-sm w-full shrink-0 sm:w-auto">Book this batch</a>
@endif
</div>
</div>
</li>
@endforeach
</ul>
@else
<div class="flex flex-col items-center px-6 py-12 text-center">
<span class="material-symbols-outlined text-[36px] text-primary/60" aria-hidden="true">{{ icon('event_upcoming') }}</span>
<p class="mt-3 font-serif text-[1.3rem] text-on-surface">{{ setting('training.no_batches_title') ?: 'New batch dates coming soon' }}</p>
<p class="mt-1 max-w-[36ch] text-sm text-on-surface-variant">{{ setting('training.no_batches_body') ?: 'Book your interest below and we will contact you as soon as the next batch opens.' }}</p>
</div>
@endif

{{-- Offers with no date and no seats, so each gets a tile of its own rather
     than a row in the dated list above. Edited as a training format on the
     Training admin screen. --}}
@foreach($undatedFormats as $offer)
<div class="m-1 flex flex-col gap-4 rounded-[20px] bg-cream-warm p-4 sm:m-2 sm:flex-row sm:items-center sm:gap-5 md:p-5">
<div class="flex h-[72px] w-[68px] shrink-0 flex-col items-center justify-center rounded-[14px] bg-tertiary text-white sm:h-[96px] sm:w-[92px] sm:rounded-[18px]" aria-hidden="true">
<span class="material-symbols-outlined text-[26px] sm:text-[32px]" data-weight="fill">{{ $offer->icon ?: 'school' }}</span>
@if($offer->duration_label)
<span class="mt-0.5 text-[0.6rem] font-bold uppercase tracking-[0.14em] sm:text-[0.66rem]">{{ $offer->duration_label }}</span>
@endif
</div>
<div class="min-w-0 flex-1">
<div class="flex flex-wrap items-center gap-x-3 gap-y-1.5">
<h3 class="font-serif text-[1.2rem] leading-snug text-on-surface sm:text-[1.4rem]">{{ $offer->title }}</h3>
@if($offer->time_label)
<span class="inline-flex items-center gap-1.5 rounded-[999px] bg-tertiary/10 px-2.5 py-1 text-[0.7rem] font-bold uppercase tracking-[0.08em] text-tertiary">{{ $offer->time_label }}</span>
@endif
</div>
<ul class="mt-2.5 flex flex-wrap gap-x-5 gap-y-1.5 text-sm text-on-surface-variant">
@if($offer->summary)
<li class="flex items-center gap-1.5"><span class="material-symbols-outlined text-[18px] text-primary" aria-hidden="true">{{ icon('timelapse') }}</span>{{ $offer->summary }}</li>
@endif
@if($offer->price_note)
<li class="flex items-center gap-1.5"><span class="material-symbols-outlined text-[18px] text-primary" aria-hidden="true">{{ icon('location_on') }}</span>{{ $offer->price_note }}</li>
@endif
</ul>
</div>
<div class="flex shrink-0 items-center justify-between gap-4 sm:flex-col sm:items-end sm:justify-center">
<span class="font-serif text-[1.7rem] leading-none text-primary sm:text-[1.9rem]">{{ $offer->formatted_price }}</span>
<a href="{{ route('contact') }}" data-ceo-call-open data-ceo-context="{{ $offer->title }}{{ $offer->duration_label ? ' ('.$offer->duration_label.')' : '' }}" aria-controls="ceoCallModal" aria-haspopup="dialog" class="cta cta-sm shrink-0">{{ $offer->cta_label ?: 'Enquire' }}</a>
</div>
</div>
@endforeach

<p class="flex items-center justify-center gap-2 border-t bs-hairline px-4 py-4 text-center text-[0.84rem] font-semibold text-on-surface">
<span class="material-symbols-outlined text-[19px] shrink-0 text-primary" data-weight="fill" aria-hidden="true">{{ icon('workspace_premium') }}</span>
All training programs issue a certificate
</p>
</div>
@if($nextBatch)
<p class="mt-3 flex items-center justify-end gap-1.5 text-[0.78rem] text-on-surface-variant lg:text-white/80">
<span class="material-symbols-outlined text-[15px]" aria-hidden="true">{{ icon('update') }}</span>
Seat availability updated {{ $batches->max('updated_at')->diffForHumans() }}
</p>
@endif
</div>
</div>
</section>

{{-- 4. What you will get: the modules (listed in the syllabus popup) --}}
@if($curriculum->count())
<section class="bs-section bs-band bg-cream-warm scroll-mt-28" id="curriculum">
<div class="bs-container">
<div class="mx-auto max-w-3xl text-center reveal">
<span class="kicker">{{ $section('modules')?->eyebrow ?: 'What You Will Get' }}</span>
<h2 class="h-serif mt-4">{!! $em($section('modules')?->heading ?: $moduleCount.'-Module Training Program') !!}</h2>
@if($section('modules')?->body)
<p class="sub mx-auto mt-5">{{ $section('modules')->body }}</p>
@endif
<div class="mt-8 flex flex-nowrap items-center justify-center gap-2.5 sm:gap-3">
<button type="button" data-modal-open="modulesModal" aria-controls="modulesModal" aria-haspopup="dialog" class="cta whitespace-nowrap max-sm:!gap-1.5 max-sm:!px-4 max-sm:!text-[0.66rem] max-sm:!tracking-[0.08em]">
<span class="material-symbols-outlined text-[18px] max-sm:text-[16px]" aria-hidden="true">{{ icon('list_alt') }}</span> <span class="sm:hidden">{{ setting('training.view_modules_short') ?: 'View Modules' }}</span><span class="hidden sm:inline">{{ setting('training.view_modules_label') ?: 'View Training Modules' }}</span>
</button>
<a href="#book" class="cta cta-ghost whitespace-nowrap max-sm:!px-4 max-sm:!text-[0.66rem] max-sm:!tracking-[0.08em]">{{ setting('training.book_seat_label') ?: 'Book Your Seat' }}</a>
</div>
</div>
</div>
</section>

<div class="site-modal" id="modulesModal" role="dialog" aria-modal="true" aria-labelledby="modulesTitle" aria-hidden="true" data-modal data-modal-generic>
<div class="site-modal-backdrop" data-modal-close></div>
<div class="site-modal-panel max-w-2xl">
<div class="flex justify-center pt-3 sm:hidden" aria-hidden="true"><span class="h-1 w-10 rounded-[999px] bg-outline-variant/70"></span></div>
<div class="flex items-start justify-between gap-4 px-6 pt-4 sm:px-8 sm:pt-8">
<div class="min-w-0">
<span class="kicker">{{ setting('training.syllabus_eyebrow') ?: 'Syllabus' }}</span>
<h2 id="modulesTitle" class="mt-2 font-serif text-[1.6rem] sm:text-[1.9rem] leading-tight text-on-surface">{{ $moduleCount }}-Module Training Program</h2>
</div>
<button type="button" class="-mr-2 -mt-1 flex h-10 w-10 shrink-0 items-center justify-center rounded-[999px] text-on-surface-variant transition-colors hover:bg-surface-container" data-modal-close aria-label="Close syllabus">
<span class="material-symbols-outlined" aria-hidden="true">{{ icon('close') }}</span>
</button>
</div>
<ol class="flex flex-col px-6 pb-[max(1.5rem,env(safe-area-inset-bottom))] pt-3 sm:px-8 sm:pb-8">
@foreach($curriculum as $module)
<li class="flex gap-4 border-b bs-hairline py-4 last:border-0 last:pb-0">
<span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-[999px] bg-primary/[0.08] font-serif text-[1.05rem] text-primary">{{ $loop->iteration }}</span>
<div class="min-w-0">
<h3 class="font-serif text-[1.15rem] leading-snug text-on-surface">{{ $module->title }}</h3>
@if($module->description)
<p class="mt-1 text-sm leading-relaxed text-on-surface-variant">{{ $module->description }}</p>
@endif
@if($module->duration_label)
<p class="mt-1 bs-label text-primary">{{ $module->duration_label }}</p>
@endif
</div>
</li>
@endforeach
</ol>
</div>
</div>
@endif

{{-- 5. Student experiences: hover-play clips, then two galleries beneath them.
     The section is NOT gated on $students alone — the admin is invited to delete
     the sample clips, and the galleries below must survive that. --}}
@php($studentSlider = $students->count() > 4)
<section class="bs-section" id="students">
<div class="bs-container">
<header class="mx-auto mb-10 max-w-2xl text-center md:mb-14 reveal">
<span class="kicker">{{ $section('students')?->eyebrow ?: 'Student Experiences' }}</span>
<h2 class="h-serif mt-4">{!! $em($section('students')?->heading ?: 'Hear From Our Students') !!}</h2>
@if($section('students')?->body)
<p class="sub mx-auto mt-5">{{ $section('students')->body }}</p>
@endif
</header>

@if($students->count())
<div @if($studentSlider) data-slider @endif class="reveal">
<ul @if($studentSlider) data-slider-track tabindex="0" role="region" aria-label="Student videos" @endif class="{{ $studentSlider ? 'scroll-row flex snap-x snap-mandatory scroll-px-5 md:scroll-px-0 -mx-5 px-5 md:mx-0 md:px-0' : 'grid grid-cols-2 lg:grid-cols-4' }} gap-3 md:gap-5">
@foreach($students as $student)
<li class="{{ $studentSlider ? 'snap-start shrink-0 w-[72%] sm:w-[calc((100%-0.75rem)/2)] md:w-[calc((100%-2.5rem)/3)] lg:w-[calc((100%-3.75rem)/4)]' : '' }} {{ ! $studentSlider && $students->count() === 3 && $loop->last ? 'col-span-2 lg:col-span-1 max-lg:mx-auto max-lg:w-[calc(50%-0.375rem)]' : '' }}">
<figure class="student-video group relative aspect-[4/5] overflow-hidden rounded-[22px] bg-cream-warm" data-student-video>
<img loading="lazy" decoding="async" src="{{ $student->thumbnail_url ?: asset('assets/images/kerala-indoor-saffron.webp') }}" alt="{{ $student->alt_text ?: $student->title }}" class="absolute inset-0 h-full w-full object-cover transition-transform duration-700 group-hover:scale-[1.03]"/>
@if($student->video_src)
<video class="absolute inset-0 h-full w-full object-cover opacity-0 transition-opacity duration-300" src="{{ $student->video_src }}" poster="{{ $student->thumbnail_url }}" muted loop playsinline preload="none" aria-hidden="true"></video>
@endif
<div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/75 via-black/10 to-transparent" aria-hidden="true"></div>
@if($student->video_src)
<button type="button" class="absolute right-3 top-3 flex h-10 w-10 items-center justify-center rounded-[999px] bg-white/90 text-primary transition-transform duration-300 group-hover:scale-110" data-student-video-toggle aria-label="Play {{ $student->title }}’s video">
<span class="material-symbols-outlined text-[22px]" data-weight="fill" aria-hidden="true" data-student-video-icon>{{ icon('play_arrow') }}</span>
</button>
@endif
<figcaption class="absolute inset-x-0 bottom-0 p-4 text-white md:p-5">
<span class="block font-serif text-[1.2rem] leading-tight md:text-[1.35rem]">{{ $student->title }}</span>
@if($student->category)
<span class="mt-1 flex items-center gap-1 text-[0.82rem] text-white/85"><span class="material-symbols-outlined text-[16px]" aria-hidden="true">{{ icon('location_on') }}</span>{{ $student->category }}</span>
@endif
</figcaption>
</figure>
</li>
@endforeach
</ul>
@if($studentSlider)
<div class="mt-8 flex items-center justify-center gap-4">
<button type="button" data-slider-prev class="flex h-11 w-11 items-center justify-center rounded-[999px] border border-primary/30 text-primary transition-colors hover:bg-primary hover:text-white disabled:pointer-events-none disabled:opacity-35" aria-label="Previous students"><span class="material-symbols-outlined" aria-hidden="true">{{ icon('chevron_left') }}</span></button>
<div data-slider-dots class="flex items-center gap-2"></div>
<button type="button" data-slider-next class="flex h-11 w-11 items-center justify-center rounded-[999px] border border-primary/30 text-primary transition-colors hover:bg-primary hover:text-white disabled:pointer-events-none disabled:opacity-35" aria-label="Next students"><span class="material-symbols-outlined" aria-hidden="true">{{ icon('chevron_right') }}</span></button>
</div>
@endif
</div>
@endif

{{-- 5a. Group photos — a separate layer under the clips. Real photos open in the
     page's own viewer (#imageLightbox), in their own lightbox group so prev/next
     never wanders into the previous-batches grid lower down the page.
     Placeholder tiles are plain figures with no trigger, so nothing opens empty. --}}
<div class="mt-14 border-t bs-hairline pt-12 md:mt-20 md:pt-16">
<div class="mb-6 flex items-center gap-4 md:mb-8 reveal" aria-hidden="true">
<span class="h-px flex-1 bg-primary/15"></span>
<span class="bs-label text-primary">{{ $section('student_photos')?->heading ?: 'Student Group Photos' }}</span>
<span class="h-px flex-1 bg-primary/15"></span>
</div>
<h3 class="sr-only">{{ $section('student_photos')?->heading ?: 'Student Group Photos' }}</h3>
<p class="mx-auto mb-8 max-w-2xl text-center text-[0.95rem] text-on-surface-variant reveal">{{ $section('student_photos')?->body ?: 'Group photographs from our previous training batches.' }}</p>
<ul class="grid grid-cols-2 gap-3 md:grid-cols-3 md:gap-5 lg:grid-cols-4 reveal-stagger">
@forelse($studentPhotos as $photo)
@php($studentPhotoCaption = collect([$photo->title, $photo->category])->filter()->implode(' · '))
<li>
<button type="button" class="bs-tile group aspect-[4/3] w-full text-left" data-lightbox-src="{{ $photo->image_url }}" data-lightbox-caption="{{ $studentPhotoCaption }}" data-lightbox-group="student-photos">
<img loading="lazy" decoding="async" src="{{ $photo->thumbnail_url }}" alt="{{ $photo->alt_text ?: ($photo->title ?: 'Training students group photo') }}"/>
@if($studentPhotoCaption)
<span class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/70 to-transparent p-3 pt-10 text-white md:p-4 md:pt-12">
<span class="block truncate text-[0.82rem] font-semibold md:text-sm">{{ $photo->title }}</span>
@if($photo->category)<span class="block truncate text-[0.72rem] text-white/80 md:text-xs">{{ $photo->category }}</span>@endif
</span>
@endif
<span class="absolute right-3 top-3 flex h-8 w-8 items-center justify-center rounded-[999px] bg-white/90 text-primary opacity-0 transition-opacity duration-300 group-hover:opacity-100 group-focus-visible:opacity-100" aria-hidden="true"><span class="material-symbols-outlined text-[18px]">{{ icon('zoom_in') }}</span></span>
</button>
</li>
@empty
@foreach(['kerala-indoor-saffron', 'growing-chamber', 'harvest-season', 'cultivation-process'] as $placeholder)
<li>
<figure class="bs-tile aspect-[4/3] w-full">
<img loading="lazy" decoding="async" src="{{ asset('assets/images/'.$placeholder.'.webp') }}" alt=""/>
<span class="absolute inset-0 bg-cream-warm/55" aria-hidden="true"></span>
<figcaption class="absolute inset-3 flex flex-col items-center justify-center gap-1.5 rounded-[14px] border border-dashed border-primary/35 bg-white/70 p-3 text-center">
<span class="material-symbols-outlined text-[22px] text-primary/70" aria-hidden="true">{{ icon('add_photo_alternate') }}</span>
<span class="bs-label !text-[0.6rem] text-primary">{{ setting('training.group_photo_label') ?: 'Group photo' }}</span>
<span class="text-[0.7rem] leading-tight text-on-surface-variant">{{ setting('training.placeholder_label') ?: 'Placeholder' }}</span>
</figcaption>
</figure>
</li>
@endforeach
@endforelse
</ul>
@unless($studentPhotos->count())
<p class="mt-5 text-center text-[0.82rem] text-on-surface-variant">{{ setting('training.no_batch_photos_message') ?: 'Real batch photographs will appear here once they are uploaded.' }}</p>
@endunless
</div>

{{-- 5b. Review videos — a second, deliberately different layer: landscape cards
     with audible playback, not the muted hover-play clips above. A pasted
     YouTube/Vimeo link opens in #videoLightbox; an uploaded file plays in place
     with native controls (.bs-tile::after is pointer-events:none, so they work). --}}
<div class="mt-14 border-t bs-hairline pt-12 md:mt-20 md:pt-16">
<div class="mb-6 flex items-center gap-4 md:mb-8 reveal" aria-hidden="true">
<span class="h-px flex-1 bg-primary/15"></span>
<span class="bs-label text-primary">{{ $section('student_reviews')?->heading ?: 'Student Review Videos' }}</span>
<span class="h-px flex-1 bg-primary/15"></span>
</div>
<h3 class="sr-only">{{ $section('student_reviews')?->heading ?: 'Student Review Videos' }}</h3>
<p class="mx-auto mb-8 max-w-2xl text-center text-[0.95rem] text-on-surface-variant reveal">{{ $section('student_reviews')?->body ?: 'Longer reviews recorded by students after completing their batch.' }}</p>
<ul class="grid grid-cols-1 gap-4 sm:grid-cols-2 md:gap-5 lg:grid-cols-3 reveal-stagger">
@forelse($studentReviews as $review)
<li>
<figure class="group flex h-full flex-col overflow-hidden rounded-[20px] border bs-hairline bg-white">
@if($review->embed_url)
<button type="button" class="bs-tile aspect-video w-full !rounded-none" data-video-embed="{{ $review->embed_url }}" data-video-title="{{ $review->title ?: 'Student review' }}">
<img loading="lazy" decoding="async" src="{{ $review->thumbnail_url }}" alt="{{ $review->alt_text ?: ($review->title ?: 'Student review video') }}"/>
<span class="absolute inset-0 bg-black/25 transition-colors duration-300 group-hover:bg-black/35" aria-hidden="true"></span>
<span class="absolute inset-0 flex items-center justify-center" aria-hidden="true">
<span class="flex h-14 w-14 items-center justify-center rounded-[999px] bg-white/90 text-primary transition-transform duration-300 group-hover:scale-110">
<span class="material-symbols-outlined ml-0.5 text-[30px]" data-weight="fill">{{ icon('play_arrow') }}</span>
</span>
</span>
</button>
@elseif($review->video_src)
<div class="bs-tile aspect-video !rounded-none">
<video class="h-full w-full object-cover" src="{{ $review->video_src }}" poster="{{ $review->thumbnail_url }}" controls playsinline preload="none" title="{{ $review->title ?: 'Student review video' }}"></video>
</div>
@else
<div class="bs-tile aspect-video !rounded-none">
<img loading="lazy" decoding="async" src="{{ $review->thumbnail_url ?: asset('assets/images/kerala-indoor-saffron.webp') }}" alt="{{ $review->alt_text ?: ($review->title ?: 'Student review') }}"/>
</div>
@endif
<figcaption class="flex flex-1 flex-col p-4 md:p-5">
<span class="font-serif text-[1.15rem] leading-snug text-on-surface md:text-[1.25rem]">{{ $review->title }}</span>
@if($review->category)
<span class="mt-1 flex items-center gap-1 text-[0.82rem] text-on-surface-variant"><span class="material-symbols-outlined text-[16px]" aria-hidden="true">{{ icon('location_on') }}</span>{{ $review->category }}</span>
@endif
@if($review->caption)
<p class="mt-2 text-sm leading-relaxed text-on-surface-variant">{{ $review->caption }}</p>
@endif
</figcaption>
</figure>
</li>
@empty
@foreach(['growing-chamber', 'cultivation-process', 'harvest-season'] as $placeholder)
<li>
<figure class="flex h-full flex-col overflow-hidden rounded-[20px] border border-dashed border-primary/30 bg-white">
<div class="bs-tile aspect-video !rounded-none">
<img loading="lazy" decoding="async" src="{{ asset('assets/images/'.$placeholder.'.webp') }}" alt=""/>
<span class="absolute inset-0 bg-cream-warm/55" aria-hidden="true"></span>
<span class="absolute inset-0 flex items-center justify-center" aria-hidden="true">
<span class="flex h-14 w-14 items-center justify-center rounded-[999px] border border-dashed border-primary/45 bg-white/80 text-primary/70">
<span class="material-symbols-outlined text-[26px]">{{ icon('videocam') }}</span>
</span>
</span>
</div>
<figcaption class="flex flex-1 flex-col p-4 md:p-5">
<span class="bs-label !text-[0.6rem] text-primary">{{ setting('training.review_video_label') ?: 'Review video' }}</span>
<span class="mt-1.5 font-serif text-[1.15rem] leading-snug text-on-surface">{{ setting('training.placeholder_label') ?: 'Placeholder' }}</span>
<p class="mt-1 text-sm leading-relaxed text-on-surface-variant">{{ setting('training.no_review_message') ?: 'A student review will play here once a video is added.' }}</p>
</figcaption>
</figure>
</li>
@endforeach
@endforelse
</ul>
</div>
</div>
</section>

{{-- 6. Upcoming affiliation --}}
@if($section('affiliation')?->heading)
<section class="bs-band bg-white py-10 md:py-12">
<div class="bs-container">
<div class="mx-auto flex max-w-4xl flex-col items-center gap-5 text-center md:flex-row md:gap-8 md:text-left reveal">
<span class="flex h-16 w-16 shrink-0 items-center justify-center rounded-[20px] bg-primary/[0.08] text-primary md:h-20 md:w-20">
<span class="material-symbols-outlined text-[34px] md:text-[40px]" aria-hidden="true">{{ icon('account_balance') }}</span>
</span>
<div class="min-w-0 flex-1">
<span class="kicker">{{ $section('affiliation')->eyebrow ?: 'Upcoming Affiliation' }}</span>
<h2 class="mt-2 font-serif text-[1.6rem] leading-tight text-on-surface md:text-[2rem]">{{ $section('affiliation')->heading }}</h2>
@if($section('affiliation')->body)
<p class="mt-2 text-on-surface-variant">{{ $section('affiliation')->body }}</p>
@endif
</div>
@if($section('affiliation')->cta_label)
<span class="inline-flex shrink-0 items-center gap-2 rounded-[999px] border border-primary/25 bg-cream-warm px-4 py-2 text-xs font-bold uppercase tracking-[0.14em] text-primary">
<span class="h-2 w-2 rounded-[999px] bg-primary-container animate-pulse" aria-hidden="true"></span>
{{ $section('affiliation')->cta_label }}
</span>
@endif
</div>
</div>
</section>
@endif

{{-- 7. Book your seat --}}
<section class="bs-section bs-band bg-cream-warm scroll-mt-28" id="book">
<div class="bs-container">
<header class="mx-auto mb-10 max-w-2xl text-center md:mb-12 reveal">
<span class="kicker">{{ $section('book')?->eyebrow ?: 'Reserve Your Place' }}</span>
<h2 class="h-serif mt-4">{!! $em($section('book')?->heading ?: 'Book Your Training Seat') !!}</h2>
@if($section('book')?->body)
<p class="sub mx-auto mt-5">{{ $section('book')->body }}</p>
@endif
</header>

<div class="grid grid-cols-1 gap-5 lg:grid-cols-12 lg:grid-rows-[1fr_auto] lg:gap-6">
{{-- Seat availability for every upcoming batch (first on phones, beside the form on
     desktop, where it stretches so the two cards end level with the form) --}}
<aside class="flex flex-col rounded-[24px] border bs-hairline bg-white p-6 md:p-7 lg:col-span-5 lg:col-start-8 lg:row-start-1" aria-labelledby="seatAvailabilityTitle">
<div class="flex items-center justify-between gap-3">
<h3 id="seatAvailabilityTitle" class="bs-label text-on-surface-variant">{{ setting('training.seat_availability_label') ?: 'Seat Availability' }}</h3>
<span class="inline-flex items-center gap-1.5 text-[0.72rem] font-bold uppercase tracking-[0.12em] text-tertiary">
<span class="relative flex h-2 w-2" aria-hidden="true"><span class="absolute inline-flex h-full w-full animate-ping rounded-[999px] bg-tertiary opacity-60"></span><span class="relative inline-flex h-2 w-2 rounded-[999px] bg-tertiary"></span></span>
Live
</span>
</div>
@if($batches->count())
<ul class="mt-5 flex flex-col divide-y divide-primary/10">
@foreach($batches as $seatBatch)
<li class="py-5 first:pt-0 last:pb-0">
<div class="flex items-start justify-between gap-4">
<div class="min-w-0">
<p class="flex flex-wrap items-center gap-x-2.5 gap-y-1">
<span class="font-serif text-[1.35rem] leading-tight text-on-surface">{{ $seatBatch->name }}</span>
<span class="inline-flex items-center gap-1 rounded-[999px] bg-primary/[0.08] px-2.5 py-0.5 text-[0.68rem] font-bold uppercase tracking-[0.1em] text-primary">
<span class="material-symbols-outlined text-[14px]" aria-hidden="true">{{ $seatBatch->format === 'online' ? 'videocam' : 'groups' }}</span>{{ $seatBatch->format_label }}
</span>
</p>
<p class="mt-1.5 text-sm text-on-surface-variant">{{ $seatBatch->date_label }}@if($seatBatch->time_label) · {{ $seatBatch->time_label }}@endif</p>
</div>
<p class="shrink-0 text-right">
@if($seatBatch->is_bookable)
<span class="block font-serif text-[2.5rem] leading-none {{ $seatBatch->availability === 'few' ? 'text-primary' : 'text-on-surface' }}">{{ $seatBatch->seats_left }}</span>
<span class="mt-1 block text-[0.72rem] font-bold uppercase tracking-[0.1em] text-on-surface">{{ Str::plural('Seat', $seatBatch->seats_left) }} left</span>
@else
<span class="block pt-1 text-[0.78rem] font-bold uppercase tracking-[0.1em] text-error">{{ $seatBatch->availability_label }}</span>
@endif
</p>
</div>
<div class="mt-3 h-2 overflow-hidden rounded-[999px] bg-primary/10" role="img" aria-label="{{ $seatBatch->seats_booked }} of {{ $seatBatch->total_seats }} seats booked">
<span class="block h-full rounded-[999px] {{ $seatBatch->availability === 'few' ? 'bg-primary-container' : ($seatBatch->is_bookable ? 'bg-primary' : 'bg-on-surface-variant/40') }}" style="width: {{ $seatBatch->filled_percent }}%"></span>
</div>
<p class="mt-1.5 text-[0.78rem] text-on-surface-variant">{{ $seatBatch->seats_booked }} of {{ $seatBatch->total_seats }} seats booked</p>
</li>
@endforeach
</ul>
<p class="mt-auto pt-6 text-[0.78rem] leading-relaxed text-on-surface-variant">Updated by our team as bookings are confirmed — {{ $batches->max('updated_at')->diffForHumans() }}.</p>
@else
<p class="mt-4 font-serif text-[1.35rem] leading-tight text-on-surface">{{ setting('training.no_open_batch') ?: 'No open batch right now' }}</p>
<p class="mt-1 text-sm text-on-surface-variant">{{ setting('training.send_anyway_note') ?: "Send the form anyway — we'll reserve you a place in the next batch." }}</p>
@endif
</aside>

{{-- The form --}}
<div class="rounded-[24px] border bs-hairline bg-white p-6 sm:p-8 md:p-10 lg:col-span-7 lg:col-start-1 lg:row-span-2 lg:row-start-1">
@include('partials.class-booking-form', ['prefix' => 'page', 'formats' => $formats, 'batches' => $batches, 'inline' => true])
</div>

{{-- Call us back --}}
<div class="flex flex-col rounded-[24px] bg-primary p-6 text-white md:p-7 lg:col-span-5 lg:col-start-8 lg:row-start-2">
<span class="material-symbols-outlined text-[30px] text-secondary-fixed" aria-hidden="true">{{ icon('phone_in_talk') }}</span>
<h3 class="mt-3 font-serif text-[1.5rem] leading-tight">{{ setting('training.callback_card_title') ?: 'Prefer to talk first?' }}</h3>
<p class="mt-2 text-sm leading-relaxed text-white/85">{{ setting('training.callback_card_body') ?: 'Leave your number and our team will call you to answer your questions before you book.' }}</p>
<div class="mt-6 flex flex-col gap-3 sm:flex-row lg:flex-col xl:flex-row">
<a href="{{ route('contact') }}" data-callback-open aria-controls="callbackModal" aria-haspopup="dialog" class="cta cta-light w-full xl:w-auto">Call Us Back</a>
@if($whatsapp?->url)
<a href="{{ $whatsapp->url }}" target="_blank" rel="noopener" class="cta cta-outline-light w-full xl:w-auto">{!! social_svg('whatsapp', 'w-4 h-4') !!} WhatsApp</a>
@elseif($phone)
<a href="tel:{{ preg_replace('/[^\d+]/', '', $phone) }}" class="cta cta-outline-light w-full xl:w-auto">{{ $phone }}</a>
@endif
</div>
</div>
</div>
</div>
</section>

{{-- 8. Certificate --}}
@if($course?->has_certification ?? true)
<section class="bs-section" id="certificate">
<div class="bs-container grid grid-cols-1 items-center gap-10 lg:grid-cols-12 lg:gap-16">
<div class="lg:col-span-5 reveal">
<span class="kicker">{{ $section('certificate')?->eyebrow ?: 'Certificate' }}</span>
<h2 class="h-serif mt-4">{!! $em($section('certificate')?->heading ?: 'Earn Your Training Certificate') !!}</h2>
<p class="sub mt-5">{{ $section('certificate')?->body ?: 'Every participant who successfully completes the training will receive an Indoor Saffron Cultivation Training Certificate.' }}</p>
<ul class="mt-6 flex flex-col gap-2.5 text-[0.98rem] text-on-surface">
@foreach(['Issued by Orhues on successful completion', 'Covers all '.$moduleCount.' training modules', 'Offline and online participants alike'] as $point)
<li class="flex items-start gap-2.5"><span class="material-symbols-outlined mt-0.5 text-[20px] text-primary" aria-hidden="true">{{ icon('verified') }}</span>{{ $point }}</li>
@endforeach
</ul>
</div>
<div class="lg:col-span-7 reveal-zoom">
@if($section('certificate')?->image_url)
<button type="button" class="block w-full overflow-hidden rounded-[20px] border bs-hairline bg-white p-2 shadow-[0_32px_64px_-32px_rgba(28,28,26,0.35)] sm:p-3" data-lightbox-src="{{ $section('certificate')->image_url }}" data-lightbox-caption="Sample training certificate">
<img loading="lazy" decoding="async" src="{{ $section('certificate')->image_url }}" alt="Sample Indoor Saffron Cultivation Training Certificate" class="w-full rounded-[14px]"/>
</button>
@else
{{-- Drawn sample until the real certificate artwork is uploaded. --}}
<div class="relative mx-auto aspect-[1.414/1] w-full max-w-[640px] overflow-hidden rounded-[18px] bg-white p-3 shadow-[0_32px_64px_-32px_rgba(28,28,26,0.35)] sm:p-4" role="img" aria-label="Sample Indoor Saffron Cultivation Training Certificate">
<div class="relative flex h-full flex-col items-center justify-center rounded-[12px] border-[3px] border-double border-primary/50 px-4 text-center sm:px-10">
<span class="pointer-events-none absolute inset-0 flex items-center justify-center font-serif text-[3.5rem] font-semibold tracking-[0.3em] text-primary/[0.06] -rotate-12 sm:text-[6rem]" aria-hidden="true">{{ setting('training.certificate.watermark') ?: 'SAMPLE' }}</span>
<img src="{{ brand_logo() }}" alt="" class="h-6 w-auto sm:h-9" loading="lazy"/>
<p class="mt-2 text-[0.5rem] font-bold uppercase tracking-[0.3em] text-primary sm:mt-4 sm:text-[0.7rem]">{{ setting('training.certificate.kicker') ?: 'Certificate of Completion' }}</p>
<p class="mt-1 font-serif text-[0.95rem] leading-tight text-on-surface sm:mt-3 sm:text-[1.7rem]">{{ setting('training.certificate.course_name') ?: 'Indoor Saffron Cultivation Training' }}</p>
<p class="mt-1 text-[0.5rem] text-on-surface-variant sm:mt-3 sm:text-xs">{{ setting('training.certificate.preamble') ?: 'This is to certify that' }}</p>
<p class="mt-0.5 font-serif text-[0.9rem] italic text-primary sm:mt-1 sm:text-[1.5rem]">{{ setting('training.certificate.name_placeholder') ?: 'Participant Name' }}</p>
<span class="mt-0.5 h-px w-1/2 bg-primary/30 sm:mt-1" aria-hidden="true"></span>
<p class="mt-1 max-w-[46ch] text-[0.45rem] leading-relaxed text-on-surface-variant sm:mt-3 sm:text-[0.72rem]">{{ str_replace('{modules}', $moduleCount, setting('training.certificate.body') ?: 'has successfully completed the {modules}-module training programme in indoor saffron cultivation conducted by Orhues, Thrissur, Kerala.') }}</p>
<div class="mt-2 flex w-full max-w-[80%] items-end justify-between sm:mt-6">
<span class="flex flex-col items-center gap-0.5"><span class="h-px w-12 bg-on-surface/30 sm:w-24"></span><span class="text-[0.4rem] uppercase tracking-[0.2em] text-on-surface-variant sm:text-[0.6rem]">{{ setting('training.certificate.date_label') ?: 'Date' }}</span></span>
<span class="flex h-7 w-7 items-center justify-center rounded-[999px] border-2 border-primary/40 text-primary sm:h-14 sm:w-14"><span class="material-symbols-outlined text-[14px] sm:text-[28px]" aria-hidden="true">{{ icon('workspace_premium') }}</span></span>
<span class="flex flex-col items-center gap-0.5"><span class="h-px w-12 bg-on-surface/30 sm:w-24"></span><span class="text-[0.4rem] uppercase tracking-[0.2em] text-on-surface-variant sm:text-[0.6rem]">{{ setting('training.certificate.signatory_label') ?: 'Director' }}</span></span>
</div>
</div>
</div>
@endif
</div>
</div>
</section>
@endif

{{-- 9. FAQ --}}
@if($faqs->count())
<section class="bs-section bs-band bg-white" id="faq">
<div class="bs-container grid grid-cols-1 gap-10 lg:grid-cols-12 lg:gap-16">
<div class="lg:col-span-4 reveal">
<span class="kicker">{{ $section('faq')?->eyebrow ?: 'FAQ' }}</span>
<h2 class="h-serif mt-4">{!! $em($section('faq')?->heading ?: 'Frequently Asked Questions') !!}</h2>
<p class="sub mt-5">{{ setting('training.faq_footnote') ?: "Can't find your answer? Our team is happy to talk it through." }}</p>
</div>
<div class="border-t bs-hairline lg:col-span-8 reveal">
@foreach($faqs as $faq)
<details class="faq-item border-b bs-hairline" name="class-faq" @if($loop->first) open @endif>
<summary class="flex items-center justify-between gap-5 py-5 md:py-6 px-1">
<span class="faq-q font-serif font-medium text-[1.08rem] md:text-[1.2rem] leading-snug text-on-surface transition-colors">{{ $faq->question }}</span>
<span class="faq-icon flex h-8 w-8 shrink-0 items-center justify-center rounded-[999px] bg-primary/[0.08] text-primary" aria-hidden="true">
<span class="material-symbols-outlined text-[20px]">{{ icon('add') }}</span>
</span>
</summary>
<div class="px-1 pb-6 pr-12 leading-relaxed text-on-surface-variant">{!! nl2br(e($faq->answer)) !!}</div>
</details>
@endforeach
</div>
</div>
</section>
@endif

{{-- 10. Previous batches --}}
<section class="bs-section scroll-mt-28" id="gallery">
<div class="bs-container">
<header class="mb-10 flex flex-col gap-6 md:mb-12 md:flex-row md:items-end md:justify-between reveal">
<div class="max-w-2xl">
<span class="kicker">{{ $section('gallery')?->eyebrow ?: 'Previous Batches' }}</span>
<h2 class="h-serif mt-4">{!! $em($section('gallery')?->heading ?: 'Moments From Our Training') !!}</h2>
</div>
<p class="flex flex-wrap items-center gap-2 md:justify-end">
<span class="inline-flex items-center gap-2 rounded-[999px] border border-primary/20 bg-white px-4 py-2 text-sm font-semibold text-on-surface"><span class="material-symbols-outlined text-[18px] text-primary" aria-hidden="true">{{ icon('school') }}</span>{{ $batchesDone }} Batches Completed</span>
<span class="inline-flex items-center gap-2 rounded-[999px] border border-primary/20 bg-white px-4 py-2 text-sm font-semibold text-on-surface"><span class="material-symbols-outlined text-[18px] text-primary" aria-hidden="true">{{ icon('groups') }}</span>{{ $studentsTrained }}+ Students Trained</span>
</p>
</header>
@if($batchGallery->count())
<div class="grid grid-cols-2 gap-3 md:grid-cols-3 md:gap-4 reveal-stagger">
@foreach($batchGallery as $photo)
@php($photoCaption = collect([$photo->title, $photo->category])->filter()->implode(' · '))
<button type="button" class="bs-tile group aspect-[4/3] text-left" data-lightbox-src="{{ $photo->image_url }}" data-lightbox-caption="{{ $photoCaption }}" data-lightbox-group="batches">
<img loading="lazy" decoding="async" src="{{ $photo->thumbnail_url }}" alt="{{ $photo->alt_text ?: ($photo->title ?: 'Training photo') }}"/>
@if($photoCaption)
<span class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/70 to-transparent p-3 pt-10 text-white md:p-4 md:pt-12">
<span class="block truncate text-[0.82rem] font-semibold md:text-sm">{{ $photo->title }}</span>
@if($photo->category)<span class="block truncate text-[0.72rem] text-white/80 md:text-xs">{{ $photo->category }}</span>@endif
</span>
@endif
<span class="absolute right-3 top-3 flex h-8 w-8 items-center justify-center rounded-[999px] bg-white/90 text-primary opacity-0 transition-opacity duration-300 group-hover:opacity-100 group-focus-visible:opacity-100" aria-hidden="true"><span class="material-symbols-outlined text-[18px]">{{ icon('zoom_in') }}</span></span>
</button>
@endforeach
</div>
@else
<p class="rounded-[20px] border border-dashed border-primary/25 bg-cream-warm/60 p-8 text-center text-on-surface-variant">{{ setting('training.no_photos_message') ?: 'Photos from our previous batches are coming soon.' }}</p>
@endif
</div>
</section>

{{-- 11. Final call to action --}}
<section class="bs-section bs-band bg-primary text-white !border-primary overflow-hidden relative" id="join">
<div class="pointer-events-none absolute inset-0" style="background:radial-gradient(60% 90% at 85% 10%, rgba(230,126,34,0.45), transparent 70%);" aria-hidden="true"></div>
<div class="bs-container relative">
<div class="mx-auto max-w-2xl text-center reveal">
<span class="kicker !text-secondary-fixed">{{ $section('final_cta')?->eyebrow ?: 'Join the Next Batch' }}</span>
<h2 class="h-serif mt-4 !text-white">{{ $section('final_cta')?->heading ?: 'Ready to Learn Indoor Saffron Cultivation?' }}</h2>
<p class="sub mx-auto mt-5 !text-white/85">{{ $section('final_cta')?->body ?: 'Join our upcoming training batch and learn the fundamentals of setting up and managing an indoor saffron cultivation system.' }}</p>
<div class="mt-9 flex flex-col items-center justify-center gap-3 sm:flex-row sm:flex-wrap sm:gap-4">
<a href="#batches" class="cta cta-outline-light w-full sm:w-auto">{{ setting('training.view_batch_label') ?: 'View Upcoming Batch' }}</a>
<a href="#book" class="cta cta-light w-full sm:w-auto">{{ setting('training.book_seat_label') ?: 'Book Your Seat' }}</a>
<a href="{{ route('contact') }}" data-callback-open aria-controls="callbackModal" aria-haspopup="dialog" class="cta cta-outline-light w-full sm:w-auto">Call Us Back</a>
</div>
</div>
</div>
</section>

</main>


{{-- Player for a student review that is a pasted YouTube/Vimeo link. --}}
@include('partials.video-lightbox')

{{-- Photo viewer for the student and batch galleries (main.js initImageLightbox). --}}
<div class="site-modal site-modal-video" id="imageLightbox" role="dialog" aria-modal="true" aria-label="Photo viewer" aria-hidden="true" data-modal data-image-lightbox>
<div class="site-modal-backdrop !bg-black/85" data-modal-close></div>
<div class="site-modal-panel site-modal-panel-video w-full max-w-5xl">
<div class="flex items-center justify-between gap-4 pb-3">
<p class="min-w-0 truncate text-sm text-white/80"><span data-lightbox-count class="mr-2 font-semibold text-white"></span><span data-lightbox-caption></span></p>
<button type="button" class="flex h-10 w-10 shrink-0 items-center justify-center rounded-[999px] bg-white/10 text-white transition-colors hover:bg-white hover:text-primary" data-modal-close aria-label="Close photo">
<span class="material-symbols-outlined" aria-hidden="true">{{ icon('close') }}</span>
</button>
</div>
<div class="relative flex items-center justify-center">
<img data-lightbox-img src="" alt="" class="max-h-[78svh] w-auto max-w-full rounded-[16px] object-contain"/>
<button type="button" class="absolute left-2 flex h-11 w-11 items-center justify-center rounded-[999px] bg-white/85 text-on-surface transition-colors hover:bg-white md:-left-16" data-lightbox-prev aria-label="Previous photo"><span class="material-symbols-outlined" aria-hidden="true">{{ icon('chevron_left') }}</span></button>
<button type="button" class="absolute right-2 flex h-11 w-11 items-center justify-center rounded-[999px] bg-white/85 text-on-surface transition-colors hover:bg-white md:-right-16" data-lightbox-next aria-label="Next photo"><span class="material-symbols-outlined" aria-hidden="true">{{ icon('chevron_right') }}</span></button>
</div>
</div>
</div>
@endsection
