<?php

namespace App\Support;

class KatexCss
{
    // KaTeX stylesheet with its fonts embedded, so the PDF needs no internet and no extra files.
    public static function inline(): string
    {
        $source = public_path('vendor/katex/katex.min.css');
        $cache = storage_path('app/katex-inline.css');

        if (!is_file($source)) {
            return '';
        }

        if (is_file($cache) && filemtime($cache) >= filemtime($source)) {
            return (string) file_get_contents($cache);
        }

        $css = (string) file_get_contents($source);

        $css = preg_replace_callback(
            '/url\(fonts\/([^)]+?)\.woff2\) format\("woff2"\)/',
            function ($m) {
                $file = public_path('vendor/katex/fonts/' . $m[1] . '.woff2');

                if (!is_file($file)) {
                    return $m[0];
                }

                return 'url(data:font/woff2;base64,' . base64_encode((string) file_get_contents($file)) . ') format("woff2")';
            },
            $css
        );

        $css = preg_replace('/,url\(fonts\/[^)]+?\.woff\) format\("woff"\)/', '', $css);
        $css = preg_replace('/,url\(fonts\/[^)]+?\.ttf\) format\("truetype"\)/', '', $css);

        @file_put_contents($cache, $css);

        return $css;
    }
}