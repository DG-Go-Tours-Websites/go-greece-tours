<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** History snapshots (full before/after of an item and its related data) and a Trash (soft delete) for the versioned content. */
return new class extends Migration
{
    /** Tables that get a Trash. Packages already have one; pages cannot be deleted in the admin. */
    private const TRASH = ['tour_types', 'destinations', 'travel_styles', 'posts', 'testimonials', 'faqs', 'team_members', 'quiz_steps', 'code_snippets'];

    public function up(): void
    {
        Schema::table('activity_logs', function (Blueprint $t) {
            $t->string('subject_class', 120)->nullable()->after('subject_type');
            $t->longText('snapshot_before')->nullable();
            $t->longText('snapshot_after')->nullable();
            $t->unsignedBigInteger('restored_from_id')->nullable();
            $t->index(['subject_class', 'subject_id']);
        });

        foreach (self::TRASH as $table) {
            Schema::table($table, function (Blueprint $t) {
                $t->softDeletes();
            });
        }
    }

    public function down(): void
    {
        foreach (self::TRASH as $table) {
            Schema::table($table, function (Blueprint $t) {
                $t->dropSoftDeletes();
            });
        }
        Schema::table('activity_logs', function (Blueprint $t) {
            $t->dropIndex(['subject_class', 'subject_id']);
            $t->dropColumn(['subject_class', 'snapshot_before', 'snapshot_after', 'restored_from_id']);
        });
    }
};
