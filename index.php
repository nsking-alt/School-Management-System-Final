<?php
declare(strict_types=1);

session_start();

require_once __DIR__ . "/../config/config.php";
require_once __DIR__ . "/../controllers/AuthController.php";
require_once __DIR__ . "/../controllers/StudentController.php";

function e(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

$errors = [];
$loginId = "";
$loginController = new AuthController($conn);

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["login"])) {
    [$errors, $loginId] = $loginController->login();

    if (!$errors) {
        header("Location: index.php");
        exit;
    }
}

if (!isset($_SESSION["user_id"], $_SESSION["role"])) {
    $rememberedId = $loginId;
    require __DIR__ . "/../views/login.php";
    exit;
}

$role = (string)$_SESSION["role"];

if ($role !== "student") {
    $roleLabel = ucfirst($role);
    ?>
    <!doctype html>
    <html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>School Management System</title>
        
    </head>
    <body>
        <h1>School Management System</h1>
        <p>You are logged in as <strong><?= e($roleLabel) ?></strong>.</p>
        <p>The teacher and admin panels are not included in this student MVC version yet.</p>
        <p><a href="logout.php">Log out</a></p>
    </body>
    </html>
    <?php
    exit;
}

$studentController = new StudentController($conn);
$page = (string)($_GET["page"] ?? "dashboard");

if ($page === "profile") {
    if (empty($_SESSION["csrf_token"])) {
        $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
    }
    $data = $studentController->profile();
    $csrfToken = $_SESSION["csrf_token"];
    require __DIR__ . "/../views/profile.php";
    exit;
}

$data = $studentController->dashboard();
require __DIR__ . "/../views/dashboard.php";
