<?php

namespace App\Support;

class ImageSrc
{
    // Reads an image from the public folder and returns it as a data: URI (used for the PDF).
    public static function dataUri(string $relativePath): string
    {
        $full = public_path($relativePath);

        if (!is_file($full)) {
            return '';
        }

        $mime = mime_content_type($full) ?: 'image/png';

        return 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($full));
    }
}