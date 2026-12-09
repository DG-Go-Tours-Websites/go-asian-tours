<?php

namespace Database\Seeders;

use App\Models\Media;
use App\Models\Page;
use App\Models\Setting;
use App\Services\ImageService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

/**
 * Imports the design photos in database/seed-images (the company's own goasiantours.com photos, downloaded by
 * scripts/source-import/fetch-design-images.php; source per file in credits.json, shown on /photo-credits) and sets the
 * home hero / share image. Tour types, destinations and travel styles pick their photos by stem in CatalogSeeder.
 * `php artisan images:import-seed` (run on every deploy) imports any stem listed here that is not in the library yet.
 */
class ImageSeeder extends Seeder
{
    public const ALT = [
        // home hero slideshow
        'gat-hero-1' => 'A seated Buddha statue between ancient brick pillars at sunset in Sukhothai, Thailand',
        'gat-hero-2' => 'A woman in a kimono with a paper umbrella looking across Lake Kawaguchi to Mount Fuji, Japan',
        'gat-hero-3' => 'The prangs of Wat Chaiwatthanaram temple in Ayutthaya, Thailand',
        'gat-hero-4' => 'The Golden Pavilion of Kinkaku-ji temple above its pond in Kyoto, Japan',
        // travel styles ("Unlock the Essence of Asia")
        'gat-essence-city' => 'The Marina Bay Sands towers and Gardens by the Bay domes in Singapore at sunset',
        'gat-essence-tropical' => 'A traveler in a long-tail boat among limestone islands in turquoise water, Thailand',
        'gat-essence-history' => 'Rows of Buddha statues draped in saffron cloth in front of an old brick stupa',
        'gat-essence-wellness' => 'A woman relaxing in a steaming outdoor hot spring bath',
        'gat-essence-jungle' => 'Floating bungalows on a jungle lake below forested limestone hills',
        'gat-essence-culinary' => 'A chef finishing a row of salmon sushi rolls',
        'gat-essence-cultural' => 'A woman in a kimono with a red umbrella on stone steps in an autumn garden in Japan',
        'gat-essence-village' => 'Thatched farmhouses in autumn colours below snow-capped Mount Fuji',
        // destination tiles
        'gat-dest-japan' => 'A five-storey pagoda among autumn trees at sunset in Japan',
        'gat-dest-vietnam' => 'Boats with sun umbrellas below a pagoda among limestone peaks in Ninh Binh, Vietnam',
        'gat-dest-thailand' => 'A woman on a beach seen through a sea cave, with limestone islands offshore in Thailand',
        'gat-dest-singapore' => 'The Merlion statue facing the Marina Bay Sands towers in Singapore',
        'gat-destpage-vietnam' => 'Limestone islands rising from the emerald water of Ha Long Bay, Vietnam',
        'gat-destpage-thailand' => 'Long-tail boats moored below limestone cliffs on a Thai island',
        // bands and sections
        'gat-band-offer' => 'A woman in a kimono with an umbrella on a lantern-lit street below a pagoda in Kyoto, Japan',
        'gat-band-reviews' => 'Marina Bay Sands and the Singapore waterfront at dusk',
        'gat-band-newsletter' => 'The Chureito Pagoda among autumn trees at sunset, with Mount Fuji behind, Japan',
        'gat-band-falls' => 'Waterfalls tumbling through autumn forest',
        'gat-story' => 'A woman in a kimono with an umbrella walking along an avenue of autumn trees in Japan',
        'gat-about-thumb' => 'A traveler in a sun hat facing a red torii gate and shrine in Japan',
        'gat-about-hero' => 'Red torii gates and lanterns along stone steps through a forest shrine in Japan',
        'gat-about-apart' => 'A woman in a kimono with a red paper umbrella walking beside a deer on a forest path',
        'gat-about-story-1' => 'Limestone cliffs rising from a turquoise lagoon',
        'gat-about-story-2' => 'A traveler in a painted conical hat watching rowing boats among limestone karsts',
        'gat-why-hero' => 'A stupa-topped stone archway between forested limestone cliffs at sunset',
        'gat-why-band' => 'Travelers on a sandy beach below limestone cliffs',
        'gat-why-row-1' => 'A woman in a red dress and sun hat standing on a rock in a tidal pool facing sea arches',
        'gat-why-row-2' => 'A group of travelers walking along a grassy hillside trail',
        'gat-why-row-3' => 'Friends with a local guide in an open-top jeep in a forest',
        'gat-why-row-4' => 'Travelers wheeling suitcases across a rope bridge towards a resort',
        'gat-why-row-5' => 'A traveler relaxing on a poolside lounger beside her suitcase',
        'gat-faq-hero' => 'Cherry trees in blossom around a lantern-lit garden pond and arched bridge at dusk',
        'gat-contact-hero' => 'A woman in a red dress with a paper umbrella walking a woven path through green rice fields to thatched huts',
        'gat-contact-side' => 'A woman in a red dress standing before an ornate pagoda gateway',
        'gat-privacy-hero' => 'An ornate white marble temple with tiered golden roofs at sunset, framed by a carved gateway',
        'gat-terms-hero' => 'Longtail boats moored on a sandy beach below forested limestone cliffs',
        'gat-why-thumb' => 'A traveler walking through a stone gateway towards a pagoda at sunrise',
        // gallery
        'gat-gallery-1' => 'A red five-storey pagoda among autumn trees in Kyoto, Japan',
        'gat-gallery-2' => 'Thatched houses reflected in a pond at Oshino Hakkai, below Mount Fuji, Japan',
        'gat-gallery-3' => 'Brick stupas and pillars on the lawns of Wat Mahathat, Sukhothai, Thailand',
        'gat-gallery-4' => 'Terraced rice fields at sunset in Mu Cang Chai, Vietnam',
        // mega menu cards
        'gat-menu-japan' => 'Thatched houses by a pond at Oshino Hakkai, Japan',
        'gat-menu-thailand' => 'Ancient brick ruins at Sukhothai, Thailand',
        'gat-menu-vietnam' => 'Terraced rice fields in the mountains of northern Vietnam',
        'gat-menu-singapore' => 'Marina Bay Sands and Gardens by the Bay, Singapore',
    ];

    public function run(): void
    {
        $dir = database_path('seed-images');
        if (! File::isDirectory($dir)) {
            return;
        }

        $svc = app(ImageService::class);
        foreach (self::ALT as $slug => $alt) {
            $file = "{$dir}/{$slug}.jpg";
            if (File::exists($file) && Media::where('original_name', "{$slug}.jpg")->doesntExist()) {
                $svc->store($file, $alt, "{$slug}.jpg");
            }
        }

        $hero = Media::where('original_name', 'gat-hero-1.jpg')->first();
        $home = Page::where('key', 'home')->first();
        if ($hero && $home && empty($home->data['hero_image'])) {
            $home->update(['data' => array_merge($home->data ?? [], ['hero_image' => $hero->path]), 'og_image' => $hero->path]);
            Setting::put('default_og_image', $hero->path);
        }
    }

    /** Stored path of a seeded photo, or null when it is not imported (e.g. in tests). */
    public static function path(?string $stem): ?string
    {
        return $stem ? Media::where('original_name', "{$stem}.jpg")->value('path') : null;
    }
}
