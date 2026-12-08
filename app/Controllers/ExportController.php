<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\StudySession;
use App\Models\Task;

class ExportController extends Controller
{
    private function safe(mixed $value): string
    {
        $text = (string) $value;
        return preg_match('/^[=+\-@\t\r]/', $text) ? "'" . $text : $text;
    }

    private function sendCsv(string $name, array $header, array $rows): never
    {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="focusflow-' . $name . '-' . date('Y-m-d') . '.csv"');
        $out = fopen('php://output', 'w');
        fwrite($out, "\xEF\xBB\xBF");
        fputcsv($out, $header, ',', '"', '');
        foreach ($rows as $row) {
            fputcsv($out, array_map([$this, 'safe'], $row), ',', '"', '');
        }
        fclose($out);
        exit;
    }

    public function tasks(): void
    {
        $userId = $this->userId();
        $now    = now_str();
        $rows   = [];
        foreach ((new Task())->forExport($userId) as $t) {
            $status = (int) $t['is_completed'] === 1 ? 'Done' : ($t['deadline'] < $now ? 'Overdue' : 'Pending');
            $rows[] = [$t['title'], $t['course'], ucfirst($t['type']), ucfirst($t['priority']),
                       $t['deadline'], $status, $t['description'] ?? ''];
        }
        $this->sendCsv('tasks', ['Title', 'Course', 'Type', 'Priority', 'Deadline', 'Status', 'Description'], $rows);
    }

    public function sessions(): void
    {
        $userId = $this->userId();
        $rows   = [];
        foreach ((new StudySession())->forExport($userId) as $s) {
            $planned = (int) round((strtotime($s['end_time']) - strtotime($s['start_time'])) / 60);
            $rows[]  = [$s['topic'], $s['course'], $s['start_time'], $s['end_time'], ucfirst($s['status']),
                        $planned, $s['actual_minutes'] ?? ''];
        }
        $this->sendCsv('study-sessions', ['Topic', 'Course', 'Start', 'End', 'Status', 'Planned minutes', 'Minutes studied'], $rows);
    }
}
