<?php

namespace App\Filament\Pages;

use App\Filament\Pages\PageEditors\BasePageEditor;
use Filament\Facades\Filament;
use Filament\Pages\Dashboard as BaseDashboard;
use Illuminate\Support\Collection;

/**
 * The dashboard, with a shortcut straight to each page's editor.
 *
 * The stock dashboard opens on statistics, which is not what the client comes
 * here to do. The panel is organised page by page, so the landing screen leads
 * with those pages — in the order a visitor scrolls the site — and keeps the
 * stats below.
 */
class Dashboard extends BaseDashboard
{
    protected static string $view = 'filament.pages.dashboard';

    protected static ?string $title = 'Welcome';

    public function getSubheading(): ?string
    {
        return 'Pick the page you want to change. Everything on a page is edited from its own screen.';
    }

    /**
     * Every page editor registered in the panel, in sidebar order.
     *
     * Read from the panel rather than from a hand-kept list, so a new editor
     * appears here the moment it is added.
     *
     * @return Collection<int, array{url: string, label: string, icon: string|null}>
     */
    public function pageShortcuts(): Collection
    {
        return collect(Filament::getCurrentPanel()?->getPages() ?? [])
            ->filter(fn (string $page): bool => is_subclass_of($page, BasePageEditor::class))
            ->filter(fn (string $page): bool => $page::canAccess()
                && $page::getNavigationGroup() === 'Website Pages')
            ->sortBy(fn (string $page): int => $page::getNavigationSort() ?? 0)
            ->map(fn (string $page): array => [
                'url' => $page::getUrl(),
                'label' => $page::getNavigationLabel(),
                'icon' => $page::getNavigationIcon(),
            ])
            ->values();
    }
}
