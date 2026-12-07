<?php

namespace Tests\Feature;

use App\Models\AdminUser;
use App\Models\Destination;
use App\Models\Package;
use App\Models\TravelStyle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DestinationsAndTravelStylesTest extends TestCase
{
    use RefreshDatabase;

    public function test_destinations_overview_and_country_page_show_places_and_packages(): void
    {
        $this->seedContent();
        $japan = Destination::where('slug', 'japan')->firstOrFail();
        $this->assertNotEmpty($japan->placeList());
        [$place] = $japan->placeList()[0];
        $pkg = Package::published()->listedOn($japan)->firstOrFail();

        $this->get('/destinations')->assertOk()->assertSee('Where Will Your Journey Begin?')->assertSee('Japan')->assertSee($place)
            ->assertViewHas('destinations', fn ($ds) => $ds->count() === 19);
        $this->get('/destinations/japan')->assertOk()->assertSee('Experience Japan')->assertSee('Top Packages in Japan')
            ->assertSee($place)->assertSee($pkg->title);
        $this->get('/destinations/nowhere')->assertNotFound();
    }

    public function test_every_country_is_named_after_its_slug_and_its_intro_shows_once(): void
    {
        $this->seedContent();
        foreach (Destination::all() as $d) {
            $this->assertSame(\Illuminate\Support\Str::slug($d->name), $d->slug, "{$d->slug} is named \"{$d->name}\"");
        }
        // the country intro is the hero text only, never repeated under the other section titles
        $intro = mb_substr(trim(html_entity_decode(strip_tags((string) Destination::where('slug', 'japan')->value('description')), ENT_QUOTES | ENT_HTML5, 'UTF-8')), 0, 40);
        $this->assertSame(1, substr_count($this->get('/destinations/japan')->getContent(), e($intro)));
    }

    public function test_every_country_with_packages_on_the_source_lists_them(): void
    {
        $this->seedContent();
        foreach (['japan', 'thailand', 'vietnam', 'singapore'] as $slug) {
            $this->assertGreaterThan(0, Package::published()->listedOn(Destination::where('slug', $slug)->first())->count(), $slug);
        }
    }

    public function test_travel_style_pages_list_only_their_packages(): void
    {
        $this->seedContent();
        $style = TravelStyle::whereHas('packages')->firstOrFail();
        $mine = $style->packages()->published()->firstOrFail();
        $other = Package::published()->whereDoesntHave('travelStyles', fn ($q) => $q->whereKey($style->id))->firstOrFail();

        $this->get('/travel-styles')->assertOk()->assertSee('Unlock the Essence of Asia')->assertSee($style->name);
        $this->get('/travel-styles/'.$style->slug)->assertOk()->assertSee($mine->title)->assertDontSee($other->title);
    }

    public function test_region_pages_list_their_countries_and_packages(): void
    {
        $this->seedContent();
        $this->get('/tours/east-asia')->assertOk()->assertSee('East Asia Tours')->assertSee('Countries in East Asia')->assertSee('Japan')
            ->assertViewHas('countries', fn ($c) => $c->pluck('slug')->contains('japan') && ! $c->pluck('slug')->contains('thailand'));
    }

    public function test_sitemap_links_the_new_pages(): void
    {
        $this->seedContent();
        $this->get('/sitemap.xml')->assertOk()->assertSee(url('/destinations/japan'))->assertSee(url('/travel-styles'))->assertSee(url('/why-us'));
    }

    public function test_admin_manages_travel_styles_and_ticks_packages_into_them(): void
    {
        $this->seedContent();
        $editor = AdminUser::create(['name' => 'E', 'email' => 'e@example.com', 'password' => 'correct-horse-battery', 'role' => 'editor']);
        $this->actingAs($editor, 'admin');

        $this->get('/admin/travel-styles')->assertOk()->assertSee('Culinary Experiences');
        $this->post('/admin/travel-styles', ['name' => 'Family', 'tagline' => 'All ages', 'highlights' => "Kid-friendly stops\nShorter drives", 'is_active' => '1'])
            ->assertRedirect('/admin/travel-styles');
        $family = TravelStyle::where('slug', 'family')->first();
        $this->assertSame('All ages', $family->tagline);

        $p = Package::first();
        $this->put("/admin/packages/{$p->id}", ['title' => $p->title, 'tour_type_id' => $p->tour_type_id, 'destination_id' => $p->destination_id,
            'nights' => $p->nights, 'currency' => 'USD', 'is_published' => '1', 'travel_styles' => [$family->id]])->assertSessionHasNoErrors();
        $this->assertSame([$family->id], $p->fresh()->travelStyles->pluck('id')->all());
        $this->get('/travel-styles/family')->assertOk()->assertSee($p->title);

        $this->put("/admin/destinations/{$p->destination_id}", ['name' => $p->destination->name, 'tagline' => 'New line', 'places' => "Somewhere: nice", 'is_active' => '1'])->assertSessionHasNoErrors();
        $this->assertSame('New line', $p->destination->fresh()->tagline);

        $this->delete("/admin/travel-styles/{$family->id}")->assertRedirect('/admin/travel-styles');
        $this->assertNotNull($p->fresh());
        $this->assertCount(0, $p->fresh()->travelStyles);
    }

    public function test_a_package_can_be_featured_on_extra_destinations_from_the_package_form(): void
    {
        $this->seedContent();
        $admin = AdminUser::create(['name' => 'A', 'email' => 'a@example.com', 'password' => 'correct-horse-battery', 'role' => 'admin']);
        $this->actingAs($admin, 'admin');
        $p = Package::published()->first();
        $other = Destination::where('id', '!=', $p->destination_id)->first();
        $style = TravelStyle::first();
        $base = ['title' => $p->title, 'tour_type_id' => $p->tour_type_id, 'destination_id' => $p->destination_id, 'nights' => $p->nights, 'currency' => 'USD', 'is_published' => '1'];

        $this->get("/admin/packages/{$p->id}/edit")->assertOk()->assertSee('Where this package is featured');
        // the main destination is ignored if ticked; only extra ones are stored
        $this->put("/admin/packages/{$p->id}", $base + ['featured_destinations' => [$p->destination_id, $other->id], 'travel_styles' => [$style->id]])->assertSessionHasNoErrors();
        $this->assertSame([$other->id], $p->fresh()->featuredDestinations->pluck('id')->all());

        $this->get("/destinations/{$other->slug}")->assertViewHas('packages', fn ($l) => $l->contains('id', $p->id));
        $this->get('/packages?destination='.$other->slug)->assertViewHas('packages', fn ($l) => $l->contains('id', $p->id));
        $this->get('/destinations')->assertViewHas('destinations', fn ($ds) => $ds->firstWhere('id', $other->id)->packages_count === Package::published()->listedOn($other)->count());

        // unticking removes it again
        $this->put("/admin/packages/{$p->id}", $base)->assertSessionHasNoErrors();
        $this->assertCount(0, $p->fresh()->featuredDestinations);
        $this->assertCount(0, $p->fresh()->travelStyles);
        $this->get("/destinations/{$other->slug}")->assertViewHas('packages', fn ($l) => ! $l->contains('id', $p->id));
    }

    public function test_destination_and_travel_style_forms_tick_packages_in_and_out(): void
    {
        $this->seedContent();
        $admin = AdminUser::create(['name' => 'A', 'email' => 'a@example.com', 'password' => 'correct-horse-battery', 'role' => 'admin']);
        $this->actingAs($admin, 'admin');

        // travel style: the ticks are exactly its packages
        $style = TravelStyle::where('slug', 'jungle-encounters')->first();
        [$a, $b] = Package::orderBy('id')->take(2)->get()->all();
        $this->get("/admin/travel-styles/{$style->id}/edit")->assertOk()->assertSee('Packages on this travel style')->assertSee($a->title);
        $this->put("/admin/travel-styles/{$style->id}", ['name' => $style->name, 'is_active' => '1', 'package_picker' => '1', 'package_ids' => [$a->id, $b->id]])->assertSessionHasNoErrors();
        $this->assertEqualsCanonicalizing([$a->id, $b->id], $style->fresh()->packages->pluck('id')->all());
        $this->put("/admin/travel-styles/{$style->id}", ['name' => $style->name, 'is_active' => '1', 'package_picker' => '1'])->assertSessionHasNoErrors();
        $this->assertCount(0, $style->fresh()->packages);

        // destination: own packages are always listed; only extra ones are stored as featured
        $dest = Destination::where('slug', 'japan')->first();
        $own = Package::where('destination_id', $dest->id)->first();
        $extra = Package::where('destination_id', '!=', $dest->id)->first();
        $this->get("/admin/destinations/{$dest->id}/edit")->assertOk()->assertSee('(main destination)');
        $this->put("/admin/destinations/{$dest->id}", ['name' => $dest->name, 'is_active' => '1', 'package_picker' => '1', 'package_ids' => [$own->id, $extra->id]])->assertSessionHasNoErrors();
        $this->assertSame([$extra->id], $dest->fresh()->featuredPackages->pluck('id')->all());
        $this->get('/destinations/japan')->assertViewHas('packages', fn ($l) => $l->contains('id', $extra->id) && $l->contains('id', $own->id));
    }
}
