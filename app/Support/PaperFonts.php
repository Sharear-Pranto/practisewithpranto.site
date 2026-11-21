<?php

namespace App\Support;

class PaperFonts
{
    /** @var array<string, string> */
    private static array $uris = [];

    public static function choices(string $script): array
    {
        return (array) config('paper_fonts.' . $script, []);
    }

    // Validates the chosen fonts; falls back to the remembered fonts, then to the defaults.
    public static function resolve(?string $bangla, ?string $english): array
    {
        $saved = (array) AppSettings::get('fonts', []);
        $default = (array) config('paper_fonts.default', []);

        $pick = function (string $script, ?string $wanted) use ($saved, $default) {
            $list = self::choices($script);

            foreach ([$wanted, $saved[$script] ?? null, $default[$script] ?? null] as $key) {
                if (is_string($key) && isset($list[$key])) {
                    return $key;
                }
            }

            return (string) array_key_first($list);
        };

        return [$pick('bangla', $bangla), $pick('english', $english)];
    }

    public static function family(string $script, string $key): string
    {
        return (string) config("paper_fonts.$script.$key.family", 'Nirmala UI');
    }

    // CSS font-family list: English font first (for Latin text), then the Bangla font (for Bangla text).
    public static function stack(string $bangla, string $english): string
    {
        $generic = (string) config("paper_fonts.english.$english.generic", 'serif');
        $names = array_unique([self::family('english', $english), self::family('bangla', $bangla), 'Nirmala UI']);

        return implode(', ', array_map(fn ($n) => '"' . $n . '"', $names)) . ', ' . $generic;
    }

    // What the browser script needs to switch fonts instantly.
    public static function jsMap(): array
    {
        $map = ['bangla' => [], 'english' => []];

        foreach (self::choices('bangla') as $key => $font) {
            $map['bangla'][$key] = $font['family'];
        }

        foreach (self::choices('english') as $key => $font) {
            $map['english'][$key] = ['family' => $font['family'], 'generic' => $font['generic'] ?? 'serif'];
        }

        return $map;
    }

    // @font-face rules for fonts that have files in the public folder.
    // $only = list like ['bangla:kalpurush', 'english:times'] (null = all); $embed = put the file inside the CSS.
    public static function fontFaces(?array $only = null, bool $embed = false): string
    {
        $css = '';

        foreach (['bangla', 'english'] as $script) {
            foreach (self::choices($script) as $key => $font) {
                if ($only !== null && !in_array($script . ':' . $key, $only, true)) {
                    continue;
                }

                foreach (($font['files'] ?? []) as $weight => $file) {
                    $path = public_path($file);

                    if (!is_file($path)) {
                        continue;
                    }

                    $src = $embed ? self::dataUri($path) : asset($file);

                    $css .= '@font-face { font-family: "' . $font['family'] . '"; font-weight: '
                        . ($weight === 'bold' ? 'bold' : 'normal') . '; src: url("' . $src . '"); }' . "\n";
                }
            }
        }

        return $css;
    }

    private static function dataUri(string $path): string
    {
        if (!isset(self::$uris[$path])) {
            $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
            $mime = ['otf' => 'font/otf', 'woff' => 'font/woff', 'woff2' => 'font/woff2'][$ext] ?? 'font/ttf';
            self::$uris[$path] = 'data:' . $mime . ';base64,' . base64_encode((string) file_get_contents($path));
        }

        return self::$uris[$path];
    }

    // Changes whenever the font list or a font file changes (used to refresh saved PDF/DOCX files).
    public static function stamp(): string
    {
        $parts = [json_encode(config('paper_fonts'))];

        foreach (['bangla', 'english'] as $script) {
            foreach (self::choices($script) as $font) {
                foreach (($font['files'] ?? []) as $file) {
                    $path = public_path($file);
                    $parts[] = is_file($path) ? filemtime($path) : 0;
                }
            }
        }

        return md5(implode('|', $parts));
    }
}