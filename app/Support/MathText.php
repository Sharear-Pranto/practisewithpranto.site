<?php

namespace App\Support;

// Shortens a text for a list without cutting an equation in the middle (which would leave a stray $ sign).
class MathText
{
    public static function limit(?string $text, int $limit): string
    {
        $text = trim((string) preg_replace('/\s+/u', ' ', (string) $text));

        if (mb_strlen($text) <= $limit) {
            return $text;
        }

        $cut = mb_substr($text, 0, $limit);
        $open = self::openEquation($cut);

        if ($open !== null) {
            $cut = mb_substr($cut, 0, $open);
        }

        return rtrim($cut) . '...';
    }

    // Where an equation starts that is not closed inside the text, or null.
    private static function openEquation(string $text): ?int
    {
        $closing = ['$$' => '$$', '$' => '$', '\\(' => '\\)', '\\[' => '\\]'];
        $length = mb_strlen($text);
        $open = null;
        $start = null;
        $i = 0;

        while ($i < $length) {
            $c = mb_substr($text, $i, 1);
            $next = $i + 1 < $length ? mb_substr($text, $i + 1, 1) : '';

            if ($c === '\\') {
                if ($next !== '' && strpos('()[]', $next) !== false) {
                    $token = $c . $next;
                } else {
                    $i += 2;

                    continue;
                }
            } elseif ($c === '$') {
                $token = $next === '$' ? '$$' : '$';
            } else {
                $i++;

                continue;
            }

            if ($open === null) {
                if (isset($closing[$token])) {
                    $open = $token;
                    $start = $i;
                }
            } elseif ($token === $closing[$open]) {
                $open = null;
                $start = null;
            }

            $i += mb_strlen($token);
        }

        return $open !== null ? $start : null;
    }
}