<x-filament-panels::page class="fi-dashboard-page">
    @php($shortcuts = $this->pageShortcuts())

    @if($shortcuts->isNotEmpty())
        <nav class="orh-shortcuts" aria-label="Website pages">
            @foreach($shortcuts as $shortcut)
                <a href="{{ $shortcut['url'] }}" class="orh-shortcut">
                    @if($shortcut['icon'])
                        <span class="orh-shortcut-icon" aria-hidden="true">
                            <x-filament::icon :icon="$shortcut['icon']" />
                        </span>
                    @endif
                    <span class="orh-shortcut-label">
                        {{ $shortcut['label'] }}
                        <span class="orh-shortcut-meta">Edit this page</span>
                    </span>
                </a>
            @endforeach
        </nav>
    @endif

    <x-filament-widgets::widgets
        :columns="$this->getColumns()"
        :data="
            [
                ...(property_exists($this, 'filters') ? ['filters' => $this->filters] : []),
                ...$this->getWidgetData(),
            ]
        "
        :widgets="$this->getVisibleWidgets()"
    />
</x-filament-panels::page>
