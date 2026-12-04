<?php
declare(strict_types=1);

namespace App\Core;

class Csrf
{
    public static function token(): string
    {
        if (empty($_SESSION['_csrf'])) {
            $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_csrf'];
    }

    public static function guard(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        $sent = $_POST['_csrf'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        if (is_string($sent) && $sent !== '' && hash_equals(self::token(), $sent)) {
            return;
        }

        if (is_api_request()) {
            http_response_code(403);
            header('Content-Type: application/json');
            echo json_encode(['ok' => false, 'error' => 'Your session expired. Refresh the page and try again.']);
            exit;
        }

        Flash::add('danger', 'Your session expired. Please try again.');
        header('Location: ' . url(Auth::check() ? '/dashboard' : '/login'));
        exit;
    }
}
