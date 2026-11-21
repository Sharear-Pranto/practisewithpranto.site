<?php

namespace App\Console\Commands;

use App\Services\BackupService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CleanupData extends Command
{
    protected $signature = 'app:cleanup';

    protected $description = 'Removes expired codes, old read notifications and old temporary files. Results and logs are never touched.';

    public function handle(): int
    {
        $codes = DB::table('verification_codes')->where('expires_at', '<', now()->subDay())->delete();

        $notices = DB::table('user_notifications')->whereNotNull('read_at')->where('read_at', '<', now()->subDays(90))->delete();

        $tokens = Schema::hasTable('password_reset_tokens')
            ? DB::table('password_reset_tokens')->where('created_at', '<', now()->subDay())->delete()
            : 0;

        $files = 0;

        foreach (glob(storage_path('app/exports') . DIRECTORY_SEPARATOR . '*') ?: [] as $file) {
            if (is_file($file) && filemtime($file) < now()->subDays(30)->getTimestamp() && @unlink($file)) {
                $files++;
            }
        }

        foreach (glob(BackupService::dir() . DIRECTORY_SEPARATOR . 'tmp-*') ?: [] as $leftover) {
            if (filemtime($leftover) < now()->subDay()->getTimestamp()) {
                is_dir($leftover) ? BackupService::deleteTree($leftover) : @unlink($leftover);
                $files++;
            }
        }

        $this->info("Removed {$codes} expired code(s), {$notices} old notification(s), {$tokens} old reset token(s) and {$files} old file(s).");

        return self::SUCCESS;
    }
}