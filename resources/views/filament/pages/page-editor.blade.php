<x-filament-panels::page>
    {{-- .orh-page-editor-form reserves room for the sticky bar below, so the last
         field on a long page is reachable rather than hidden behind it. --}}
    <form wire:submit="save" class="orh-page-editor-form">
        {{ $this->form }}

        <div class="orh-save-bar">
            <x-filament::button type="submit" size="lg" icon="heroicon-o-check">
                Save changes
            </x-filament::button>
        </div>
    </form>
</x-filament-panels::page>
