<?php

class AdminUser
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function create(int $userId, string $adminLevel = 'standard'): int
    {
        $stmt = $this->db->prepare('INSERT INTO admin_users (user_id, admin_level) VALUES (?, ?)');
        $stmt->execute([$userId, $adminLevel]);
        return (int)$this->db->lastInsertId();
    }

    public function findByUserId(int $userId): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM admin_users WHERE user_id = ? LIMIT 1');
        $stmt->execute([$userId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }
}
