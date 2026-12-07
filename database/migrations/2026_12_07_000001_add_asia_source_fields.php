<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Fields the goasiantours.com content needs: the package card subtitle ("Tokyo, Mt. Fuji & Kyoto"), the short
 * itinerary intro and route map of a package; the hero slideshow, "Best Places to Visit" heading/intro and the
 * photo of each highlight place on a destination (country) page.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('packages', function (Blueprint $t) {
            $t->string('subtitle')->nullable()->after('title');
            $t->string('itinerary_intro', 500)->nullable()->after('description');
            $t->string('map_image')->nullable()->after('overnights');
        });
        Schema::table('destinations', function (Blueprint $t) {
            $t->json('hero_images')->nullable()->after('image');      // media paths, the hero slideshow
            $t->string('places_title')->nullable()->after('places');  // "Best Places to Visit in Japan"
            $t->string('places_intro', 500)->nullable()->after('places_title');
            $t->json('place_images')->nullable()->after('places_intro'); // place name => media path
        });
    }

    public function down(): void
    {
        Schema::table('packages', fn (Blueprint $t) => $t->dropColumn(['subtitle', 'itinerary_intro', 'map_image']));
        Schema::table('destinations', fn (Blueprint $t) => $t->dropColumn(['hero_images', 'places_title', 'places_intro', 'place_images']));
    }
};
