<?php
declare(strict_types=1);

namespace App\Core;

class Auth
{
    public static function login(array $user): void
    {
        session_regenerate_id(true);
        $_SESSION['user_id']   = (int) $user['id'];
        $_SESSION['user_name'] = (string) $user['name'];
    }

    public static function logout(): void
    {
        $_SESSION = [];
        session_regenerate_id(true);
    }

    public static function check(): bool
    {
        return !empty($_SESSION['user_id']);
    }

    public static function id(): int
    {
        return (int) ($_SESSION['user_id'] ?? 0);
    }

    public static function name(): string
    {
        return (string) ($_SESSION['user_name'] ?? '');
    }

    public static function setName(string $name): void
    {
        $_SESSION['user_name'] = $name;
    }
}
