<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;
use Throwable;

class StudySession
{
    public const STATUSES = ['planned', 'completed'];

    private PDO $db;

    public function __construct()
    {
        $this->db = Database::pdo();
    }

    private function where(int $userId, array $f): array
    {
        $sql    = 's.user_id = ?';
        $params = [$userId];

        if (($f['q'] ?? '') !== '') {
            $sql    .= " AND s.topic LIKE ? ESCAPE '|'";
            $params[] = '%' . like_escape($f['q']) . '%';
        }
        if (($f['course_id'] ?? 0) > 0) {
            $sql    .= ' AND s.course_id = ?';
            $params[] = (int) $f['course_id'];
        }
        if (in_array($f['status'] ?? '', self::STATUSES, true)) {
            $sql    .= ' AND s.status = ?';
            $params[] = $f['status'];
        }
        return [$sql, $params];
    }

    public function count(int $userId, array $f): int
    {
        [$where, $params] = $this->where($userId, $f);
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM study_sessions s WHERE $where");
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    public function search(int $userId, array $f, int $limit, int $offset): array
    {
        [$where, $params] = $this->where($userId, $f);
        $sql = "SELECT s.*, c.name AS course_name
                FROM study_sessions s JOIN courses c ON c.id = s.course_id
                WHERE $where
                ORDER BY s.start_time DESC, s.id DESC
                LIMIT " . (int) $limit . ' OFFSET ' . (int) $offset;
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function find(int $id, int $userId): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT s.*, c.name AS course_name FROM study_sessions s
             JOIN courses c ON c.id = s.course_id WHERE s.id = ? AND s.user_id = ?'
        );
        $stmt->execute([$id, $userId]);
        return $stmt->fetch() ?: null;
    }

    public function findOverlap(int $userId, string $start, string $end, int $exceptId = 0): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, topic, start_time, end_time FROM study_sessions
             WHERE user_id = ? AND id <> ? AND start_time < ? AND end_time > ?
             ORDER BY start_time ASC LIMIT 1'
        );
        $stmt->execute([$userId, $exceptId, $end, $start]);
        return $stmt->fetch() ?: null;
    }

    public function saveIfFree(?int $id, int $userId, array $d): ?array
    {
        $this->db->beginTransaction();
        try {
            $lock = $this->db->prepare('SELECT id FROM users WHERE id = ? FOR UPDATE');
            $lock->execute([$userId]);

            $conflict = $this->findOverlap($userId, $d['start_time'], $d['end_time'], $id ?? 0);
            if ($conflict !== null) {
                $this->db->rollBack();
                return $conflict;
            }

            if ($id === null) {
                $stmt = $this->db->prepare(
                    'INSERT INTO study_sessions (user_id, course_id, topic, start_time, end_time)
                     VALUES (?, ?, ?, ?, ?)'
                );
                $stmt->execute([$userId, $d['course_id'], $d['topic'], $d['start_time'], $d['end_time']]);
            } else {
                $stmt = $this->db->prepare(
                    'UPDATE study_sessions SET course_id = ?, topic = ?, start_time = ?, end_time = ?
                     WHERE id = ? AND user_id = ?'
                );
                $stmt->execute([$d['course_id'], $d['topic'], $d['start_time'], $d['end_time'], $id, $userId]);
            }

            $this->db->commit();
            return null;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    public function complete(int $id, int $userId, int $minutes): void
    {
        $stmt = $this->db->prepare(
            "UPDATE study_sessions SET status = 'completed', actual_minutes = ? WHERE id = ? AND user_id = ?"
        );
        $stmt->execute([$minutes, $id, $userId]);
    }

    public function reopen(int $id, int $userId): void
    {
        $stmt = $this->db->prepare(
            "UPDATE study_sessions SET status = 'planned', actual_minutes = NULL WHERE id = ? AND user_id = ?"
        );
        $stmt->execute([$id, $userId]);
    }

    public function delete(int $id, int $userId): void
    {
        $stmt = $this->db->prepare('DELETE FROM study_sessions WHERE id = ? AND user_id = ?');
        $stmt->execute([$id, $userId]);
    }

    public function upcoming(int $userId, string $now, int $limit): array
    {
        $stmt = $this->db->prepare(
            "SELECT s.*, c.name AS course_name FROM study_sessions s
             JOIN courses c ON c.id = s.course_id
             WHERE s.user_id = ? AND s.status = 'planned' AND s.end_time >= ?
             ORDER BY s.start_time ASC LIMIT " . (int) $limit
        );
        $stmt->execute([$userId, $now]);
        return $stmt->fetchAll();
    }

    public function minutesBetween(int $userId, string $from, string $to): int
    {
        $stmt = $this->db->prepare(
            "SELECT COALESCE(SUM(actual_minutes), 0) FROM study_sessions
             WHERE user_id = ? AND status = 'completed' AND start_time >= ? AND start_time < ?"
        );
        $stmt->execute([$userId, $from, $to]);
        return (int) $stmt->fetchColumn();
    }

    public function minutesByDay(int $userId, string $from, string $to): array
    {
        $stmt = $this->db->prepare(
            "SELECT DATE(start_time) AS day, SUM(actual_minutes) AS minutes FROM study_sessions
             WHERE user_id = ? AND status = 'completed' AND start_time >= ? AND start_time < ?
             GROUP BY DATE(start_time)"
        );
        $stmt->execute([$userId, $from, $to]);
        $result = [];
        foreach ($stmt->fetchAll() as $row) {
            $result[$row['day']] = (int) $row['minutes'];
        }
        return $result;
    }

    public function forExport(int $userId): array
    {
        $stmt = $this->db->prepare(
            'SELECT s.topic, c.name AS course, s.start_time, s.end_time, s.status, s.actual_minutes
             FROM study_sessions s JOIN courses c ON c.id = s.course_id
             WHERE s.user_id = ? ORDER BY s.start_time ASC'
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
}
