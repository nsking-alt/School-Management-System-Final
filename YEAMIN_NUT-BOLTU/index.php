<?php
require __DIR__ . '/config/session.php';
if (!empty($_SESSION['user_id'])) {
    header('Location: ' . ($_SESSION['role'] === 'student' ? 'student.php' :
        ($_SESSION['role'] === 'admin' ? 'admin.php' : 'teacher.php')));
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>School Management - Login</title><link rel="stylesheet" href="style.css">
</head>
<body>
<div class="login-wrapper"><div class="card">
<h2>School Management - Login</h2><p class="sub">School Management System</p>
<form id="loginForm">
<label for="uid">ID</label><input type="text" id="uid" name="uid" required autocomplete="username">
<span class="error" id="uidError"></span>
<label for="pass">Password</label><input type="password" id="pass" name="pass" required autocomplete="current-password">
<span class="error" id="passError"></span>
<button type="submit">Login</button><p class="result" id="loginResult"></p>
</form>
<p class="hint">Admin, teacher, or student account</p>
</div></div>
<script src="login.js"></script>
</body></html>
