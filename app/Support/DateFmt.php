<?php

namespace App\Support;

use Carbon\Carbon;

class DateFmt
{
    // One fixed format everywhere: 14 Nov 2026, 02:30 PM (display time zone, 12-hour clock).
    public static function stamp($date): string
    {
        return Carbon::parse($date)->timezone(config('display.timezone', 'Asia/Dhaka'))->format('d M Y, h:i A');
    }
}