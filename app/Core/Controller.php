<?php
declare(strict_types=1);

namespace App\Core;

use App\Controllers\ErrorController;
use App\Models\Task;

abstract class Controller
{
    protected function view(string $view, array $data = []): void
    {
        $data['reminderCount'] = 0;
        if (Auth::check()) {
            $data['reminderCount'] = (new Task())->reminderCount(Auth::id(), now_str(), (int) config('reminder_hours'));
        }
        View::render($view, $data);
    }

    protected function redirect(string $path): never
    {
        header('Location: ' . url($path));
        exit;
    }

    protected function json(array $payload, int $status = 200): never
    {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($payload);
        exit;
    }

    protected function post(string $key, string $default = ''): string
    {
        $v = $_POST[$key] ?? $default;
        return is_string($v) ? trim($v) : $default;
    }

    protected function query(string $key, string $default = ''): string
    {
        $v = $_GET[$key] ?? $default;
        return is_string($v) ? trim($v) : $default;
    }

    protected function userId(): int
    {
        if (!Auth::check()) {
            if (is_api_request()) {
                $this->json(['ok' => false, 'error' => 'Please log in again.'], 401);
            }
            Flash::add('warning', 'Please log in to continue.');
            $this->redirect('/login');
        }
        return Auth::id();
    }

    protected function guestOnly(): void
    {
        if (Auth::check()) {
            $this->redirect('/dashboard');
        }
    }

    protected function backWithErrors(Validator $v, array $old, string $path): never
    {
        Flash::setForm($v->errors(), $old);
        Flash::add('danger', 'Please fix the highlighted fields and try again.');
        $this->redirect($path);
    }

    protected function notFound(): never
    {
        (new ErrorController())->show404();
        exit;
    }
}
