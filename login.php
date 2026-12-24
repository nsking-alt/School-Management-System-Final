
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | School Management System</title>
</head>
<body>

    <h1>School Management System</h1>
    <h2>Login</h2>

    <?php if (!empty($errors)): ?>
        <ul>
            <?php foreach ($errors as $error): ?>
                <li>
                    <?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" action="index.php">

        <p>
            <label for="user_id">User ID</label><br>
            <input
                id="user_id"
                name="user_id"
                type="text"
                value="<?= htmlspecialchars($rememberedId ?? "", ENT_QUOTES, "UTF-8") ?>"
                required
                autocomplete="username"
            >
        </p>

        <p>
            <label for="password">Password</label><br>
            <input
                id="password"
                name="password"
                type="password"
                required
                autocomplete="current-password"
            >
        </p>

        <button type="submit" name="login" value="1">Log in</button>

    </form>

    <p>
        <small>
            Demo: admin / admin. Student and teacher demo accounts accept an 8-digit password.
        </small>
    </p>

</body>
</html>
