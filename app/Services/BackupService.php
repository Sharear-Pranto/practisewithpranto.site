<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use RuntimeException;
use ZipArchive;

// Backups: one ZIP with manifest.json, database.sql (one statement per line) and the uploaded files.
class BackupService
{
    private const SKIP_TABLES = ['sessions', 'cache', 'cache_locks', 'jobs', 'job_batches', 'failed_jobs'];
    private const FILE_DIRS = ['question-images', 'exam-images', 'fonts', 'images'];
    private const FILE_EXT = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'ico', 'ttf', 'otf', 'woff', 'woff2'];
    private const NAME = '/^backup-\d{8}-\d{6}-(manual|auto|prerestore|uploaded)-[a-f0-9]{8}\.zip$/';

    public static function dir(): string
    {
        $dir = storage_path('app/backups');

        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }

        return $dir;
    }

    public static function validName(string $name): bool
    {
        return (bool) preg_match(self::NAME, $name);
    }

    public static function path(string $name): string
    {
        $path = self::dir() . DIRECTORY_SEPARATOR . $name;

        abort_unless(self::validName($name) && is_file($path), 404);

        return $path;
    }

    // ------------------------------------------------------------------ create

    public static function create(string $kind = 'manual', ?User $by = null): string
    {
        if (!class_exists(ZipArchive::class)) {
            throw new RuntimeException('The PHP zip extension is not enabled.');
        }

        set_time_limit(0);

        $dir = self::dir();
        $name = 'backup-' . now()->format('Ymd-His') . '-' . $kind . '-' . bin2hex(random_bytes(4)) . '.zip';
        $sql = $dir . DIRECTORY_SEPARATOR . 'tmp-' . bin2hex(random_bytes(6)) . '.sql';
        $part = $dir . DIRECTORY_SEPARATOR . $name . '.part';

        try {
            $dump = self::dump($sql);
            $zip = new ZipArchive();

            if ($zip->open($part, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
                throw new RuntimeException('The backup file could not be created.');
            }

            $files = 0;

            foreach (self::FILE_DIRS as $folder) {
                $files += self::addDir($zip, public_path($folder), 'files/' . $folder);
            }

            $settings = storage_path('app/settings.json');

            if (is_file($settings)) {
                $zip->addFile($settings, 'files/settings.json');
                $files++;
            }

            $zip->addFile($sql, 'database.sql');
            $zip->addFromString('manifest.json', json_encode([
                'app'        => 'practise-with-pranto-backup',
                'format'     => 1,
                'created_at' => now()->utc()->toIso8601String(),
                'kind'       => $kind,
                'created_by' => $by ? ($by->name ?: $by->email) : 'automatic',
                'tables'     => $dump['tables'],
                'rows'       => $dump['rows'],
                'files'      => $files,
                'sha256'     => hash_file('sha256', $sql),
                'migrations' => DB::table('migrations')->orderBy('id')->pluck('migration')->all(),
                'laravel'    => app()->version(),
                'php'        => PHP_VERSION,
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

            if (!$zip->close()) {
                throw new RuntimeException('The backup file could not be written (is the disk full?).');
            }

            rename($part, $dir . DIRECTORY_SEPARATOR . $name);
        } finally {
            @unlink($sql);
            @unlink($part);
        }

        return $name;
    }

    private static function addDir(ZipArchive $zip, string $base, string $prefix): int
    {
        if (!is_dir($base)) {
            return 0;
        }

        $count = 0;
        $iterator = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($base, \FilesystemIterator::SKIP_DOTS));

        foreach ($iterator as $file) {
            if (!$file->isFile() || !in_array(strtolower($file->getExtension()), self::FILE_EXT, true)) {
                continue;
            }

            $relative = str_replace('\\', '/', substr($file->getPathname(), strlen($base) + 1));
            $zip->addFile($file->getPathname(), $prefix . '/' . $relative);
            $count++;
        }

        return $count;
    }

    // One statement per line: every value is quoted and line breaks are escaped, so the restore can check each line.
    private static function dump(string $path): array
    {
        $pdo = DB::connection()->getPdo();
        $tables = [];

        foreach (DB::select("SHOW FULL TABLES WHERE Table_type = 'BASE TABLE'") as $row) {
            $name = (string) array_values((array) $row)[0];

            if (!in_array($name, self::SKIP_TABLES, true) && preg_match('/^[A-Za-z0-9_]+$/', $name)) {
                $tables[] = $name;
            }
        }

        $h = fopen($path, 'wb');
        fwrite($h, "-- Practise with Pranto database backup\n");
        fwrite($h, "SET FOREIGN_KEY_CHECKS=0;\n");

        $rows = 0;

        foreach ($tables as $table) {
            $create = (array) DB::select('SHOW CREATE TABLE `' . $table . '`')[0];

            fwrite($h, 'DROP TABLE IF EXISTS `' . $table . "`;\n");
            fwrite($h, preg_replace('/\s*\R\s*/', ' ', (string) ($create['Create Table'] ?? '')) . ";\n");

            $offset = 0;

            while (true) {
                $chunk = DB::table($table)->orderByRaw('1')->offset($offset)->limit(200)->get();

                if ($chunk->isEmpty()) {
                    break;
                }

                $columns = '`' . implode('`,`', array_keys((array) $chunk->first())) . '`';
                $values = [];

                foreach ($chunk as $row) {
                    $parts = [];

                    foreach ((array) $row as $value) {
                        $parts[] = $value === null
                            ? 'NULL'
                            : str_replace(["\r", "\n"], ['\\r', '\\n'], $pdo->quote((string) $value));
                    }

                    $values[] = '(' . implode(',', $parts) . ')';
                }

                fwrite($h, 'INSERT INTO `' . $table . '` (' . $columns . ') VALUES ' . implode(',', $values) . ";\n");

                $rows += $chunk->count();
                $offset += 200;
            }
        }

        fwrite($h, "SET FOREIGN_KEY_CHECKS=1;\n");
        fclose($h);

        return ['tables' => $tables, 'rows' => $rows];
    }

    // ------------------------------------------------------------ list, check

    public static function manifest(string $file): array
    {
        $zip = new ZipArchive();

        if ($zip->open($file, ZipArchive::RDONLY) !== true) {
            throw new RuntimeException('The file is not a readable ZIP archive.');
        }

        $json = $zip->getFromName('manifest.json');
        $zip->close();

        $manifest = $json ? json_decode($json, true) : null;

        if (!is_array($manifest) || ($manifest['app'] ?? '') !== 'practise-with-pranto-backup' || (int) ($manifest['format'] ?? 0) !== 1) {
            throw new RuntimeException('This is not a backup made by this application.');
        }

        return $manifest;
    }

    // Reads the whole file and checks the checksum of the database part.
    public static function inspect(string $file): array
    {
        $manifest = self::manifest($file);

        foreach ((array) ($manifest['tables'] ?? []) as $table) {
            if (!is_string($table) || !preg_match('/^[A-Za-z0-9_]+$/', $table) || in_array($table, self::SKIP_TABLES, true)) {
                throw new RuntimeException('The list of tables in this backup is not valid.');
            }
        }

        $zip = new ZipArchive();
        $zip->open($file, ZipArchive::RDONLY);
        $stream = $zip->getStream('database.sql');

        if (!$stream) {
            $zip->close();

            throw new RuntimeException('The database part of this backup is missing.');
        }

        $hash = hash_init('sha256');

        while (!feof($stream)) {
            $buffer = fread($stream, 1048576);

            if ($buffer === false) {
                break;
            }

            hash_update($hash, $buffer);
        }

        fclose($stream);
        $zip->close();

        if (!hash_equals((string) ($manifest['sha256'] ?? ''), hash_final($hash))) {
            throw new RuntimeException('This backup is damaged: its checksum does not match.');
        }

        return $manifest;
    }

    public static function all(): array
    {
        $rows = [];

        foreach (glob(self::dir() . DIRECTORY_SEPARATOR . 'backup-*.zip') ?: [] as $file) {
            $name = basename($file);

            if (!self::validName($name)) {
                continue;
            }

            $info = ['name' => $name, 'size' => filesize($file), 'time' => filemtime($file), 'manifest' => null];

            try {
                $info['manifest'] = self::manifest($file);
            } catch (\Throwable $e) {
                // shown as unreadable
            }

            $rows[] = $info;
        }

        usort($rows, fn ($a, $b) => $b['time'] <=> $a['time']);

        return $rows;
    }

    public static function latestTime(): ?int
    {
        $all = self::all();

        return $all ? $all[0]['time'] : null;
    }

    public static function prune(string $kind, int $keep): int
    {
        $files = collect(glob(self::dir() . DIRECTORY_SEPARATOR . 'backup-*-' . $kind . '-*.zip') ?: [])
            ->sortByDesc(fn ($f) => filemtime($f))
            ->values();
        $removed = 0;

        foreach ($files->slice($keep) as $file) {
            if (@unlink($file)) {
                $removed++;
            }
        }

        return $removed;
    }

    public static function deleteTree(string $dir): void
    {
        if (!is_dir($dir)) {
            return;
        }

        foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($dir, \FilesystemIterator::SKIP_DOTS), \RecursiveIteratorIterator::CHILD_FIRST) as $item) {
            $item->isDir() ? @rmdir($item->getPathname()) : @unlink($item->getPathname());
        }

        @rmdir($dir);
    }

    // ----------------------------------------------------------------- restore

    public static function restore(string $name, ?User $by): array
    {
        set_time_limit(0);

        $file = self::path($name);
        $manifest = self::inspect($file);

        $now = DB::table('migrations')->pluck('migration')->all();
        $then = (array) ($manifest['migrations'] ?? []);

        if (array_diff($now, $then) || array_diff($then, $now)) {
            throw new RuntimeException('This backup was made with a different version of the application (its database structure differs from the current one), so it cannot be restored here.');
        }

        $tables = (array) $manifest['tables'];

        foreach ($tables as $table) {
            if (!Schema::hasTable($table)) {
                throw new RuntimeException('The backup contains a table that this application does not have: ' . $table . '.');
            }
        }

        $tmp = self::dir() . DIRECTORY_SEPARATOR . 'tmp-' . bin2hex(random_bytes(6));
        mkdir($tmp);

        $zip = new ZipArchive();
        $zip->open($file, ZipArchive::RDONLY);

        try {
            $sql = $tmp . DIRECTORY_SEPARATOR . 'database.sql';
            $in = $zip->getStream('database.sql');
            $out = fopen($sql, 'wb');
            stream_copy_to_stream($in, $out);
            fclose($in);
            fclose($out);

            // every line is checked before anything is changed
            self::forEachStatement($sql, $tables, null);

            $safety = self::create('prerestore', $by);
            self::prune('prerestore', 3);

            try {
                self::forEachStatement($sql, $tables, DB::connection()->getPdo());
            } catch (\Throwable $e) {
                throw new RuntimeException($e->getMessage() . ' A safety copy of the previous state was saved as ' . $safety . '. Restore that one to go back.');
            } finally {
                DB::statement('SET FOREIGN_KEY_CHECKS=1');
            }

            [$restored, $skipped] = self::restoreFiles($zip);
        } finally {
            $zip->close();
            self::deleteTree($tmp);
        }

        return ['safety' => $safety, 'tables' => count($tables), 'files' => $restored, 'skipped' => $skipped];
    }

    // With $pdo = null the lines are only checked; otherwise they are executed.
    private static function forEachStatement(string $sqlPath, array $tables, ?\PDO $pdo): void
    {
        $handle = fopen($sqlPath, 'rb');
        $count = 0;

        while (($line = fgets($handle)) !== false) {
            $line = trim($line);

            if ($line === '' || str_starts_with($line, '-- ')) {
                continue;
            }

            if (!self::safeLine($line, $tables)) {
                fclose($handle);

                throw new RuntimeException('The backup contains a statement that is not allowed (line ' . ($count + 1) . '). Nothing was changed.');
            }

            $count++;

            if ($pdo) {
                $pdo->exec($line);
            }
        }

        fclose($handle);

        if ($count === 0) {
            throw new RuntimeException('The backup contains no data.');
        }
    }

    // Only these kinds of statements are accepted, each as a single statement.
    private static function safeLine(string $line, array $tables): bool
    {
        if ($line === 'SET FOREIGN_KEY_CHECKS=0;' || $line === 'SET FOREIGN_KEY_CHECKS=1;') {
            return true;
        }

        $outside = self::outside($line);

        if ($outside === null || substr_count($outside, ';') !== 1 || !str_ends_with($line, ';') || preg_match('/--|#|\/\*/', $outside)) {
            return false;
        }

        if (preg_match('/^DROP TABLE IF EXISTS `([A-Za-z0-9_]+)`;$/', $line, $m)) {
            return in_array($m[1], $tables, true);
        }

        if (preg_match('/^CREATE TABLE `([A-Za-z0-9_]+)` \(/', $line, $m)) {
            return in_array($m[1], $tables, true)
                && !preg_match('/\b(select|insert|drop|alter|grant|outfile|infile|load_file|sleep|benchmark|union)\b/i', $outside);
        }

        if (preg_match('/^INSERT INTO `([A-Za-z0-9_]+)` \(`[A-Za-z0-9_]+`(?:,`[A-Za-z0-9_]+`)*\) VALUES /', $line, $m)) {
            $at = strpos($outside, ' VALUES ');

            return in_array($m[1], $tables, true)
                && $at !== false
                && preg_match('/^[\s,()]*(?:NULL[\s,()]*)*;$/', substr($outside, $at + 8)) === 1;
        }

        return false;
    }

    // The statement with every quoted string and `identifier` replaced by a space (null if a quote is not closed).
    private static function outside(string $sql): ?string
    {
        $result = '';
        $length = strlen($sql);
        $i = 0;

        while ($i < $length) {
            $c = $sql[$i];

            if ($c === "'") {
                $i++;

                while ($i < $length) {
                    if ($sql[$i] === '\\') {
                        $i += 2;
                        continue;
                    }

                    if ($sql[$i] === "'") {
                        if (($sql[$i + 1] ?? '') === "'") {
                            $i += 2;
                            continue;
                        }

                        break;
                    }

                    $i++;
                }

                if ($i >= $length) {
                    return null;
                }

                $i++;
                $result .= ' ';
                continue;
            }

            if ($c === '`') {
                $end = strpos($sql, '`', $i + 1);

                if ($end === false) {
                    return null;
                }

                $i = $end + 1;
                $result .= ' ';
                continue;
            }

            $result .= $c;
            $i++;
        }

        return $result;
    }

    // Puts the images and fonts back. Only plain image and font files in the known folders are accepted.
    private static function restoreFiles(ZipArchive $zip): array
    {
        $done = 0;
        $skipped = 0;

        for ($i = 0; $i < $zip->numFiles; $i++) {
            $entry = (string) $zip->getNameIndex($i);

            if (!str_starts_with($entry, 'files/') || str_ends_with($entry, '/')) {
                continue;
            }

            $relative = substr($entry, 6);

            if ($relative === 'settings.json') {
                $dest = storage_path('app/settings.json');
            } else {
                $parts = explode('/', $relative);

                if (count($parts) < 2 || !in_array($parts[0], self::FILE_DIRS, true)) {
                    $skipped++;
                    continue;
                }

                foreach ($parts as $part) {
                    if ($part === '' || $part === '.' || $part === '..' || str_contains($part, ':') || str_contains($part, '\\')) {
                        $skipped++;
                        continue 2;
                    }
                }

                if (!in_array(strtolower(pathinfo($relative, PATHINFO_EXTENSION)), self::FILE_EXT, true)) {
                    $skipped++;
                    continue;
                }

                $dest = public_path($relative);
            }

            $dir = dirname($dest);

            if (!is_dir($dir)) {
                mkdir($dir, 0777, true);
            }

            $in = $zip->getStream($entry);

            if (!$in) {
                $skipped++;
                continue;
            }

            $out = fopen($dest, 'wb');
            stream_copy_to_stream($in, $out);
            fclose($in);
            fclose($out);
            $done++;
        }

        return [$done, $skipped];
    }
}