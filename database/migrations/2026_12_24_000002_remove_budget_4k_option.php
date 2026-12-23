<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

// The source quiz has only $1K / $2K / $3K per person: the "$4K+ per person" option is switched off (kept in the table so
// enquiries that already chose it still read correctly).
return new class extends Migration
{
    public function up(): void
    {
        $step = DB::table('quiz_steps')->where('key', 'budget')->value('id');
        if ($step) {
            DB::table('quiz_options')->where('quiz_step_id', $step)->where('label', '$4K+ per person')->update(['is_active' => false]);
        }
    }

    public function down(): void
    {
        $step = DB::table('quiz_steps')->where('key', 'budget')->value('id');
        if ($step) {
            DB::table('quiz_options')->where('quiz_step_id', $step)->where('label', '$4K+ per person')->update(['is_active' => true]);
        }
    }
};
