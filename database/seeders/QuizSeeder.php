<?php

namespace Database\Seeders;

use App\Models\QuizOption;
use App\Models\QuizStep;
use Illuminate\Database\Seeder;

/** Hero quiz steps (the final contact step is built into the form, not stored). */
class QuizSeeder extends Seeder
{
    public function run(): void
    {
        $steps = [
            ['time_of_year', 'What time of year do you want to travel?', 'tiles', [['Spring', '/images/home/quiz-spring.png'], ['Summer', '/images/home/quiz-summer.png'], ['Autumn', '/images/home/quiz-autumn.png'], ['Winter', '/images/home/quiz-winter.png']]],
            ['destination', 'Which part of Greece interests you most?', 'tiles', [['Athens and the mainland', '🏛️'], ['The Greek islands', '🏝️'], ['Crete', '⛰️'], ['Not sure yet', '❓']]],
            ['travel_style', 'What is your favourite way to see a new country?', 'tiles', [
                ['By coach with other travellers', '🚌'], ['Driving yourself', '🚗'], ['With a tour guide driving', '🧭'], ["Don't know", '❓']]],
            ['group_size', 'How many people are in your group?', 'dropdown', array_map(fn ($n) => [(string) $n, null], [1, 2, 3, 4, 5, 6, 7, 8, '9 or more'])],
            ['nights', 'How many nights?', 'dropdown', array_map(fn ($n) => [(string) $n, null], [...range(1, 20), '21+'])],
            ['flights_booked', 'Have you booked flights?', 'tiles', [['Yes', '/images/home/quiz-flights-yes.png'], ['No', '/images/home/quiz-flights-no.png']]],
            ['budget', 'Have you a budget in mind for your trip?', 'tiles', [['$1K per person', '/images/home/quiz-budget-1k.png'], ['$2K per person', '/images/home/quiz-budget-2k.png'], ['$3K per person', '/images/home/quiz-budget-3k.png']]],
            ['likelihood', 'How likely are you to come?', 'tiles', [
                ["I'm 80% sure", '/images/home/quiz-sure-80.png'], ['50/50', '/images/home/quiz-sure-50.png'], ["Unsure, just researching", '/images/home/quiz-sure-unsure.png']]],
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
