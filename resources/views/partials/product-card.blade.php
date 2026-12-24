{{-- One product in the Shop grid and the "You may also like" row.
     Expects $product (with category) and optionally $stagger. --}}
@php
    $productUrl = route('shop.show', $product);
    $rating     = (float) ($product->rating ?: 0);
    $fullStars  = (int) floor($rating);
    $hasHalf    = ($rating - $fullStars) >= 0.5;
    $emptyStars = 5 - $fullStars - ($hasHalf ? 1 : 0);
    $inStock    = $product->stock === null || $product->stock > 0;
    $meta       = array_filter([$product->weight, $product->category?->name]);
@endphp
<article class="flex flex-col reveal stagger-{{ $stagger ?? 1 }}"
         data-product-card
         data-price="{{ number_format((float) $product->price, 2, '.', '') }}"
         data-category="{{ $product->category?->slug }}"
         data-popularity="{{ (int) $product->review_count }}">
<a href="{{ $productUrl }}" class="group block" aria-label="{{ $product->name }}">
<div class="bs-tile aspect-square">
<img loading="lazy" decoding="async" alt="{{ $product->name }}" src="{{ $product->image_url ?: asset('assets/images/kerala-indoor-saffron.webp') }}"/>
@if($product->tags || ! $inStock)
<div class="absolute left-4 top-4 flex flex-wrap gap-1.5">
@if($product->is_best_seller)
<span class="rounded-[999px] bg-white/90 px-3 py-1 bs-label !text-[0.62rem] text-primary">{{ setting('shop.badge_best_seller') ?: 'Best Seller' }}</span>
@endif
@if($product->is_latest)
<span class="rounded-[999px] bg-primary px-3 py-1 bs-label !text-[0.62rem] text-white">{{ setting('shop.badge_latest') ?: 'Latest' }}</span>
@endif
@unless($inStock)
<span class="rounded-[999px] bg-on-surface/80 px-3 py-1 bs-label !text-[0.62rem] text-white">{{ setting('shop.badge_sold_out') ?: 'Sold Out' }}</span>
@endunless
</div>
@endif
</div>
</a>

<div class="flex flex-1 flex-col pt-5">
@if($meta)
<span class="bs-label text-primary">{{ implode(' · ', $meta) }}</span>
@endif
<h3 class="mt-1.5 font-serif text-[1.1rem] leading-snug text-on-surface">
<a href="{{ $productUrl }}" class="transition-colors hover:text-primary">{{ $product->name }}</a>
</h3>
@if($product->short_description)
<p class="hidden md:block mt-2 text-sm text-on-surface-variant line-clamp-2">{{ $product->short_description }}</p>
@endif
@if($rating > 0)
<div class="mt-3 flex items-center gap-0.5 text-primary-container" aria-label="Rated {{ $rating }} out of 5">
@for($i = 0; $i < $fullStars; $i++)
<span class="material-symbols-outlined text-[18px]" data-weight="fill" aria-hidden="true">{{ icon('star') }}</span>
@endfor
@if($hasHalf)
<span class="material-symbols-outlined text-[18px]" data-weight="fill" aria-hidden="true">{{ icon('star_half') }}</span>
@endif
@for($i = 0; $i < $emptyStars; $i++)
<span class="material-symbols-outlined text-[18px] text-outline-variant" aria-hidden="true">{{ icon('star') }}</span>
@endfor
<span class="ml-1.5 text-sm text-on-surface-variant">({{ (int) $product->review_count }})</span>
</div>
@endif

<div class="mt-auto pt-5">
<div class="flex flex-wrap items-center justify-between gap-2 border-t bs-hairline pt-4">
<span class="font-serif text-[1.35rem] text-primary">{{ $product->formatted_price }}</span>
<button type="button" class="cta cta-sm"
        data-add-to-cart
        data-name="{{ $product->name }}"
        data-price="{{ number_format((float) $product->price, 2, '.', '') }}"
        @disabled(! $inStock)>
{{ $inStock ? 'Add' : 'Sold Out' }}
@if($inStock)<span class="material-symbols-outlined text-[16px]" aria-hidden="true">{{ icon('add') }}</span>@endif
</button>
</div>
</div>
</div>
</article>
