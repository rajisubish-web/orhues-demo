<?php

namespace App\Providers\Filament;

use App\Http\Middleware\MaintenanceMode;
use Filament\FontProviders\GoogleFontProvider;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Enums\MaxWidth;
use Filament\View\PanelsRenderHook;
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\HtmlString;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->brandName('Orhues Admin')
            ->brandLogo(fn () => brand_logo())
            ->brandLogoHeight('2.5rem')
            ->favicon(fn () => brand_favicon())
            // The site's own palette, so the panel and the pages it edits read as
            // one product. These are the tokens tailwind.config.js gives the public
            // site; Color::hex() expands each into a full 50-950 ramp.
            ->colors([
                'primary' => Color::hex('#944a00'),   // primary
                'success' => Color::hex('#476643'),   // tertiary
                'warning' => Color::hex('#735c00'),   // secondary
                'danger' => Color::hex('#ba1a1a'),    // error
                'info' => Color::hex('#476643'),      // tertiary
                // Filament's neutrals drive every panel, border and input. The
                // stock ramp is blue-grey, which fights cream surfaces, so it is
                // rebuilt from the site's on-surface-variant brown.
                'gray' => Color::hex('#564337'),
            ])
            // Google rather than Filament's default (fonts.bunny.net), so the
            // browser reuses the Inter it already cached from the public site.
            ->font('Inter', provider: GoogleFontProvider::class)
            ->viteTheme('resources/css/filament/admin/theme.css')
            // ->font() loads Inter for body text. Newsreader is the site's display
            // face and the theme sets it on headings, so the panel has to fetch it
            // too — same weights and `display=swap` as layouts/app.blade.php, so a
            // client who has just browsed the site gets it from cache.
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): HtmlString => new HtmlString(
                    '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>'
                    .'<link rel="stylesheet" href="https://fonts.googleapis.com/css2'
                    .'?family=Newsreader:opsz,wght@6..72,300;6..72,400;6..72,500&display=swap">'
                ),
            )
            ->maxContentWidth(MaxWidth::ScreenTwoExtraLarge)
            // A warm-cream palette needs a bespoke dark ramp, which is a project of
            // its own. Off until that is designed, rather than shipping a
            // half-built dark mode the client can switch into by accident.
            ->darkMode(false)
            ->sidebarCollapsibleOnDesktop()
            // Website Pages: one entry per public page, in the order a visitor
            // scrolls the site. Content Library: the long lists (products, posts,
            // gallery, press) as tables, because a repeater inside a page form has
            // no search and loads the whole table into one Livewire component.
            // Global: chrome that is not owned by any single page.
            ->navigationGroups([
                NavigationGroup::make('Website Pages'),
                NavigationGroup::make('Content Library')->collapsible(),
                NavigationGroup::make('Global')->collapsible(),
                NavigationGroup::make('Inquiries')->collapsible(),
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                // App\Filament\Pages\Dashboard, picked up by discoverPages()
                // above, replaces Filament's stock one: same route, but it leads
                // with a shortcut to each page editor. Registering Filament's
                // here as well would put two pages on the same '/' route.
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                Widgets\AccountWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
                // The panel does not use the `web` group, so it needs its own
                // copy of the maintenance gate. Its real position is not here:
                // the priority list in bootstrap/app.php pulls it up to just
                // after StartSession and ahead of Authenticate, so a locked
                // /admin returns the 503 instead of leaking a login redirect.
                MaintenanceMode::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }

}
