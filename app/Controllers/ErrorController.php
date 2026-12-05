<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\View;

class ErrorController extends Controller
{
    public function show404(): void
    {
        http_response_code(404);

        if (is_api_request()) {
            header('Content-Type: application/json');
            echo json_encode(['ok' => false, 'error' => 'Not found.']);
            return;
        }
        $this->view('errors/404', ['title' => 'Page not found']);
    }
}
