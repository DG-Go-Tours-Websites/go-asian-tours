<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\DestinationController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\TourTypeController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/packages', [PackageController::class, 'index'])->name('packages.index');
Route::get('/packages/{package:slug}', [PackageController::class, 'show'])->name('packages.show');
Route::get('/destinations', [DestinationController::class, 'index'])->name('destinations.index');
Route::get('/destinations/{slug}', [DestinationController::class, 'show'])->name('destinations.show');
Route::get('/travel-styles', [\App\Http\Controllers\TravelStyleController::class, 'index'])->name('travel-styles.index');
Route::get('/travel-styles/{slug}', [\App\Http\Controllers\TravelStyleController::class, 'show'])->name('travel-styles.show');
Route::get('/tours/{slug}', [TourTypeController::class, 'show'])->name('tours.show');

Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/meet-our-team', [PageController::class, 'team'])->name('team');
Route::get('/testimonials', [PageController::class, 'testimonials'])->name('testimonials');
Route::get('/faqs', [PageController::class, 'faqs'])->name('faqs');
Route::get('/why-us', [PageController::class, 'why'])->name('why');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/terms-and-conditions', [PageController::class, 'terms'])->name('terms');
Route::get('/privacy-policy', [PageController::class, 'privacy'])->name('privacy');
Route::get('/photo-credits', [PageController::class, 'credits'])->name('credits');

Route::get('/guides', [BlogController::class, 'index'])->name('blog.index');
Route::get('/guides/{post:slug}', [BlogController::class, 'show'])->name('blog.show');

// Every enquiry form posts here.
Route::post('/enquiry', [EnquiryController::class, 'store'])->middleware('throttle:enquiries')->name('enquiry.store');
Route::get('/thank-you', [EnquiryController::class, 'thankYou'])->name('thank-you');

Route::get('/sitemap.xml', [SitemapController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');

require __DIR__.'/admin.php';

// goasiantours.com URLs -> the same content here (301), so copied links, bookmarks and old ads keep working
foreach (['about-us' => 'about', 'contact-us' => 'contact', 'testimonial' => 'testimonials', 'meet-the-team' => 'team',
    'articles' => 'blog.index', 'blog' => 'blog.index'] as $from => $to) {
    Route::get("/$from", fn () => redirect()->route($to, status: 301));
}
// the source's two older single-country pages
foreach (['japan', 'philippines'] as $country) {
    Route::get("/$country", fn () => redirect()->route('destinations.show', $country, 301));
}
Route::get('/package/{slug}', fn (string $slug) => redirect()->route('packages.show', $slug, 301))->where('slug', '[A-Za-z0-9-]+');
// articles lived at /{slug}/ (handled by PageController@show) and are listed by date at /YYYY/MM/DD/
Route::get('/{y}/{m}/{d}', fn () => redirect()->route('blog.index', status: 301))->where(['y' => '\d{4}', 'm' => '\d{2}', 'd' => '\d{2}']);
// Content pages (pages.slug; Admin > Pages), and the old goasiantours.com article addresses (/{post-slug} -> /guides/{slug}). Keep last.
Route::get('/{slug}', [PageController::class, 'show'])->where('slug', '[a-z0-9][a-z0-9-]*')->name('pages.show');

// Unknown URLs run through the web middleware (session, CSRF) so the custom 404 page can show the enquiry modal.
Route::fallback(fn () => abort(404));
