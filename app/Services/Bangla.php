<?php

namespace App\Support;

class Bangla
{
    public const OPTION_LABELS = [
        'A' => 'ক',
        'B' => 'খ',
        'C' => 'গ',
        'D' => 'ঘ',
    ];

    public static function digits(int|string $value): string
    {
        return strtr((string) $value, [
            '0' => '০', '1' => '১', '2' => '২', '3' => '৩', '4' => '৪',
            '5' => '৫', '6' => '৬', '7' => '৭', '8' => '৮', '9' => '৯',
        ]);
    }
}