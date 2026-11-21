<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('questions', function (Blueprint $table) {
            if (!Schema::hasColumn('questions', 'difficulty')) {
                $table->string('difficulty', 10)->default('medium')->index();
            }

            if (!Schema::hasColumn('questions', 'explanation')) {
                $table->text('explanation')->nullable();
            }
        });
    }

    public function down(): void
    {
        //
    }
};