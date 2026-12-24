<?php
declare(strict_types=1);

require_once __DIR__ . "/../models/Student.php";

class StudentController
{
    public function __construct(private mysqli $db) {}

    public function dashboard(): array
    {
        $studentModel = new Student($this->db);
        $studentId = (string)$_SESSION["user_id"];
        $profile = $studentModel->getProfile($studentId);

        if (!$profile) {
            http_response_code(404);
            return [
                "profile" => null,
                "attendance" => [],
                "results" => [],
                "routine" => [],
                "notices" => []
            ];
        }

        return [
            "profile" => $profile,
            "attendance" => $studentModel->getAttendance($studentId),
            "results" => $studentModel->getResults($studentId),
            "routine" => $studentModel->getRoutine($profile["class_name"], $profile["section"]),
            "notices" => $studentModel->getNotices()
        ];
    }

    public function profile(): array
    {
        $studentModel = new Student($this->db);
        $studentId = (string)$_SESSION["user_id"];
        $errors = [];
        $success = "";

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $token = (string)($_POST["csrf_token"] ?? "");
            if (!hash_equals($_SESSION["csrf_token"] ?? "", $token)) {
                $errors[] = "Your session token is invalid. Refresh the page and try again.";
            } else {
                $phone = trim((string)($_POST["phone"] ?? ""));
                $email = trim((string)($_POST["email"] ?? ""));

                if (!preg_match('/^01[3-9]\d{8}$/', $phone)) {
                    $errors[] = "Enter a valid 11-digit Bangladesh mobile number.";
                }
                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $errors[] = "Enter a valid email address.";
                }

                if (!$errors && $studentModel->updateContact($studentId, $phone, $email)) {
                    $success = "Your contact information has been updated.";
                } elseif (!$errors) {
                    $errors[] = "Could not update your contact information.";
                }
            }
        }

        return [
            "profile" => $studentModel->getProfile($studentId),
            "errors" => $errors,
            "success" => $success
        ];
    }
}
