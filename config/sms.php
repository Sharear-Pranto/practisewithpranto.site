<?php

return [
    // "log" writes every SMS to storage/logs/laravel.log (no real message is sent).
    // To send real SMS, add a driver in app/Support/Sms.php and set SMS_DRIVER in .env.
    'driver' => env('SMS_DRIVER', 'log'),
];