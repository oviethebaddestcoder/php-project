<?php

class ClearanceUnit
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function createMany(int $requestId, array $unitNames): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO clearance_units (request_id, unit_name, unit_status) VALUES (?, ?, ?)'
        );
        foreach ($unitNames as $name) {
            $stmt->execute([$requestId, $name, 'Pending']);
        }
    }

    public function findByRequestId(int $requestId): array
    {
        $stmt = $this->db->prepare('SELECT * FROM clearance_units WHERE request_id = ? ORDER BY unit_id');
        $stmt->execute([$requestId]);
        return $stmt->fetchAll();
    }

    public function findById(int $unitId): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM clearance_units WHERE unit_id = ? LIMIT 1');
        $stmt->execute([$unitId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function updateStatus(int $unitId, string $status, ?string $remark): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE clearance_units SET unit_status = ?, remark = ? WHERE unit_id = ?'
        );
        return $stmt->execute([$status, $remark, $unitId]);
    }

    public function delete(int $unitId): bool
    {
        $stmt = $this->db->prepare('DELETE FROM clearance_units WHERE unit_id = ?');
        return $stmt->execute([$unitId]);
    }

    public function create(int $requestId, string $unitName): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO clearance_units (request_id, unit_name, unit_status) VALUES (?, ?, ?)'
        );
        $stmt->execute([$requestId, $unitName, 'Pending']);
        return (int)$this->db->lastInsertId();
    }
}
