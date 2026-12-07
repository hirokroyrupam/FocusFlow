<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Flash;
use App\Core\Paginator;
use App\Core\Validator;
use App\Models\Course;
use App\Models\Task;

class TaskController extends Controller
{
    private function filters(): array
    {
        $pick = static fn(string $v, array $allowed): string => in_array($v, $allowed, true) ? $v : '';
        return [
            'q'         => $this->query('q'),
            'course_id' => (int) $this->query('course'),
            'priority'  => $pick($this->query('priority'), Task::PRIORITIES),
            'type'      => $pick($this->query('type'), Task::TYPES),
            'status'    => $pick($this->query('status'), Task::STATUSES),
            'due'       => $pick($this->query('due'), Task::DUE_RANGES),
        ];
    }

    private function formData(): array
    {
        return [
            'title'       => $this->post('title'),
            'description' => $this->post('description'),
            'course_id'   => $this->post('course_id'),
            'type'        => $this->post('type'),
            'priority'    => $this->post('priority'),
            'deadline'    => $this->post('deadline'),
        ];
    }

    private function validate(array $d, int $userId, ?string $oldDeadline): Validator
    {
        $v = new Validator($d);
        $v->required('title', 'Title')->maxLength('title', 150, 'Title')
          ->maxLength('description', 2000, 'Description')
          ->required('course_id', 'Course')
          ->in('type', Task::TYPES, 'type')
          ->in('priority', Task::PRIORITIES, 'priority')
          ->required('deadline', 'Deadline');

        if ($d['course_id'] !== '' && !(new Course())->ownedBy((int) $d['course_id'], $userId)) {
            $v->addError('course_id', 'Choose one of your courses.');
        }

        if ($d['deadline'] !== '') {
            $deadline = parse_datetime($d['deadline']);
            if ($deadline === null) {
                $v->addError('deadline', 'Enter a valid date and time.');
            } elseif ($deadline < now_str() && $deadline !== $oldDeadline) {
                $v->addError('deadline', "The deadline can't be in the past.");
            }
        }
        return $v;
    }

    public function index(): void
    {
        $userId = $this->userId();
        $tasks  = new Task();
        $now    = now_str();
        $f      = $this->filters();

        $pager = Paginator::make($tasks->count($userId, $f, $now), (int) $this->query('page', '1'), (int) config('per_page'));
        $rows  = $tasks->search($userId, $f, $now, $pager['perPage'], $pager['offset']);

        $this->view('tasks/index', [
            'title'   => 'Tasks',
            'tasks'   => $rows,
            'pager'   => $pager,
            'f'       => $f,
            'courses' => (new Course())->options($userId),
            'now'     => $now,
            'filtered' => ($f['q'] !== '' || $f['course_id'] > 0 || $f['priority'] !== '' || $f['type'] !== ''
                           || $f['status'] !== '' || $f['due'] !== ''),
        ]);
    }

    public function create(): void
    {
        $userId  = $this->userId();
        $courses = (new Course())->options($userId);
        if ($courses === []) {
            Flash::add('info', 'Add a course first. Every task belongs to a course.');
            $this->redirect('/courses/create');
        }
        $this->view('tasks/form', ['title' => 'Add a task', 'task' => null, 'courses' => $courses]);
    }

    public function store(): void
    {
        $userId = $this->userId();
        $d = $this->formData();
        $v = $this->validate($d, $userId, null);
        if ($v->fails()) {
            $this->backWithErrors($v, $d, '/tasks/create');
        }
        $d['course_id'] = (int) $d['course_id'];
        $d['deadline']  = parse_datetime($d['deadline']);
        (new Task())->create($userId, $d);
        Flash::add('success', 'Task "' . $d['title'] . '" was added.');
        $this->redirect('/tasks');
    }

    public function edit(int $id): void
    {
        $userId = $this->userId();
        $task   = (new Task())->find($id, $userId) ?? $this->notFound();
        $this->view('tasks/form', [
            'title'   => 'Edit task',
            'task'    => $task,
            'courses' => (new Course())->options($userId),
        ]);
    }

    public function update(int $id): void
    {
        $userId = $this->userId();
        $tasks  = new Task();
        $task   = $tasks->find($id, $userId) ?? $this->notFound();

        $d = $this->formData();
        $v = $this->validate($d, $userId, $task['deadline']);
        if ($v->fails()) {
            $this->backWithErrors($v, $d, "/tasks/$id/edit");
        }
        $d['course_id'] = (int) $d['course_id'];
        $d['deadline']  = parse_datetime($d['deadline']);
        $tasks->update($id, $userId, $d);
        Flash::add('success', 'Task updated.');
        $this->redirect('/tasks');
    }

    public function destroy(int $id): void
    {
        $userId = $this->userId();
        $tasks  = new Task();
        $task   = $tasks->find($id, $userId) ?? $this->notFound();
        $tasks->delete($id, $userId);
        Flash::add('success', 'Task "' . $task['title'] . '" was deleted.');
        $this->redirect('/tasks');
    }

    public function toggle(int $id): void
    {
        $userId = $this->userId();
        $task   = (new Task())->toggle($id, $userId) ?? $this->notFound();
        Flash::add('success', $task['is_completed'] ? 'Marked as done.' : 'Marked as not done.');
        $back = $_SERVER['HTTP_REFERER'] ?? '';
        $path = parse_url($back, PHP_URL_PATH) ?: '';
        $this->redirect(str_starts_with($path, url('/tasks')) || str_starts_with($path, url('/dashboard'))
            ? substr($path, strlen(base_path())) . (($q = parse_url($back, PHP_URL_QUERY)) ? '?' . $q : '')
            : '/tasks');
    }
}
