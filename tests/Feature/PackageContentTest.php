<?php

namespace Tests\Feature;

use App\Models\Destination;
use App\Models\Package;
use App\Models\TourType;
use App\Models\TravelStyle;
use Database\Seeders\CatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** The catalogue (database/seeders/data/asia.php) and the 116 packages copied from goasiantours.com by `source:import`. */
class PackageContentTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalogue_has_the_regions_countries_styles_and_real_packages(): void
    {
        $this->seedContent();

        $this->assertSame(['east-asia', 'southeast-asia', 'south-asia'], TourType::orderBy('sort')->pluck('slug')->all());
        $this->assertSame(19, Destination::count());
        $this->assertSame(8, TravelStyle::count());
        $this->assertSame(116, Package::count());

        // ratings, review counts and "N+ Booked" are the source's own figures, never invented
        $source = collect(json_decode(file_get_contents(database_path('seeders/data/source/packages.json')), true))->keyBy('slug');
        foreach (Package::all() as $p) {
            $this->assertFalse((bool) $p->is_sample, $p->slug);
            $this->assertNotEmpty($p->source_url, $p->slug);
            $card = $source[$p->slug]['card'] ?? [];
            $this->assertEquals(is_numeric($card['rating'] ?? null) ? (float) $card['rating'] : null, $p->rating === null ? null : (float) $p->rating, $p->slug);
            $this->assertSame(isset($card['reviews']) ? (int) $card['reviews'] : null, $p->review_count, $p->slug);
            $this->assertSame(($source[$p->slug]['booked'] ?? null) ?: null, $p->booked, $p->slug);
            $this->assertStringNotContainsStringIgnoringCase('scotland', $p->title);
        }
        $this->assertSame(3, Package::where('is_featured', true)->count());
    }

    public function test_package_page_shows_duration_itinerary_and_inclusions(): void
    {
        $this->seedContent();
        $p = Package::where('slug', 'the-art-of-japanese-discovery')->firstOrFail();

        $this->get($p->url())->assertOk()->assertSee($p->title)->assertSee('8 Days / 7 Nights')
            ->assertSee('ARRIVAL IN TOKYO')->assertSee('Private Transfers')->assertSee('Enquire Now')
            ->assertSee('name="form_name" value="package_quote"', false);
    }

    public function test_reseeding_never_overwrites_admin_edits(): void
    {
        $this->seedContent();
        $p = Package::firstOrFail();
        $p->update(['title' => 'Edited in the admin']);
        $d = Destination::firstOrFail();
        $d->update(['tagline' => 'Edited tagline']);

        $this->seed(CatalogSeeder::class);
        $this->artisan('source:import', ['--only' => 'packages', '--no-images' => true])->assertSuccessful();
        $this->assertSame('Edited in the admin', $p->fresh()->title);
        $this->assertSame('Edited tagline', $d->fresh()->tagline);
    }
}
