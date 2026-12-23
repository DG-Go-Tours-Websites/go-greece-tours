<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

// Hero quiz, as on gogreecetours.com: the "Which part of Greece interests you most?" step is switched off
// (kept in the table so old enquiries and GHL fields still make sense) and the "favourite way to see a new
// country" options get the source's own 50px icons.
return new class extends Migration
{
    public function up(): void
    {
        DB::table('quiz_steps')->where('key', 'destination')->update(['is_active' => false]);

        $style = DB::table('quiz_steps')->where('key', 'travel_style')->value('id');
        if ($style) {
            $icons = [
                'By coach with other travellers' => '/images/home/quiz-coach.png',
                'Driving yourself' => '/images/home/quiz-selfdrive.png',
                'With a tour guide driving' => '/images/home/quiz-driver.png',
                "Don't know" => '/images/home/quiz-unsure.png',
            ];
            foreach ($icons as $label => $path) {
                DB::table('quiz_options')->where('quiz_step_id', $style)->where('label', $label)->update(['icon' => $path]);
            }
        }
    }

    public function down(): void
    {
        DB::table('quiz_steps')->where('key', 'destination')->update(['is_active' => true]);
    }
};
