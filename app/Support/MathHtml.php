<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Process;

class MathHtml
{
    private const PATTERN = '/(\$\$.+?\$\$|\$.+?\$)/s';

    /** @var array<string, ?string> */
    private static array $memory = [];

    // Converts every equation found in these texts in one go (one Node call at most).
    public static function prepare(array $texts): void
    {
        $items = [];

        foreach ($texts as $text) {
            if (!is_string($text) || !str_contains($text, '$')) {
                continue;
            }

            foreach (preg_split(self::PATTERN, $text, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY) as $part) {
                if (self::isEquation($part)) {
                    [$latex, $display] = self::parse($part);
                    $items[self::key($latex, $display)] = [$latex, $display];
                }
            }
        }

        self::load($items);
    }

    // Returns safe HTML for a text: plain text is escaped, $...$ and $$...$$ become rendered equations.
    public static function render(?string $text): string
    {
        if ($text === null || $text === '') {
            return '';
        }

        if (!str_contains($text, '$')) {
            return nl2br(e($text), false);
        }

        $out = '';

        foreach (preg_split(self::PATTERN, $text, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY) as $part) {
            if (!self::isEquation($part)) {
                $out .= nl2br(e($part), false);
                continue;
            }

            [$latex, $display] = self::parse($part);
            $key = self::key($latex, $display);

            if (!array_key_exists($key, self::$memory)) {
                self::load([$key => [$latex, $display]]);
            }

            // If the LaTeX is broken, show the original text instead of losing it
            $out .= self::$memory[$key] ?? e($part);
        }

        return $out;
    }

    private static function isEquation(string $part): bool
    {
        return str_starts_with($part, '$') && strlen($part) > 2;
    }

    private static function parse(string $part): array
    {
        $display = str_starts_with($part, '$$') && strlen($part) > 4;

        return [trim(trim($part, '$')), $display];
    }

    private static function key(string $latex, bool $display): string
    {
        return ($display ? 'D|' : 'I|') . $latex;
    }

    private static function load(array $items): void
    {
        $store = Cache::store('file');
        $missing = [];

        foreach ($items as $key => [$latex, $display]) {
            if (array_key_exists($key, self::$memory)) {
                continue;
            }

            $hit = $store->get('katex-html-v1-' . sha1($key));

            if ($hit !== null) {
                self::$memory[$key] = $hit === '' ? null : $hit;
                continue;
            }

            $missing[$key] = ['latex' => $latex, 'display' => $display];
        }

        if (empty($missing)) {
            return;
        }

        // No Node on this server: keep the $...$ text, the browser renders it
        if (!self::nodeAvailable()) {
            foreach ($missing as $key => $_) {
                self::$memory[$key] = null;
            }

            return;
        }

        $result = Process::path(base_path())
            ->input(json_encode(array_values($missing)))
            ->run(['node', 'scripts/render-latex-batch.cjs']);

        $rendered = $result->successful() ? json_decode($result->output(), true) : null;
        $i = 0;

        foreach ($missing as $key => $item) {
            $html = is_array($rendered) ? ($rendered[$i] ?? null) : null;
            self::$memory[$key] = $html;

            if (is_array($rendered)) {
                $store->forever('katex-html-v1-' . sha1($key), $html ?? '');
            }

            $i++;
        }
    }

    private static function nodeAvailable(): bool
    {
        return Cache::store('file')->remember('node-available-v1', 600, function () {
            if (!function_exists('proc_open')) {
                return false;
            }

            try {
                return Process::timeout(5)->run(['node', '-v'])->successful();
            } catch (\Throwable $e) {
                return false;
            }
        });
    }
}
