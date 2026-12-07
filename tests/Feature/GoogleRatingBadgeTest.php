<?php

namespace Tests\Feature;

use App\Models\AdminUser;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GoogleRatingBadgeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedContent();
    }

    private function admin(): AdminUser
    {
        return AdminUser::create(['name' => 'A', 'email' => 'a@example.com', 'password' => 'correct-horse-battery', 'role' => 'admin']);
    }

    public function test_the_trust_badge_shows_the_sources_rating_by_default(): void
    {
        // copied from goasiantours.com ("Rated 4.9/5 on Google"), on the survey heroes and the package pages
        $this->get('/destinations/japan')->assertOk()->assertSee('4.9/5')->assertSee('Trusted by');
        $this->get('/packages/the-art-of-japanese-discovery')->assertOk()->assertSee('4.9/5');
    }

    public function test_admin_can_change_the_rating_link_it_to_the_reviews_or_switch_it_off(): void
    {
        $this->actingAs($this->admin(), 'admin')
            ->put('/admin/settings', ['google_rating_enabled' => '1', 'google_rating' => '4.8', 'google_reviews_url' => 'https://g.page/r/example'])
            ->assertRedirect('/admin/settings');

        $this->get('/destinations/japan')->assertOk()->assertSee('4.8/5')->assertDontSee('4.9/5')
            ->assertSee('href="https://g.page/r/example"', false);

        $this->put('/admin/settings', ['google_rating_enabled' => '0', 'google_rating' => '4.8']);
        $this->get('/destinations/japan')->assertDontSee('4.8/5')->assertDontSee('on Google')->assertSee('Trusted by');
    }

    public function test_turning_it_on_without_a_rating_is_ignored_and_bad_ratings_are_rejected(): void
    {
        $this->actingAs($this->admin(), 'admin')->put('/admin/settings', ['google_rating_enabled' => '1', 'google_rating' => ''])->assertRedirect('/admin/settings');
        $this->assertSame('0', Setting::get('google_rating_enabled'));

        $this->put('/admin/settings', ['google_rating_enabled' => '1', 'google_rating' => '7'])->assertSessionHasErrors('google_rating');
        $this->put('/admin/settings', ['google_rating_enabled' => '1', 'google_rating' => '4.9', 'google_reviews_url' => 'not a url'])->assertSessionHasErrors('google_reviews_url');
    }
}
