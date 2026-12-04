<?php
declare(strict_types=1);

namespace App\Core;

use App\Controllers\ErrorController;

class Router
{
    private array $routes = [];

    public function get(string $pattern, array $handler): void
    {
        $this->add('GET', $pattern, $handler);
    }

    public function post(string $pattern, array $handler): void
    {
        $this->add('POST', $pattern, $handler);
    }

    private function add(string $method, string $pattern, array $handler): void
    {
        $regex = '#^' . preg_replace('#\{\w+\}#', '(\d+)', $pattern) . '$#';
        $this->routes[$method][] = [$regex, $handler];
    }

    public function dispatch(string $method, string $path): void
    {
        $method = $method === 'HEAD' ? 'GET' : $method;

        foreach ($this->routes[$method] ?? [] as [$regex, $handler]) {
            if (preg_match($regex, $path, $matches)) {
                array_shift($matches);
                [$class, $action] = $handler;
                $controller = new $class();
                $controller->$action(...array_map('intval', $matches));
                return;
            }
        }

        (new ErrorController())->show404();
    }
}
