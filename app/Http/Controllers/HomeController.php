<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\Media;
use App\Models\Package;
use App\Models\Page;
use App\Models\Post;
use App\Models\Testimonial;
use App\Models\TravelStyle;
use App\Support\Seo;

class HomeController extends Controller
{
    /** The four countries in "Explore Asia's Finest Destinations in Style" on the goasiantours.com home page, in its order. */
    public const TILES = ['japan', 'vietnam', 'thailand', 'singapore'];

    public function __invoke()
    {
        $page = Page::byKey('home');
        $destinations = Destination::where('is_active', true)->orderBy('sort')->get();

        return view('home', [
            'page' => $page,
            'heroSlides' => collect(['gat-hero-1', 'gat-hero-2', 'gat-hero-3', 'gat-hero-4'])->map(fn ($s) => Media::byStem($s))->filter()->values(),
            'destinations' => $destinations,
            'tiles' => collect(self::TILES)->map(fn ($s) => $destinations->firstWhere('slug', $s))->filter()->values(),
            'styles' => TravelStyle::where('is_active', true)->orderBy('sort')->get(),
            'featured' => Package::published()->where('is_featured', true)->with(['images'])->take(3)->get(),
            'testimonials' => Testimonial::forPage(),
            'posts' => Post::published()->reorder('published_at')->take(3)->get(), // oldest first, as the source's home page
            'seo' => Seo::make($page->seo_title, $page->meta_description, [
                'image' => $page->og_image, 'noindex' => $page->noindex,
            ]),
        ]);
    }
}
