<?php

namespace App\Filament\Pages\PageEditors;

use App\Models\ContactSubject;

/** Mirrors resources/views/pages/contact.blade.php and ContactController::index(). */
class ContactPageEditor extends BasePageEditor
{
    protected static ?string $navigationIcon = 'heroicon-o-envelope';

    protected static ?string $navigationLabel = 'Contact';

    protected static ?string $title = 'Contact page';

    protected static ?int $navigationSort = 100;

    public static function pageSlug(): string
    {
        return 'contact';
    }

    protected static function publicRoute(): ?string
    {
        return 'contact';
    }

    protected function blocks(): array
    {
        return [
            $this->section(
                'hero',
                'Page header',
                ['heading', 'subheading'],
                description: 'The title at the top of the Contact page.',
                placeholders: [
                    'heading' => 'Get in Touch',
                    'subheading' => "We're here to answer your questions, assist with orders, and share our passion for premium saffron.",
                ],
            ),

            $this->hero(
                'Header fallback',
                description: 'Only used when the page header above is left empty.',
                only: ['eyebrow', 'headline', 'subheadline', 'is_active'],
                isFallback: true,
            ),

            $this->settings('Facility card', [
                'contact.facility_heading' => 'Heading',
                'contact.facility_image_path' => ['label' => 'Photo', 'type' => 'image'],
                'contact.address_line_1' => 'Address line 1',
                'contact.address_line_2' => 'Address line 2',
            ], description: 'The photo and address panel beside the contact details.'),

            $this->settings('Map', [
                'contact.map_link_note' => [
                    'label' => 'Screen-reader note on the directions link',
                    'placeholder' => '(opens Google Maps in a new tab)',
                ],
                'contact.map_embed_url' => [
                    'label' => 'Google Maps embed link',
                    'help' => 'The "src" from a Google Maps → Share → Embed a map snippet. '
                        .'Leave blank and the map searches for the address above instead.',
                ],
            ], description: 'The page already read this key but it was offered nowhere, so the '
                .'address search was the only map the page could ever show.'),

            $this->section('phone', 'Phone block heading', ['heading']),

            $this->settings('Phone details', [
                'contact.phone' => 'Phone number',
                'contact.hours_heading' => [
                    'label' => 'Opening hours heading',
                    'help' => 'Leave blank for "Business Hours".',
                ],
                'contact.business_hours' => 'Opening hours',
            ]),

            $this->section('email', 'Email block heading', ['heading']),

            $this->settings('Email address', [
                'contact.email' => 'Email address',
            ]),

            $this->section('social', 'Social block heading', ['heading']),

            $this->section(
                'form',
                'Contact form heading',
                ['eyebrow', 'heading'],
                description: 'The wording above the form. Both were fixed in the template until now.',
                placeholders: [
                    'eyebrow' => 'Send a message',
                    'heading' => 'How can we help?',
                ],
            ),

            $this->settings('Contact form wording', [
                'contact.form.full_name_label' => 'Name — label',
                'contact.form.full_name_placeholder' => 'Name — placeholder',
                'contact.form.email_label' => 'Email — label',
                'contact.form.email_placeholder' => 'Email — placeholder',
                'contact.form.phone_label' => 'Phone — label',
                'contact.form.phone_placeholder' => 'Phone — placeholder',
                'contact.form.subject_label' => 'Subject — label',
                'contact.form.message_label' => 'Message — label',
                'contact.form.message_placeholder' => 'Message — placeholder',
                'contact.form.submit_label' => 'Send button text',
            ]),

            $this->collection(
                ContactSubject::class,
                'subjects',
                'Subject dropdown options',
                $this->contactSubjectSchema(),
                icon: 'heroicon-o-chevron-up-down',
            ),
        ];
    }
}
