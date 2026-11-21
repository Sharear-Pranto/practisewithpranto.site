<?php

namespace App\Console\Commands;

use App\Services\ExamAttempts;
use Illuminate\Console\Command;

class FinalizeExamAttempts extends Command
{
    protected $signature = 'exams:finalize';

    protected $description = 'Submits examination attempts whose time is over and calculates their marks';

    public function handle(): int
    {
        $count = ExamAttempts::finalizeOverdue();
        \App\Support\AppSettings::set('scheduler_last_run', now()->toIso8601String());

        $this->info('Finalized ' . $count . ' attempt(s).');

        return self::SUCCESS;
    }
}