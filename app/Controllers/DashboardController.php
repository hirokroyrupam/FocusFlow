<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Course;
use App\Models\StudyGoal;
use App\Models\StudySession;
use App\Models\Task;

class DashboardController extends Controller
{
    public function index(): void
    {
        $userId   = $this->userId();
        $now      = now_str();
        $tasks    = new Task();
        $sessions = new StudySession();
        $goals    = new StudyGoal();

        $goals->refreshAchievements($userId);

        $weekStart = date('Y-m-d 00:00:00', strtotime('monday this week'));
        $weekEnd   = date('Y-m-d 00:00:00', strtotime($weekStart . ' +7 days'));

        $this->view('dashboard/index', [
            'title'        => 'Dashboard',
            'now'          => $now,
            'stats'        => $tasks->stats($userId, $now),
            'upcoming'     => $tasks->upcoming($userId, $now, 5),
            'reminders'    => $tasks->reminders($userId, $now, (int) config('reminder_hours')),
            'sessions'     => $sessions->upcoming($userId, $now, 4),
            'goals'        => $goals->active($userId, date('Y-m-d'), 3),
            'weekMinutes'  => $sessions->minutesBetween($userId, $weekStart, $weekEnd),
            'courseCount'  => (new Course())->count($userId, ''),
            'scripts'      => ['https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js', asset('js/dashboard.js')],
        ]);
    }
}
