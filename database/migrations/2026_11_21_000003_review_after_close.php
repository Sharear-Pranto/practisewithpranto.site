<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['exams', 'exam_versions'] as $table) {
            if (Schema::hasTable($table) && !Schema::hasColumn($table, 'review_after_close')) {
                Schema::table($table, function (Blueprint $t) {
                    $t->boolean('review_after_close')->default(false);
                });
            }
        }
    }

    public function down(): void
    {
        //
    }
};