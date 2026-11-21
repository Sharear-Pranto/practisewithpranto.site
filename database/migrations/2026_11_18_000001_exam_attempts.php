<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('exam_attempts')) {
            Schema::create('exam_attempts', function (Blueprint $table) {
                $table->id();
                // restrict: the records of an attempt can never disappear because an exam, version or student is removed
                $table->foreignId('exam_id')->constrained('exams')->restrictOnDelete();
                $table->foreignId('exam_version_id')->constrained('exam_versions')->restrictOnDelete();
                $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
                $table->string('status', 12)->default('in_progress')->index();
                $table->dateTime('started_at');
                $table->dateTime('deadline_at');
                $table->dateTime('submitted_at')->nullable();
                $table->string('submit_reason', 12)->nullable();
                $table->json('question_order');
                $table->json('option_orders');
                $table->string('session_id', 100)->nullable();
                $table->dateTime('last_seen_at')->nullable();
                $table->string('ip', 45)->nullable();
                $table->string('user_agent', 255)->nullable();
                $table->decimal('score', 8, 2)->nullable();
                $table->unsignedSmallInteger('correct_count')->nullable();
                $table->unsignedSmallInteger('wrong_count')->nullable();
                $table->unsignedSmallInteger('unanswered_count')->nullable();
                $table->timestamps();
                $table->unique(['exam_id', 'user_id']);
            });
        }

        if (!Schema::hasTable('exam_answers')) {
            Schema::create('exam_answers', function (Blueprint $table) {
                $table->id();
                $table->foreignId('attempt_id')->constrained('exam_attempts')->cascadeOnDelete();
                $table->foreignId('exam_question_id')->constrained('exam_questions')->restrictOnDelete();
                // the original option (A to D) of the published question, whatever order the student saw
                $table->char('selected_option', 1);
                $table->boolean('is_correct')->nullable();
                $table->dateTime('answered_at');
                $table->unique(['attempt_id', 'exam_question_id']);
            });
        }

        if (!Schema::hasTable('exam_events')) {
            Schema::create('exam_events', function (Blueprint $table) {
                $table->id();
                $table->foreignId('attempt_id')->constrained('exam_attempts')->cascadeOnDelete();
                $table->string('type', 30)->index();
                $table->string('detail', 255)->nullable();
                $table->string('ip', 45)->nullable();
                $table->dateTime('created_at');
            });
        }
    }

    public function down(): void
    {
        //
    }
};