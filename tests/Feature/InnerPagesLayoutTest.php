<?php

namespace Tests\Feature;

use App\Models\Faq;
use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** About, Why Us, Testimonial, FAQs and Contact follow the goasiantours.com layouts (2026-12-07). */
class InnerPagesLayoutTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedContent();
    }

    public function test_about_splits_the_admin_text_into_the_source_blocks(): void
    {
        $this->get('/about')->assertOk()
            ->assertSeeInOrder(['About Us', 'What you will get', 'Exclusive access', 'Bespoke Journeys Across Asia', 'Our Story', 'View Locations',
                'What Sets Us Apart', 'Our Commitment to You', 'Tailored service with personal attention', 'GoAsianTours Standard',
                'Partners', 'Stay connected on special offers', 'Request A Quote'])
            ->assertSee('class="gat-ticks', false);

        // an edited heading or an extra section from Admin > Pages still shows
        Page::where('key', 'about')->first()->update(['content' => Page::where('key', 'about')->first()->content.'<h2>Awards</h2><p>Extra text.</p>']);
        $this->get('/about')->assertSeeInOrder(['What Sets Us Apart', 'Awards', 'Extra text.']);
    }

    public function test_why_us_has_the_five_step_strip_and_five_numbered_rows(): void
    {
        $html = $this->get('/why-us')->assertOk()
            ->assertSeeInOrder(['Why Us?', 'How it works', 'A seamless 5-step process', 'Travel in Style &amp; Comfort', 'Luxury redefined.',
                'Our seamless process', 'Get Inspired', 'Your Trip', 'Local Guides', 'Journey', 'VIP Access', 'Partners'], false)
            ->getContent();
        $this->assertSame(5, substr_count($html, 'images/site/why-num-0'));
        $this->assertSame(5, substr_count($html, 'Request a quote <'));
    }

    public function test_testimonial_faq_and_contact_pages_follow_the_source_order(): void
    {
        $this->get('/testimonials')->assertOk()->assertSeeInOrder(['Testimonial', 'The GoAsianTours Difference', 'GoAsianTours Standard', 'Partners', 'Stay connected on special offers']);
        $this->get('/contact')->assertOk()->assertSeeInOrder(['Contact Us', 'Get in Touch with Us', 'Operating Hours', 'Send Us a Message', 'name="form_name" value="contact"', 'Request A Quote'], false);

        Faq::create(['question' => 'Destinations', 'answer' => '<ul><li>Japan</li></ul>', 'is_active' => true]);
        (require database_path('migrations/2026_12_07_000005_remove_footer_links_copied_as_faqs.php'))->up();
        $this->assertFalse(Faq::where('question', 'Destinations')->exists());
        $this->get('/faqs')->assertOk()->assertSeeInOrder(['Frequently Asked Questions', '<details', 'Stay connected on special offers'], false);
    }
}
