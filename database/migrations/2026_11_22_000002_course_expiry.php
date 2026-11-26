<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            if (!Schema::hasColumn('courses', 'expiry_enabled')) {
                $table->boolean('expiry_enabled')->default(false);
            }

            if (!Schema::hasColumn('courses', 'starts_at')) {
                $table->dateTime('starts_at')->nullable();
            }

            if (!Schema::hasColumn('courses', 'ends_at')) {
                $table->dateTime('ends_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        //
    }
};