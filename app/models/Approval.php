<?php

class Approval
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function create(int $requestId, int $adminId, string $action, ?string $note): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO approvals (request_id, admin_id, action, note) VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([$requestId, $adminId, $action, $note]);
        return (int)$this->db->lastInsertId();
    }

    public function findByRequestId(int $requestId): array
    {
        $stmt = $this->db->prepare(
            'SELECT a.*, u.full_name AS admin_name
             FROM approvals a
             JOIN admin_users adm ON adm.admin_id = a.admin_id
             JOIN users u ON u.user_id = adm.user_id
             WHERE a.request_id = ?
             ORDER BY a.date DESC'
        );
        $stmt->execute([$requestId]);
        return $stmt->fetchAll();
    }
}
