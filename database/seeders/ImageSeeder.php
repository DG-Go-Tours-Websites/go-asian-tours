<?php

namespace Database\Seeders;

use App\Models\Media;
use App\Models\Page;
use App\Models\Setting;
use App\Services\ImageService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

/**
 * Imports the openly licensed photos in database/seed-images (photographer, licence and source per file in
 * credits.json, shown on /photo-credits; see docs/reference/IMAGE_CREDITS.md) and sets the home hero / share image.
 * Pages, tour types, destinations, styles and packages pick their photos by stem in CatalogSeeder.
 * `php artisan images:import-seed` (run on every deploy) imports any stem listed here that is not in the library yet.
 */
class ImageSeeder extends Seeder
{
    public const ALT = [
        // goasiantours.com design photos (the company's own; reused with the owner's confirmation, 2026-11-30)
        'gat-hero' => 'A steam train crossing the curving Glenfinnan Viaduct among autumn hills in the Scottish Highlands',
        'gat-about-1' => 'Scottish landscape from the Go Asian Tours about section',
        'gat-about-2' => 'Historic Scottish street with church spire and stone buildings',
        'gat-about-3' => 'Scottish castle and countryside',
        'gat-type-self-drive' => 'A car on a Highland road, for Self Drive tours',
        'gat-type-coach' => 'A touring coach in front of the Edinburgh skyline, for Coach Tours',
        'gat-type-chauffeur' => 'A chauffeur-driven car in the Scottish countryside, for Chauffeur Driven tours',
        'gat-band-adventure' => 'Scottish Highland landscape behind the Start Your Scotland Adventure section',
        'gat-band-earlybird' => 'Scottish landscape behind the early-bird pricing section',
        'gat-mega-scotland' => 'A Scottish castle by the water',
        'gat-mega-england' => 'Historic college buildings and domes in Oxford, England',
        'gat-mega-wales' => 'A suspension bridge over the Menai Strait in Wales',
        'gat-mega-ch-scotland' => 'The Old Man of Storr on the Isle of Skye',
        'gat-mega-ch-england' => 'English countryside village',
        'gat-mega-ch-wales' => 'The Pembrokeshire coast in Wales',
        'gat-mega-edinburgh' => 'Edinburgh at dusk with the castle and old town',
        'gat-mega-inveraray' => 'Inveraray Castle in Argyll',
        'gat-mega-team' => 'The Go Asian Tours team',
        'gat-mega-testimonial' => 'Go Asian Tours travelers on a trip in Scotland',
        'gat-mega-terms' => 'Eilean Donan Castle and its footbridge',
        'hero-eilean-donan' => 'Eilean Donan Castle and its stone footbridge reflected in Loch Duich, with the hills of Kintail behind',
        'banner-highlands' => 'Buachaille Etive Mòr rising above the moor at the entrance to Glen Coe',
        'band-loch' => 'Loch Lomond and its islands seen from the slopes of Ben Lomond',
        'dest-edinburgh' => 'Edinburgh Castle on Castle Rock above the rooftops and spires of the Old Town',
        'dest-skye' => 'The Old Man of Storr rock pinnacle on the Trotternish ridge, Isle of Skye',
        'dest-loch-ness' => 'Urquhart Castle ruins on a headland above Loch Ness',
        'dest-glencoe' => 'The Three Sisters of Glen Coe above the green valley floor',
        'dest-st-andrews' => 'The stone pier and harbour at St Andrews on the Fife coast',
        'type-self-drive' => 'An open road running through a Highland glen between mountains',
        'type-chauffeur' => 'A quiet road along Glen Etive towards the mountains',
        'type-coach' => 'A white touring coach parked on a street in a Scottish town',
        'style-slow' => 'Boats moored in the sheltered bay at Plockton on Loch Carron',
        'style-luxury' => 'Dunrobin Castle above its formal gardens in the Highlands',
        'hl-royal-mile' => 'Tall stone tenements and shopfronts on the Royal Mile in Edinburgh',
        'hl-calton-hill' => 'The Nelson Monument and the National Monument on Calton Hill above the Firth of Forth',
        'hl-stirling-castle' => 'Stirling Castle on its wooded rock above the town',
        'hl-kelpies' => 'The Kelpies, two giant steel horse-head sculptures at the Helix park in Falkirk',
        'hl-quiraing' => 'The green ridges and pinnacles of the Quiraing on the Isle of Skye',
        'hl-fairy-pools' => 'A waterfall pouring into a clear pool at the Fairy Pools in Glen Brittle',
        'hl-neist-point' => 'Neist Point lighthouse on the cliffs at the western tip of Skye',
        'hl-dunvegan' => 'Dunvegan Castle on its rock above the seaweed-covered shore of Loch Dunvegan',
        'hl-portree' => 'Colorful houses along the harbour in Portree, Isle of Skye',
        'hl-culloden' => 'Leanach Cottage, a thatched stone cottage on Culloden Battlefield',
        'hl-inverness' => 'Inverness Castle on the hill above the River Ness',
        'hl-fort-augustus' => 'Boats in the Caledonian Canal locks at Fort Augustus',
        'hl-distillery' => 'Copper pot stills inside a Highland whisky distillery',
        'hl-cairngorms' => 'A road winding through a valley in the Cairngorms National Park',
        'hl-glenfinnan-viaduct' => 'A steam train crossing the curving Glenfinnan Viaduct',
        'hl-ben-nevis' => 'Ben Nevis under snow above Loch Linnhe, with an old boat on the shore at Corpach',
        'hl-oban' => 'Fishing boats and the harbour front at Oban',
        'hl-glencoe-lochan' => 'Mountains and trees reflected in still water at Glencoe Lochan',
        'hl-old-course' => 'The Swilcan Bridge and the R&A clubhouse on the Old Course at St Andrews',
        'hl-st-andrews-cathedral' => 'Evening light on the ruins of St Andrews Cathedral and St Rule\'s Tower',
        'hl-crail' => 'Whitewashed houses above the harbour at Crail in the East Neuk of Fife',
        'hl-falkland' => 'Falkland Palace in the village of Falkland, Fife',
        'hl-edinburgh-castle' => 'Edinburgh Castle gatehouse seen from the Esplanade',
        'hl-castle-stalker' => 'Castle Stalker on its small island in Loch Laich, with the hills of Morvern behind',
        'hl-loch-lomond' => 'Sheep grazing on the shore of Loch Lomond in the evening light',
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

        $hero = Media::where('original_name', 'gat-hero.jpg')->first();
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
