<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeHeroTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_has_one_h1_and_the_source_sections(): void
    {
        $this->seedContent();
        $home = $this->get('/')->assertOk()->assertSee('Explore Asia in Luxury')->assertSee('Unlock the Essence of Asia')->assertSee('Our Story,')->getContent();
        $this->assertSame(1, preg_match_all('/<h1[\s>]/', $home));
        $this->assertStringContainsString('id="hero-dest"', $home); // the source's "Enter Destination" picker
    }

    public function test_the_home_hero_text_is_editable_in_admin_pages(): void
    {
        $this->seedContent();
        \App\Models\Page::byKey('home')->update(['data' => ['hero_h1' => 'A New Headline']]);
        $this->get('/')->assertOk()->assertSee('A New Headline')->assertDontSee('Explore Asia in Luxury</h1>', false);
    }

    public function test_the_go_germany_snapshot_pages_are_not_part_of_this_site(): void
    {
        foreach (['/test-home', '/hero-old', '/home-old-2', '/hero-section'] as $url) {
            $this->get($url)->assertNotFound();
        }
        $this->assertStringNotContainsString('hero-old', $this->get('/robots.txt')->getContent());
    }
}
