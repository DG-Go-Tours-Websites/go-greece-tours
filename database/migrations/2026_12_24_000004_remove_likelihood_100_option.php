<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

// The source quiz has no "I'm 100% sure I'm going" choice: it is switched off (kept in the table so enquiries that already chose it
// still read correctly).
return new class extends Migration
{
    public function up(): void
    {
        $this->set(false);
    }

    public function down(): void
    {
        $this->set(true);
    }

    private function set(bool $on): void
    {
        $step = DB::table('quiz_steps')->where('key', 'likelihood')->value('id');
        if ($step) {
            DB::table('quiz_options')->where('quiz_step_id', $step)->where('label', "I'm 100% sure I'm going")->update(['is_active' => $on]);
        }
    }
};
