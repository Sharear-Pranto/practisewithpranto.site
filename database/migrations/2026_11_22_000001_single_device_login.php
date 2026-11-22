<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'active_session_id')) {
                $table->string('active_session_id', 100)->nullable()->index();
            }

            if (!Schema::hasColumn('users', 'session_started_at')) {
                $table->timestamp('session_started_at')->nullable();
            }

            if (!Schema::hasColumn('users', 'session_ip')) {
                $table->string('session_ip', 45)->nullable();
            }

            if (!Schema::hasColumn('users', 'session_agent')) {
                $table->string('session_agent', 255)->nullable();
            }
        });
    }

    public function down(): void
    {
        //
    }
};