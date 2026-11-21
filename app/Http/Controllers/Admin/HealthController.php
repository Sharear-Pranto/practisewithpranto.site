<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\User;
use App\Services\BackupService;
use App\Support\AppSettings;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HealthController extends Controller
{
    public function index(Request $request)
    {
        abort_unless($request->user()->isAdmin(), 403, 'Only the Admin can see the system health.');

        $checks = [];
        $add = function (string $label, string $status, string $value, ?string $hint = null) use (&$checks) {
            $checks[] = compact('label', 'status', 'value', 'hint');
        };

        $production = app()->environment('production');

        $add('Environment', $production ? 'ok' : 'info', (string) config('app.env'), $production ? null : 'Fine while you are testing. For the real website set APP_ENV=production in the .env file.');

        $add('Debug mode', config('app.debug') ? 'warn' : 'ok', config('app.debug') ? 'ON' : 'OFF', config('app.debug') ? 'Set APP_DEBUG=false in the .env file before real students use the site. With debug on, errors show internal details.' : null);

        $add('HTTPS', $request->isSecure() ? 'ok' : ($production ? 'warn' : 'info'), $request->isSecure() ? 'In use' : 'Not in use', $request->isSecure() ? null : 'A real website should be served over HTTPS, because passwords are sent at every sign-in.');

        try {
            DB::select('select 1');
            $size = (int) (DB::selectOne('SELECT SUM(data_length + index_length) AS s FROM information_schema.tables WHERE table_schema = DATABASE()')->s ?? 0);
            $add('Database', 'ok', 'Connected, ' . round($size / 1048576, 1) . ' MB');
        } catch (\Throwable $e) {
            $add('Database', 'warn', 'Problem', $e->getMessage());
        }

        foreach (['storage/app' => storage_path('app'), 'storage/logs' => storage_path('logs'), 'public/question-images' => public_path('question-images')] as $label => $path) {
            if (!is_dir($path) && $label === 'public/question-images') {
                $add('Folder ' . $label, 'info', 'Not created yet', 'It is created when the first image is uploaded.');
                continue;
            }

            $add('Folder ' . $label, is_writable($path) ? 'ok' : 'warn', is_writable($path) ? 'Writable' : 'Not writable');
        }

        foreach (['zip' => 'backups and DOCX files', 'gd' => 'images', 'mbstring' => 'Bangla text', 'pdo_mysql' => 'the database', 'openssl' => 'encryption'] as $extension => $why) {
            $add('PHP extension ' . $extension, extension_loaded($extension) ? 'ok' : 'warn', extension_loaded($extension) ? 'Enabled' : 'Missing', extension_loaded($extension) ? null : 'Needed for ' . $why . '.');
        }

        $add('PHP limits', 'info', 'upload ' . ini_get('upload_max_filesize') . ', post ' . ini_get('post_max_size') . ', memory ' . ini_get('memory_limit'), 'A backup larger than the upload limit cannot be uploaded here (raise upload_max_filesize and post_max_size in php.ini).');

        $last = AppSettings::get('scheduler_last_run');
        $fresh = $last && Carbon::parse($last)->gt(now()->subMinutes(10));
        $add('Scheduler', $fresh ? 'ok' : 'warn', $last ? 'Last ran ' . Carbon::parse($last)->diffForHumans() : 'Never ran', $fresh ? null : 'Without the scheduler, abandoned exams are only closed when someone visits, and the daily backup does not run. See the instructions below.');

        $latest = BackupService::latestTime();
        $recent = $latest && $latest > now()->subDays(7)->getTimestamp();
        $add('Latest backup', $recent ? 'ok' : 'warn', $latest ? Carbon::createFromTimestamp($latest)->diffForHumans() : 'None yet', $recent ? null : 'Create a backup and copy it to another drive or computer.');

        $mail = (string) config('mail.default');
        $add('Email delivery', in_array($mail, ['log', 'array'], true) ? 'warn' : 'ok', $mail, in_array($mail, ['log', 'array'], true) ? 'Emails (recovery codes) are only written to the log. Set up SMTP in the .env file for real emails.' : null);

        $sms = (string) config('sms.driver', 'log');
        $add('SMS delivery', $sms === 'log' ? 'warn' : 'ok', $sms, $sms === 'log' ? 'SMS (verification and recovery codes) are only written to the log. Connect an SMS provider in app/Support/Sms.php.' : null);

        $add('Session', 'info', config('session.driver') . ', cookie secure: ' . (config('session.secure') ? 'yes' : 'no'), $production && !config('session.secure') ? 'With HTTPS in production set SESSION_SECURE_COOKIE=true in the .env file.' : null);

        $admins = User::where('role', User::ROLE_ADMIN)->count();
        $add('Admin accounts', $admins === 1 ? 'ok' : 'warn', (string) $admins, $admins === 1 ? null : 'There should be exactly one Admin.');

        $add('Data', 'info', User::where('role', User::ROLE_STUDENT)->count() . ' students, ' . Exam::where('status', 'published')->count() . ' published exams, ' . ExamAttempt::where('status', 'in_progress')->count() . ' attempts in progress');

        return view('admin.health.index', ['checks' => $checks]);
    }
}