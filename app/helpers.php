<?php
declare(strict_types=1);

use App\Core\Csrf;
use App\Core\Env;
use App\Core\Flash;
use App\Core\View;

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function config(string $key): mixed
{
    static $config = null;
    $config ??= require BASE_DIR . '/config/app.php';
    return $config[$key] ?? null;
}

function now_str(): string
{
    return date('Y-m-d H:i:s');
}

function base_path(): string
{
    static $base = null;
    if ($base !== null) {
        return $base;
    }
    if (Env::has('BASE_PATH') && Env::get('BASE_PATH') !== '') {
        return $base = '/' . trim(Env::get('BASE_PATH'), '/');
    }
    $docRoot = rtrim(str_replace('\\', '/', (string) realpath($_SERVER['DOCUMENT_ROOT'] ?? '')), '/');
    $dir     = rtrim(str_replace('\\', '/', BASE_DIR), '/');
    if ($docRoot !== '' && stripos($dir, $docRoot) === 0) {
        return $base = substr($dir, strlen($docRoot));
    }
    return $base = '';
}

function url(string $path = ''): string
{
    return base_path() . '/' . ltrim($path, '/');
}

function asset(string $path): string
{
    $file    = BASE_DIR . '/assets/' . $path;
    $version = is_file($file) ? '?v=' . filemtime($file) : '';
    return url('assets/' . $path) . $version;
}

function request_path(): string
{
    $path = rawurldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
    $base = base_path();
    if ($base !== '' && stripos($path, $base) === 0) {
        $path = substr($path, strlen($base));
    }
    $path = '/' . trim($path, '/');
    return $path === '/index.php' ? '/' : $path;
}

function is_api_request(): bool
{
    return str_starts_with(request_path(), '/api/');
}

function is_active(string $prefix): bool
{
    $path = request_path();
    return $path === $prefix || str_starts_with($path, $prefix . '/');
}

function csrf_token(): string
{
    return Csrf::token();
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(Csrf::token()) . '">';
}

function old(string $key, mixed $default = ''): string
{
    $old = Flash::old();
    return array_key_exists($key, $old) ? (string) $old[$key] : (string) $default;
}

function field_error(string $key): string
{
    return Flash::errors()[$key] ?? '';
}

function invalid_class(string $key): string
{
    return isset(Flash::errors()[$key]) ? ' is-invalid' : '';
}

function selected(mixed $a, mixed $b): string
{
    return (string) $a === (string) $b ? ' selected' : '';
}

function checked(mixed $a, mixed $b): string
{
    return (string) $a === (string) $b ? ' checked' : '';
}

function partial(string $name, array $data = []): string
{
    return View::capture('partials/' . $name, $data);
}

function query_url(array $overrides = []): string
{
    $query = array_merge($_GET, $overrides);
    $query = array_filter($query, static fn($v) => $v !== '' && $v !== null);
    $qs    = http_build_query($query);
    return url(request_path()) . ($qs !== '' ? '?' . $qs : '');
}

function fmt_dt(?string $value): string
{
    return $value ? date('D j M, g:i A', strtotime($value)) : '';
}

function fmt_date(?string $value): string
{
    return $value ? date('D j M Y', strtotime($value)) : '';
}

function fmt_time(?string $value): string
{
    return $value ? date('g:i A', strtotime($value)) : '';
}

function dt_input(?string $value): string
{
    return $value ? date('Y-m-d\TH:i', strtotime($value)) : '';
}

function minutes_label(int $minutes): string
{
    $h = intdiv($minutes, 60);
    $m = $minutes % 60;
    if ($h === 0) {
        return $m . ' min';
    }
    return $m === 0 ? $h . ' h' : $h . ' h ' . $m . ' min';
}

function relative_time(string $value, ?string $now = null): string
{
    $diff = strtotime($value) - strtotime($now ?? now_str());
    $abs  = abs($diff);
    if ($abs < 3600) {
        $n = max(1, (int) round($abs / 60));
        $text = $n . ' min';
    } elseif ($abs < 86400) {
        $n = (int) round($abs / 3600);
        $text = $n . ($n === 1 ? ' hour' : ' hours');
    } else {
        $n = (int) floor($abs / 86400);
        $text = $n . ($n === 1 ? ' day' : ' days');
    }
    return $diff >= 0 ? 'in ' . $text : $text . ' ago';
}

function priority_class(string $priority): string
{
    return match ($priority) {
        'high'   => 'badge-priority-high',
        'medium' => 'badge-priority-medium',
        default  => 'badge-priority-low',
    };
}

function type_icon(string $type): string
{
    return match ($type) {
        'exam'       => 'bi-mortarboard',
        'assignment' => 'bi-journal-check',
        default      => 'bi-bookmark',
    };
}

function parse_datetime(string $value): ?string
{
    foreach (['Y-m-d\TH:i', 'Y-m-d H:i', 'Y-m-d\TH:i:s', 'Y-m-d H:i:s'] as $format) {
        $dt = DateTime::createFromFormat($format, $value);
        if ($dt !== false && $dt->format($format) === $value) {
            return $dt->format('Y-m-d H:i:s');
        }
    }
    return null;
}

function parse_date(string $value): ?string
{
    $dt = DateTime::createFromFormat('Y-m-d', $value);
    return ($dt !== false && $dt->format('Y-m-d') === $value) ? $value : null;
}

function like_escape(string $text): string
{
    return str_replace(['|', '%', '_'], ['||', '|%', '|_'], $text);
}

function fmt_hours(mixed $value): string
{
    return rtrim(rtrim(number_format((float) $value, 2, '.', ''), '0'), '.');
}
