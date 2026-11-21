<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('practice_answers')) {
            Schema::create('practice_answers', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                // no foreign keys on these two: the record must survive if a question or chapter is deleted later
                $table->unsignedBigInteger('question_id');
                $table->unsignedBigInteger('chapter_id')->nullable();
                $table->char('selected_option', 1);
                $table->boolean('is_correct');
                $table->timestamp('created_at')->nullable();
                $table->index(['user_id', 'chapter_id']);
                $table->index(['user_id', 'question_id']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('practice_answers');
    }
};