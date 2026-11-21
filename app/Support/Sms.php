<?php

namespace App\Support;

use Illuminate\Support\Facades\Log;

class Sms
{
    // For now every SMS is only written to storage/logs/laravel.log.
    // To send real SMS, call your SMS provider's API here (and set SMS_DRIVER in .env).
    public static function send(string $to, string $message): void
    {
        if (config('sms.driver', 'log') !== 'log') {
            Log::warning('SMS driver "' . config('sms.driver') . '" is not installed; the message was only logged.');
        }

        Log::info('SMS to ' . $to . ': ' . $message);
    }
}