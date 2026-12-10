<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

class Note
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::pdo();
    }

    private function where(int $userId, array $f): array
    {
        $sql    = 'n.user_id = ?';
        $params = [$userId];
        if (($f['q'] ?? '') !== '') {
            $sql    .= " AND (n.title LIKE ? ESCAPE '|' OR n.content LIKE ? ESCAPE '|')";
            $like    = '%' . like_escape($f['q']) . '%';
            $params[] = $like;
            $params[] = $like;
        }
        if (($f['course_id'] ?? 0) > 0) {
            $sql    .= ' AND n.course_id = ?';
            $params[] = (int) $f['course_id'];
        }
        return [$sql, $params];
    }

    public function count(int $userId, array $f): int
    {
        [$where, $params] = $this->where($userId, $f);
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM notes n WHERE $where");
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    public function search(int $userId, array $f, int $limit, int $offset): array
    {
        [$where, $params] = $this->where($userId, $f);
        $sql = "SELECT n.*, c.name AS course_name
                FROM notes n JOIN courses c ON c.id = n.course_id
                WHERE $where
                ORDER BY n.updated_at DESC, n.id DESC
                LIMIT " . (int) $limit . ' OFFSET ' . (int) $offset;
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function find(int $id, int $userId): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT n.*, c.name AS course_name FROM notes n
             JOIN courses c ON c.id = n.course_id WHERE n.id = ? AND n.user_id = ?'
        );
        $stmt->execute([$id, $userId]);
        return $stmt->fetch() ?: null;
    }

    public function create(int $userId, array $d): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO notes (user_id, course_id, title, content, resource_url, attachment_path, attachment_name, attachment_mime, attachment_size) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([$userId, $d['course_id'], $d['title'], $d['content'], $d['resource_url'] ?: null, $d['attachment_path'] ?? null, $d['attachment_name'] ?? null, $d['attachment_mime'] ?? null, $d['attachment_size'] ?? null]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, int $userId, array $d): void
    {
        $stmt = $this->db->prepare(
            'UPDATE notes SET course_id = ?, title = ?, content = ?, resource_url = ?, attachment_path = ?, attachment_name = ?, attachment_mime = ?, attachment_size = ? WHERE id = ? AND user_id = ?'
        );
        $stmt->execute([$d['course_id'], $d['title'], $d['content'], $d['resource_url'] ?: null, $d['attachment_path'] ?? null, $d['attachment_name'] ?? null, $d['attachment_mime'] ?? null, $d['attachment_size'] ?? null, $id, $userId]);
    }

    public function delete(int $id, int $userId): void
    {
        $stmt = $this->db->prepare('DELETE FROM notes WHERE id = ? AND user_id = ?');
        $stmt->execute([$id, $userId]);
    }
}
