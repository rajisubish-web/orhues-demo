<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // Brand
            ['brand', 'brand.name', 'Brand name', 'Orhues', 'string'],
            ['brand', 'brand.tagline', 'Tagline', 'Premium indoor saffron from Kerala', 'string'],
            ['brand', 'brand.description', 'Footer brand description', 'Premium saffron cultivated in Thrissur, Kerala. Delivering exceptional quality, authentic products, and expert indoor saffron cultivation training.', 'text'],
            // Both fall back to assets bundled with the code when left empty:
            // public/assets/images/orhues-logo.webp and public/favicon.png.
            ['brand', 'brand.logo_path', 'Logo image (leave empty to use the bundled logo)', null, 'image'],
            ['brand', 'brand.favicon_path', 'Favicon image (browser tab icon — leave empty to use the bundled emblem)', null, 'image'],

            // Contact
            ['contact', 'contact.email', 'Email', 'hello@orhues.com', 'email'],
            ['contact', 'contact.phone', 'Phone', '+91 0000 000 000', 'tel'],
            ['contact', 'contact.address_line_1', 'Address line 1', 'Thrissur, Kerala,', 'string'],
            ['contact', 'contact.address_line_2', 'Address line 2', 'India', 'string'],
            ['contact', 'contact.business_hours', 'Business hours', 'Mon-Sat, 9AM-6PM', 'string'],
            ['contact', 'contact.facility_heading', 'Cultivation facility heading', 'Our Cultivation Facility', 'string'],

            // Home page
            ['home', 'home.rating_text', 'Hero rating caption', '4.9/5 from 2,000+ happy connoisseurs', 'string'],
            ['home', 'home.rating_stars', 'Hero rating stars (0-5)', '5', 'string'],
            ['home', 'home.scroll_label', 'Scroll indicator label', 'Scroll to discover', 'string'],

            // Newsletter
            ['newsletter', 'newsletter.heading', 'Newsletter heading (footer)', 'Stay Connected With Our Saffron Journey', 'string'],
            ['newsletter', 'newsletter.description', 'Newsletter description (footer)', 'Join our exclusive community for insights into indoor saffron cultivation, premium product releases, and heritage stories from Kerala.', 'text'],
            ['newsletter', 'newsletter.placeholder', 'Newsletter input placeholder', 'Your email address', 'string'],
            ['newsletter', 'newsletter.button_label', 'Newsletter button label', 'Subscribe', 'string'],
            ['newsletter', 'newsletter.home_heading', 'Newsletter heading (home page)', 'Stay Connected with the World of Saffron', 'string'],
            ['newsletter', 'newsletter.home_description', 'Newsletter description (home page)', 'Join our society of culinary enthusiasts. Receive exclusive insights, new harvest announcements, and premium recipes directly to your inbox.', 'text'],

            // Footer column headings
            ['footer', 'footer.quick_links_heading', 'Footer "Quick Links" column heading', 'Quick Links', 'string'],
            ['footer', 'footer.offerings_heading', 'Footer "Our Offerings" column heading', 'Our Offerings', 'string'],
            ['footer', 'footer.contact_heading', 'Footer "Contact" column heading', 'Contact', 'string'],

            // Contact page
            ['contact', 'contact.facility_image_path', 'Facility image', null, 'image'],

            // Contact form labels
            ['contact', 'contact.form.full_name_label', 'Contact form — Full name label', 'Full Name', 'string'],
            ['contact', 'contact.form.full_name_placeholder', 'Contact form — Full name placeholder', 'Jane Doe', 'string'],
            ['contact', 'contact.form.email_label', 'Contact form — Email label', 'Email Address', 'string'],
            ['contact', 'contact.form.email_placeholder', 'Contact form — Email placeholder', 'jane@example.com', 'string'],
            ['contact', 'contact.form.phone_label', 'Contact form — Phone label', 'Phone Number', 'string'],
            ['contact', 'contact.form.phone_placeholder', 'Contact form — Phone placeholder', '+1 (555) 000-0000', 'string'],
            ['contact', 'contact.form.subject_label', 'Contact form — Subject label', 'Subject', 'string'],
            ['contact', 'contact.form.message_label', 'Contact form — Message label', 'Message', 'string'],
            ['contact', 'contact.form.message_placeholder', 'Contact form — Message placeholder', 'How can we help you?', 'string'],
            ['contact', 'contact.form.submit_label', 'Contact form — Submit button label', 'Send Message', 'string'],

            // Masterclass labels
            ['masterclass', 'masterclass.preview_badge', 'Masterclass preview badge', 'Masterclass Preview', 'string'],
            ['masterclass', 'masterclass.curriculum_heading', 'Masterclass curriculum heading', "What You'll Learn", 'string'],
            ['masterclass', 'masterclass.secondary_cta_label', 'Masterclass secondary CTA label', 'View Full Curriculum', 'string'],
            ['masterclass', 'masterclass.stat_modules_label', 'Stat — Modules (unit)', 'Modules', 'string'],
            ['masterclass', 'masterclass.stat_modules_caption', 'Stat — Modules (caption)', 'Comprehensive Guide', 'string'],
            ['masterclass', 'masterclass.stat_hours_label', 'Stat — Hours (unit)', 'Hours', 'string'],
            ['masterclass', 'masterclass.stat_hours_caption', 'Stat — Hours (caption)', 'HD Video Lessons', 'string'],
            ['masterclass', 'masterclass.stat_assets_label', 'Stat — Assets (unit)', 'Assets', 'string'],
            ['masterclass', 'masterclass.stat_assets_caption', 'Stat — Assets (caption)', 'Downloadable Resources', 'string'],
            ['masterclass', 'masterclass.stat_certification_label', 'Stat — Certification label', 'Certification', 'string'],
            ['masterclass', 'masterclass.stat_certification_caption', 'Stat — Certification caption', 'Upon Completion', 'string'],

            // Benefit Detail labels
            ['benefit_detail', 'benefit_detail.breadcrumb_home', 'Breadcrumb — Home label', 'Home', 'string'],
            ['benefit_detail', 'benefit_detail.breadcrumb_benefits', 'Breadcrumb — Benefits label', 'Benefits', 'string'],
            ['benefit_detail', 'benefit_detail.back_label', 'Back link label', 'Back to all benefits', 'string'],
            ['benefit_detail', 'benefit_detail.related_card_cta', 'Related card CTA', 'Read more', 'string'],
            ['benefit_detail', 'benefit_detail.closing_secondary_label', 'Closing secondary CTA label', 'All Benefits', 'string'],

            // Legal / footer bottom
            ['footer', 'footer.shop_heading', 'Shop column heading', 'Shop', 'string'],
            ['footer', 'footer.services_heading', 'Services column heading', 'Our Services', 'string'],
            ['footer', 'footer.discover_heading', 'Discover column heading', 'Discover', 'string'],
            ['footer', 'footer.legal_heading', 'Legal column heading', 'Legal', 'string'],

            ['legal', 'legal.copyright', 'Copyright (use {year} placeholder)', '© {year} orhues. All Rights Reserved.', 'string'],
            ['legal', 'legal.tagline', 'Footer tagline', 'Crafted with Passion in Kerala', 'string'],

            // SEO
            ['seo', 'seo.default_title', 'Default page title', 'Orhues — Premium Saffron from Kerala', 'string'],
            ['seo', 'seo.default_description', 'Default meta description', 'Premium indoor-cultivated saffron from Thrissur, Kerala. Hand-harvested, lab-tested, and ethically sourced.', 'text'],
            ['seo', 'seo.og_image_path', 'Open Graph image', null, 'image'],
        ];

        foreach ($settings as $i => [$group, $key, $label, $value, $type]) {
            $setting = SiteSetting::firstOrNew(['key' => $key]);

            // Bookkeeping always catches up: a renamed label or a corrected type
            // should reach an existing row.
            $setting->group = $group;
            $setting->label = $label;
            $setting->type = $type;
            $setting->sort_order = $i;

            // The value is the client's, and only seeded when the row is new.
            // This used to be an updateOrCreate over the whole array, so running
            // `db:seed` on a live site silently reverted all ~55 settings —
            // brand name, phone, email, every form label — to these defaults.
            if (! $setting->exists) {
                $setting->value = $value;
            }

            $setting->save();
        }
    }
}
