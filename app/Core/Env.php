<?php
declare(strict_types=1);

namespace App\Core;

class Env
{
    private static array $vars = [];

    public static function load(string $file): void
    {
        if (!is_file($file)) {
            return;
        }
        $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '' || $line[0] === '#' || !str_contains($line, '=')) {
                continue;
            }
            [$key, $value] = explode('=', $line, 2);
            self::$vars[trim($key)] = trim(trim($value), "\"'");
        }
    }

    public static function has(string $key): bool
    {
        return array_key_exists($key, self::$vars);
    }

    public static function get(string $key, string $default = ''): string
    {
        return self::$vars[$key] ?? $default;
    }
}
