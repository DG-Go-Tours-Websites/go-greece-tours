<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

// Hero quiz icons as on gogreecetours.com: the four season pictures, and the picture tiles of the budget ("$1K / $2K / $3K per person")
// and "how likely" (80% / 50-50 / unsure) steps. Options the source does not have ("$4K+", "100% sure") and the "flights booked" step
// keep their current icons. Matches by step key and option label, so it is safe to run on a database whose ids differ.
return new class extends Migration
{
    private function map(): array
    {
        return [
            'time_of_year' => ['Spring' => 'quiz-spring.png', 'Summer' => 'quiz-summer.png', 'Autumn' => 'quiz-autumn.png', 'Winter' => 'quiz-winter.png'],
            'budget' => ['$1K per person' => 'quiz-budget-1k.png', '$2K per person' => 'quiz-budget-2k.png', '$3K per person' => 'quiz-budget-3k.png'],
            'likelihood' => ["I'm 80% sure" => 'quiz-sure-80.png', '50/50' => 'quiz-sure-50.png', 'Unsure, just researching' => 'quiz-sure-unsure.png'],
        ];
    }

    public function up(): void
    {
        foreach ($this->map() as $key => $options) {
            $step = DB::table('quiz_steps')->where('key', $key)->value('id');
            if (! $step) {
                continue;
            }
            foreach ($options as $label => $file) {
                DB::table('quiz_options')->where('quiz_step_id', $step)->where('label', $label)->update(['icon' => '/images/home/'.$file]);
            }
        }
    }

    public function down(): void
    {
        // the old emoji / season webp icons are not restored (they live in QuizSeeder)
    }
};
