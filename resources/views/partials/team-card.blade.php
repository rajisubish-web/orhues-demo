{{-- One team member (Team page + Our Story). Expects $member. --}}
@php($socialIcons = ['instagram' => 'photo_camera', 'linkedin' => 'business', 'twitter' => 'share', 'facebook' => 'groups', 'youtube' => 'play_circle'])
<article class="bs-card flex h-full flex-col overflow-hidden">
<div class="bs-tile !rounded-none aspect-[4/3] sm:aspect-square">
@if($member->photo_url)
<img loading="lazy" decoding="async" alt="{{ $member->name }}" src="{{ $member->photo_url }}"/>
@else
<span class="flex h-full w-full items-center justify-center bg-primary/[0.06]"><span class="material-symbols-outlined text-6xl text-primary/30" aria-hidden="true">{{ icon('person') }}</span></span>
@endif
</div>
<div class="flex flex-1 flex-col p-5 md:p-6">
<h3 class="font-serif text-[1.4rem] leading-snug text-on-surface">{{ $member->name }}</h3>
<p class="mt-1 bs-label text-primary">{{ $member->role }}</p>
@if($member->bio)
<p class="mt-3 flex-1 text-[0.95rem] leading-relaxed text-on-surface-variant">{{ $member->bio }}</p>
@endif
@if($member->socials)
<div class="mt-5 flex gap-2 border-t bs-hairline pt-5">
@foreach($member->socials as $platform => $url)
<a href="{{ $url }}" target="_blank" rel="noopener noreferrer" class="inline-flex h-10 w-10 items-center justify-center rounded-[999px] border border-primary/20 text-primary transition-colors hover:bg-primary hover:text-white" aria-label="{{ $member->name }} on {{ ucfirst($platform) }}">
<span class="material-symbols-outlined text-[20px]" aria-hidden="true">{{ $socialIcons[$platform] ?? 'link' }}</span>
</a>
@endforeach
</div>
@endif
</div>
</article>
