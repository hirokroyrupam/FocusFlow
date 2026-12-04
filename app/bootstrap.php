<?php
declare(strict_types=1);

use App\Core\Auth;
use App\Core\Env;
use App\Core\Flash;
use App\Core\View;

spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    if (strncmp($class, $prefix, strlen($prefix)) !== 0) {
        return;
    }
    $file = BASE_DIR . '/app/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
    if (is_file($file)) {
        require $file;
    }
});

require BASE_DIR . '/app/helpers.php';

Env::load(BASE_DIR . '/.env');
date_default_timezone_set(Env::get('APP_TIMEZONE', 'Asia/Dhaka'));
$debug = Env::get('APP_DEBUG', 'false') === 'true';

if (!is_dir(BASE_DIR . '/storage/logs')) {
    @mkdir(BASE_DIR . '/storage/logs', 0775, true);
}
error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('log_errors', '1');
ini_set('error_log', BASE_DIR . '/storage/logs/app.log');

set_exception_handler(static function (Throwable $e) use ($debug): void {
    error_log(get_class($e) . ': ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());

    while (ob_get_level() > 0) {
        ob_end_clean();
    }
    http_response_code(500);

    if (is_api_request()) {
        header('Content-Type: application/json');
        echo json_encode(['ok' => false, 'error' => 'Something went wrong. Please try again.']);
        return;
    }

    try {
        View::render('errors/500', [
            'title'  => 'Something went wrong',
            'detail' => $debug ? $e->getMessage() : null,
        ]);
    } catch (Throwable) {
        echo 'Something went wrong. Please try again.';
    }
});

header('X-Frame-Options: SAMEORIGIN');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');

$https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
session_name('focusflow_session');
session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'secure'   => $https,
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();
Flash::boot();
