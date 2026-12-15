{{-- One testimonial (home Voices + Testimonials page). Expects $testimonial; optional $class. --}}
@php($rating = max(0, min(5, (int) $testimonial->rating)))
<figure class="bs-card flex h-full flex-col p-6 md:p-7 {{ $class ?? '' }}">
@if($rating)
<div class="text-secondary tracking-[2px]" aria-label="{{ $rating }} out of 5 stars">{{ str_repeat('★', $rating) }}</div>
@endif
<blockquote class="mt-3 flex-1 leading-relaxed text-on-surface/85">“{{ $testimonial->quote }}”</blockquote>
<figcaption class="mt-6 flex items-center gap-3 border-t bs-hairline pt-5">
<span class="flex h-11 w-11 shrink-0 items-center justify-center overflow-hidden rounded-[999px] bg-primary-fixed/60">
@if($testimonial->avatar_url)
<img loading="lazy" decoding="async" alt="{{ $testimonial->name }}" class="h-full w-full object-cover" src="{{ $testimonial->avatar_url }}"/>
@else
<span class="font-serif text-lg text-primary">{{ \Illuminate\Support\Str::of($testimonial->name)->substr(0, 1)->upper() }}</span>
@endif
</span>
<span class="min-w-0">
<span class="block font-semibold text-[0.95rem] text-on-surface">{{ $testimonial->name }}</span>
@if($testimonial->role)
<span class="block text-xs text-on-surface-variant">{{ $testimonial->role }}</span>
@endif
</span>
</figcaption>
</figure>
