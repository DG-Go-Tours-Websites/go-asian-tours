<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\Package;
use App\Models\Page;
use App\Models\Testimonial;
use App\Support\Seo;

/** About, Contact, Terms, Privacy and the pages copied from goasiantours.com: all editable in Admin > Pages. */
class PageController extends Controller
{
    private function render(string $key, string $view, string $routeName, array $extra = [])
    {
        $page = Page::byKey($key);

        return view($view, $extra + [
            'page' => $page, 'content' => self::content($page),
            'seo' => Seo::make($page->seo_title ?: $page->title, $page->meta_description, [
                'image' => $page->og_image, 'noindex' => $page->noindex,
                'breadcrumbs' => [['name' => 'Home', 'url' => url('/')], ['name' => $page->title, 'url' => route($routeName)]],
            ]),
        ]);
    }

    /** Page rich text cut at each <h2>: [['title' => heading text, 'html' => what follows it], ...]; text before the first h2 is dropped. */
    public static function blocks(string $html): array
    {
        $parts = preg_split('~<h2[^>]*>(.*?)</h2>~s', $html, -1, PREG_SPLIT_DELIM_CAPTURE);
        $out = [];
        for ($i = 1; $i < count($parts); $i += 2) {
            $out[] = ['title' => trim(html_entity_decode(strip_tags($parts[$i]))), 'html' => trim($parts[$i + 1] ?? '')];
        }

        return $out;
    }

    /** Page rich text with {company} filled in and a leading heading that only repeats the page title removed. */
    public static function content(Page $page): string
    {
        $html = str_replace('{company}', e(\App\Models\Setting::get('company_name')), (string) $page->content);
        $title = preg_replace('/[^a-z]/', '', strtolower($page->title));

        return preg_replace_callback('~^\s*<h[1-3]>(.*?)</h[1-3]>~s', fn ($m) => preg_replace('/[^a-z]/', '', strtolower(strip_tags($m[1]))) === $title
            || in_array(preg_replace('/[^a-z]/', '', strtolower(strip_tags($m[1]))), ['aboutus', 'termsandconditions', 'privacypolicy'], true) ? '' : $m[0], $html);
    }

    public function about() { return $this->render('about', 'pages.about', 'about', ['testimonials' => Testimonial::forPage()]); }

    public function why() { return $this->render('why', 'pages.why', 'why', ['testimonials' => Testimonial::forPage()]); }

    /** Meet Our Team: consultant cards from Admin > Team, intro text from Admin > Pages. */
    public function team() { return $this->render('team', 'pages.team', 'team', ['members' => \App\Models\TeamMember::active()->get()]); }

    public function testimonials()
    {
        return view('pages.testimonials', [
            'testimonials' => Testimonial::active()->get(),
            'seo' => Seo::make('Traveler Testimonials', 'What travelers say about their journeys across Asia with Go Asian Tours.', [
                'canonical' => route('testimonials'),
                'breadcrumbs' => [['name' => 'Home', 'url' => url('/')], ['name' => 'Testimonials', 'url' => route('testimonials')]],
            ]),
        ]);
    }

    public function faqs()
    {
        $faqs = Faq::home()->get();

        return view('pages.faqs', [
            'faqs' => $faqs,
            'testimonials' => Testimonial::forPage(),
            'posts' => \App\Models\Post::published()->reorder('published_at')->take(3)->get(), // the source's three oldest articles
            'seo' => Seo::make('Frequently Asked Questions', 'Answers about our bespoke luxury tours of Asia: experiences, planning, bookings, guides, accommodation and travel advice.', [
                'canonical' => route('faqs'), 'schema' => [Seo::faqSchema($faqs)],
                'breadcrumbs' => [['name' => 'Home', 'url' => url('/')], ['name' => 'FAQs', 'url' => route('faqs')]],
            ]),
        ]);
    }

    public function contact()
    {
        return $this->render('contact', 'pages.contact', 'contact', [
            'testimonials' => Testimonial::forPage(),
            'posts' => \App\Models\Post::published()->reorder('published_at')->take(3)->get(),
        ]);
    }

    public function terms() { return $this->render('terms', 'pages.legal', 'terms'); }

    public function privacy() { return $this->render('privacy', 'pages.legal', 'privacy'); }

    public function credits()
    {
        $credits = json_decode((string) @file_get_contents(base_path('database/seed-images/credits.json')), true) ?: [];

        return view('pages.credits', [
            'credits' => $credits,
            'seo' => Seo::make('Photo Credits', 'Photographers and licences for images used on this website.', ['canonical' => route('credits')]),
        ]);
    }

    /** /{slug}: a content page (pages.slug, Admin > Pages), or an old goasiantours.com article address. */
    public function show(string $slug)
    {
        $page = Page::where('slug', $slug)->where('template', 'content')->first();
        if (! $page) {
            // goasiantours.com articles lived at /{slug}/
            abort_unless(\App\Models\Post::where('slug', $slug)->where('is_published', true)->exists(), 404);

            return redirect()->route('blog.show', $slug, 301);
        }
        $crumbs = [['name' => 'Home', 'url' => url('/')], ['name' => $page->title, 'url' => url($slug)]];

        $slugs = $page->data['packages'] ?? [];
        $packages = Package::published()->whereIn('slug', $slugs)->with(['tourType', 'images'])->get()
            ->sortBy(fn ($p) => array_search($p->slug, $slugs, true))->values();

        // the page's own first heading is the H1 (the source's headline), else the page title
        $content = self::content($page);
        $h1 = $page->title;
        if (preg_match('~^\s*<h[23]>(.*?)</h[23]>~s', $content, $m) && trim(strip_tags($m[1])) !== '') {
            $h1 = trim(html_entity_decode(strip_tags($m[1]), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            $content = substr($content, strlen($m[0]));
        }

        return view('pages.content', [
            'page' => $page, 'content' => $content, 'h1' => $h1, 'hero' => $page->data['hero'] ?? [], 'packages' => $packages,
            'seo' => Seo::make($page->seo_title ?: $page->title, $page->meta_description, ['image' => $page->og_image, 'noindex' => $page->noindex, 'breadcrumbs' => $crumbs]),
        ]);
    }
}
