<?php
$copyright = str_replace('{year}', date('Y'), setting('legal.copyright', '© ' . date('Y') . ' orhues. All Rights Reserved.'));
$brandName = setting('brand.name', 'Orhues');
$phone = setting('contact.phone', '+91 0000 000 000');
$email = setting('contact.email', 'hello@orhues.com');

// Discover mirrors the header, with Media's dropdown (Blog, Press Release, Gallery)
// laid out as separate links since the footer has no dropdowns.
$discoverLinks = $headerLinks->flatMap(fn ($link) => $link->route_name === 'media'
    ? collect($link->children())->map(fn (array $child) => ['label' => $child['label'], 'url' => $child['url']])
    : [['label' => $link->label, 'url' => $link->resolved_url]]);

// The Services dropdown's own items, now rows rather than a PHP constant.
$serviceLinks = collect($headerLinks->firstWhere('route_name', 'services')?->children() ?? [])
    ->map(fn (array $child) => ['label' => $child['label'], 'url' => $child['url']]);
?>
<footer class="relative mt-16 md:mt-24 overflow-hidden rounded-t-[2rem] md:rounded-t-[3.5rem] bg-gradient-to-b from-white to-cream-warm border-t bs-hairline text-on-surface">
<div class="pointer-events-none absolute inset-x-0 top-0 h-64" style="background:radial-gradient(60% 100% at 50% 0%, rgba(230,126,34,0.12), transparent 70%);" aria-hidden="true"></div>
<div class="bs-container relative">

{{-- Brand block: logo, statement, socials, all centred --}}
<div class="flex flex-col items-center text-center pt-14 md:pt-20 pb-12 md:pb-14 border-b bs-hairline">
<a href="{{ route('home') }}" aria-label="{{ $brandName }} home" class="reveal">
<img alt="{{ $brandName }} logo" class="h-20 md:h-24 w-auto object-contain" src="{{ brand_logo() }}" loading="lazy" decoding="async"/>
</a>
<p class="mt-6 md:mt-7 max-w-[62rem] font-serif font-light text-[1.3rem] sm:text-[1.5rem] lg:text-[1.75rem] leading-[1.35] text-on-surface reveal stagger-1">{{ setting('brand.description', 'Premium saffron cultivated in Thrissur, Kerala. Delivering exceptional quality, authentic products, and expert indoor saffron cultivation training.') }}</p>
@if($socialLinks->count())
<div class="mt-7 flex flex-wrap justify-center gap-2.5 reveal stagger-2">
@foreach($socialLinks as $social)
<a aria-label="{{ $social->label ?: $social->platform }}" target="_blank" rel="noopener" class="w-10 h-10 rounded-[999px] border border-primary/20 text-primary/80 flex items-center justify-center hover:bg-primary hover:text-white hover:border-primary transition-colors" href="{{ $social->url }}">
{!! social_svg($social->icon ?? $social->platform, 'w-[18px] h-[18px]') ?? '<span class="material-symbols-outlined text-[18px]">'.e($social->icon ?: 'link').'</span>' !!}
</a>
@endforeach
</div>
@endif
</div>

{{-- Link columns: Shop · Our Services · Discover · Legal · Contact.
     On desktop they spread edge to edge across the container. --}}
<div class="grid gap-10 sm:grid-cols-2 lg:flex lg:justify-between lg:gap-8 py-12 md:py-14">
@if($footerProducts->count())
<div>
<h4 class="bs-label text-primary/80 mb-5">{{ setting('footer.shop_heading') ?: 'Shop' }}</h4>
<ul class="space-y-3 text-[0.95rem] text-on-surface-variant">
@foreach($footerProducts as $product)
<li><a class="hover:text-primary transition-colors" href="{{ route('shop.show', $product) }}">{{ $product->name }}</a></li>
@endforeach
</ul>
</div>
@endif
@if($serviceLinks->count())
<div>
<h4 class="bs-label text-primary/80 mb-5">{{ setting('footer.services_heading') ?: 'Our Services' }}</h4>
<ul class="space-y-3 text-[0.95rem] text-on-surface-variant">
@foreach($serviceLinks as $service)
<li><a class="hover:text-primary transition-colors" href="{{ $service['url'] }}">{{ $service['label'] }}</a></li>
@endforeach
</ul>
</div>
@endif
<div>
<h4 class="bs-label text-primary/80 mb-5">{{ setting('footer.discover_heading') ?: 'Discover' }}</h4>
<ul class="space-y-3 text-[0.95rem] text-on-surface-variant">
@foreach($discoverLinks as $link)
<li><a class="hover:text-primary transition-colors" href="{{ $link['url'] }}">{{ $link['label'] }}</a></li>
@endforeach
</ul>
</div>
@if($footerLegalLinks->count())
<div>
<h4 class="bs-label text-primary/80 mb-5">{{ setting('footer.legal_heading') ?: 'Legal' }}</h4>
<ul class="space-y-3 text-[0.95rem] text-on-surface-variant">
@foreach($footerLegalLinks as $link)
<li><a class="hover:text-primary transition-colors" href="{{ $link->resolved_url }}">{{ $link->label }}</a></li>
@endforeach
</ul>
</div>
@endif
<div>
<h4 class="bs-label text-primary/80 mb-5">{{ setting('footer.contact_heading', 'Contact') }}</h4>
<ul class="space-y-3 text-[0.95rem] text-on-surface-variant">
<li class="flex items-start gap-2.5"><span class="material-symbols-outlined text-[18px] text-primary/60 mt-0.5">{{ icon('location_on') }}</span><span>{{ setting('contact.address_line_1', 'Thrissur, Kerala,') }}<br>{{ setting('contact.address_line_2', 'India') }}</span></li>
<li class="flex items-center gap-2.5"><span class="material-symbols-outlined text-[18px] text-primary/60">{{ icon('call') }}</span><a class="hover:text-primary transition-colors" href="tel:{{ preg_replace('/[^\d+]/', '', $phone) }}">{{ $phone }}</a></li>
<li class="flex items-center gap-2.5 min-w-0"><span class="material-symbols-outlined text-[18px] text-primary/60">{{ icon('mail') }}</span><a class="hover:text-primary transition-colors break-all" href="mailto:{{ $email }}">{{ $email }}</a></li>
<li class="flex items-center gap-2.5"><span class="material-symbols-outlined text-[18px] text-primary/60">{{ icon('schedule') }}</span><span>{{ setting('contact.business_hours', 'Mon-Sat, 9AM-6PM') }}</span></li>
</ul>
</div>
</div>

{{-- Bottom bar --}}
<div class="border-t bs-hairline py-7 flex flex-col md:flex-row md:items-center md:justify-between gap-3 text-xs text-on-surface-variant/80 text-center md:text-left">
<div>{{ $copyright }}</div>
<div>{{ setting('legal.tagline', 'Crafted with Passion in Kerala') }}</div>
</div>
</div>
</footer>
