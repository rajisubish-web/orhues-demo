@php($brandName = setting('brand.name', 'Orhues'))
@php($contactLink = $headerLinks->firstWhere('route_name', 'contact'))
@php($menuLinks = $headerLinks->reject(fn ($link) => $link->route_name === 'contact'))
@php($phone = setting('contact.phone'))
<header id="main-nav" class="site-nav fixed top-0 inset-x-0 z-50">
<div class="bs-container h-[80px] lg:h-[96px] flex items-center justify-between gap-4 lg:grid lg:grid-cols-[auto_1fr_auto] lg:gap-6">
<a class="flex items-center shrink-0 justify-self-start" href="{{ route('home') }}" aria-label="{{ $brandName }} home">
<img alt="{{ $brandName }} logo" class="nav-logo h-[60px] lg:h-[84px] w-auto object-contain" src="{{ brand_logo() }}"/>
</a>

<nav class="hidden lg:flex lg:self-stretch items-stretch justify-center gap-4 xl:gap-8" aria-label="Primary">
@foreach($menuLinks as $link)
@if($link->hasChildren())
@php($children = $link->children())
@php($panelId = 'nav-dd-'.$link->route_name)
<div class="nav-dd">
@if(\Illuminate\Support\Facades\Route::has($link->route_name))
{{-- Hover opens the list; clicking the label opens the listing page. --}}
<a class="nav-link inline-flex items-center {{ $link->isCurrent() ? 'is-active' : '' }}" href="{{ $link->resolved_url }}" data-dd-toggle aria-haspopup="true" aria-expanded="false" aria-controls="{{ $panelId }}" @if(request()->routeIs($link->route_name)) aria-current="page" @endif>
{{ $link->label }}<span class="material-symbols-outlined nav-dd-caret" aria-hidden="true">{{ icon('expand_more') }}</span>
</a>
@else
<button type="button" class="nav-link inline-flex items-center {{ $link->isCurrent() ? 'is-active' : '' }}" data-dd-toggle aria-haspopup="true" aria-expanded="false" aria-controls="{{ $panelId }}">
{{ $link->label }}<span class="material-symbols-outlined nav-dd-caret" aria-hidden="true">{{ icon('expand_more') }}</span>
</button>
@endif
<div class="nav-dd-panel" id="{{ $panelId }}">
<ul class="nav-dd-list">
@foreach($children as $child)
<li><a class="nav-dd-item" href="{{ $child['url'] }}" @if($child['current']) aria-current="page" @endif>{{ $child['label'] }}<span class="material-symbols-outlined" aria-hidden="true">{{ icon('arrow_forward') }}</span></a></li>
@endforeach
</ul>
</div>
</div>
@else
<a class="nav-link self-center {{ $link->isCurrent() ? 'is-active' : '' }}" href="{{ $link->resolved_url }}" @if($link->isCurrent()) aria-current="page" @endif>{{ $link->label }}</a>
@endif
@endforeach
</nav>

<div class="flex items-center justify-self-end gap-1.5 sm:gap-2">
@if($contactLink)
<a href="{{ $contactLink->resolved_url }}" class="cta cta-sm hidden lg:inline-flex" @if($contactLink->isCurrent()) aria-current="page" @endif>{{ $contactLink->label }}</a>
@endif
<button type="button" data-enquiry-open aria-controls="enquiryModal" aria-haspopup="dialog" aria-label="Book a training seat" title="Book a training seat" class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-[999px] border border-primary/30 text-primary transition-colors hover:bg-primary hover:text-white">
<span class="material-symbols-outlined text-[22px]" aria-hidden="true">{{ icon('contact_support') }}</span>
</button>
<button type="button" data-cart-toggle aria-controls="cartSidebar" aria-label="Open cart" class="relative inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-[999px] border border-primary/30 text-primary transition-colors hover:bg-primary hover:text-white">
<span class="material-symbols-outlined text-[22px]" aria-hidden="true">{{ icon('shopping_bag') }}</span>
<span data-cart-count data-empty="true" class="nav-cart-count absolute -right-1 -top-1 inline-flex h-5 min-w-5 items-center justify-center rounded-[999px] bg-primary-container px-1 text-[0.66rem] font-bold leading-none text-white" aria-hidden="true">0</span>
</button>
<button type="button" aria-controls="mobile-menu" aria-expanded="false" aria-label="Open menu" class="lg:hidden -mr-2 inline-flex h-11 w-11 items-center justify-center rounded-[999px] text-on-surface hover:text-primary transition-colors" id="hamburger-btn">
<span class="material-symbols-outlined text-[28px]" aria-hidden="true">{{ icon('menu') }}</span>
</button>
</div>
</div>
<span class="scroll-progress" aria-hidden="true"></span>
</header>

{{-- Mobile / tablet drawer --}}
<div class="mobile-menu-hidden fixed inset-0 z-[60] lg:hidden" id="mobile-menu" aria-hidden="true" role="dialog" aria-modal="true" aria-label="Site menu">
<div class="menu-overlay absolute inset-0 bg-on-surface/40 backdrop-blur-sm" data-menu-close></div>
<div class="menu-panel absolute right-0 top-0 h-full w-[86%] max-w-sm bg-white flex flex-col overflow-y-auto">
<div class="flex items-center justify-between px-6 h-[80px] border-b bs-hairline shrink-0">
<a class="flex items-center" href="{{ route('home') }}">
<img alt="{{ $brandName }} logo" class="h-12 w-auto object-contain" src="{{ brand_logo() }}"/>
</a>
<button type="button" class="-mr-2 inline-flex h-11 w-11 items-center justify-center text-on-surface hover:text-primary transition-colors" id="mobile-menu-close" data-menu-close aria-label="Close menu">
<span class="material-symbols-outlined text-[26px]" aria-hidden="true">{{ icon('close') }}</span>
</button>
</div>
<nav class="flex flex-col px-6 py-5 flex-1" aria-label="Mobile">
@foreach($headerLinks as $link)
@if($link->hasChildren())
<details class="m-acc border-b bs-hairline" @if($link->isCurrent()) open @endif>
<summary class="flex items-center justify-between py-3.5 font-serif text-2xl {{ $link->isCurrent() ? 'text-primary italic' : 'text-on-surface' }}">
<span>{{ $link->label }}</span>
<span class="material-symbols-outlined m-acc-icon text-[22px] opacity-50" aria-hidden="true">{{ icon('expand_more') }}</span>
</summary>
<ul class="pb-3 pl-1 space-y-0.5">
@if(\Illuminate\Support\Facades\Route::has($link->route_name))
<li><a class="flex items-center justify-between py-2.5 text-[0.95rem] font-semibold text-primary" href="{{ $link->resolved_url }}">View all {{ \Illuminate\Support\Str::lower($link->label) }}<span class="material-symbols-outlined text-[18px]" aria-hidden="true">{{ icon('arrow_forward') }}</span></a></li>
@endif
@foreach($link->children() as $child)
<li><a class="block py-2.5 text-[1.02rem] {{ $child['current'] ? 'text-primary font-semibold' : 'text-on-surface-variant hover:text-primary' }}" href="{{ $child['url'] }}" @if($child['current']) aria-current="page" @endif>{{ $child['label'] }}</a></li>
@endforeach
</ul>
</details>
@else
<a class="flex items-center justify-between py-3.5 border-b bs-hairline font-serif text-2xl {{ $link->isCurrent() ? 'text-primary italic' : 'text-on-surface hover:text-primary' }} transition-colors" href="{{ $link->resolved_url }}" @if($link->isCurrent()) aria-current="page" @endif>
<span>{{ $link->label }}</span>
<span class="material-symbols-outlined text-[20px] opacity-40" aria-hidden="true">{{ icon('arrow_forward') }}</span>
</a>
@endif
@endforeach
</nav>
@if(setting('contact.email') || $phone)
<div class="px-6 pb-8 pt-2 text-sm text-on-surface-variant space-y-2">
@if($phone)
<a class="flex items-center gap-2 hover:text-primary" href="tel:{{ preg_replace('/[^\d+]/', '', $phone) }}"><span class="material-symbols-outlined text-[18px] text-primary/70" aria-hidden="true">{{ icon('call') }}</span>{{ $phone }}</a>
@endif
@if(setting('contact.email'))
<a class="flex items-center gap-2 hover:text-primary break-all" href="mailto:{{ setting('contact.email') }}"><span class="material-symbols-outlined text-[18px] text-primary/70" aria-hidden="true">{{ icon('mail') }}</span>{{ setting('contact.email') }}</a>
@endif
</div>
@endif
</div>
</div>
