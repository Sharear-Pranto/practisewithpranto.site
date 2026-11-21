<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private function add(string $table, array $columns, string $name): void
    {
        if (!Schema::hasTable($table)) {
            return;
        }

        foreach ($columns as $column) {
            if (!Schema::hasColumn($table, $column)) {
                return;
            }
        }

        try {
            if (Schema::hasIndex($table, $name)) {
                return;
            }

            Schema::table($table, fn (Blueprint $t) => $t->index($columns, $name));
        } catch (\Throwable $e) {
            // an index that cannot be added only makes a query slower
        }
    }

    public function up(): void
    {
        $this->add('activity_logs', ['created_at'], 'activity_logs_created_at_idx');
        $this->add('activity_logs', ['user_id'], 'activity_logs_user_id_idx');
        $this->add('activity_logs', ['action'], 'activity_logs_action_idx');
        $this->add('exam_attempts', ['exam_version_id', 'status'], 'exam_attempts_version_status_idx');
        $this->add('exam_questions', ['source_question_id'], 'exam_questions_source_idx');
        $this->add('questions', ['chapter_id', 'type'], 'questions_chapter_type_idx');
        $this->add('users', ['role', 'status'], 'users_role_status_idx');
    }

    public function down(): void
    {
        //
    }
};