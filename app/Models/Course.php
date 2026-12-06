<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

class Course
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::pdo();
    }

    private function where(int $userId, string $q): array
    {
        $sql    = 'c.user_id = ?';
        $params = [$userId];
        if ($q !== '') {
            $sql    .= " AND (c.name LIKE ? ESCAPE '|' OR c.code LIKE ? ESCAPE '|')";
            $like    = '%' . like_escape($q) . '%';
            $params[] = $like;
            $params[] = $like;
        }
        return [$sql, $params];
    }

    public function count(int $userId, string $q): int
    {
        [$where, $params] = $this->where($userId, $q);
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM courses c WHERE $where");
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    public function search(int $userId, string $q, int $limit, int $offset): array
    {
        [$where, $params] = $this->where($userId, $q);
        $sql = "SELECT c.*,
                    (SELECT COUNT(*) FROM tasks t WHERE t.course_id = c.id) AS task_total,
                    (SELECT COUNT(*) FROM tasks t WHERE t.course_id = c.id AND t.is_completed = 0) AS task_pending,
                    (SELECT COUNT(*) FROM notes n WHERE n.course_id = c.id) AS note_total,
                    (SELECT COALESCE(SUM(s.actual_minutes), 0) FROM study_sessions s
                        WHERE s.course_id = c.id AND s.status = 'completed') AS study_minutes
                FROM courses c
                WHERE $where
                ORDER BY c.name ASC
                LIMIT " . (int) $limit . ' OFFSET ' . (int) $offset;
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function options(int $userId): array
    {
        $stmt = $this->db->prepare('SELECT id, name, code FROM courses WHERE user_id = ? ORDER BY name');
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function find(int $id, int $userId): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM courses WHERE id = ? AND user_id = ?');
        $stmt->execute([$id, $userId]);
        return $stmt->fetch() ?: null;
    }

    public function ownedBy(int $courseId, int $userId): bool
    {
        return $this->find($courseId, $userId) !== null;
    }

    public function create(int $userId, array $d): int
    {
        $stmt = $this->db->prepare('INSERT INTO courses (user_id, name, code, semester) VALUES (?, ?, ?, ?)');
        $stmt->execute([$userId, $d['name'], $d['code'] ?: null, $d['semester'] ?: null]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, int $userId, array $d): void
    {
        $stmt = $this->db->prepare('UPDATE courses SET name = ?, code = ?, semester = ? WHERE id = ? AND user_id = ?');
        $stmt->execute([$d['name'], $d['code'] ?: null, $d['semester'] ?: null, $id, $userId]);
    }

    public function delete(int $id, int $userId): void
    {
        $stmt = $this->db->prepare('DELETE FROM courses WHERE id = ? AND user_id = ?');
        $stmt->execute([$id, $userId]);
    }
}
