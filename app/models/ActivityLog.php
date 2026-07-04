<?php

class ActivityLog
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public static function record(?int $userId, string $action): void
    {
        $db = Database::connect();
        $stmt = $db->prepare('INSERT INTO activity_logs (user_id, action) VALUES (?, ?)');
        $stmt->execute([$userId, $action]);
    }

    public function recent(int $limit = 50): array
    {
        $stmt = $this->db->prepare(
            'SELECT l.*, u.full_name
             FROM activity_logs l
             LEFT JOIN users u ON u.user_id = l.user_id
             ORDER BY l.timestamp DESC
             LIMIT ?'
        );
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
