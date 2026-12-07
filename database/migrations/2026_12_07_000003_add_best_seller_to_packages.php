<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** The "Best Seller" ribbon on a package card and the "People going: 500+ Booked" line on the package page, as on goasiantours.com
 * (source:import copies both; Admin > Packages). */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('packages', function (Blueprint $t) {
            $t->boolean('is_best_seller')->default(false)->after('is_featured');
            $t->string('booked', 40)->nullable()->after('review_count');
        });
    }

    public function down(): void
    {
        Schema::table('packages', fn (Blueprint $t) => $t->dropColumn(['is_best_seller', 'booked']));
    }
};
