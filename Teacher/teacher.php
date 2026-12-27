<?php
require __DIR__ . '/config/session.php';
require __DIR__ . '/config/helpers.php';
require_role('teacher');
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Teacher Dashboard</title>
        <link rel="stylesheet" href="style.css">
    </head>
<body>
    <header>
        <span>Teacher Dashboard — Welcome, <?=e($_SESSION['full_name'])?></span>
        <a class="small" href="api/logout.php">Logout</a>
    </header>
<main>
    <h2>Teacher Dashboard</h2>
    <p>Teacher login is working. Add class, attendance, and marks management modules here.</p>
</main>
</body>
</html>
