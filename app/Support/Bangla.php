<?php

namespace App\Support;

class Bangla
{
    public const OPTION_LABELS = [
        'A' => "\u{0995}",
        'B' => "\u{0996}",
        'C' => "\u{0997}",
        'D' => "\u{0998}",
    ];

    // "time", "full marks" and "answer sheet" labels
    public const LABEL_TIME = "\u{09B8}\u{09AE}\u{09AF}\u{09BC}";
    public const LABEL_FULL_MARKS = "\u{09AA}\u{09C2}\u{09B0}\u{09CD}\u{09A3}\u{09AE}\u{09BE}\u{09A8}";
    public const LABEL_ANSWER_SHEET = "\u{0989}\u{09A4}\u{09CD}\u{09A4}\u{09B0}\u{09AA}\u{09A4}\u{09CD}\u{09B0}";

    public static function digits(int|string $value): string
    {
        return strtr((string) $value, [
            '0' => "\u{09E6}", '1' => "\u{09E7}", '2' => "\u{09E8}", '3' => "\u{09E9}", '4' => "\u{09EA}",
            '5' => "\u{09EB}", '6' => "\u{09EC}", '7' => "\u{09ED}", '8' => "\u{09EE}", '9' => "\u{09EF}",
        ]);
    }
}