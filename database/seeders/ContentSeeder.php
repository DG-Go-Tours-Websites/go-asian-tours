<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Support\Html;
use Illuminate\Database\Seeder;

/**
 * The general FAQs, copied from goasiantours.com/faqs/ (database/seeders/data/source/page-content.json). Only runs
 * when there are no general FAQs yet. Reviews, team and articles come from `php artisan source:import`.
 */
class ContentSeeder extends Seeder
{
    public function run(): void
    {
        if (Faq::whereNull('package_id')->whereNull('tour_type_id')->whereNull('destination_id')->whereNull('travel_style_id')->exists()) {
            return;
        }
        $faqs = json_decode(file_get_contents(database_path('seeders/data/source/page-content.json')), true)['faqs'];
        foreach ($faqs as $i => $f) {
            Faq::create(['question' => $f['question'], 'answer' => Html::clean($f['answer']), 'sort' => $i + 1, 'is_active' => true]);
        }
    }
}
