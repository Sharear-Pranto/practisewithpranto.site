<?php

namespace App\Support;

class StudentId
{
    // A random 8-digit number. The database has a unique index, and callers retry on a collision.
    public static function generate(): string
    {
        return (string) random_int(10000000, 99999999);
    }

    // Keeps only the digits (Bangla digits are converted).
    public static function clean(string $input): string
    {
        return (string) preg_replace('/\D/', '', strtr($input, Phone::ASCII_DIGITS));
    }
}