<?php

namespace App\Filament\Pages;

use App\Filament\Pages\Concerns\WritesSiteSettings;
use App\Models\SiteSetting;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\Tabs\Tab;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * Every site_settings row, grouped into tabs.
 *
 * The per-page editors cover the settings that belong to one page; this screen is
 * the only home for the site-wide ones (brand, SEO, footer, newsletter, legal) and
 * the only place a key's group and label are visible.
 *
 * Page-scoped groups are deliberately excluded — see PAGE_OWNED_GROUPS.
 */
class ManageSiteSettings extends Page implements HasForms
{
    use InteractsWithForms;
    use WritesSiteSettings;

    protected static ?string $navigationGroup = 'Global';

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?string $navigationLabel = 'Site Settings';

    protected static ?int $navigationSort = 10;

    protected static string $view = 'filament.pages.manage-site-settings';

    /**
     * Setting groups that belong to one page's editor, not here.
     *
     * saveSettings() derives a new key's `group` from the text before its first
     * dot, so every key a page editor invents — contact.form.submit_label,
     * home.shop_heading, blog.back_label — also lands in site_settings and used
     * to surface here a second time, in a tab named after the prefix, under a
     * label auto-generated from the last segment. The same field in two places
     * with two different names is worse than it only being in one.
     */
    public const PAGE_OWNED_GROUPS = [
        'home',
        'contact',
        'blog',
        'shop',
        'masterclass',
        'training',
        'benefit_detail',
        'gallery',
        'services',
        'infrastructure',
        'technology',
        'press',
        'heritage',
        'team',
        'testimonials',
        'benefits',
        // Owned by the Popups & Forms screen under Global.
        'booking',
        'callback',
        'ceo_call',
        'cart',
        'form',
        'nav',
        // Owned by the Icons screen under Global.
        'icon',
        'ui',
    ];

    public array $data = [];

    protected ?Collection $rows = null;

    /** The rows are the source of truth for what this screen edits. */
    protected function rows(): Collection
    {
        return $this->rows ??= SiteSetting::query()
            ->whereNotIn('group', self::PAGE_OWNED_GROUPS)
            ->orderBy('group')
            ->orderBy('sort_order')
            ->get();
    }

    /** @return array<string, string> setting key => type */
    protected function settingTypes(): array
    {
        return $this->rows()->pluck('type', 'key')->all();
    }

    public function mount(): void
    {
        $this->form->fill($this->loadSettings($this->settingTypes()));
    }

    public function form(Form $form): Form
    {
        $tabs = $this->rows()
            ->groupBy('group')
            ->map(fn (Collection $settings, string $group) => Tab::make(Str::headline($group))
                ->schema($settings->map(fn (SiteSetting $s) => $this->fieldForSetting($s))->all()))
            ->values()
            ->all();

        return $form
            ->schema([
                Tabs::make('Settings')->tabs($tabs)->persistTabInQueryString(),
            ])
            ->statePath('data');
    }

    protected function fieldForSetting(SiteSetting $setting)
    {
        // Naming the field "brand.name" would make Filament nest its state under
        // data.brand.name, where the flat key it was filled from can never be found.
        $name = SiteSetting::escapeKey($setting->key);
        $label = $setting->label;

        return match ($setting->type) {
            'text' => Textarea::make($name)->label($label)->rows(3),
            'image' => FileUpload::make($name)
                ->label($label)
                ->disk('public')
                ->directory('settings')
                ->image()
                ->boundedSize(1200)
                ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/gif', 'image/svg+xml'])
                ->deletable()
                ->openable()
                ->downloadable(),
            'boolean' => Toggle::make($name)->label($label),
            'email' => TextInput::make($name)->label($label)->email(),
            'url' => TextInput::make($name)->label($label)->url(),
            'tel' => TextInput::make($name)->label($label)->tel(),
            default => TextInput::make($name)->label($label)->maxLength(500),
        };
    }

    public function save(): void
    {
        $this->saveSettings($this->settingTypes(), $this->form->getState());

        Notification::make()
            ->title('Site settings saved')
            ->success()
            ->send();
    }
}
