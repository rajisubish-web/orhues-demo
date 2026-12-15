<?php

namespace App\Filament\Pages\PageEditors;

/**
 * Every Material Symbols glyph the site draws, in one place.
 *
 * The templates call `icon('shopping_bag')` rather than writing the ligature, so
 * each field here swaps that glyph everywhere it is used — all the cart icons
 * change together. Keying by glyph rather than by occurrence keeps this to 51
 * fields instead of 130, and stops the same icon drifting apart across pages.
 *
 * Leave a field blank to keep the glyph the site ships with; the name shown in
 * grey is that default. Names come from fonts.google.com/icons — type the name
 * exactly as it appears there, in lower case with underscores.
 *
 * Like FaqPageEditor this borrows BasePageEditor for its form and save;
 * pageSlug() only shapes the URL, and the screen owns only site_settings keys.
 */
class IconsEditor extends BasePageEditor
{
    protected static ?string $navigationGroup = 'Global';

    protected static ?string $navigationIcon = 'heroicon-o-face-smile';

    protected static ?string $navigationLabel = 'Icons';

    protected static ?string $title = 'Icons';

    protected static ?int $navigationSort = 30;

    public static function pageSlug(): string
    {
        return 'icons';
    }

    public function getSubheading(): ?string
    {
        return 'Swap any icon the site uses. Browse the names at fonts.google.com/icons, '
            .'and leave a field blank to keep the one shown in grey.';
    }

    /**
     * Glyph => the human description shown as its label.
     *
     * Grouped by where a visitor meets them, so the screen reads as areas of the
     * site rather than an alphabetical dump.
     *
     * @return array<string, array<string, string>>
     */
    private function groups(): array
    {
        return [
            'Navigation and buttons' => [
                'menu' => 'Open the mobile menu',
                'close' => 'Close a panel or popup',
                'expand_more' => 'Dropdown and accordion arrow',
                'chevron_left' => 'Carousel — previous',
                'chevron_right' => 'Carousel — next, and breadcrumb separator',
                'arrow_forward' => 'Forward link arrow',
                'arrow_back' => 'Back link arrow',
                'arrow_outward' => 'Opens-elsewhere arrow',
                'check' => 'Tick',
                'check_circle' => 'Tick in a circle',
                'error' => 'Form error',
                'send' => 'Send a message',
            ],

            'Shop and cart' => [
                'shopping_bag' => 'Cart',
                'add_shopping_cart' => 'Add to cart',
                'add' => 'Increase, and the FAQ open marker',
                'remove' => 'Decrease',
                'delete' => 'Remove from cart',
                'zoom_in' => 'Zoom a photo',
                'star' => 'Full star',
                'star_half' => 'Half star',
                'payments' => 'Payment',
                'lock' => 'Secure checkout',
                'verified' => 'Verified',
                'share' => 'Share',
            ],

            'Contact and support' => [
                'call' => 'Phone',
                'mail' => 'Email',
                'location_on' => 'Address',
                'schedule' => 'Opening hours',
                'directions' => 'Get directions',
                'contact_support' => 'Header enquiry button',
                'support_agent' => 'Support',
                'phone_in_talk' => 'Call back',
            ],

            'Training' => [
                'school' => 'Training and internship',
                'groups' => 'In-person format',
                'videocam' => 'Online format and review videos',
                'menu_book' => 'Curriculum',
                'list_alt' => 'Modules list',
                'event' => 'Batch date',
                'event_available' => 'Seats available',
                'event_seat' => 'A seat',
                'event_upcoming' => 'Upcoming batch',
                'calendar_month' => 'Calendar',
                'timelapse' => 'Duration',
                'update' => 'Last updated',
                'workspace_premium' => 'Certificate',
                'account_balance' => 'Affiliation',
            ],

            'Media and gallery' => [
                'play_arrow' => 'Play a video',
                'play_circle' => 'Play in a circle',
                'newspaper' => 'Press article',
                'add_photo_alternate' => 'Photo placeholder',
                'person' => 'Team member without a photo',
            ],
        ];
    }

    protected function blocks(): array
    {
        $blocks = [];

        foreach ($this->groups() as $label => $glyphs) {
            $keys = [];

            foreach ($glyphs as $glyph => $description) {
                $keys['icon.'.$glyph] = [
                    'label' => $description,
                    // The shipped glyph, shown in grey, so "leave blank to keep
                    // this" is literally visible.
                    'placeholder' => $glyph,
                    'help' => 'Currently: '.$glyph,
                ];
            }

            $blocks[] = $this->settings($label, $keys);
        }

        return $blocks;
    }
}
