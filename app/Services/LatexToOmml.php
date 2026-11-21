<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Process;

class LatexToOmml
{
    /** @var array<string, ?string> */
    private static array $memory = [];

    // Converts many equations with a single Node call; results are cached on disk for next time.
    public static function prepare(array $latexList): void
    {
        $store = Cache::store('file');
        $missing = [];

        foreach (array_unique(array_map('trim', $latexList)) as $latex) {
            if ($latex === '' || array_key_exists($latex, self::$memory)) {
                continue;
            }

            $hit = $store->get('omml-v1-' . sha1($latex));

            if ($hit !== null) {
                self::$memory[$latex] = $hit === '' ? null : $hit;
                continue;
            }

            $missing[] = $latex;
        }

        if (empty($missing)) {
            return;
        }

        $result = Process::path(base_path())
            ->input(json_encode($missing))
            ->run(['node', 'scripts/latex-to-omml-batch.mjs']);

        $converted = $result->successful() ? json_decode($result->output(), true) : null;

        foreach ($missing as $i => $latex) {
            $omml = is_array($converted) ? ($converted[$i] ?? null) : null;
            self::$memory[$latex] = $omml;

            if (is_array($converted)) {
                $store->forever('omml-v1-' . sha1($latex), $omml ?? '');
            }
        }
    }

    public static function convert(string $latex): ?string
    {
        $latex = trim($latex);

        if ($latex === '') {
            return null;
        }

        if (!array_key_exists($latex, self::$memory)) {
            self::prepare([$latex]);
        }

        return self::$memory[$latex] ?? null;
    }
}