<?php

class Student
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function create(int $userId, string $matricNo, ?string $department, ?string $level): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO students (user_id, matric_no, department, level) VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([$userId, $matricNo, $department, $level]);
        return (int)$this->db->lastInsertId();
    }

    public function findByUserId(int $userId): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM students WHERE user_id = ? LIMIT 1');
        $stmt->execute([$userId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findById(int $studentId): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT s.*, u.full_name, u.email FROM students s
             JOIN users u ON u.user_id = s.user_id
             WHERE s.student_id = ? LIMIT 1'
        );
        $stmt->execute([$studentId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function matricExists(string $matricNo): bool
    {
        $stmt = $this->db->prepare('SELECT 1 FROM students WHERE matric_no = ? LIMIT 1');
        $stmt->execute([$matricNo]);
        return (bool)$stmt->fetch();
    }

    public function update(int $studentId, string $department, string $level): bool
    {
        $stmt = $this->db->prepare('UPDATE students SET department = ?, level = ? WHERE student_id = ?');
        return $stmt->execute([$department, $level, $studentId]);
    }
}
