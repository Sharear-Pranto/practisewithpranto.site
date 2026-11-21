<?php

namespace App\Support;

class Phone
{
    // Bangla digits are accepted too.
    public const ASCII_DIGITS = [
        "\u{09E6}" => '0', "\u{09E7}" => '1', "\u{09E8}" => '2', "\u{09E9}" => '3', "\u{09EA}" => '4',
        "\u{09EB}" => '5', "\u{09EC}" => '6', "\u{09ED}" => '7', "\u{09EE}" => '8', "\u{09EF}" => '9',
    ];

    // Returns the number as +8801XXXXXXXXX, or null when it is not a Bangladesh mobile number.
    public static function normalize(?string $input): ?string
    {
        $s = strtr((string) $input, self::ASCII_DIGITS);
        $s = (string) preg_replace('/[\s\-\.\(\)]/', '', trim($s));

        if (str_starts_with($s, '00880')) {
            $s = substr($s, 5);
        } elseif (str_starts_with($s, '+880')) {
            $s = substr($s, 4);
        } elseif (str_starts_with($s, '880')) {
            $s = substr($s, 3);
        } elseif (str_starts_with($s, '0')) {
            $s = substr($s, 1);
        }

        return preg_match('/^1[3-9]\d{8}$/', $s) ? '+880' . $s : null;
    }

    // +8801712345678 is shown as +880 1712-345678
    public static function display(?string $phone): string
    {
        if (!$phone) {
            return '-';
        }

        return preg_match('/^\+880(\d{4})(\d{6})$/', $phone, $m) ? '+880 ' . $m[1] . '-' . $m[2] : $phone;
    }
}