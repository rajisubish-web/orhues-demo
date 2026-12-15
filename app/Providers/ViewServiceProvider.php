<?php

namespace App\Providers;

use App\Models\FooterLink;
use App\Models\Product;
use App\Models\SiteSetting;
use App\Models\SocialLink;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Throwable;

class ViewServiceProvider extends ServiceProvider
{
    /**
     * The layout payload, resolved by the first view that needs it.
     *
     * The composer below runs for every view, and Filament renders each field,
     * wrapper and icon as a view of its own -- over six thousand of them on the
     * Home editor. Looking the payload up per view meant that many
     * `information_schema` probes for the table guard and seven file-cache
     * reads apiece, which took the screen past PHP's 30s limit. One request
     * now does the work once.
     *
     * @var array<string, \Illuminate\Support\Collection>|null
     */
    protected ?array $layoutData = null;

    public function boot(): void
    {
        View::composer('*', function ($view) {
            // Error views -- the maintenance page above all -- have to render
            // with no database at all, since that's exactly when they're shown.
            $name = (string) $view->getName();

            if (str_starts_with($name, 'errors.') || str_starts_with($name, 'errors::')) {
                $view->with($this->emptyLayoutData());

                return;
            }

            $view->with($this->layoutData ??= $this->resolveLayoutData());
        });
    }

    /**
     * Every layout variable, read once per request.
     *
     * @return array<string, \Illuminate\Support\Collection>
     */
    protected function resolveLayoutData(): array
    {
        // Guard against the migrate phase when tables don't yet exist.
        if (! $this->siteSettingsTableExists()) {
            return $this->emptyLayoutData();
        }

        $siteSettings = SiteSetting::all_cached();

        $socialLinks = Cache::rememberForever('layout.social_links', fn () =>
            SocialLink::query()->active()->ordered()->get()
        );

        $footerOfferings = Cache::rememberForever('layout.footer_offerings', fn () =>
            FooterLink::query()->topLevel()->group('offerings')->active()->ordered()->get()
        );

        $headerLinks = Cache::rememberForever('layout.header_links', fn () =>
            FooterLink::query()->topLevel()->group('header_primary')
                ->with('childLinks')   // the dropdown items, in one query
                ->active()->ordered()->get()
        );

        $footerQuickLinks = Cache::rememberForever('layout.footer_quick_links', fn () =>
            FooterLink::query()->topLevel()->group('footer_quick')->active()->ordered()->get()
        );

        $footerLegalLinks = Cache::rememberForever('layout.footer_legal_links', fn () =>
            FooterLink::query()->topLevel()->group('footer_legal')->active()->ordered()->get()
        );

        $footerProducts = Cache::rememberForever('layout.footer_products', fn () =>
            Product::query()->showcase()->take(3)->get(['id', 'name', 'slug'])
        );

        return [
            'siteSettings' => $siteSettings,
            'socialLinks' => $socialLinks,
            'footerOfferings' => $footerOfferings,
            'headerLinks' => $headerLinks,
            'footerQuickLinks' => $footerQuickLinks,
            'footerLegalLinks' => $footerLegalLinks,
            'footerProducts' => $footerProducts,
        ];
    }

    /**
     * The layout variables every view expects, with nothing in them.
     *
     * @return array<string, \Illuminate\Support\Collection>
     */
    protected function emptyLayoutData(): array
    {
        return [
            'siteSettings' => collect(),
            'socialLinks' => collect(),
            'footerOfferings' => collect(),
            'headerLinks' => collect(),
            'footerQuickLinks' => collect(),
            'footerLegalLinks' => collect(),
            'footerProducts' => collect(),
        ];
    }

    /**
     * True when the settings table is reachable. An unreachable database
     * answers false instead of throwing, so views degrade rather than 500.
     */
    protected function siteSettingsTableExists(): bool
    {
        try {
            return Schema::hasTable('site_settings');
        } catch (Throwable) {
            return false;
        }
    }
}
