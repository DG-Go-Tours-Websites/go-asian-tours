<?php

namespace Database\Seeders;

use App\Models\QuizOption;
use App\Models\QuizStep;
use Illuminate\Database\Seeder;

/**
 * Hero survey steps, copied from the goasiantours.com survey (the Ninja Forms survey in the hero of each country page,
 * copied 2026-12-07). The final contact step is built into the form, not stored. The "Where are you going?" step is
 * added from the source's quote form ("Preferred Destination(s)", which lists Japan, Thailand, Singapore and Vietnam)
 * with all 19 countries.
 */
class QuizSeeder extends Seeder
{
    public function run(): void
    {
        $countries = ['Japan', 'Thailand', 'Vietnam', 'Singapore', 'Malaysia', 'Indonesia', 'India', 'Sri Lanka', 'Nepal', 'Maldives',
            'China', 'Philippines', 'Laos', 'Cambodia', 'Bhutan', 'Mongolia', 'Tibet', 'Taiwan', 'South Korea', 'Not sure yet'];
        $steps = [
            ['time_of_year', 'What time of year do you want to travel?', 'tiles', [['Spring', '🌸'], ['Summer', '☀️'], ['Autumn', '🍂'], ['Winter', '❄️']]],
            ['destination', 'Where are you going?', 'dropdown', array_map(fn ($c) => [$c, null], $countries)],
            ['travel_style', 'What is your favourite way to see a new country?', 'tiles', [
                ['Driving yourself', '🚗'], ['With a tour guide driving', '🧭'], ["Don't know", '❓']]],
            ['group_size', 'How many people are in your group?', 'dropdown', array_map(fn ($n) => [(string) $n, null], [...range(1, 20), '21+'])],
            ['days', 'How many days do you want to stay for?', 'dropdown', array_map(fn ($n) => [(string) $n, null], [...range(1, 20), '21+'])],
            ['flights_booked', 'Have you booked your flights?', 'tiles', [['Yes', '✈️'], ['No', '🛫']]],
            ['budget', 'Do you have a budget in mind for your trip?', 'tiles', [['$2K per person', '💵'], ['$4K per person', '💰'], ['$6K per person', '💰']]],
            ['likelihood', 'How likely are you to visit?', 'tiles', [
                ["I'm 80% sure I'm going", '👍'], ["I'm 50/50", '🤔'], ['Unsure, just researching', '🔎']]],
            ['age_range', 'What is your age range?', 'tiles', [['Under 30', null], ['30-40', null], ['40-50', null], ['50-60+', null]]],
        ];

        foreach ($steps as $i => [$key, $question, $type, $options]) {
            $step = QuizStep::updateOrCreate(['key' => $key], ['question' => $question, 'type' => $type, 'sort' => $i, 'is_active' => true]);
            if ($step->options()->exists()) {
                continue;
            }
            foreach ($options as $j => [$label, $icon]) {
                QuizOption::create(['quiz_step_id' => $step->id, 'label' => (string) $label, 'icon' => $icon, 'sort' => $j]);
            }
        }
    }
}
