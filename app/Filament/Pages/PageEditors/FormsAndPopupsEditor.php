<?php

namespace App\Filament\Pages\PageEditors;

/**
 * The wording inside the popups, forms and small shared labels.
 *
 * These live in no single page: the booking, call-back and CEO-call dialogs are
 * included on every page by layouts/app.blade.php, and the badges and
 * empty-state messages are shared by the Shop, Blog, Press, Services and
 * Technology templates.
 *
 * Like FaqPageEditor this borrows BasePageEditor for its form, save and
 * placeholder handling; pageSlug() only shapes the URL — the screen owns no
 * hero_sections or page_sections rows, only site_settings keys.
 *
 * Every field is blank by default and every template keeps its original literal
 * as the `?:` fallback, so the site reads exactly as it did until something here
 * is filled in.
 */
class FormsAndPopupsEditor extends BasePageEditor
{
    protected static ?string $navigationGroup = 'Global';

    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-left-ellipsis';

    protected static ?string $navigationLabel = 'Popups & Forms';

    protected static ?string $title = 'Popups, forms and shared labels';

    protected static ?int $navigationSort = 20;

    public static function pageSlug(): string
    {
        return 'popups';
    }

    public function getSubheading(): ?string
    {
        return 'Leave a field blank to keep the wording the site uses today, shown in grey.';
    }

    protected function blocks(): array
    {
        return [
            $this->settings('Booking popup', [
                'booking.eyebrow' => ['label' => 'Small label above the title', 'help' => 'Blank: "Indoor Saffron Cultivation Training".'],
                'booking.title' => ['label' => 'Title', 'help' => 'Blank: "Book Your Training Seat".'],
                'booking.submit_label' => ['label' => 'Submit button', 'help' => 'Blank: "Book Your Seat".'],
                'booking.success_title' => ['label' => 'Thank-you title', 'help' => 'Blank: "Seat request received".'],
                'booking.success_body' => ['label' => 'Thank-you message', 'type' => 'text', 'help' => 'Blank: "Thank you — our team will call you to confirm your seat."'],
                'booking.whatsapp_label' => ['label' => 'WhatsApp button', 'help' => 'Blank: "Continue on WhatsApp".'],
                'booking.another_label' => ['label' => '"Book another" button', 'help' => 'Blank: "Book another seat".'],
            ], description: 'The form opened by the header’s enquiry button and by every "Book Your Seat" link.'),

            $this->settings('Call-back popup', [
                'callback.eyebrow' => ['label' => 'Small label above the title', 'help' => 'Blank: "Call Us Back".'],
                'callback.title' => ['label' => 'Title', 'help' => 'Blank: "Talk to our team first".'],
                'callback.body' => ['label' => 'Supporting line', 'type' => 'text', 'help' => 'Blank: "Leave your number and we\'ll call you about the training."'],
                'callback.submit_label' => ['label' => 'Submit button', 'help' => 'Blank: "Request a Call Back".'],
                'callback.success_title' => ['label' => 'Thank-you title', 'help' => 'Blank: "Request received".'],
                'callback.success_body' => ['label' => 'Thank-you message', 'type' => 'text', 'help' => 'Blank: "Thank you — our team will call you shortly."'],
            ], description: 'Opened by the "Call Us Back" buttons on the Training page.'),

            $this->settings('CEO call popup', [
                'ceo_call.eyebrow' => ['label' => 'Small label above the title', 'help' => 'Blank: "Talk with CEO".'],
                'ceo_call.title' => ['label' => 'Title', 'help' => 'Blank: "Book a one-to-one call".'],
                'ceo_call.body' => ['label' => 'Supporting paragraph', 'type' => 'text', 'help' => 'Blank: "Pick a date and a slot. We confirm it and share the payment details before the call."'],
                'ceo_call.submit_label' => ['label' => 'Submit button', 'help' => 'Blank: "Request This Slot".'],
                'ceo_call.success_title' => ['label' => 'Thank-you title', 'help' => 'Blank: "Slot requested".'],
                'ceo_call.success_body' => ['label' => 'Thank-you message', 'type' => 'text', 'help' => 'Blank: "Thank you — we will confirm your slot shortly."'],
            ], description: 'The paid one-to-one call booked from the Training page tiles.'),

            $this->settings('Shared navigation labels', [
                'ui.close_label' => ['label' => 'Close button in popups', 'placeholder' => 'Close', 'help' => 'Used by all three booking popups.'],
                'ui.optional_label' => ['label' => '"Optional" marker on form fields', 'placeholder' => '(optional)'],
                'nav.home_label' => ['label' => 'First breadcrumb', 'help' => 'Blank: "Home". Shown at the start of the breadcrumb on every inner page.'],
            ], description: 'Wording reused across the site rather than owned by one page.'),

            $this->settings('Product tags and buttons', [
                'shop.badge_best_seller' => ['label' => '"Best Seller" tag', 'help' => 'Blank: "Best Seller".'],
                'shop.badge_latest' => ['label' => '"Latest" tag', 'help' => 'Blank: "Latest".'],
                'shop.badge_sold_out' => ['label' => '"Sold Out" tag', 'help' => 'Blank: "Sold Out".'],
                'shop.filter_all_label' => ['label' => '"All" filter button', 'help' => 'Blank: "All".'],
                'shop.add_to_cart_label' => ['label' => 'Add-to-cart button', 'help' => 'Blank: "Add to Cart".'],
            ], description: 'Shown on every product card and on the product pages.'),

            $this->settings('Cart panel', [
                'cart.title' => ['label' => 'Panel title', 'help' => 'Blank: "Your Cart".'],
                'cart.subtotal_label' => ['label' => 'Subtotal label', 'help' => 'Blank: "Subtotal".'],
                'cart.shipping_note' => ['label' => 'Shipping note', 'type' => 'text', 'help' => 'Blank: "Shipping and taxes are calculated at checkout."'],
                'cart.payment_note' => ['label' => 'Payment note', 'type' => 'text', 'help' => 'Blank: "Online payment is coming soon."'],
                'cart.empty_title' => ['label' => 'Empty cart title', 'help' => 'Blank: "Your cart is empty".'],
                'cart.empty_body' => ['label' => 'Empty cart message', 'help' => 'Blank: "Pure Kerala saffron is a click away."'],
                'cart.empty_cta' => ['label' => 'Empty cart button', 'help' => 'Blank: "Browse the shop".'],
            ], description: 'The basket that slides in from the right.'),

            $this->settings('"Nothing here yet" messages', [
                'shop.empty_message' => ['label' => 'Shop — no products', 'type' => 'text', 'help' => 'Blank: "New products are on their way. Please check back soon."'],
                'shop.empty_category_message' => ['label' => 'Shop — empty category', 'help' => 'Blank: "No products in this category yet."'],
                'blog.empty_message' => ['label' => 'Blog — no posts', 'help' => 'Blank: "New stories are on their way."'],
                'press.empty_title' => ['label' => 'Press — title', 'help' => 'Blank: "Press coverage is on its way".'],
                'press.empty_body' => ['label' => 'Press — message', 'type' => 'text', 'help' => 'Blank: "In the meantime, browse stories from our journal."'],
                'press.empty_cta' => ['label' => 'Press — button', 'help' => 'Blank: "Read the Blog".'],
                'services.empty_message' => ['label' => 'Services — no cards', 'type' => 'text', 'help' => 'Blank: "Our services will be listed here shortly."'],
                'technology.empty_message' => ['label' => 'Technology — no cards', 'type' => 'text', 'help' => 'Blank: "Details of our technology will be shared here shortly."'],
                'form.error_message' => ['label' => 'Any form — validation error', 'type' => 'text', 'help' => 'Blank: "Please check the highlighted fields and try again."'],
            ], description: 'Shown when a list has nothing in it yet, and when a form is submitted with a mistake.'),
        ];
    }
}
