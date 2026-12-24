<?php
require __DIR__ . '/config/session.php';
require __DIR__ . '/config/db.php';
require __DIR__ . '/config/helpers.php';
require_role('admin');
$users = $pdo->query("SELECT user_code,role,full_name,email FROM users ORDER BY role,full_name")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Admin Dashboard</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <header>
            <span>Admin Dashboard — School Management System</span>
            <a class="small" href="api/logout.php">Logout</a>
        </header>
        <main>
            <h2>Users</h2>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Role</th>
                    <th>Name</th>
                    <th>Email</th>
                </tr>
                <?php foreach($users as $u): ?>
                <tr>
                    <td><?=e($u['user_code'])?></td>
                    <td><?=e($u['role'])?></td>
                    <td><?=e($u['full_name'])?></td>
                    <td><?=e($u['email'])?></td>
                </tr>
                <?php endforeach; ?>
            </table>
        </main>
    </body>
</html>
