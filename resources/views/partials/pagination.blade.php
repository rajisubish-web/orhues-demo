{{-- Flat pill pagination for the journal and article listings. --}}
@if ($paginator->hasPages())
<nav role="navigation" aria-label="Pagination" class="flex items-center gap-2">
@if ($paginator->onFirstPage())
<span class="flex h-11 w-11 items-center justify-center rounded-[999px] border border-outline-variant/50 text-on-surface-variant/40" aria-disabled="true" aria-label="Previous page"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">{{ icon('chevron_left') }}</span></span>
@else
<a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="flex h-11 w-11 items-center justify-center rounded-[999px] border border-primary/30 text-primary transition-colors hover:bg-primary hover:text-white" aria-label="Previous page"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">{{ icon('chevron_left') }}</span></a>
@endif

@foreach ($elements as $element)
@if (is_string($element))
<span class="px-1 text-on-surface-variant" aria-hidden="true">{{ $element }}</span>
@endif
@if (is_array($element))
@foreach ($element as $page => $url)
@if ($page == $paginator->currentPage())
<span aria-current="page" class="flex h-11 min-w-11 items-center justify-center rounded-[999px] bg-primary px-3 text-sm font-semibold text-white">{{ $page }}</span>
@else
<a href="{{ $url }}" class="hidden sm:flex h-11 min-w-11 items-center justify-center rounded-[999px] border border-outline-variant/60 px-3 text-sm font-semibold text-on-surface transition-colors hover:border-primary hover:text-primary" aria-label="Page {{ $page }}">{{ $page }}</a>
@endif
@endforeach
@endif
@endforeach

@if ($paginator->hasMorePages())
<a href="{{ $paginator->nextPageUrl() }}" rel="next" class="flex h-11 w-11 items-center justify-center rounded-[999px] border border-primary/30 text-primary transition-colors hover:bg-primary hover:text-white" aria-label="Next page"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">{{ icon('chevron_right') }}</span></a>
@else
<span class="flex h-11 w-11 items-center justify-center rounded-[999px] border border-outline-variant/50 text-on-surface-variant/40" aria-disabled="true" aria-label="Next page"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">{{ icon('chevron_right') }}</span></span>
@endif
</nav>
@endif
