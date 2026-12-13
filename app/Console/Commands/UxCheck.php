<?php

namespace App\Console\Commands;

use App\Models\Course;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

class UxCheck extends Command
{
    protected $signature = 'ux:check';

    protected $description = 'Checks that the tables, files, routes and settings of the student and admin screens are in place (read only)';

    public function handle(): int
    {
        $problems = 0;

        $check = function (string $label, bool $good, string $hint = '') use (&$problems) {
            if ($good) {
                $this->line('  <info>OK</info>       ' . $label);
            } else {
                $problems++;
                $this->line('  <error>MISSING</error>  ' . $label . ($hint !== '' ? '   (' . $hint . ')' : ''));
            }
        };

        $this->newLine();
        $this->info('Database');

        $columns = [
            'users'              => ['student_id', 'active_session_id', 'session_started_at', 'session_ip', 'session_agent'],
            'courses'            => ['expiry_enabled', 'starts_at', 'ends_at'],
            'practice_sessions'  => ['chapter_ids', 'only_new', 'status', 'current_position'],
            'practice_session_items' => ['session_id', 'position', 'question_id', 'selected_option', 'flagged'],
            'practice_answers'   => ['user_id', 'question_id', 'is_correct'],
            'question_comments'  => ['user_id', 'question_id', 'status', 'staff_last_reply_at', 'student_seen_at'],
            'comment_replies'    => ['comment_id', 'author_role', 'body'],
            'user_notifications' => ['user_id', 'read_at'],
        ];

        foreach ($columns as $table => $list) {
            if (!Schema::hasTable($table)) {
                $check("table {$table}", false, 'run php artisan migrate');

                continue;
            }

            foreach ($list as $column) {
                $check("{$table}.{$column}", Schema::hasColumn($table, $column), 'run php artisan migrate');
            }
        }

        $this->newLine();
        $this->info('Script and style files');

        foreach (['css/app.css', 'css/student.css', 'js/app.js', 'js/student.js', 'js/notifications.js', 'js/comments.js', 'js/comments-admin.js', 'js/practice-setup.js', 'js/practice-run.js', 'js/student-qa.js', 'js/exam.js'] as $file) {
            $check('public/' . $file, is_file(public_path($file)));
        }

        $this->newLine();
        $this->info('Pages');

        foreach ([
            'student.dashboard', 'student.course', 'student.course-locked', 'student.practice.setup', 'student.practice.run',
            'student.questions', 'student.inbox', 'student._inbox-items', 'student._qa-card', 'student._katex',
            'student.exams.take', 'shared.mcq-options', 'shared.exam-review',
            'admin.comments.index', 'admin.comments.show', 'admin.comments._rows', 'admin.comments._thread', 'admin.sessions.index',
            'errors.404', 'errors.403', 'errors.419', 'errors.500',
        ] as $view) {
            $check('view ' . $view, view()->exists($view));
        }

        $this->newLine();
        $this->info('Routes');

        foreach ([
            'student.ping', 'student.practice', 'student.practice.start', 'student.practice.run', 'student.practice.state',
            'student.practice.next', 'student.practice.jump', 'student.practice.answer', 'student.practice.flag', 'student.practice.finish',
            'student.questions', 'student.progress', 'student.inbox', 'student.inbox.feed',
            'student.comments.thread', 'student.comments.store', 'student.comments.edit', 'student.comments.delete',
            'student.notifications.feed', 'admin.notifications.feed',
            'admin.comments.index', 'admin.comments.feed', 'admin.comments.thread_feed', 'admin.comments.show', 'admin.comments.reply',
            'admin.sessions.index', 'admin.sessions.end',
        ] as $name) {
            $check('route ' . $name, Route::has($name));
        }

        $this->newLine();
        $this->info('Settings and folders');

        $check('permission comments.manage', str_contains((string) json_encode(config('permissions')), 'comments.manage'));
        $check('storage/logs is writable', is_writable(storage_path('logs')));
        $check('storage/app is writable', is_writable(storage_path('app')));
        $check('storage/framework/cache is writable', is_writable(storage_path('framework/cache')));

        $this->newLine();
        $this->info('Things to look at');

        $noEnd = Schema::hasTable('courses') && Schema::hasColumn('courses', 'expiry_enabled')
            ? Course::where('expiry_enabled', true)->whereNull('ends_at')->count()
            : 0;

        $this->line($noEnd > 0
            ? "  <comment>NOTE</comment>     {$noEnd} course(s) have a time limit switched on but no end time. Open them in Courses and set the end."
            : '  <info>OK</info>       every course with a time limit has an end time');

        foreach ([
            'views/student/practice/question.blade.php', 'views/student/practice/result.blade.php',
            'views/student/practice/done.blade.php', 'views/student/_card.blade.php',
        ] as $leftover) {
            if (is_file(resource_path($leftover))) {
                $this->line("  <comment>NOTE</comment>     old file still there: resources/{$leftover} (safe to delete)");
            }
        }

        $this->newLine();

        if ($problems > 0) {
            $this->error("{$problems} thing(s) are missing. Send me the lines marked MISSING.");

            return self::FAILURE;
        }

        $this->info('Everything is in place.');

        return self::SUCCESS;
    }
}