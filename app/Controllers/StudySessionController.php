<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Flash;
use App\Core\Paginator;
use App\Core\Validator;
use App\Models\Course;
use App\Models\StudyGoal;
use App\Models\StudySession;

class StudySessionController extends Controller
{
    private function filters(): array
    {
        $status = $this->query('status');
        return [
            'q'         => $this->query('q'),
            'course_id' => (int) $this->query('course'),
            'status'    => in_array($status, StudySession::STATUSES, true) ? $status : '',
        ];
    }

    private function formData(): array
    {
        return [
            'course_id'  => $this->post('course_id'),
            'topic'      => $this->post('topic'),
            'start_time' => $this->post('start_time'),
            'end_time'   => $this->post('end_time'),
        ];
    }

    private function validate(array $d, int $userId): array
    {
        $v = new Validator($d);
        $v->required('topic', 'Topic')->maxLength('topic', 150, 'Topic')
          ->required('course_id', 'Course')
          ->required('start_time', 'Start time')
          ->required('end_time', 'End time');

        if ($d['course_id'] !== '' && !(new Course())->ownedBy((int) $d['course_id'], $userId)) {
            $v->addError('course_id', 'Choose one of your courses.');
        }

        $start = $d['start_time'] !== '' ? parse_datetime($d['start_time']) : null;
        $end   = $d['end_time'] !== '' ? parse_datetime($d['end_time']) : null;
        if ($d['start_time'] !== '' && $start === null) {
            $v->addError('start_time', 'Enter a valid start date and time.');
        }
        if ($d['end_time'] !== '' && $end === null) {
            $v->addError('end_time', 'Enter a valid end date and time.');
        }
        if ($start !== null && $end !== null) {
            $minutes = (strtotime($end) - strtotime($start)) / 60;
            if ($minutes <= 0) {
                $v->addError('end_time', 'End time must be after the start time.');
            } elseif ($minutes > (int) config('max_session_hours') * 60) {
                $v->addError('end_time', 'A study session can be at most ' . config('max_session_hours') . ' hours long.');
            }
        }
        return [$v, $start, $end];
    }

    private function save(?int $id, int $userId, string $backPath): void
    {
        $d = $this->formData();
        [$v, $start, $end] = $this->validate($d, $userId);
        if ($v->fails()) {
            $this->backWithErrors($v, $d, $backPath);
        }

        $conflict = (new StudySession())->saveIfFree($id, $userId, [
            'course_id'  => (int) $d['course_id'],
            'topic'      => $d['topic'],
            'start_time' => $start,
            'end_time'   => $end,
        ]);

        if ($conflict !== null) {
            $v->addError('start_time', sprintf(
                'This overlaps "%s" (%s to %s). Pick a time that does not clash.',
                $conflict['topic'], fmt_dt($conflict['start_time']), fmt_time($conflict['end_time'])
            ));
            $this->backWithErrors($v, $d, $backPath);
        }

        (new StudyGoal())->refreshAchievements($userId);
        Flash::add('success', $id === null ? 'Study session scheduled.' : 'Study session updated.');
        $this->redirect('/sessions');
    }

    public function index(): void
    {
        $userId   = $this->userId();
        $sessions = new StudySession();
        $f        = $this->filters();

        $pager = Paginator::make($sessions->count($userId, $f), (int) $this->query('page', '1'), (int) config('per_page'));
        $rows  = $sessions->search($userId, $f, $pager['perPage'], $pager['offset']);

        $this->view('sessions/index', [
            'title'    => 'Study planner',
            'sessions' => $rows,
            'pager'    => $pager,
            'f'        => $f,
            'courses'  => (new Course())->options($userId),
            'filtered' => ($f['q'] !== '' || $f['course_id'] > 0 || $f['status'] !== ''),
        ]);
    }

    public function create(): void
    {
        $userId  = $this->userId();
        $courses = (new Course())->options($userId);
        if ($courses === []) {
            Flash::add('info', 'Add a course first. Every study session belongs to a course.');
            $this->redirect('/courses/create');
        }
        $this->view('sessions/form', ['title' => 'Schedule a study session', 'session' => null, 'courses' => $courses]);
    }

    public function store(): void
    {
        $this->save(null, $this->userId(), '/sessions/create');
    }

    public function edit(int $id): void
    {
        $userId  = $this->userId();
        $session = (new StudySession())->find($id, $userId) ?? $this->notFound();
        $this->view('sessions/form', [
            'title'   => 'Edit study session',
            'session' => $session,
            'courses' => (new Course())->options($userId),
        ]);
    }

    public function update(int $id): void
    {
        $userId = $this->userId();
        (new StudySession())->find($id, $userId) ?? $this->notFound();
        $this->save($id, $userId, "/sessions/$id/edit");
    }

    public function destroy(int $id): void
    {
        $userId   = $this->userId();
        $sessions = new StudySession();
        $session  = $sessions->find($id, $userId) ?? $this->notFound();
        $sessions->delete($id, $userId);
        (new StudyGoal())->refreshAchievements($userId);
        Flash::add('success', 'Session "' . $session['topic'] . '" was deleted.');
        $this->redirect('/sessions');
    }

    public function complete(int $id): void
    {
        $userId   = $this->userId();
        $sessions = new StudySession();
        $session  = $sessions->find($id, $userId) ?? $this->notFound();

        $max = (int) config('max_session_hours') * 60;
        $v   = new Validator(['actual_minutes' => $this->post('actual_minutes')]);
        $v->required('actual_minutes', 'Minutes studied')->numberBetween('actual_minutes', 1, $max, 'Minutes studied');
        $raw = $this->post('actual_minutes');
        if (!$v->fails() && (!ctype_digit($raw))) {
            $v->addError('actual_minutes', 'Minutes studied must be a whole number.');
        }
        if ($v->fails()) {
            Flash::add('danger', $v->errors()['actual_minutes']);
            $this->redirect('/sessions');
        }

        $sessions->complete($id, $userId, (int) $raw);
        (new StudyGoal())->refreshAchievements($userId);
        Flash::add('success', 'Nice work. Logged ' . minutes_label((int) $raw) . ' for "' . $session['topic'] . '".');
        $this->redirect('/sessions');
    }

    public function reopen(int $id): void
    {
        $userId   = $this->userId();
        $sessions = new StudySession();
        $sessions->find($id, $userId) ?? $this->notFound();
        $sessions->reopen($id, $userId);
        (new StudyGoal())->refreshAchievements($userId);
        Flash::add('success', 'Session moved back to planned.');
        $this->redirect('/sessions');
    }
}
