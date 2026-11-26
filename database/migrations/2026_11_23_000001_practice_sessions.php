<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('practice_sessions')) {
            Schema::create('practice_sessions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->unsignedBigInteger('course_id')->nullable();
                $table->json('chapter_ids');
                $table->string('difficulty', 10)->nullable();
                $table->boolean('only_new')->default(false);
                $table->string('status', 10)->default('active');
                $table->unsignedInteger('current_position')->default(0);
                $table->timestamp('last_activity_at')->nullable();
                $table->timestamps();
                $table->index(['user_id', 'status']);
            });
        }

        if (!Schema::hasTable('practice_session_items')) {
            Schema::create('practice_session_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('session_id')->constrained('practice_sessions')->cascadeOnDelete();
                $table->unsignedInteger('position');
                $table->unsignedBigInteger('question_id');
                $table->char('selected_option', 1)->nullable();
                $table->boolean('is_correct')->nullable();
                $table->boolean('flagged')->default(false);
                $table->timestamp('answered_at')->nullable();
                $table->unique(['session_id', 'position']);
                $table->unique(['session_id', 'question_id']);
            });
        }
    }

    public function down(): void
    {
        //
    }
};