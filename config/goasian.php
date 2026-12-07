<?php

/*
|--------------------------------------------------------------------------
| Go Asian Tours: brand-level configuration
|--------------------------------------------------------------------------
| Anything an editor should change lives in the `settings` table (Admin >
| Site settings). The values below are the defaults used until it is set.
| Values written as [CONFIRM: ...] are placeholders listed in
| docs/reference/CONTENT_TO_CONFIRM.md. Never invent business facts here.
*/

return [

    // Bump when the consent wording or Terms/Privacy change materially.
    'terms_version' => '2026-11-draft-1',

    // Stored with every enquiry as evidence. {company} is replaced by the
    // legal company name. DO NOT edit the wording without legal sign-off.
    'consent_text' => 'I agree to the Terms and Conditions and Privacy Policy provided by {company}. '
        .'By providing my phone number, I consent to receive SMS messages from {company} regarding my enquiry, '
        .'booking updates, itinerary updates, reminders, and customer support. Message and data rates may apply. '
        .'Reply STOP to unsubscribe or HELP for assistance. Consent is not a condition of purchase.',

    // First-touch tracking cookie lifetime in days.
    'tracking_days' => 30,
    'tracking_keys' => ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'gclid', 'gbraid', 'wbraid', 'utm_device', 'utm_adcreative', 'utm_adposition'],

    // Enquiries allowed per IP per minute / per hour.
    'rate_limit_per_minute' => 3,
    'rate_limit_per_hour' => 10,

    'form_names' => [
        'hero_quiz' => 'Hero quiz',
        'header_modal' => 'Header modal',
        'package_quote' => 'Package quote',
        'package_question' => 'Ask a question',
        'contact' => 'Contact page',
        'newsletter' => 'Newsletter',   // email only (package pages, "Stay connected on special offers")
    ],

    'statuses' => ['new' => 'New', 'contacted' => 'Contacted', 'quoted' => 'Quoted', 'won' => 'Won', 'lost' => 'Lost'],

    // Default site settings (override in admin).
    'defaults' => [
        'brand_name' => 'Go Asian Tours',
        'company_name' => 'Go Asian Tours',   // [CONFIRM: legal company name] (Admin > Site settings)
        'tagline' => 'Explore Asia in Luxury',
        'phone' => '+15712902949',          // from goasiantours.com (2026-12-07)
        'phone_display' => '1 571-290-2949',
        'email' => 'info@goasiantours.com',
        'address' => 'Kilroys House, Patrick Street, Mullingar, Co. Westmeath, N91 N6CW, Ireland',
        'opening_hours' => "Monday – Friday: 9:00 AM – 7:00 PM (GMT+7)
Saturday: 10:00 AM – 4:00 PM
Sunday: Closed (Available via email)",   // as on goasiantours.com/contact-us
        'facebook_url' => 'https://www.facebook.com/goasiantours',
        'instagram_url' => 'https://www.instagram.com/goasiantours',
        'tiktok_url' => 'https://www.tiktok.com/@goasiantours',
        'youtube_url' => '',
        'notification_emails' => '',
        'gtm_id' => '',
        // ON with the rating goasiantours.com shows in its "Rated 4.9/5 on Google" trust badge (copied 2026-12-07; listed in
        // CONTENT_TO_CONFIRM.md). Drives that badge on the survey heroes and package pages (partials/gat/trust-badges).
        'google_rating_enabled' => '1',
        'google_rating' => '4.9',
        'google_reviews_count' => '',
        'google_reviews_url' => '',
        'recaptcha_site_key' => '',
        'recaptcha_secret_key' => '',
        'modal_discount_percent' => '',
        'footer_text' => 'Our service ensures you get the most authentic experience of Asia. Tailored to your preferences, it offers insider access, curated activities, and personalized recommendations to elevate your journey.',
        'default_meta_title' => 'Go Asian Tours | Luxury Private Tours of Asia',
        'default_meta_description' => 'Explore Asia in luxury: bespoke private tours of Japan, Thailand, Vietnam, Singapore and 15 more countries, with private transfers, expert guides and luxury stays.',
        'default_og_image' => '',
        'logo' => '',
        'favicon' => '',
    ],
];
