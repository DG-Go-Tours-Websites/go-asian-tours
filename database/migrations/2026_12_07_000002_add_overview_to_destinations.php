<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * The short country text on the /destinations page ("Where Will Your Journey Begin?" rows), copied from goasiantours.com by
 * source:import (destinations.json overview_blurb). Admin > Destinations.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('destinations', fn (Blueprint $t) => $t->text('overview')->nullable()->after('tagline'));
    }

    public function down(): void
    {
        Schema::table('destinations', fn (Blueprint $t) => $t->dropColumn('overview'));
    }
};
