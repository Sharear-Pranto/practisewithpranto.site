<?php

namespace App\Console\Commands;

use App\Services\BackupService;
use Illuminate\Console\Command;

class RunBackup extends Command
{
    protected $signature = 'backup:run';

    protected $description = 'Creates a backup of the database and the uploaded files (keeps the newest 7 automatic backups)';

    public function handle(): int
    {
        try {
            $name = BackupService::create('auto');
        } catch (\Throwable $e) {
            report($e);
            $this->error('The backup failed: ' . $e->getMessage());

            return self::FAILURE;
        }

        $removed = BackupService::prune('auto', 7);

        $this->info('Created ' . $name . ($removed ? ' and removed ' . $removed . ' old automatic backup(s).' : '.'));

        return self::SUCCESS;
    }
}