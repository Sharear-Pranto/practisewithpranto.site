<?php

namespace App\Support;

// Tiny key/value store (a JSON file) for remembered choices such as the last selected fonts.
class AppSettings
{
    private static function path(): string
    {
        return storage_path('app/settings.json');
    }

    public static function all(): array
    {
        $path = self::path();

        if (!is_file($path)) {
            return [];
        }

        $data = json_decode((string) file_get_contents($path), true);

        return is_array($data) ? $data : [];
    }

    public static function get(string $key, $default = null)
    {
        return self::all()[$key] ?? $default;
    }

    public static function set(string $key, $value): void
    {
        $all = self::all();
        $all[$key] = $value;

        if (!is_dir(dirname(self::path()))) {
            mkdir(dirname(self::path()), 0777, true);
        }

        file_put_contents(self::path(), json_encode($all, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
    }
}