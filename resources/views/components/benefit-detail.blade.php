@php
    $benefitImage   = $benefit->image_src ?: asset('assets/images/saffron-threads.webp');
    $bodyParagraphs = $benefit->body
        ? array_values(array_filter(array_map('trim', preg_split('/\R\s*\R/', $benefit->body))))
        : [];
    $ritualSteps    = $benefit->ritual_steps ?: [];

    $heroSection      = $pageSections?->get('hero');
    $whyMatters       = $pageSections?->get('why_matters');
    $dailyRitual      = $pageSections?->get('daily_ritual');
    $puritySection    = $pageSections?->get('purity');
    $relatedSection   = $pageSections?->get('related');
    $closingSection   = $pageSections?->get('closing');

    $purityImage      = $puritySection?->image_url ?: asset('assets/images/kerala-indoor-saffron.webp');
    $purityBody       = $benefit->purity_note ?: $puritySection?->body;
    $closingHeading   = $closingSection?->heading
        ? str_replace([':title', '{title}'], $benefit->title, $closingSection->heading)
        : 'Begin Your '.$benefit->title.' Ritual Today';
@endphp

<main class="pt-[80px] lg:pt-[96px]">

<x-page-hero
    :image="$benefitImage"
    :alt="$benefit->title"
    :title="$benefit->title"
    :subtitle="$benefit->description"
    :crumbs="[setting('benefit_detail.breadcrumb_benefits', 'Benefits') => route('benefits'), $benefit->title => null]">
<div class="mt-8 flex flex-col sm:flex-row items-center justify-center gap-3">
<a href="{{ $heroSection?->cta_url ?: route('shop') }}" class="cta cta-light w-full sm:w-auto">{{ $heroSection?->cta_label ?: 'Shop Pure Saffron' }}</a>
<a href="{{ route('benefits') }}" class="cta cta-outline-light w-full sm:w-auto">{{ setting('benefit_detail.back_label', 'Back to all benefits') }}</a>
</div>
</x-page-hero>

{{-- Key highlights --}}
@if($highlightCards->count())
<section class="bs-container mt-10 md:mt-14">
<ul class="grid grid-cols-2 gap-3 md:gap-5 md:grid-cols-{{ min(4, $highlightCards->count()) }} reveal-stagger">
@foreach($highlightCards as $highlight)
<li class="bs-card flex flex-col items-start p-5 md:p-6">
<span class="material-symbols-outlined text-[26px] text-primary" aria-hidden="true">{{ $highlight->icon ?: 'science' }}</span>
<span class="mt-3 font-serif text-[1.35rem] md:text-[1.6rem] leading-tight text-on-surface">{{ $highlight->title }}</span>
<span class="mt-1 text-sm text-on-surface-variant">{{ $highlight->description }}</span>
</li>
@endforeach
</ul>
</section>
@endif

{{-- Why it matters --}}
@if(count($bodyParagraphs))
<section class="bs-section" id="why-it-matters">
<div class="bs-container grid items-center gap-10 lg:grid-cols-2 lg:gap-16">
<div class="bs-tile aspect-[4/3] md:aspect-[16/10] lg:aspect-[4/5] reveal-zoom">
<img loading="lazy" decoding="async" alt="{{ $benefit->title }} — premium saffron close-up" src="{{ $benefitImage }}"/>
</div>
<div class="reveal-right">
<span class="kicker">{{ $whyMatters?->eyebrow ?: 'Why It Matters' }}</span>
<h2 class="h-serif mt-4">{{ $whyMatters?->heading ?: 'A Quiet Defense, Brewed by Nature' }}</h2>
<div class="mt-6 space-y-4 leading-relaxed text-on-surface-variant">
@foreach($bodyParagraphs as $paragraph)
<p>{{ $paragraph }}</p>
@endforeach
</div>
@if($benefit->quote_text)
<blockquote class="mt-8 border-l-2 border-primary pl-5 font-serif italic text-[1.35rem] leading-snug text-on-surface">&ldquo;{{ $benefit->quote_text }}&rdquo;</blockquote>
@endif
</div>
</div>
</section>
@endif

{{-- Daily ritual --}}
@if(count($ritualSteps))
<section class="bs-section bs-band bg-white" id="ritual">
<div class="bs-container">
<header class="mx-auto mb-10 md:mb-14 max-w-2xl text-center reveal">
<span class="kicker">{{ $dailyRitual?->eyebrow ?: 'A Daily Ritual' }}</span>
<h2 class="h-serif mt-4">{{ $dailyRitual?->heading ?: 'Three Quiet Ways to Begin' }}</h2>
</header>
<ol class="grid grid-cols-1 gap-4 md:gap-5 sm:grid-cols-2 lg:grid-cols-3 reveal-stagger">
@foreach($ritualSteps as $i => $step)
<li class="icon-card bs-card flex h-full flex-col p-6 md:p-7 {{ $loop->last && $loop->count % 2 === 1 ? 'sm:col-span-2 lg:col-span-1' : '' }}">
<span class="icon-dot flex h-12 w-12 items-center justify-center rounded-[999px] bg-primary/[0.08] font-serif text-[1.4rem] text-primary">{{ $i + 1 }}</span>
<h3 class="mt-8 font-serif text-[1.4rem] leading-snug text-on-surface">{{ $step['title'] ?? '' }}</h3>
<p class="mt-2.5 flex-1 leading-relaxed text-on-surface-variant">{{ $step['description'] ?? '' }}</p>
@if(!empty($step['meta']))
<span class="mt-5 bs-label text-primary">{{ $step['meta'] }}</span>
@endif
</li>
@endforeach
</ol>
</div>
</section>
@endif

{{-- Purity --}}
@if($puritySection || $purityBody)
<section class="bs-section" id="purity">
<div class="bs-container">
<div class="bs-tile flex min-h-[420px] items-center reveal-clip">
<img loading="lazy" decoding="async" alt="Kerala indoor saffron cultivation" class="hero-parallax absolute inset-0 -z-10" src="{{ $purityImage }}"/>
<div class="absolute inset-0 -z-10 bg-gradient-to-r from-black/75 via-black/55 to-black/20" aria-hidden="true"></div>
<div class="w-full max-w-xl px-6 py-14 md:px-12 md:py-20 text-white">
<span class="kicker !text-secondary-fixed">{{ $puritySection?->eyebrow ?: 'Why Purity Matters' }}</span>
<h2 class="h-serif mt-4 !text-white">{{ $puritySection?->heading ?: 'The Benefit Is Only as Good as the Saffron That Holds It' }}</h2>
@if($purityBody)
<p class="sub mt-5 !text-white/85">{{ $purityBody }}</p>
@endif
<a class="cta cta-light mt-8" href="{{ $puritySection?->cta_url ?: route('heritage') }}">{{ $puritySection?->cta_label ?: 'Visit Our Farms' }}</a>
</div>
</div>
</div>
</section>
@endif

{{-- Related benefits --}}
@if($relatedBenefits->count())
<section class="bs-section bs-band bg-surface-container-low" id="related">
<div class="bs-container">
<header class="mb-8 md:mb-10 flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 reveal">
<div>
<span class="kicker">{{ $relatedSection?->eyebrow ?: 'Explore More' }}</span>
<h2 class="h-serif mt-4">{{ $relatedSection?->heading ?: 'Related Benefits of Saffron' }}</h2>
</div>
<a class="cta cta-ghost cta-sm self-start sm:self-auto" href="{{ route('benefits') }}">{{ $relatedSection?->cta_label ?: 'All Benefits' }}</a>
</header>
<div class="grid grid-cols-1 gap-4 md:gap-5 sm:grid-cols-2 lg:grid-cols-3 reveal-stagger">
@foreach($relatedBenefits as $related)
<a href="{{ $related->slug ? route('benefit.show', $related->slug) : route('benefits') }}" class="icon-card group bs-card flex h-full flex-col p-6 md:p-7 {{ $loop->last && $loop->count % 2 === 1 ? 'sm:col-span-2 lg:col-span-1' : '' }}">
<span class="icon-dot flex h-12 w-12 items-center justify-center rounded-[999px] bg-primary/[0.08] text-primary">
<span class="material-symbols-outlined text-[24px]" aria-hidden="true">{{ $related->icon ?: 'spa' }}</span>
</span>
<h3 class="mt-8 font-serif text-[1.4rem] leading-snug text-on-surface transition-colors group-hover:text-primary">{{ $related->title }}</h3>
@if($related->description)
<p class="mt-2.5 flex-1 leading-relaxed text-on-surface-variant">{{ $related->description }}</p>
@endif
<span class="mt-5 inline-flex items-center gap-1.5 text-sm font-semibold text-primary">
{{ setting('benefit_detail.related_card_cta', 'Read more') }}
<span class="material-symbols-outlined text-[18px] transition-transform duration-300 group-hover:translate-x-1" aria-hidden="true">{{ icon('arrow_forward') }}</span>
</span>
</a>
@endforeach
</div>
</div>
</section>
@endif

{{-- Closing --}}
<section class="bs-section" id="closing">
<div class="bs-container">
<div class="mx-auto max-w-2xl text-center reveal">
<h2 class="h-serif">{{ $closingHeading }}</h2>
<div class="mt-9 flex flex-col sm:flex-row items-center justify-center gap-3 sm:gap-4">
<a class="cta w-full sm:w-auto" href="{{ $closingSection?->cta_url ?: route('shop') }}">{{ $closingSection?->cta_label ?: 'Shop Pure Saffron' }}</a>
<a class="cta cta-ghost w-full sm:w-auto" href="{{ route('benefits') }}">{{ setting('benefit_detail.closing_secondary_label', 'All Benefits') }}</a>
</div>
</div>
</div>
</section>

</main>
