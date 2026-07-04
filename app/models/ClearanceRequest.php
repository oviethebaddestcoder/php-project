<?php

class ClearanceRequest
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    /** Generates a unique, human-friendly Clearance ID like CLR-2026-4F82K1 */
    public function generateClearanceId(): string
    {
        do {
            $candidate = 'CLR-' . date('Y') . '-' . strtoupper(bin2hex(random_bytes(3)));
            $stmt = $this->db->prepare('SELECT 1 FROM clearance_requests WHERE clearance_id = ?');
            $stmt->execute([$candidate]);
        } while ($stmt->fetch());

        return $candidate;
    }

    public function create(int $studentId, string $clearanceId, ?string $session): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO clearance_requests (student_id, clearance_id, session, status)
             VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([$studentId, $clearanceId, $session, 'Pending']);
        return (int)$this->db->lastInsertId();
    }

    public function findById(int $requestId): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT r.*, s.matric_no, s.department, s.level, u.full_name, u.email
             FROM clearance_requests r
             JOIN students s ON s.student_id = r.student_id
             JOIN users u ON u.user_id = s.user_id
             WHERE r.request_id = ? LIMIT 1'
        );
        $stmt->execute([$requestId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findByClearanceId(string $clearanceId): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT r.*, s.matric_no, s.department, s.level, u.full_name, u.email
             FROM clearance_requests r
             JOIN students s ON s.student_id = r.student_id
             JOIN users u ON u.user_id = s.user_id
             WHERE r.clearance_id = ? LIMIT 1'
        );
        $stmt->execute([$clearanceId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findByStudentId(int $studentId): array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM clearance_requests WHERE student_id = ? ORDER BY created_at DESC'
        );
        $stmt->execute([$studentId]);
        return $stmt->fetchAll();
    }

    public function all(): array
    {
        $stmt = $this->db->query(
            'SELECT r.*, s.matric_no, u.full_name, u.email
             FROM clearance_requests r
             JOIN students s ON s.student_id = r.student_id
             JOIN users u ON u.user_id = s.user_id
             ORDER BY r.created_at DESC'
        );
        return $stmt->fetchAll();
    }

    public function search(string $term): array
    {
        $stmt = $this->db->prepare(
            'SELECT r.*, s.matric_no, u.full_name, u.email
             FROM clearance_requests r
             JOIN students s ON s.student_id = r.student_id
             JOIN users u ON u.user_id = s.user_id
             WHERE r.clearance_id LIKE ? OR s.matric_no LIKE ? OR u.full_name LIKE ?
             ORDER BY r.created_at DESC'
        );
        $like = '%' . $term . '%';
        $stmt->execute([$like, $like, $like]);
        return $stmt->fetchAll();
    }

    public function updateStatus(int $requestId, string $status): bool
    {
        $stmt = $this->db->prepare('UPDATE clearance_requests SET status = ? WHERE request_id = ?');
        return $stmt->execute([$status, $requestId]);
    }

    public function updateSession(int $requestId, string $session): bool
    {
        $stmt = $this->db->prepare('UPDATE clearance_requests SET session = ? WHERE request_id = ?');
        return $stmt->execute([$session, $requestId]);
    }

    public function delete(int $requestId): bool
    {
        $stmt = $this->db->prepare('DELETE FROM clearance_requests WHERE request_id = ?');
        return $stmt->execute([$requestId]);
    }

    /**
     * Recomputes the overall request status from its units:
     * all Approved -> Approved, any Rejected -> Rejected, else Pending.
     */
    public function recomputeStatus(int $requestId): string
    {
        $stmt = $this->db->prepare('SELECT unit_status FROM clearance_units WHERE request_id = ?');
        $stmt->execute([$requestId]);
        $statuses = array_column($stmt->fetchAll(), 'unit_status');

        if (in_array('Rejected', $statuses, true)) {
            $status = 'Rejected';
        } elseif (count($statuses) > 0 && !in_array('Pending', $statuses, true)) {
            $status = 'Approved';
        } else {
            $status = 'Pending';
        }

        $this->updateStatus($requestId, $status);
        return $status;
    }
}
