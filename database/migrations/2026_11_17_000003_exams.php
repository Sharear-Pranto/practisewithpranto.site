<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('exams')) {
            Schema::create('exams', function (Blueprint $table) {
                $table->id();
                $table->string('title', 200);
                $table->text('instructions')->nullable();
                $table->foreignId('course_id')->constrained('courses')->restrictOnDelete();
                $table->unsignedBigInteger('subject_id')->index();
                $table->string('status', 12)->default('draft')->index();
                $table->unsignedBigInteger('published_version_id')->nullable();
                $table->boolean('unpublished_changes')->default(false);
                $table->dateTime('starts_at')->nullable();
                $table->dateTime('ends_at')->nullable();
                $table->unsignedSmallInteger('duration_minutes')->nullable();
                $table->string('marks_mode', 12)->default('per_question');
                $table->decimal('marks_value', 8, 2)->default(1);
                $table->boolean('negative_marking')->default(false);
                $table->decimal('negative_value', 6, 2)->default(0);
                $table->boolean('shuffle_questions')->default(false);
                $table->boolean('shuffle_options')->default(false);
                $table->boolean('single_session')->default(false);
                $table->boolean('log_activity')->default(true);
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('exam_chapters')) {
            Schema::create('exam_chapters', function (Blueprint $table) {
                $table->foreignId('exam_id')->constrained('exams')->cascadeOnDelete();
                $table->foreignId('chapter_id')->constrained('chapters')->cascadeOnDelete();
                $table->primary(['exam_id', 'chapter_id']);
            });
        }

        // the working list of questions of a draft; it points at the live question bank
        if (!Schema::hasTable('exam_draft_questions')) {
            Schema::create('exam_draft_questions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('exam_id')->constrained('exams')->cascadeOnDelete();
                $table->foreignId('question_id')->constrained('questions')->cascadeOnDelete();
                $table->unsignedInteger('position');
                $table->unique(['exam_id', 'question_id']);
            });
        }

        // one row per publication: a permanent, complete copy of the examination
        if (!Schema::hasTable('exam_versions')) {
            Schema::create('exam_versions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('exam_id')->constrained('exams')->cascadeOnDelete();
                $table->unsignedInteger('version');
                $table->string('title', 200);
                $table->text('instructions')->nullable();
                $table->dateTime('starts_at');
                $table->dateTime('ends_at');
                $table->unsignedSmallInteger('duration_minutes');
                $table->decimal('total_marks', 8, 2);
                $table->decimal('marks_per_question', 8, 4);
                $table->unsignedSmallInteger('question_count');
                $table->boolean('negative_marking')->default(false);
                $table->decimal('negative_value', 6, 2)->default(0);
                $table->boolean('shuffle_questions')->default(false);
                $table->boolean('shuffle_options')->default(false);
                $table->boolean('single_session')->default(false);
                $table->boolean('log_activity')->default(true);
                $table->unsignedBigInteger('published_by')->nullable();
                $table->dateTime('published_at');
                $table->unique(['exam_id', 'version']);
            });
        }

        // the questions of a version, copied in full (no link to the live question bank is needed)
        if (!Schema::hasTable('exam_questions')) {
            Schema::create('exam_questions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('exam_version_id')->constrained('exam_versions')->cascadeOnDelete();
                $table->unsignedSmallInteger('position');
                $table->unsignedBigInteger('source_question_id')->nullable();
                $table->unsignedBigInteger('source_chapter_id')->nullable();
                $table->unsignedBigInteger('group_key')->nullable();
                $table->text('group_context')->nullable();
                $table->string('group_image')->nullable();
                $table->text('context')->nullable();
                $table->text('question_text');
                $table->string('image')->nullable();
                $table->text('option_a');
                $table->text('option_b');
                $table->text('option_c');
                $table->text('option_d');
                $table->char('correct_option', 1);
                $table->text('explanation')->nullable();
                $table->decimal('marks', 8, 4);
                $table->string('difficulty', 10)->nullable();
                $table->unsignedTinyInteger('mcq_kind')->nullable();
                $table->index(['exam_version_id', 'position']);
            });
        }
    }

    public function down(): void
    {
        //
    }
};