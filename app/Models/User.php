<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

class User
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::pdo();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE email = ?');
        $stmt->execute([$email]);
        return $stmt->fetch() ?: null;
    }

    public function createGoogleUser(string $name, string $email): int
    {
        $passwordHash = password_hash(bin2hex(random_bytes(32)), PASSWORD_DEFAULT);
        $stmt = $this->db->prepare('INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)');
        $stmt->execute([$name, $email, $passwordHash]);
        return (int) $this->db->lastInsertId();
    }

    public function emailTaken(string $email, int $exceptId = 0): bool
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM users WHERE email = ? AND id <> ?');
        $stmt->execute([$email, $exceptId]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function create(string $name, string $email, string $passwordHash): int
    {
        $stmt = $this->db->prepare('INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)');
        $stmt->execute([$name, $email, $passwordHash]);
        return (int) $this->db->lastInsertId();
    }

    public function updateProfile(int $id, string $name, string $email): void
    {
        $stmt = $this->db->prepare('UPDATE users SET name = ?, email = ? WHERE id = ?');
        $stmt->execute([$name, $email, $id]);
    }

    public function updatePassword(int $id, string $passwordHash): void
    {
        $stmt = $this->db->prepare('UPDATE users SET password_hash = ? WHERE id = ?');
        $stmt->execute([$passwordHash, $id]);
    }

    
    public function registerFailedLogin(int $id, int $max, int $lockMinutes): void
    {
        $stmt = $this->db->prepare('UPDATE users SET failed_attempts = failed_attempts + 1 WHERE id = ?');
        $stmt->execute([$id]);

        $stmt = $this->db->prepare('SELECT failed_attempts FROM users WHERE id = ?');
        $stmt->execute([$id]);
        if ((int) $stmt->fetchColumn() >= $max) {
            $lockedUntil = date('Y-m-d H:i:s', time() + $lockMinutes * 60);
            $stmt = $this->db->prepare('UPDATE users SET failed_attempts = 0, locked_until = ? WHERE id = ?');
            $stmt->execute([$lockedUntil, $id]);
        }
    }

    public function clearFailedLogins(int $id): void
    {
        $stmt = $this->db->prepare('UPDATE users SET failed_attempts = 0, locked_until = NULL WHERE id = ?');
        $stmt->execute([$id]);
    }

    
    public function counts(int $id): array
    {
        $sql = 'SELECT
                    (SELECT COUNT(*) FROM courses        WHERE user_id = ?) AS courses,
                    (SELECT COUNT(*) FROM tasks          WHERE user_id = ?) AS tasks,
                    (SELECT COUNT(*) FROM study_sessions WHERE user_id = ?) AS sessions,
                    (SELECT COUNT(*) FROM notes          WHERE user_id = ?) AS notes';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id, $id, $id, $id]);
        return $stmt->fetch();
    }
}
