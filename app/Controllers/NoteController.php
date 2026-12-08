<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Flash;
use App\Core\Paginator;
use App\Core\Validator;
use App\Models\Course;
use App\Models\Note;

class NoteController extends Controller
{
    private function formData(): array
    {
        return [
            'course_id'    => $this->post('course_id'),
            'title'        => $this->post('title'),
            'content'      => $this->post('content'),
            'resource_url' => $this->post('resource_url'),
        ];
    }

    private function validate(array $d, int $userId): Validator
    {
        $v = new Validator($d);
        $v->required('title', 'Title')->maxLength('title', 150, 'Title')
          ->required('content', 'Note')->maxLength('content', 10000, 'Note')
          ->required('course_id', 'Course')
          ->maxLength('resource_url', 500, 'Link')->url('resource_url', 'Link');

        if ($d['course_id'] !== '' && !(new Course())->ownedBy((int) $d['course_id'], $userId)) {
            $v->addError('course_id', 'Choose one of your courses.');
        }
        return $v;
    }

    public function index(): void
    {
        $userId = $this->userId();
        $notes  = new Note();
        $f      = ['q' => $this->query('q'), 'course_id' => (int) $this->query('course')];

        $pager = Paginator::make($notes->count($userId, $f), (int) $this->query('page', '1'), (int) config('per_page'));
        $rows  = $notes->search($userId, $f, $pager['perPage'], $pager['offset']);

        $this->view('notes/index', [
            'title'    => 'Notes and resources',
            'notes'    => $rows,
            'pager'    => $pager,
            'f'        => $f,
            'courses'  => (new Course())->options($userId),
            'filtered' => ($f['q'] !== '' || $f['course_id'] > 0),
        ]);
    }

    public function show(int $id): void
    {
        $userId = $this->userId();
        $note   = (new Note())->find($id, $userId) ?? $this->notFound();
        $this->view('notes/show', ['title' => $note['title'], 'note' => $note]);
    }

    public function create(): void
    {
        $userId  = $this->userId();
        $courses = (new Course())->options($userId);
        if ($courses === []) {
            Flash::add('info', 'Add a course first. Notes are kept under a course.');
            $this->redirect('/courses/create');
        }
        $this->view('notes/form', ['title' => 'Add a note', 'note' => null, 'courses' => $courses]);
    }

    public function store(): void
    {
        $userId = $this->userId();
        $d = $this->formData();
        $v = $this->validate($d, $userId);
        if ($v->fails()) {
            $this->backWithErrors($v, $d, '/notes/create');
        }
        $d['course_id'] = (int) $d['course_id'];
        $id = (new Note())->create($userId, $d);
        Flash::add('success', 'Note saved.');
        $this->redirect("/notes/$id");
    }

    public function edit(int $id): void
    {
        $userId = $this->userId();
        $note   = (new Note())->find($id, $userId) ?? $this->notFound();
        $this->view('notes/form', [
            'title'   => 'Edit note',
            'note'    => $note,
            'courses' => (new Course())->options($userId),
        ]);
    }

    public function update(int $id): void
    {
        $userId = $this->userId();
        $notes  = new Note();
        $notes->find($id, $userId) ?? $this->notFound();

        $d = $this->formData();
        $v = $this->validate($d, $userId);
        if ($v->fails()) {
            $this->backWithErrors($v, $d, "/notes/$id/edit");
        }
        $d['course_id'] = (int) $d['course_id'];
        $notes->update($id, $userId, $d);
        Flash::add('success', 'Note updated.');
        $this->redirect("/notes/$id");
    }

    public function destroy(int $id): void
    {
        $userId = $this->userId();
        $notes  = new Note();
        $note   = $notes->find($id, $userId) ?? $this->notFound();
        $notes->delete($id, $userId);
        Flash::add('success', 'Note "' . $note['title'] . '" was deleted.');
        $this->redirect('/notes');
    }
}
