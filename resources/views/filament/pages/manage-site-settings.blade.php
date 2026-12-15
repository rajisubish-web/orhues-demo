<x-filament-panels::page>
    <form wire:submit="save" class="orh-page-editor-form">
        {{ $this->form }}

        <div class="orh-save-bar">
            <x-filament::button type="submit" size="lg" icon="heroicon-o-check">
                Save changes
            </x-filament::button>
        </div>
    </form>
</x-filament-panels::page>
