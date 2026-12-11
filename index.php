<?php
declare(strict_types=1);

define('BASE_DIR', __DIR__);
require BASE_DIR . '/app/bootstrap.php';

use App\Controllers\ApiController;
use App\Controllers\AuthController;
use App\Controllers\CourseController;
use App\Controllers\DashboardController;
use App\Controllers\ExportController;
use App\Controllers\HomeController;
use App\Controllers\NoteController;
use App\Controllers\ProfileController;
use App\Controllers\StudyGoalController;
use App\Controllers\StudySessionController;
use App\Controllers\TaskController;
use App\Core\Csrf;
use App\Core\Router;

Csrf::guard();   

$router = new Router();

$router->get('/',        [HomeController::class, 'index']);
$router->get('/signup',  [AuthController::class, 'showSignup']);
$router->post('/signup', [AuthController::class, 'signup']);
$router->get('/login',   [AuthController::class, 'showLogin']);
$router->post('/login',  [AuthController::class, 'login']);
$router->post('/auth/google', [AuthController::class, 'google']);
$router->post('/logout', [AuthController::class, 'logout']);

$router->get('/dashboard', [DashboardController::class, 'index']);

$router->get('/courses',                [CourseController::class, 'index']);
$router->get('/courses/create',         [CourseController::class, 'create']);
$router->post('/courses',               [CourseController::class, 'store']);
$router->get('/courses/{id}/edit',      [CourseController::class, 'edit']);
$router->post('/courses/{id}',          [CourseController::class, 'update']);
$router->post('/courses/{id}/delete',   [CourseController::class, 'destroy']);

$router->get('/tasks',                [TaskController::class, 'index']);
$router->get('/tasks/create',         [TaskController::class, 'create']);
$router->post('/tasks',               [TaskController::class, 'store']);
$router->get('/tasks/{id}/edit',      [TaskController::class, 'edit']);
$router->post('/tasks/{id}',          [TaskController::class, 'update']);
$router->post('/tasks/{id}/delete',   [TaskController::class, 'destroy']);
$router->post('/tasks/{id}/toggle',   [TaskController::class, 'toggle']);

$router->get('/sessions',                [StudySessionController::class, 'index']);
$router->get('/sessions/create',         [StudySessionController::class, 'create']);
$router->post('/sessions',               [StudySessionController::class, 'store']);
$router->get('/sessions/{id}/edit',      [StudySessionController::class, 'edit']);
$router->post('/sessions/{id}',          [StudySessionController::class, 'update']);
$router->post('/sessions/{id}/delete',   [StudySessionController::class, 'destroy']);
$router->post('/sessions/{id}/complete', [StudySessionController::class, 'complete']);
$router->post('/sessions/{id}/reopen',   [StudySessionController::class, 'reopen']);

$router->get('/notes',                [NoteController::class, 'index']);
$router->get('/notes/create',         [NoteController::class, 'create']);
$router->post('/notes',               [NoteController::class, 'store']);
$router->get('/notes/{id}',           [NoteController::class, 'show']);
$router->get('/notes/{id}/edit',      [NoteController::class, 'edit']);
$router->post('/notes/{id}',          [NoteController::class, 'update']);
$router->post('/notes/{id}/delete',   [NoteController::class, 'destroy']);
$router->get('/notes/{id}/attachment', [NoteController::class, 'downloadAttachment']);

$router->get('/goals',                [StudyGoalController::class, 'index']);
$router->get('/goals/create',         [StudyGoalController::class, 'create']);
$router->post('/goals',               [StudyGoalController::class, 'store']);
$router->get('/goals/{id}/edit',      [StudyGoalController::class, 'edit']);
$router->post('/goals/{id}',          [StudyGoalController::class, 'update']);
$router->post('/goals/{id}/delete',   [StudyGoalController::class, 'destroy']);

$router->get('/profile',            [ProfileController::class, 'show']);
$router->post('/profile',           [ProfileController::class, 'update']);
$router->post('/profile/password',  [ProfileController::class, 'changePassword']);

$router->get('/export/tasks',    [ExportController::class, 'tasks']);
$router->get('/export/sessions', [ExportController::class, 'sessions']);

$router->get('/api/stats',               [ApiController::class, 'stats']);
$router->post('/api/tasks/{id}/toggle',  [ApiController::class, 'toggleTask']);

$router->dispatch($_SERVER['REQUEST_METHOD'], request_path());
