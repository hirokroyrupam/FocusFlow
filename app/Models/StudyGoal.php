<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

class StudyGoal
{
    private PDO $db;

    private const STUDIED = "COALESCE((SELECT SUM(s.actual_minutes) FROM study_sessions s
        WHERE s.user_id = g.user_id AND s.status = 'completed'
          AND s.start_time >= g.period_start
          AND s.start_time < DATE_ADD(g.period_end, INTERVAL 1 DAY)), 0)";

    public function __construct()
    {
        $this->db = Database::pdo();
    }

    public function refreshAchievements(int $userId): void
    {
        $sql = 'UPDATE study_goals g
                SET g.is_achieved = (' . self::STUDIED . ' >= g.target_hours * 60)
                WHERE g.user_id = ?';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId]);
    }

    public function count(int $userId): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM study_goals WHERE user_id = ?');
        $stmt->execute([$userId]);
        return (int) $stmt->fetchColumn();
    }

    public function page(int $userId, int $limit, int $offset): array
    {
        $sql = 'SELECT g.*, ' . self::STUDIED . ' AS studied_minutes
                FROM study_goals g WHERE g.user_id = ?
                ORDER BY g.period_end DESC, g.id DESC
                LIMIT ' . (int) $limit . ' OFFSET ' . (int) $offset;
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function active(int $userId, string $today, int $limit): array
    {
        $sql = 'SELECT g.*, ' . self::STUDIED . ' AS studied_minutes
                FROM study_goals g WHERE g.user_id = ? AND g.period_end >= ?
                ORDER BY g.period_end ASC LIMIT ' . (int) $limit;
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId, $today]);
        return $stmt->fetchAll();
    }

    public function find(int $id, int $userId): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM study_goals WHERE id = ? AND user_id = ?');
        $stmt->execute([$id, $userId]);
        return $stmt->fetch() ?: null;
    }

    public function create(int $userId, array $d): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO study_goals (user_id, title, target_hours, period_start, period_end) VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([$userId, $d['title'], $d['target_hours'], $d['period_start'], $d['period_end']]);
    }

    public function update(int $id, int $userId, array $d): void
    {
        $stmt = $this->db->prepare(
            'UPDATE study_goals SET title = ?, target_hours = ?, period_start = ?, period_end = ?
             WHERE id = ? AND user_id = ?'
        );
        $stmt->execute([$d['title'], $d['target_hours'], $d['period_start'], $d['period_end'], $id, $userId]);
    }

    public function delete(int $id, int $userId): void
    {
        $stmt = $this->db->prepare('DELETE FROM study_goals WHERE id = ? AND user_id = ?');
        $stmt->execute([$id, $userId]);
    }
}
