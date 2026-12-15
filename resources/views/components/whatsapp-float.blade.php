{{-- Floating WhatsApp chat button. Uses the WhatsApp entry under Social links,
     so the number is edited there; with no such link the button is not shown. --}}
@php($whatsapp = $socialLinks->first(fn ($link) => strtolower((string) ($link->icon ?: $link->platform)) === 'whatsapp'))
@if($whatsapp?->url)
<a href="{{ $whatsapp->url }}" target="_blank" rel="noopener" aria-label="Chat with us on WhatsApp"
   class="fixed bottom-5 right-5 md:bottom-6 md:right-6 z-[55] flex h-14 w-14 items-center justify-center rounded-[999px] bg-primary text-white transition duration-300 hover:scale-105 hover:bg-[#7a3c00] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
{!! social_svg('whatsapp', 'w-7 h-7') !!}
</a>
@endif
