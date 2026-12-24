<?php
declare(strict_types=1);

require_once __DIR__ . "/../models/User.php";

class AuthController
{
    public function __construct(private mysqli $db) {}

    public function login(): array
    {
        $errors = [];
        $userId = trim((string)($_POST["user_id"] ?? ""));
        $password = (string)($_POST["password"] ?? "");

        if ($userId === "" || $password === "") {
            $errors[] = "Please enter your ID and password.";
            return [$errors, $userId];
        }

        $userModel = new User($this->db);
        $user = $userModel->findById($userId);

        if (!$user) {
            $errors[] = "Account not found. Use one of the IDs already registered in the database.";
            return [$errors, $userId];
        }

        /*
         * DEMO-ONLY LOGIN RULE matching the supplied database/project:
         * admin: password "admin"
         * student/teacher: any exactly 8-digit password.
         *
         * The supplied users table has NO password column, so this is
         * not secure authentication. See the note after installation.
         */
        $validPassword = false;
        if ($user["role"] === "admin") {
            $validPassword = hash_equals("admin", $password);
        } else {
            $validPassword = (bool)preg_match('/^\d{8}$/', $password);
        }

        if (!$validPassword) {
            $errors[] = "Invalid password format or password.";
            return [$errors, $userId];
        }

        session_regenerate_id(true);
        $_SESSION["user_id"] = $user["user_id"];
        $_SESSION["role"] = $user["role"];

        return [[], $userId];
    }
}