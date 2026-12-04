<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('question_comments')) {
            Schema::create('question_comments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                // no foreign key on the question: a conversation stays on record if the question is removed later
                $table->unsignedBigInteger('question_id')->index();
                $table->unsignedBigInteger('chapter_id')->nullable()->index();
                $table->string('source', 10)->default('qa');
                $table->text('body');
                $table->string('client_key', 64)->nullable();
                $table->string('status', 10)->default('open');
                $table->timestamp('edited_at')->nullable();
                $table->timestamp('last_activity_at')->nullable();
                $table->timestamp('staff_last_reply_at')->nullable();
                $table->timestamp('student_seen_at')->nullable();
                $table->timestamps();
                $table->unique(['user_id', 'client_key']);
                $table->index(['status', 'last_activity_at']);
            });
        }

        if (!Schema::hasTable('comment_replies')) {
            Schema::create('comment_replies', function (Blueprint $table) {
                $table->id();
                $table->foreignId('comment_id')->constrained('question_comments')->cascadeOnDelete();
                $table->unsignedBigInteger('user_id');
                $table->string('author_role', 10);
                $table->text('body');
                $table->string('client_key', 64)->nullable();
                $table->timestamp('edited_at')->nullable();
                $table->timestamp('created_at')->nullable();
                $table->unique(['user_id', 'client_key']);
                $table->index('comment_id');
            });
        }
    }

    public function down(): void
    {
        //
    }
};