<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\StudySession;
use App\Models\Task;

class ApiController extends Controller
{
    public function stats(): void
    {
        $userId = $this->userId();
        $now    = now_str();

        $days = [];
        for ($i = 6; $i >= 0; $i--) {
            $days[] = date('Y-m-d', strtotime("-$i days"));
        }
        $from = $days[0] . ' 00:00:00';
        $to   = date('Y-m-d 00:00:00', strtotime($days[6] . ' +1 day'));

        $minutes = (new StudySession())->minutesByDay($userId, $from, $to);
        $labels  = [];
        $hours   = [];
        foreach ($days as $day) {
            $labels[] = date('D j', strtotime($day));
            $hours[]  = round(($minutes[$day] ?? 0) / 60, 2);
        }

        $stats = (new Task())->stats($userId, $now);

        $this->json([
            'ok'    => true,
            'study' => ['labels' => $labels, 'hours' => $hours, 'totalHours' => round(array_sum($hours), 1)],
            'tasks' => ['completed' => $stats['completed'], 'pending' => $stats['pending'], 'overdue' => $stats['overdue']],
        ]);
    }

    public function toggleTask(int $id): void
    {
        $userId = $this->userId();
        $now    = now_str();
        $task   = (new Task())->toggle($id, $userId);
        if ($task === null) {
            $this->json(['ok' => false, 'error' => 'That task no longer exists.'], 404);
        }

        $done = (int) $task['is_completed'] === 1;
        $this->json([
            'ok'        => true,
            'completed' => $done,
            'overdue'   => !$done && $task['deadline'] < $now,
            'counts'    => (new Task())->stats($userId, $now),
        ]);
    }
}
