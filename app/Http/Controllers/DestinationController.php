<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\Package;
use App\Models\Post;
use App\Models\Testimonial;
use App\Support\Seo;

/** /destinations overview and one page per country, laid out like goasiantours.com/destinations/ and /destinations/{country}/. */
class DestinationController extends Controller
{
    public function index()
    {
        $destinations = Destination::withListedCounts(Destination::active()->get());

        return view('destinations.index', [
            'destinations' => $destinations,
            'tiles' => collect(HomeController::TILES)->map(fn ($s) => $destinations->firstWhere('slug', $s))->filter()->values(),
            'testimonials' => Testimonial::forPage(),
            'seo' => Seo::make('Discover Asia One Remarkable Destination at a Time',
                'Luxury private tours of '.$destinations->pluck('name')->join(', ', ' and ').'. Asia is a continent of contrasts, where ancient traditions meet modern luxury.', [
                    'image' => $destinations->first()?->image,
                    'breadcrumbs' => [['name' => 'Home', 'url' => url('/')], ['name' => 'Destinations', 'url' => route('destinations.index')]],
                ]),
        ]);
    }

    public function show(string $slug)
    {
        $destination = Destination::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $packages = Package::published()->listedOn($destination)->with(['images'])->get();

        return view('destinations.show', [
            'destination' => $destination, 'packages' => $packages,
            'testimonials' => Testimonial::forPage('destination_id', $destination->id),
            // the country's own articles first, then the latest ones
            'posts' => Post::published()->where('category', $destination->name)->take(3)->get()
                ->concat(Post::published()->where(fn ($q) => $q->whereNull('category')->orWhere('category', '!=', $destination->name))->take(3)->get())->take(3),
            'seo' => Seo::make($destination->seo_title ?: "Luxury {$destination->name} Tours", $destination->meta_description ?: $destination->summary, [
                'image' => $destination->image,
                'breadcrumbs' => [['name' => 'Home', 'url' => url('/')], ['name' => 'Destinations', 'url' => route('destinations.index')], ['name' => $destination->name, 'url' => route('destinations.show', $destination->slug)]],
            ]),
        ]);
    }
}
