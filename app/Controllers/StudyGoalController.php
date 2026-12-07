<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Flash;
use App\Core\Paginator;
use App\Core\Validator;
use App\Models\StudyGoal;

class StudyGoalController extends Controller
{
    private function formData(): array
    {
        return [
            'title'        => $this->post('title'),
            'target_hours' => $this->post('target_hours'),
            'period_start' => $this->post('period_start'),
            'period_end'   => $this->post('period_end'),
        ];
    }

    private function validate(array $d): Validator
    {
        $v = new Validator($d);
        $v->required('title', 'Goal name')->maxLength('title', 120, 'Goal name')
          ->required('target_hours', 'Target hours')->numberBetween('target_hours', 0.25, 1000, 'Target hours')
          ->required('period_start', 'Start date')
          ->required('period_end', 'End date');

        $start = $d['period_start'] !== '' ? parse_date($d['period_start']) : null;
        $end   = $d['period_end'] !== '' ? parse_date($d['period_end']) : null;
        if ($d['period_start'] !== '' && $start === null) {
            $v->addError('period_start', 'Enter a valid start date.');
        }
        if ($d['period_end'] !== '' && $end === null) {
            $v->addError('period_end', 'Enter a valid end date.');
        }
        if ($start !== null && $end !== null && $end < $start) {
            $v->addError('period_end', 'The end date must be on or after the start date.');
        }
        return $v;
    }

    public function index(): void
    {
        $userId = $this->userId();
        $goals  = new StudyGoal();
        $goals->refreshAchievements($userId);

        $pager = Paginator::make($goals->count($userId), (int) $this->query('page', '1'), (int) config('per_page'));
        $rows  = $goals->page($userId, $pager['perPage'], $pager['offset']);

        $this->view('goals/index', ['title' => 'Study goals', 'goals' => $rows, 'pager' => $pager, 'today' => date('Y-m-d')]);
    }

    public function create(): void
    {
        $this->userId();
        $monday = date('Y-m-d', strtotime('monday this week'));
        $this->view('goals/form', [
            'title'    => 'Set a study goal',
            'goal'     => null,
            'defaults' => [
                'title'        => 'Weekly study goal',
                'target_hours' => '10',
                'period_start' => $monday,
                'period_end'   => date('Y-m-d', strtotime($monday . ' +6 days')),
            ],
        ]);
    }

    public function store(): void
    {
        $userId = $this->userId();
        $d = $this->formData();
        $v = $this->validate($d);
        if ($v->fails()) {
            $this->backWithErrors($v, $d, '/goals/create');
        }
        $goals = new StudyGoal();
        $goals->create($userId, ['title' => $d['title'], 'target_hours' => (float) $d['target_hours'],
                                 'period_start' => $d['period_start'], 'period_end' => $d['period_end']]);
        $goals->refreshAchievements($userId);
        Flash::add('success', 'Goal "' . $d['title'] . '" was created. Progress updates as you log study sessions.');
        $this->redirect('/goals');
    }

    public function edit(int $id): void
    {
        $userId = $this->userId();
        $goal   = (new StudyGoal())->find($id, $userId) ?? $this->notFound();
        $this->view('goals/form', ['title' => 'Edit goal', 'goal' => $goal, 'defaults' => []]);
    }

    public function update(int $id): void
    {
        $userId = $this->userId();
        $goals  = new StudyGoal();
        $goals->find($id, $userId) ?? $this->notFound();

        $d = $this->formData();
        $v = $this->validate($d);
        if ($v->fails()) {
            $this->backWithErrors($v, $d, "/goals/$id/edit");
        }
        $goals->update($id, $userId, ['title' => $d['title'], 'target_hours' => (float) $d['target_hours'],
                                      'period_start' => $d['period_start'], 'period_end' => $d['period_end']]);
        $goals->refreshAchievements($userId);
        Flash::add('success', 'Goal updated.');
        $this->redirect('/goals');
    }

    public function destroy(int $id): void
    {
        $userId = $this->userId();
        $goals  = new StudyGoal();
        $goal   = $goals->find($id, $userId) ?? $this->notFound();
        $goals->delete($id, $userId);
        Flash::add('success', 'Goal "' . $goal['title'] . '" was deleted.');
        $this->redirect('/goals');
    }
}
