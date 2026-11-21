<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('courses', 'created_by')) {
            Schema::table('courses', function (Blueprint $table) {
                $table->unsignedBigInteger('created_by')->nullable();
            });
        }

        if (!Schema::hasTable('course_chapter')) {
            Schema::create('course_chapter', function (Blueprint $table) {
                $table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
                $table->foreignId('chapter_id')->constrained('chapters')->cascadeOnDelete();
                $table->primary(['course_id', 'chapter_id']);
            });
        }

        if (!Schema::hasTable('course_student')) {
            Schema::create('course_student', function (Blueprint $table) {
                $table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->unsignedBigInteger('enrolled_by')->nullable();
                $table->timestamps();
                $table->primary(['course_id', 'user_id']);
            });
        }

        if (!Schema::hasTable('password_reset_tokens')) {
            Schema::create('password_reset_tokens', function (Blueprint $table) {
                $table->string('email')->primary();
                $table->string('token');
                $table->timestamp('created_at')->nullable();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('course_student');
        Schema::dropIfExists('course_chapter');
    }
};