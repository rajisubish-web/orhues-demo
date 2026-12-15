{{-- On-page video player. Any [data-video-embed="<player url>"] opens it
     (main.js initVideoLightbox); closing clears the iframe so playback stops.
     Optional data-video-title names the dialog. --}}
<div class="site-modal site-modal-video" id="videoLightbox" role="dialog" aria-modal="true" aria-label="Video player" aria-hidden="true" data-modal data-video-lightbox>
<div class="site-modal-backdrop !bg-black/85" data-modal-close></div>
<div class="site-modal-panel site-modal-panel-video w-full max-w-5xl">
<div class="flex items-center justify-between gap-4 pb-3">
<p class="min-w-0 truncate font-serif text-lg text-white" data-video-title></p>
<button type="button" class="flex h-10 w-10 shrink-0 items-center justify-center rounded-[999px] bg-white/10 text-white transition-colors hover:bg-white hover:text-primary" data-modal-close aria-label="Close video">
<span class="material-symbols-outlined" aria-hidden="true">{{ icon('close') }}</span>
</button>
</div>
<div class="relative aspect-video w-full overflow-hidden rounded-[18px] bg-black">
<iframe class="absolute inset-0 h-full w-full" data-video-frame title="Video" src="about:blank" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; fullscreen" allowfullscreen referrerpolicy="strict-origin-when-cross-origin"></iframe>
</div>
</div>
</div>
