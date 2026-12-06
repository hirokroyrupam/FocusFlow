<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Flash;
use App\Core\Paginator;
use App\Core\Validator;
use App\Models\Course;

class CourseController extends Controller
{
    private function formData(): array
    {
        return [
            'name'     => $this->post('name'),
            'code'     => $this->post('code'),
            'semester' => $this->post('semester'),
        ];
    }

    private function validate(array $d): Validator
    {
        $v = new Validator($d);
        $v->required('name', 'Course name')->maxLength('name', 100, 'Course name')
          ->maxLength('code', 20, 'Course code')
          ->maxLength('semester', 50, 'Semester');
        return $v;
    }

    public function index(): void
    {
        $userId  = $this->userId();
        $courses = new Course();
        $q       = $this->query('q');

        $pager = Paginator::make($courses->count($userId, $q), (int) $this->query('page', '1'), (int) config('per_page'));
        $rows  = $courses->search($userId, $q, $pager['perPage'], $pager['offset']);

        $this->view('courses/index', ['title' => 'Courses', 'courses' => $rows, 'pager' => $pager, 'q' => $q]);
    }

    public function create(): void
    {
        $this->userId();
        $this->view('courses/form', ['title' => 'Add a course', 'course' => null]);
    }

    public function store(): void
    {
        $userId = $this->userId();
        $d = $this->formData();
        $v = $this->validate($d);
        if ($v->fails()) {
            $this->backWithErrors($v, $d, '/courses/create');
        }
        (new Course())->create($userId, $d);
        Flash::add('success', 'Course "' . $d['name'] . '" was added.');
        $this->redirect('/courses');
    }

    public function edit(int $id): void
    {
        $userId = $this->userId();
        $course = (new Course())->find($id, $userId) ?? $this->notFound();
        $this->view('courses/form', ['title' => 'Edit course', 'course' => $course]);
    }

    public function update(int $id): void
    {
        $userId = $this->userId();
        $courses = new Course();
        $courses->find($id, $userId) ?? $this->notFound();

        $d = $this->formData();
        $v = $this->validate($d);
        if ($v->fails()) {
            $this->backWithErrors($v, $d, "/courses/$id/edit");
        }
        $courses->update($id, $userId, $d);
        Flash::add('success', 'Course updated.');
        $this->redirect('/courses');
    }

    public function destroy(int $id): void
    {
        $userId = $this->userId();
        $courses = new Course();
        $course = $courses->find($id, $userId) ?? $this->notFound();
        $courses->delete($id, $userId);
        Flash::add('success', 'Course "' . $course['name'] . '" and everything inside it was deleted.');
        $this->redirect('/courses');
    }
}
