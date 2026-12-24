<?php
declare(strict_types=1);

class User
{
    public function __construct(private mysqli $db) {}

    public function findById(string $userId): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT user_id, role FROM users WHERE user_id = ? LIMIT 1"
        );
        $stmt->bind_param("s", $userId);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return $row ?: null;
    }
}