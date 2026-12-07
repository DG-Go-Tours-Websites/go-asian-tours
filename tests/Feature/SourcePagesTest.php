<?php

namespace Tests\Feature;

use App\Models\Package;
use App\Models\Page;
use App\Models\Post;
use App\Models\TourType;
use App\Support\Html;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Content copied from goasiantours.com: content pages, the Why Us page and the source URL redirects. */
class SourcePagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_content_page_shows_its_text_headline_and_listed_packages(): void
    {
        $this->seedContent();
        $p = Package::published()->first();
        Page::create(['key' => 'src-test', 'slug' => 'bespoke-travel', 'template' => 'content', 'title' => 'Bespoke Travel',
            'content' => '<h2>Bespoke Journeys Across Asia</h2><p>Every journey is designed with intention.</p>',
            'data' => ['packages' => [$p->slug]]]);

        $this->get('/bespoke-travel')->assertOk()->assertSee('<h1 id="page-title"', false)->assertSee('Bespoke Journeys Across Asia')
            ->assertSee('Every journey is designed with intention.')->assertSee($p->title);
        $this->get('/no-such-page')->assertNotFound();
        $this->get('/sitemap.xml')->assertOk()->assertSee(url('/bespoke-travel'));
    }

    public function test_why_us_page_has_the_five_steps(): void
    {
        $this->seedContent();
        $this->get('/why-us')->assertOk()->assertSee('A seamless 5-step process')->assertSee('Explore &amp; Get Inspired', false)
            ->assertSee('Travel in Style &amp; Comfort', false)->assertSee('Our seamless process');
    }

    public function test_source_urls_redirect_to_the_copied_pages(): void
    {
        $this->seedContent();
        $p = Package::published()->first();
        $post = Post::create(['title' => 'A Guide', 'slug' => 'a-guide', 'body' => '<p>Text</p>', 'is_published' => true, 'published_at' => now()->subDay()]);

        $this->get('/about-us')->assertRedirect(route('about'))->assertStatus(301);
        $this->get('/contact-us')->assertRedirect(route('contact'));
        $this->get('/testimonial')->assertRedirect(route('testimonials'));
        $this->get('/meet-the-team')->assertRedirect(route('team'));
        $this->get('/articles')->assertRedirect(route('blog.index'));
        $this->get('/blog')->assertRedirect(route('blog.index'));
        $this->get('/japan')->assertRedirect(route('destinations.show', 'japan'));
        $this->get('/philippines')->assertRedirect(route('destinations.show', 'philippines'));
        $this->get('/package/'.$p->slug)->assertRedirect(route('packages.show', $p->slug));
        $this->get('/'.$post->slug)->assertRedirect(route('blog.show', $post->slug))->assertStatus(301);
        $this->get('/2025/08/05')->assertRedirect(route('blog.index'));
        $this->get('/admin')->assertRedirect(); // the /{slug} page route never shadows the admin
    }

    public function test_package_without_a_country_still_renders(): void
    {
        $this->seedContent();
        $pkg = Package::create(['tour_type_id' => TourType::first()->id, 'destination_id' => null, 'title' => 'Grand Asia Journey',
            'slug' => 'grand-asia-journey', 'nights' => 5, 'is_published' => true, 'description' => '<p>Several countries.</p>',
            'itinerary' => [['title' => 'ARRIVAL', 'body' => 'Welcome.', 'images' => []]],
            'overnights' => [['place' => 'Bangkok', 'nights' => 5]], 'inclusions' => ['Daily Breakfast']]);

        $this->get($pkg->url())->assertOk()->assertSee('Grand Asia Journey')->assertSee('ARRIVAL')
            ->assertSee('Bangkok')->assertSee('Daily Breakfast');
        $this->get('/packages')->assertOk()->assertSee('Grand Asia Journey');
    }

    public function test_sanitiser_keeps_site_hosted_images_only(): void
    {
        $html = Html::clean('<figure><img src="/storage/media/x-1280.webp" alt="A temple" width="1280" height="720" onerror="alert(1)"></figure><img src="https://evil.example/x.png">');
        $this->assertStringContainsString('<img src="/storage/media/x-1280.webp" alt="A temple" width="1280" height="720">', $html);
        $this->assertStringNotContainsString('evil.example', $html);
        $this->assertStringNotContainsString('onerror', $html);
    }
}
