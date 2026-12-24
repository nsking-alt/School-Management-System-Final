<?php
declare(strict_types=1);

class Student
{
    public function __construct(private mysqli $db) {}

    public function getProfile(string $studentId): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT student_id, name, class_name, section, roll,
                    guardian, phone, email, address
             FROM students WHERE student_id = ? LIMIT 1"
        );
        $stmt->bind_param("s", $studentId);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return $row ?: null;
    }

    public function getAttendance(string $studentId): array
    {
        $stmt = $this->db->prepare(
            "SELECT att_date, status FROM attendance
             WHERE student_id = ? ORDER BY att_date DESC"
        );
        $stmt->bind_param("s", $studentId);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    public function getResults(string $studentId): array
    {
        $stmt = $this->db->prepare(
            "SELECT subject, marks FROM results
             WHERE student_id = ? ORDER BY subject"
        );
        $stmt->bind_param("s", $studentId);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    public function getRoutine(string $className, string $section): array
    {
        $stmt = $this->db->prepare(
            "SELECT day_name, time_slot, subject, teacher FROM routine
             WHERE class_name = ? AND section = ?
             ORDER BY FIELD(day_name, 'Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'), id"
        );
        $stmt->bind_param("ss", $className, $section);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    public function getNotices(): array
    {
        $result = $this->db->query(
            "SELECT notice_date, title, body FROM notices
             ORDER BY notice_date DESC, id DESC"
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function updateContact(string $studentId, string $phone, string $email): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE students SET phone = ?, email = ? WHERE student_id = ?"
        );
        $stmt->bind_param("sss", $phone, $email, $studentId);
        $stmt->execute();
        $updated = $stmt->affected_rows >= 0;
        $stmt->close();
        return $updated;
    }
}
