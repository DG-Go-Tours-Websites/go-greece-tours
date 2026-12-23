<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

// "Have you booked flights?": the Yes / No tiles show a green tick and a red cross picture (supplied by the owner).
return new class extends Migration
{
    public function up(): void
    {
        $step = DB::table('quiz_steps')->where('key', 'flights_booked')->value('id');
        if (! $step) {
            return;
        }
        foreach (['Yes' => 'quiz-flights-yes.png', 'No' => 'quiz-flights-no.png'] as $label => $file) {
            DB::table('quiz_options')->where('quiz_step_id', $step)->where('label', $label)->update(['icon' => '/images/home/'.$file]);
        }
    }

    public function down(): void
    {
        // the old plane emoji live in QuizSeeder
    }
};
