<?php

namespace Database\Seeders;

use App\Models\PageSection;
use Illuminate\Database\Seeder;

class LegalPageSectionSeeder extends Seeder
{
    public function run(): void
    {
        $sections = [
            // ============================ PRIVACY POLICY ============================
            ['privacy_policy', 'intro', [
                'eyebrow'    => 'Your Privacy Matters',
                'heading'    => 'Privacy Policy',
                'subheading' => 'This policy explains what information we collect, how we use it, and the choices you have. It applies to orhues.com and all related services.',
                'sort_order' => 0,
            ]],
            ['privacy_policy', 'information_we_collect', [
                'heading' => 'Information We Collect',
                'body'    => "We collect information you provide directly to us, such as your name, email address, phone number, and shipping details when you place an order, subscribe to our newsletter, enrol in our masterclass, or contact us.\n\nWe also automatically collect certain technical data — including your IP address, browser type, device information, and pages visited — through cookies and similar technologies to help us improve your experience.",
                'sort_order' => 1,
            ]],
            ['privacy_policy', 'how_we_use', [
                'heading' => 'How We Use Your Information',
                'body'    => "We use the information we collect to:\n• Process and fulfil your orders and deliver your products.\n• Send order confirmations, shipping updates, and customer-service responses.\n• Share newsletters, offers, and cultivation insights where you have opted in.\n• Improve our website, products, and overall customer experience.\n• Comply with legal obligations and prevent fraud.",
                'sort_order' => 2,
            ]],
            ['privacy_policy', 'sharing', [
                'heading' => 'Sharing Your Information',
                'body'    => "We do not sell your personal information. We share it only with trusted service providers who help us operate our business — such as payment processors, shipping partners, and email platforms — and only to the extent necessary to provide their services. These partners are obligated to protect your data. We may also disclose information when required by law.",
                'sort_order' => 3,
            ]],
            ['privacy_policy', 'your_rights', [
                'heading' => 'Your Rights & Choices',
                'body'    => "You may access, correct, or request deletion of your personal information at any time. You can unsubscribe from marketing emails using the link in any email, or by contacting us. Where applicable, you also have the right to object to or restrict certain processing of your data.",
                'sort_order' => 4,
            ]],
            ['privacy_policy', 'contact', [
                'heading' => 'Contact Us',
                'body'    => "If you have any questions about this Privacy Policy or how we handle your data, please reach out to us and we will be happy to help.",
                'cta_label' => 'Contact Us',
                'cta_url'   => '/contact',
                'sort_order' => 5,
            ]],

            // ============================ TERMS OF SERVICE ============================
            ['terms', 'intro', [
                'eyebrow'    => 'Please Read Carefully',
                'heading'    => 'Terms of Service',
                'subheading' => 'By accessing our website and purchasing our products, you agree to the terms set out below. Please read them carefully before using our services.',
                'sort_order' => 0,
            ]],
            ['terms', 'acceptance', [
                'heading' => 'Acceptance of Terms',
                'body'    => "By accessing or using orhues.com, placing an order, or enrolling in our masterclass, you agree to be bound by these Terms of Service and all applicable laws. If you do not agree with any part of these terms, please do not use our website or services.",
                'sort_order' => 1,
            ]],
            ['terms', 'products_pricing', [
                'heading' => 'Products & Pricing',
                'body'    => "We take care to describe and price our saffron products accurately. However, we reserve the right to correct any errors, and to change prices, product descriptions, or availability at any time without prior notice. All prices are shown in the currency indicated at checkout and are inclusive of applicable taxes unless stated otherwise.",
                'sort_order' => 2,
            ]],
            ['terms', 'orders', [
                'heading' => 'Orders & Payment',
                'body'    => "When you place an order, you make an offer to purchase which we may accept or decline. We reserve the right to refuse or cancel any order, including where a product is unavailable or where we suspect fraudulent activity. Payment must be received in full before an order is dispatched.",
                'sort_order' => 3,
            ]],
            ['terms', 'intellectual_property', [
                'heading' => 'Intellectual Property',
                'body'    => "All content on this website — including text, images, logos, product photography, and masterclass materials — is the property of orhues and is protected by copyright and other intellectual-property laws. You may not reproduce, distribute, or use our content without our written permission.",
                'sort_order' => 4,
            ]],
            ['terms', 'liability', [
                'heading' => 'Limitation of Liability',
                'body'    => "Our products and services are provided on an \"as is\" basis. To the fullest extent permitted by law, orhues shall not be liable for any indirect, incidental, or consequential damages arising from the use of our website, products, or services.",
                'sort_order' => 5,
            ]],
            ['terms', 'contact', [
                'heading' => 'Questions About These Terms',
                'body'    => "If you have any questions regarding these Terms of Service, please get in touch with our team.",
                'cta_label' => 'Contact Us',
                'cta_url'   => '/contact',
                'sort_order' => 6,
            ]],

            // ============================ SHIPPING ============================
            ['shipping', 'intro', [
                'eyebrow'    => 'Delivery Information',
                'heading'    => 'Shipping & Delivery',
                'subheading' => 'Everything you need to know about how we pack, ship, and deliver your premium Kerala saffron.',
                'sort_order' => 0,
            ]],
            ['shipping', 'processing', [
                'heading' => 'Order Processing',
                'body'    => "Orders are processed within 1–2 business days after payment is confirmed. Orders placed on weekends or public holidays are processed on the next business day. You will receive a confirmation email once your order has been dispatched.",
                'sort_order' => 1,
            ]],
            ['shipping', 'times_costs', [
                'heading' => 'Shipping Times & Costs',
                'body'    => "• Domestic (within India): 3–7 business days.\n• International: 7–21 business days, depending on the destination and customs clearance.\n\nShipping costs are calculated at checkout based on your location and order weight. We occasionally offer free-shipping promotions on qualifying orders.",
                'sort_order' => 2,
            ]],
            ['shipping', 'packaging', [
                'heading' => 'Careful Packaging',
                'body'    => "Saffron is delicate. Every order is sealed in airtight, light-protected packaging to preserve the aroma, colour, and potency of the threads from our facility to your kitchen.",
                'sort_order' => 3,
            ]],
            ['shipping', 'tracking', [
                'heading' => 'Tracking Your Order',
                'body'    => "Once your order ships, we will email you a tracking number so you can follow your parcel's journey. Please allow up to 24 hours for tracking information to become active.",
                'sort_order' => 4,
            ]],
            ['shipping', 'customs', [
                'heading' => 'International Duties & Taxes',
                'body'    => "International orders may be subject to import duties, taxes, and customs fees levied by the destination country. These charges are the responsibility of the recipient and are not included in our product or shipping prices.",
                'sort_order' => 5,
            ]],
            ['shipping', 'contact', [
                'heading' => 'Need Help With Your Delivery?',
                'body'    => "If you have any questions about shipping or the status of your order, our team is here to help.",
                'cta_label' => 'Contact Us',
                'cta_url'   => '/contact',
                'sort_order' => 6,
            ]],
        ];

        foreach ($sections as [$slug, $key, $data]) {
            PageSection::updateOrCreate(
                ['page_slug' => $slug, 'section_key' => $key],
                array_merge($data, ['page_slug' => $slug, 'section_key' => $key])
            );
        }
    }
}
