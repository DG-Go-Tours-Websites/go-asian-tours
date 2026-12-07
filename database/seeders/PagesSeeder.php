<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Support\Html;
use Illuminate\Database\Seeder;

/**
 * The CMS pages (title, SEO, editable text). Copy is from goasiantours.com (copied 2026-12-07): the About text, and
 * Terms and Privacy as published there (database/seeders/data/source/page-content.json). The source has no meta
 * descriptions, so those are written here from the page's own text. Only creates pages that do not exist yet.
 */
class PagesSeeder extends Seeder
{
    public function run(): void
    {
        $legal = collect(json_decode(file_get_contents(database_path('seeders/data/source/page-content.json')), true)['pages'])->keyBy('slug');
        $review = '<p><strong>[CONFIRM: copied from goasiantours.com. Have it reviewed by a qualified lawyer, including the SMS consent wording, before launch.]</strong></p>';

        $pages = [
            'home' => ['title' => 'Home', 'content' => null, 'data' => [],
                'seo_title' => 'Go Asian Tours | Luxury Private Tours of Asia',
                'meta_description' => 'Explore Asia in luxury: bespoke private tours of Japan, Thailand, Vietnam, Singapore and 15 more countries, with private transfers, expert guides and luxury stays.'],
            'about' => ['title' => 'About Us', 'content' => '<h2>Bespoke Journeys Across Asia</h2>'
                .'<p>At Go Asian Tours, we redefine luxury travel with curated experiences that are as elegant as they are immersive. From the gilded serenity of mountaintop monasteries to the private seclusion of sapphire-blue archipelagos, every journey is designed with intention, precision, and exclusivity. We partner with the finest properties, expert local guides, and cultural insiders to craft seamless itineraries that indulge your senses and elevate your perspective. This is travel—tailored with distinction, delivered with grace.</p>'
                .'<h2>Our Story</h2>'
                .'<p>Go Asian Tours was founded on a love for refined discovery and a deep admiration for Asia’s timeless beauty and traditions. Guided by a team of seasoned jetsetters and cultural tastemakers, we set out to create a travel company where every journey becomes a masterpiece. With an eye for elegance and a heart for authenticity, our vision was simple: to transform exploration into an artful expression of luxury.</p>'
                .'<h2>What Sets Us Apart</h2>'
                .'<p>At Go Asian Tours, luxury isn’t just about five stars, it’s about five senses. We believe in travel that awakens wonder, nurtures connections, and leaves you with stories you\'ll tell for a lifetime. Our dedicated travel designers, with their intimate local knowledge and global standards, ensure that every journey is exceptional from the first call to your final sunset.</p>'
                .'<h3>Our Commitment to You</h3><ul><li>Tailored service with personal attention</li><li>Access to rare and remarkable destinations</li><li>Ethical, transparent, and sustainable practices</li><li>Discreet luxury with safety and privacy at the core</li></ul>',
                'seo_title' => 'About Us | Go Asian Tours',
                'meta_description' => 'Go Asian Tours creates bespoke luxury journeys across Asia with the finest properties, expert local guides and cultural insiders.'],
            'why' => ['title' => 'Why Us?', 'content' => '<p>We deliver exceptional, immersive journeys defined by comfort, exclusivity, and cultural depth. We curate every detail with care, ensuring our guests enjoy unforgettable adventures with a touch of luxury and authenticity.</p>',
                'seo_title' => 'Why Travel With Us | Go Asian Tours',
                'meta_description' => 'Why travelers choose Go Asian Tours: a seamless 5-step process, expert local guides, VIP access and every detail handled from arrival to departure.'],
            'team' => ['title' => 'Meet The Team', 'content' => null, 'data' => [],
                'seo_title' => 'Meet The Team | Go Asian Tours',
                'meta_description' => 'Meet the Go Asian Tours travel consultants who design your tailor-made journey across Asia.'],
            'contact' => ['title' => 'Contact Us', 'content' => '<p>Fill out the quick form below and one of our Travel Designers will respond within 24 hours.</p>',
                'seo_title' => 'Contact Us | Go Asian Tours',
                'meta_description' => 'Contact Go Asian Tours by phone, email or the quick form, and one of our Travel Designers will respond within 24 hours.'],
            'terms' => ['title' => 'Terms and Conditions', 'content' => $review.Html::clean($legal['terms-and-conditions']['body']),
                'seo_title' => 'Terms and Conditions | Go Asian Tours', 'meta_description' => 'The terms and conditions for enquiries and bookings with Go Asian Tours.'],
            'privacy' => ['title' => 'Privacy Policy', 'content' => $review.Html::clean($legal['privacy-policy']['body']),
                'seo_title' => 'Privacy Policy | Go Asian Tours', 'meta_description' => 'How Go Asian Tours collects, uses and protects your personal information.'],
            'thank-you' => ['title' => 'Thank you', 'content' => null, 'data' => [], 'seo_title' => 'Thank you for your enquiry', 'meta_description' => '', 'noindex' => true],
        ];

        foreach ($pages as $key => $p) {
            Page::firstOrCreate(['key' => $key], $p);
        }
    }
}
