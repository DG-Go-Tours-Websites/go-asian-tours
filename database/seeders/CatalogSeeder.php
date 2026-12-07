<?php

namespace Database\Seeders;

use App\Models\Destination;
use App\Models\TourType;
use App\Models\TravelStyle;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Tour types (the three regions of Asia), destinations (the 19 countries) and the 8 travel styles, from
 * database/seeders/data/asia.php and the country text copied from goasiantours.com
 * (database/seeders/data/source/destinations.json). Packages are not seeded here: the real ones come from
 * `php artisan source:import`. Photos are linked by stem when ImageSeeder has imported them (not in tests); the
 * import adds the country hero and place photos. Only creates rows whose slug does not exist yet, so admin edits
 * are never overwritten.
 */
class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $data = require database_path('seeders/data/asia.php');
        $source = collect(json_decode(file_get_contents(database_path('seeders/data/source/destinations.json')), true))->keyBy('slug');
        $img = fn (?string $stem) => ImageSeeder::path($stem);

        $i = 0;
        foreach ($data['tour_types'] as $slug => [$name, $icon, $summary, $countries, $stem]) {
            TourType::firstOrCreate(['slug' => $slug], [
                'name' => $name, 'icon' => $icon, 'summary' => $summary, 'description' => '<p>'.e($summary).'</p>',
                'highlights' => null, 'inclusions' => $data['inclusions'], 'image' => $img($stem), 'sort' => $i++,
                'seo_title' => "Luxury {$name} Tours",
                'meta_description' => Str::limit("Private, tailor-made {$name} tours from Go Asian Tours. {$summary}", 155),
            ]);
        }

        foreach ($data['destinations'] as $i => $slug) {
            $d = $source[$slug] ?? null;
            $name = $d['name'] ?? $data['extra_destinations'][$slug];
            $places = collect($d['places'] ?? [])->map(fn ($p) => $p['note'] ? "{$p['name']}: {$p['note']}" : $p['name'])->join("\n");
            Destination::firstOrCreate(['slug' => $slug], [
                'name' => $name, 'tagline' => $d['tagline'] ?? null,
                'summary' => $d ? Str::limit((string) ($d['summary'] ?: $d['tagline']), 480) : null,
                'description' => $d && $d['description'] ? '<p>'.e($d['description']).'</p>' : null,
                'places' => $places ?: null, 'places_title' => $d['places_title'] ?? null, 'places_intro' => $d['places_intro'] ?? null,
                'image' => $img("gat-dest-$slug"), 'sort' => $i, 'is_active' => true,
                'seo_title' => "Luxury {$name} Tours & Vacation Packages",
                'meta_description' => Str::limit($d ? (string) ($d['tagline'] ?: $d['description']) : "Private, tailor-made {$name} tours from Go Asian Tours.", 155),
            ]);
        }

        $i = 0;
        foreach ($data['styles'] as $slug => [$name, $text, $categories, $stem]) {
            TravelStyle::firstOrCreate(['slug' => $slug], [
                'name' => $name, 'tagline' => null, 'summary' => $text, 'highlights' => null,
                'image' => $img($stem), 'sort' => ++$i, 'is_active' => true, 'seo_title' => "{$name} Tours in Asia",
                'meta_description' => Str::limit($text, 155),
            ]);
        }
    }

    /** Travel style slug for each source package_category slug (asia.php), used by the import. */
    public static function styleForCategory(): array
    {
        $map = [];
        foreach ((require database_path('seeders/data/asia.php'))['styles'] as $slug => [, , $categories]) {
            foreach ($categories as $c) {
                $map[$c] ??= $slug;
            }
        }

        return $map;
    }

    /** Tour type (region) slug for each destination (country) slug. */
    public static function regionForCountry(): array
    {
        $map = [];
        foreach ((require database_path('seeders/data/asia.php'))['tour_types'] as $slug => [, , , $countries]) {
            foreach ($countries as $c) {
                $map[$c] = $slug;
            }
        }

        return $map;
    }
}
