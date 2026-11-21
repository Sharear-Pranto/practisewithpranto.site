<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('exam_attempts', function (Blueprint $table) {
            if (!Schema::hasColumn('exam_attempts', 'auto_score')) {
                $table->decimal('auto_score', 8, 2)->nullable();
            }

            if (!Schema::hasColumn('exam_attempts', 'adjusted')) {
                $table->boolean('adjusted')->default(false);
            }
        });

        // the automatic marks of attempts that were marked before this part
        DB::table('exam_attempts')->whereNull('auto_score')->whereNotNull('score')->update(['auto_score' => DB::raw('score')]);

        if (!Schema::hasTable('mark_adjustments')) {
            Schema::create('mark_adjustments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('attempt_id')->constrained('exam_attempts')->restrictOnDelete();
                $table->unsignedBigInteger('adjusted_by')->nullable();
                $table->string('adjuster_name')->nullable();
                $table->string('adjuster_role', 20)->nullable();
                $table->decimal('old_score', 8, 2);
                $table->decimal('new_score', 8, 2);
                $table->text('reason');
                $table->timestamp('created_at')->nullable();
            });
        }
    }

    public function down(): void
    {
        //
    }
};