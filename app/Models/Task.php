<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

class Task
{
    public const TYPES      = ['assignment', 'exam', 'other'];
    public const PRIORITIES = ['low', 'medium', 'high'];
    public const STATUSES   = ['pending', 'completed', 'overdue'];
    public const DUE_RANGES = ['today', 'week', 'month'];

    private PDO $db;

    public function __construct()
    {
        $this->db = Database::pdo();
    }

    private function where(int $userId, array $f, string $now): array
    {
        $sql    = 't.user_id = ?';
        $params = [$userId];

        if (($f['q'] ?? '') !== '') {
            $sql    .= " AND t.title LIKE ? ESCAPE '|'";
            $params[] = '%' . like_escape($f['q']) . '%';
        }
        if (($f['course_id'] ?? 0) > 0) {
            $sql    .= ' AND t.course_id = ?';
            $params[] = (int) $f['course_id'];
        }
        if (in_array($f['priority'] ?? '', self::PRIORITIES, true)) {
            $sql    .= ' AND t.priority = ?';
            $params[] = $f['priority'];
        }
        if (in_array($f['type'] ?? '', self::TYPES, true)) {
            $sql    .= ' AND t.type = ?';
            $params[] = $f['type'];
        }

        switch ($f['status'] ?? '') {
            case 'pending':
                $sql .= ' AND t.is_completed = 0';
                break;
            case 'completed':
                $sql .= ' AND t.is_completed = 1';
                break;
            case 'overdue':
                $sql    .= ' AND t.is_completed = 0 AND t.deadline < ?';
                $params[] = $now;
                break;
        }

        $days = ['today' => 0, 'week' => 7, 'month' => 30][$f['due'] ?? ''] ?? null;
        if ($days !== null) {
            $start = date('Y-m-d 00:00:00', strtotime($now));
            $end   = date('Y-m-d 23:59:59', strtotime($now . " +$days days"));
            $sql    .= ' AND t.deadline BETWEEN ? AND ?';
            $params[] = $start;
            $params[] = $end;
        }

        return [$sql, $params];
    }

    public function count(int $userId, array $f, string $now): int
    {
        [$where, $params] = $this->where($userId, $f, $now);
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM tasks t WHERE $where");
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    public function search(int $userId, array $f, string $now, int $limit, int $offset): array
    {
        [$where, $params] = $this->where($userId, $f, $now);
        $sql = "SELECT t.*, c.name AS course_name, c.code AS course_code
                FROM tasks t
                JOIN courses c ON c.id = t.course_id
                WHERE $where
                ORDER BY t.is_completed ASC, t.deadline ASC, t.id ASC
                LIMIT " . (int) $limit . ' OFFSET ' . (int) $offset;
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function find(int $id, int $userId): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT t.*, c.name AS course_name, c.code AS course_code
             FROM tasks t JOIN courses c ON c.id = t.course_id
             WHERE t.id = ? AND t.user_id = ?'
        );
        $stmt->execute([$id, $userId]);
        return $stmt->fetch() ?: null;
    }

    public function create(int $userId, array $d): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO tasks (user_id, course_id, title, description, type, priority, deadline)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $userId, $d['course_id'], $d['title'], $d['description'] ?: null,
            $d['type'], $d['priority'], $d['deadline'],
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, int $userId, array $d): void
    {
        $stmt = $this->db->prepare(
            'UPDATE tasks SET course_id = ?, title = ?, description = ?, type = ?, priority = ?, deadline = ?
             WHERE id = ? AND user_id = ?'
        );
        $stmt->execute([
            $d['course_id'], $d['title'], $d['description'] ?: null,
            $d['type'], $d['priority'], $d['deadline'], $id, $userId,
        ]);
    }

    public function delete(int $id, int $userId): void
    {
        $stmt = $this->db->prepare('DELETE FROM tasks WHERE id = ? AND user_id = ?');
        $stmt->execute([$id, $userId]);
    }

    public function toggle(int $id, int $userId): ?array
    {
        $task = $this->find($id, $userId);
        if ($task === null) {
            return null;
        }
        $new  = (int) $task['is_completed'] === 1 ? 0 : 1;
        $stmt = $this->db->prepare('UPDATE tasks SET is_completed = ? WHERE id = ? AND user_id = ?');
        $stmt->execute([$new, $id, $userId]);
        $task['is_completed'] = $new;
        return $task;
    }

    public function stats(int $userId, string $now): array
    {
        $stmt = $this->db->prepare(
            'SELECT COUNT(*) AS total,
                    COALESCE(SUM(is_completed = 1), 0) AS completed,
                    COALESCE(SUM(is_completed = 0 AND deadline >= ?), 0) AS pending,
                    COALESCE(SUM(is_completed = 0 AND deadline < ?), 0) AS overdue
             FROM tasks WHERE user_id = ?'
        );
        $stmt->execute([$now, $now, $userId]);
        $row = $stmt->fetch();
        return array_map('intval', $row);
    }

    public function upcoming(int $userId, string $now, int $limit): array
    {
        $stmt = $this->db->prepare(
            'SELECT t.*, c.name AS course_name FROM tasks t JOIN courses c ON c.id = t.course_id
             WHERE t.user_id = ? AND t.is_completed = 0 AND t.deadline >= ?
             ORDER BY t.deadline ASC LIMIT ' . (int) $limit
        );
        $stmt->execute([$userId, $now]);
        return $stmt->fetchAll();
    }

    public function reminders(int $userId, string $now, int $hours): array
    {
        $until = date('Y-m-d H:i:s', strtotime($now . " +$hours hours"));
        $stmt  = $this->db->prepare(
            'SELECT t.*, c.name AS course_name FROM tasks t JOIN courses c ON c.id = t.course_id
             WHERE t.user_id = ? AND t.is_completed = 0 AND t.deadline <= ?
             ORDER BY t.deadline ASC LIMIT 20'
        );
        $stmt->execute([$userId, $until]);
        return $stmt->fetchAll();
    }

    public function reminderCount(int $userId, string $now, int $hours): int
    {
        $until = date('Y-m-d H:i:s', strtotime($now . " +$hours hours"));
        $stmt  = $this->db->prepare(
            'SELECT COUNT(*) FROM tasks WHERE user_id = ? AND is_completed = 0 AND deadline <= ?'
        );
        $stmt->execute([$userId, $until]);
        return (int) $stmt->fetchColumn();
    }

    public function forExport(int $userId): array
    {
        $stmt = $this->db->prepare(
            'SELECT t.title, c.name AS course, t.type, t.priority, t.deadline, t.is_completed, t.description
             FROM tasks t JOIN courses c ON c.id = t.course_id
             WHERE t.user_id = ? ORDER BY t.deadline ASC'
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
}
