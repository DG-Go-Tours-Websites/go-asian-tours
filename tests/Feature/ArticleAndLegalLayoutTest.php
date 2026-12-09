<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Articles and Terms/Privacy follow the goasiantours.com layouts (2026-12-09). */
class ArticleAndLegalLayoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_article_shows_the_title_band_and_the_photos_in_its_text(): void
    {
        $this->seedContent();
        Post::create(['title' => 'Top 10 Places', 'slug' => 'top-10-places', 'is_published' => true, 'published_at' => now()->subDay(),
            'body' => '<p>Intro.</p><h3>1. Kyoto, Japan</h3><p><img src="/storage/media/kyoto-1024.webp" alt="Kyoto" width="800" height="416"></p><p>Temples.</p>']);

        $this->get('/guides/top-10-places')->assertOk()
            ->assertSee('id="post-title"', false)
            ->assertSeeInOrder(['Top 10 Places', 'Intro.', '1. Kyoto, Japan', '/storage/media/kyoto-1024.webp', 'Temples.'], false)
            ->assertSee('class="gat-article"', false)
            ->assertDontSee('More Articles');
    }

    public function test_legal_text_between_headings_becomes_a_paragraph_and_subsections_are_marked(): void
    {
        $this->seedContent();
        Page::where('key', 'terms')->first()->update(['content' => "<h3>2. Booking</h3>\n<h3>2.1 How to Book\n</h3>\nBy phone or online.\n<h3>2.2 Review</h3><p>Read the terms.</p>"]);

        $this->get('/terms-and-conditions')->assertOk()
            ->assertSee('<p>By phone or online.</p>', false)
            ->assertSee('<h3 class="gat-legal-sub">2.1 How to Book', false)
            ->assertSee('<h3>2. Booking</h3>', false);
    }
}
