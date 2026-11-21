<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'student_id')) {
                $table->string('student_id', 12)->nullable()->unique();
            }

            if (!Schema::hasColumn('users', 'phone')) {
                $table->string('phone', 20)->nullable()->unique();
            }

            if (!Schema::hasColumn('users', 'phone_verified_at')) {
                $table->timestamp('phone_verified_at')->nullable();
            }

            if (!Schema::hasColumn('users', 'recovery_email')) {
                $table->string('recovery_email')->nullable()->unique();
            }

            if (!Schema::hasColumn('users', 'recovery_email_verified_at')) {
                $table->timestamp('recovery_email_verified_at')->nullable();
            }
        });

        // new students have no email; the Admin, moderators and old student accounts keep theirs
        Schema::table('users', function (Blueprint $table) {
            $table->string('email')->nullable()->change();
        });

        if (!Schema::hasTable('verification_codes')) {
            Schema::create('verification_codes', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->string('purpose', 30);
                $table->string('target')->nullable();
                $table->string('code_hash', 64);
                $table->unsignedTinyInteger('attempts')->default(0);
                $table->timestamp('expires_at');
                $table->timestamp('created_at')->nullable();
                $table->index(['user_id', 'purpose']);
            });
        }

        // every existing student gets a permanent Student ID; nothing else about them changes
        $taken = DB::table('users')->whereNotNull('student_id')->pluck('student_id')->flip()->all();

        foreach (DB::table('users')->where('role', 'student')->whereNull('student_id')->orderBy('id')->get(['id']) as $row) {
            do {
                $id = (string) random_int(10000000, 99999999);
            } while (isset($taken[$id]));

            $taken[$id] = true;

            DB::table('users')->where('id', $row->id)->update(['student_id' => $id]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('verification_codes');
    }
};