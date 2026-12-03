<?php
declare(strict_types=1);

namespace App\Core;

class Flash
{
    private static array $current = [];

    public static function boot(): void
    {
        self::$current = $_SESSION['_flash'] ?? [];
        unset($_SESSION['_flash']);
    }

    public static function add(string $type, string $message): void
    {
        $_SESSION['_flash']['messages'][] = ['type' => $type, 'message' => $message];
    }

    public static function setForm(array $errors, array $old): void
    {
        $_SESSION['_flash']['errors'] = $errors;
        $_SESSION['_flash']['old']    = $old;
    }

    public static function messages(): array
    {
        return self::$current['messages'] ?? [];
    }

    public static function errors(): array
    {
        return self::$current['errors'] ?? [];
    }

    public static function old(): array
    {
        return self::$current['old'] ?? [];
    }
}
