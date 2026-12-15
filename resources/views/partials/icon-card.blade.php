{{-- Flat card: icon top-left, generous space, then title and description.
     Used for Technology and Infrastructure. Expects $card (FeatureCard). --}}
<article class="icon-card bs-card flex h-full flex-col p-6 md:p-7 {{ $class ?? '' }}">
<span class="icon-dot flex h-12 w-12 shrink-0 items-center justify-center rounded-[999px] bg-primary/[0.08] text-primary">
<span class="material-symbols-outlined text-[24px]" aria-hidden="true">{{ $card->icon ?: 'eco' }}</span>
</span>
<h3 class="mt-10 md:mt-12 font-serif text-[1.45rem] leading-snug text-on-surface">{{ $card->title }}</h3>
@if($card->description)
<p class="mt-2.5 leading-relaxed text-on-surface-variant">{{ $card->description }}</p>
@endif
</article>
