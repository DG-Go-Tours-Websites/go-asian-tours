<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

// The FAQ copy from goasiantours.com/faqs/ picked up two footer link lists ("Destinations", "About Us") as questions.
// They are not on the source's FAQ list: remove them (general FAQs only, exact question text).
return new class extends Migration
{
    public function up(): void
    {
        DB::table('faqs')->whereIn('question', ['Destinations', 'About Us'])
            ->whereNull('tour_type_id')->whereNull('destination_id')->whereNull('travel_style_id')->delete();
    }

    public function down(): void {}
};
