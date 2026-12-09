<?php

namespace App\Console\Commands;

use App\Models\Destination;
use App\Models\Faq;
use App\Models\Media;
use App\Models\Package;
use App\Models\Page;
use App\Models\Post;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Models\TourType;
use App\Models\TravelStyle;
use App\Services\ImageService;
use App\Support\DeadLinks;
use App\Support\Html;
use Database\Seeders\CatalogSeeder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

/**
 * Imports the content copied from goasiantours.com (the owner's own site, copied 2026-12-07) from
 * database/seeders/data/source/*: the 116 packages (packages.json), the country pages (destinations.json), Terms,
 * Privacy, FAQs, team and reviews (page-content.json) and the 56 articles (posts.json). The scripts in
 * scripts/source-import/ build those files from a saved copy of the site (docs/reference/CONTENT_SOURCES.md).
 * Photos are downloaded once from goasiantours.com/wp-content/uploads (cached in storage/app/source-cache) and stored
 * in the media library; Media.original_name keeps the "src:YYYY/MM/file" reference.
 *
 * Idempotent: rows that already exist are left alone (admin edits survive) unless --refresh is given.
 * Reviews (with the source's "4 days ago" line), package card ratings and review counts are copied as the source shows
 * them (the owner confirmed the rights to the source content; listed in CONTENT_TO_CONFIRM.md for a check).
 */
class SourceImport extends Command
{
    protected $signature = 'source:import
        {--only= : Comma list of parts: packages,destinations,pages,faqs,team,testimonials,posts}
        {--refresh : Overwrite rows that already exist}
        {--no-images : Do not download photos (rows are imported without them)}';

    protected $description = 'Import the packages, country pages, pages, articles, team and reviews copied from goasiantours.com';

    private const SOURCE = 'https://goasiantours.com/wp-content/uploads/';

    private const DATA = 'database/seeders/data/source/';

    /** The three packages in the "Featured Packages" block of the source home page. */
    public const FEATURED = ['the-art-of-japanese-discovery', 'japan-privately-tokyo-mount-fuji-kyoto-osaka', 'spirits-meets-skyline'];

    /** Source page => our page key (the content goes into our own structured page). */
    private const SPECIAL = ['terms-and-conditions' => 'terms', 'privacy-policy' => 'privacy'];

    private array $media = [];

    public function __construct(private ImageService $images)
    {
        parent::__construct();
    }

    public function handle(): int
    {
        $only = array_filter(explode(',', (string) $this->option('only')));
        $run = fn (string $part) => ! $only || in_array($part, $only, true);

        // one import at a time (the first full run takes a while: ~3,000 photos are downloaded and encoded)
        $lock = \Illuminate\Support\Facades\Cache::lock('source-import:'.implode(',', $only ?: ['all']), 3 * 3600);
        if (! $lock->get()) {
            $this->warn('An import of these parts is already running.');

            return self::SUCCESS;
        }

        // destinations first: packages fall back to them for photos; the lock is released even if a part fails
        try {
            $run('destinations') && $this->destinations();
            $run('packages') && $this->packages();
            $run('pages') && $this->pages();
            $run('faqs') && $this->faqs();
            $run('team') && $this->team();
            $run('testimonials') && $this->testimonials();
            $run('posts') && $this->posts();
        } finally {
            $lock->release();
        }

        return self::SUCCESS;
    }

    // ---------------------------------------------------------------- photos

    /** "src:2026/05/file.webp" or a full upload URL -> media path (downloaded and stored once). */
    public function image(?string $ref, string $alt = ''): ?string
    {
        $ref = $this->ref($ref) ?? $ref;
        if (! $ref || ! str_starts_with($ref, 'src:')) {
            return $ref;
        }
        if (array_key_exists($ref, $this->media)) {
            return $this->media[$ref];
        }
        if ($m = Media::where('original_name', $ref)->first()) {
            return $this->media[$ref] = $m->path;
        }
        if ($this->option('no-images')) {
            return $this->media[$ref] = null;
        }

        $rel = substr($ref, 4);
        $local = storage_path('app/source-cache/'.$rel);
        if (! is_file($local) || ! filesize($local)) {
            // @mkdir: two imports running side by side can create the same folder at once
            is_dir(dirname($local)) || @mkdir(dirname($local), 0755, true) || is_dir(dirname($local));
            $url = self::SOURCE.implode('/', array_map('rawurlencode', explode('/', $rel)));
            try {
                $res = Http::timeout(90)->withHeaders(['User-Agent' => 'Mozilla/5.0 (content import)'])->sink($local)->get($url);
                clearstatcache(true, $local);
                if (! $res->successful() || ! filesize($local)) {
                    @unlink($local);
                    $this->warn("  photo missing on the source ({$res->status()}): $rel");

                    return $this->media[$ref] = null;
                }
            } catch (\Throwable $e) {
                @unlink($local);
                $this->warn("  photo download failed: $rel ({$e->getMessage()})");

                return $this->media[$ref] = null;
            }
        }

        try {
            $alt = $alt ?: Str::headline(preg_replace(['/-\d+x\d+$/', '/-scaled$/', '/[-_]\d+$/', '/[-_][a-f0-9]{13}$/'], '', pathinfo($rel, PATHINFO_FILENAME)));
            $m = $this->images->store($local, Str::limit($alt, 250, ''), $ref);
        } catch (\Throwable $e) {
            $this->warn("  photo not readable: $rel ({$e->getMessage()})");

            return $this->media[$ref] = null;
        }

        return $this->media[$ref] = $m->path;
    }

    /**
     * Photos inside an article (`<img src="src:YYYY/MM/file">` in posts.json) -> the site-hosted copy (`/storage/media/...webp`,
     * the size closest to the source's 1024px), so Html::clean keeps them. A photo that cannot be copied is left out.
     */
    private function inlineImages(string $html, string $title): string
    {
        return preg_replace_callback('~<img\s+src="(src:[^"]+)"([^>]*)>~i', function ($m) use ($title) {
            $path = $this->image($m[1], $title);
            $media = $path ? Media::where('path', $path)->first() : null;
            if (! $media || ! $media->widths) {
                return '';
            }
            $fit = collect($media->widths)->sort()->first(fn ($w) => $w >= 1024) ?? max($media->widths);
            $alt = preg_match('~\salt="([^"]*)"~i', $m[2], $a) && $a[1] !== '' ? $a[1] : e($title);

            return '<img src="/storage/'.$path.'-'.$fit.'.webp" alt="'.$alt.'" width="800" height="'
                .(int) round(800 * ($media->height ?? 533) / max(1, $media->width ?? 1024)).'" loading="lazy">';
        }, $html);
    }

    /** Full upload URL -> "src:" reference (null for anything else). */
    private function ref(?string $url): ?string
    {
        return $url && preg_match('~wp-content/uploads/(.+)$~', $url, $m) ? 'src:'.rawurldecode($m[1]) : null;
    }

    private function json(string $file): array
    {
        return json_decode(File::get(base_path(self::DATA.$file)), true);
    }

    private function alt(string $path, string $fallback): string
    {
        return Media::where('path', $path)->value('alt') ?: $fallback;
    }

    // ---------------------------------------------------------------- destinations (country pages)

    private function destinations(): void
    {
        $this->info('Destinations (country pages)');
        foreach ($this->json('destinations.json') as $d) {
            $dest = Destination::where('slug', $d['slug'])->first();
            if (! $dest) {
                continue;
            }
            $hero = array_values(array_filter(array_map(fn ($u) => $this->image($u, "{$d['name']}"), array_slice($d['hero_slides'] ?: array_filter([$d['hero']]), 0, 4))));
            $places = [];
            foreach ($d['places'] as $p) {
                if ($path = $this->image($p['image'], $p['label'])) {
                    $places[$p['name']] = $path;
                }
            }
            $attrs = ['hero_images' => $hero ?: null, 'place_images' => $places ?: null];
            if (! $dest->overview || $this->option('refresh')) {
                $attrs['overview'] = $d['overview_blurb'] ?? null;
            }
            if (! $dest->image || $this->option('refresh')) {
                $attrs['image'] = $hero[0] ?? $dest->image;
            }
            // the country page's own photo behind "Our Travelers Say It Best" (none = the standard band photo)
            if (! empty($d['reviews_image']) && (! $dest->reviews_image || $this->option('refresh'))) {
                $attrs['reviews_image'] = $this->image($d['reviews_image'], "Reviews band, {$dest->name}");
            }
            $dest->update($attrs);
            $this->line("  {$d['slug']}: ".count($hero).' hero, '.count($places).' places');
        }

        // a region without its own photo takes its first country's
        foreach (TourType::whereNull('image')->get() as $type) {
            $countries = CatalogSeeder::regionForCountry();
            $first = Destination::whereIn('slug', array_keys(array_filter($countries, fn ($r) => $r === $type->slug)))->whereNotNull('image')->orderBy('sort')->first();
            $first && $type->update(['image' => $first->image]);
        }
    }

    // ---------------------------------------------------------------- packages

    private function packages(): void
    {
        $this->info('Packages');
        $types = TourType::pluck('id', 'slug');
        $dests = Destination::pluck('id', 'slug');
        $styles = TravelStyle::pluck('id', 'slug');
        $styleFor = CatalogSeeder::styleForCategory();
        $regionFor = CatalogSeeder::regionForCountry();
        $created = 0;

        foreach ($this->json('packages.json') as $i => $p) {
            $existing = Package::withTrashed()->where('slug', $p['slug'])->first();
            if ($existing && ! $this->option('refresh')) {
                continue;
            }
            $country = $p['countries'][0] ?? null;
            $type = $types[$regionFor[$country] ?? ''] ?? $types->first();
            $days = $p['days_count'] ?: count($p['itinerary']);
            $title = $p['title'];

            $itinerary = array_map(fn ($d) => [
                'title' => (string) $d['title'], 'body' => $d['body'],
                'images' => array_values(array_filter([$this->image($d['image'], "{$title}, day {$d['n']}")])),
            ], $p['itinerary']);
            $highlights = array_map(function ($h) use ($title) {
                $images = array_values(array_filter(array_map(fn ($u) => $this->image($u, "{$title}: {$h['title']}"), $h['images'])));

                return ['title' => (string) $h['title'], 'text' => implode("\n", $h['items']), 'image' => $images[0] ?? null,
                    'items' => $h['items'], 'images' => $images];
            }, array_values(array_filter($p['highlights'], fn ($h) => $h['title'] || $h['items'])));

            $intro = (string) $p['intro'];
            $attrs = [
                'tour_type_id' => $type, 'destination_id' => $dests[$country] ?? null, 'region' => $country,
                'slug' => $p['slug'], 'title' => $title, 'subtitle' => $p['card']['subtitle'] ?? null,
                'nights' => max(1, (int) ($p['nights'] ?: $days - 1)),
                'price_from' => $p['price_from'], 'price_was' => null, 'currency' => 'USD',
                'summary' => Str::limit($intro, 480), 'description' => $intro !== '' ? '<p>'.e($intro).'</p>' : null,
                'itinerary_intro' => $p['itinerary_intro'] ? Str::limit($p['itinerary_intro'], 500) : null,
                'highlights' => $highlights, 'itinerary' => $itinerary, 'overnights' => $p['overnights'],
                'inclusions' => $p['includes'] ?: ($p['card']['inclusions'] ?? []), 'exclusions' => [],
                'map_image' => $p['map'] ? $this->image($p['map'], "Route map of {$title}") : null,
                'rating' => is_numeric($p['card']['rating'] ?? null) ? (float) $p['card']['rating'] : null,
                'review_count' => isset($p['card']['reviews']) ? (int) $p['card']['reviews'] : null,
                'is_published' => true, 'is_sample' => false, 'is_featured' => in_array($p['slug'], self::FEATURED, true),
                'is_best_seller' => (bool) ($p['card']['best_seller'] ?? false), 'booked' => $p['booked'] ?: null,
                // the source's own order (WordPress menu_order): country pages and the home page's featured three list in it
                'sort' => (int) ($p['menu_order'] ?? 100 + $i),
                'seo_title' => $title.' | Go Asian Tours',
                'meta_description' => Str::limit($intro ?: $title, 155), 'source_url' => $p['url'],
            ];
            $pkg = $existing ?? new Package();
            $pkg->fill($attrs)->save();
            $existing?->trashed() && $existing->restore();

            $pkg->featuredDestinations()->sync(collect(array_slice($p['countries'], 1))->map(fn ($c) => $dests[$c] ?? null)->filter()->values()->all());
            $pkg->travelStyles()->sync(collect($p['categories'])->map(fn ($c) => $styles[$styleFor[$c] ?? ''] ?? null)->filter()->unique()->values()->all());

            // cover first, then one photo per day for the gallery
            $pkg->images()->delete();
            $photos = array_values(array_unique(array_filter([$this->image($p['cover'], $p['cover_alt'] ?: $title), ...array_map(fn ($d) => $d['images'][0] ?? null, $itinerary)])));
            foreach (array_slice($photos, 0, 12) as $n => $path) {
                $pkg->images()->create(['path' => $path, 'alt' => $this->alt($path, $title), 'sort' => $n]);
            }
            $pkg->update(['og_image' => $photos[0] ?? null]);
            $created++;
            $this->line("  {$p['slug']}");
        }

        $this->info("  $created packages imported");
    }

    // ---------------------------------------------------------------- pages

    private function pages(): void
    {
        $this->info('Pages (Terms, Privacy)');
        foreach ($this->json('page-content.json')['pages'] as $p) {
            $key = self::SPECIAL[$p['slug']] ?? null;
            $page = $key ? Page::where('key', $key)->first() : null;
            // replace only the starter text (it carries [CONFIRM...] notes), never an edited page
            if ($page && ($this->option('refresh') || str_contains((string) $page->content, '[CONFIRM'))) {
                $page->update(['content' => Html::clean($p['body'])]);
                $this->line("  {$p['slug']} -> $key");
            }
        }
    }

    private function faqs(): void
    {
        $this->info('FAQs (general, from /faqs/)');
        $list = $this->json('page-content.json')['faqs'];
        $general = fn () => Faq::whereNull('package_id')->whereNull('tour_type_id')->whereNull('destination_id')->whereNull('travel_style_id');
        if ($general()->where('question', $list[0]['question'] ?? '')->exists() && ! $this->option('refresh')) {
            return;
        }
        $general()->update(['is_active' => false]);
        foreach ($list as $n => $f) {
            Faq::updateOrCreate(['question' => $f['question'], 'package_id' => null, 'tour_type_id' => null, 'destination_id' => null, 'travel_style_id' => null],
                ['answer' => Html::clean($f['answer']), 'sort' => $n + 1, 'is_active' => true]);
        }
        $this->line('  '.count($list).' questions');
    }

    private function team(): void
    {
        $this->info('Team (from /meet-the-team/)');
        $team = $this->json('page-content.json')['team'];
        if (TeamMember::where('name', $team[0]['name'] ?? '')->exists() && ! $this->option('refresh')) {
            return;
        }
        TeamMember::where('name', 'like', '[PLACEHOLDER%')->update(['is_active' => false]);
        foreach ($team as $n => $t) {
            // the role as the person names it in their intro ("I'm Roman, a Travel Sales Consultant for GoAsianTours"), else none
            $role = preg_match('/\b(manager|travel sales consultant|travel consultant)\b/i', ($t['teaser'] ?? '').' '.$t['intro'], $m) ? Str::title($m[1]) : null;
            TeamMember::updateOrCreate(['name' => $t['name']], [
                'role' => $role, 'bio' => Str::limit($t['teaser'] ?: $t['intro'], 400), 'profile' => Html::clean($t['bio']) ?: null,
                'image' => $this->image($t['card_photo'] ?? $t['photo'], "{$t['name']}, Go Asian Tours"), // the card photo where it differs from the profile's
                'sort' => $n + 1, 'is_active' => true,
            ]);
        }
        $this->line('  '.count($team).' people');
    }

    private function testimonials(): void
    {
        $this->info('Testimonials');
        $list = collect($this->json('page-content.json')['testimonials'])->unique(fn ($t) => $t['name'].'|'.$t['text'])->values();
        if (Testimonial::where('quote', $list[0]['text'] ?? '')->exists() && ! $this->option('refresh')) {
            return;
        }
        $dests = Destination::pluck('id', 'slug');
        Testimonial::where('is_placeholder', true)->update(['is_active' => false]);
        foreach ($list as $n => $t) {
            // the reviews on the source's home page show site-wide (general); any other review belongs to the (first) country
            // page it appears on (two show on both Bhutan and Mongolia: they go to Bhutan)
            $countries = in_array('home', $t['pages'], true) ? collect()
                : collect($t['pages'])->map(fn ($p) => str_starts_with($p, 'destinations/') ? substr($p, 13) : null)->filter()->unique()->values();
            Testimonial::updateOrCreate(['name' => $t['name'], 'quote' => $t['text']], [
                'is_placeholder' => false, 'source' => $t['when'] ?? null, 'photo' => $this->image($t['photo'], $t['name']),
                'destination_id' => $dests[$countries->first()] ?? null,
                'sort' => $n + 1, 'is_active' => true,
            ]);
        }
        $this->line('  '.$list->count().' reviews');
    }

    private function posts(): void
    {
        $this->info('Articles (travel guides)');
        $n = 0;
        $source = $this->json('posts.json');
        $firstRun = ! Post::whereIn('slug', array_column($source, 'slug'))->exists();
        foreach ($source as $p) {
            if (Post::where('slug', $p['slug'])->exists() && ! $this->option('refresh')) {
                continue;
            }
            // the bucket-list post is still Lorem ipsum on the source: imported unpublished
            $draft = str_contains(mb_strtolower(strip_tags($p['body'])), 'lorem ipsum');
            $category = $p['category'] && $p['category'] !== 'Uncategorized' ? Str::limit($p['category'], 40, '') : null;
            Post::updateOrCreate(['slug' => $p['slug']], [
                'title' => $p['title'], 'excerpt' => Str::limit(trim((string) $p['excerpt']), 480), 'category' => $category,
                'body' => DeadLinks::strip(Html::clean($this->inlineImages($p['body'], $p['title']))), 'image' => $this->image($p['image']['url'] ?? null, ($p['image']['alt'] ?? '') ?: $p['title']),
                'is_published' => ! $draft, 'published_at' => $p['date'], 'seo_title' => $p['title'],
                'meta_description' => Str::limit(trim((string) $p['excerpt']), 155), 'noindex' => $draft,
            ]);
            $n++;
        }
        // the starter guides written for the skeleton give way to the copied articles (first import only)
        if ($firstRun && $n) {
            $hidden = Post::whereNotIn('slug', array_column($source, 'slug'))->where('is_published', true)->update(['is_published' => false]);
            $this->line("  $hidden starter guides unpublished");
        }
        $this->line("  $n posts");
    }
}
