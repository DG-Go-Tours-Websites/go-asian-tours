<?php

namespace Tests\Feature;

use App\Models\AdminUser;
use App\Models\Destination;
use App\Models\Faq;
use App\Models\TravelStyle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Travel style and country FAQs: a page's own ones replace the general list; the general FAQs (from the source) stay on /faqs. */
class PageFaqTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedContent();
    }

    public function test_general_faqs_are_copied_and_show_on_the_faq_page(): void
    {
        $this->assertSame(count(json_decode(file_get_contents(database_path('seeders/data/source/page-content.json')), true)['faqs']), Faq::home()->count());
        $this->get('/faqs')->assertOk()->assertSee(Faq::home()->first()->question);
    }

    public function test_a_style_page_shows_only_its_own_faqs(): void
    {
        $style = TravelStyle::firstOrFail();
        $this->get(route('travel-styles.show', $style->slug))->assertOk()->assertDontSee('Questions about '.$style->name);
        Faq::create(['question' => 'Style only question?', 'answer' => 'Yes.', 'travel_style_id' => $style->id, 'is_active' => true]);
        $this->get(route('travel-styles.show', $style->slug))->assertOk()->assertSee('Questions about '.$style->name)
            ->assertSee('Style only question?')->assertSee('"@type":"FAQPage"', false);
        $this->get('/faqs')->assertDontSee('Style only question?');
    }

    public function test_admin_can_put_an_faq_on_a_destination_or_style_page(): void
    {
        $admin = AdminUser::create(['name' => 'A', 'email' => 'a@example.com', 'password' => 'correct-horse-battery']);
        $style = TravelStyle::where('slug', 'city-highlights')->firstOrFail();

        $this->actingAs($admin, 'admin')->get('/admin/faqs/create')->assertOk()->assertSee('Destination: Japan')->assertSee('Travel style: '.$style->name);

        $this->actingAs($admin, 'admin')->post('/admin/faqs', ['question' => 'City Q?', 'answer' => 'A.', 'place' => "travel_style_id:{$style->id}", 'is_active' => '1'])
            ->assertRedirect('/admin/faqs');
        $faq = Faq::where('question', 'City Q?')->firstOrFail();
        $this->assertSame($style->id, $faq->travel_style_id);
        $this->assertNull($faq->destination_id);
        $this->actingAs($admin, 'admin')->get("/admin/faqs/{$faq->id}/edit")->assertOk()->assertSee('value="travel_style_id:'.$style->id.'" selected', false);

        $this->actingAs($admin, 'admin')->put("/admin/faqs/{$faq->id}", ['question' => 'City Q?', 'answer' => 'A.', 'place' => '', 'is_active' => '1'])->assertRedirect();
        $this->assertNull($faq->fresh()->travel_style_id);

        $this->actingAs($admin, 'admin')->post('/admin/faqs', ['question' => 'X', 'answer' => 'Y', 'place' => 'destination_id:99999'])->assertSessionHasErrors('place');
    }
}
