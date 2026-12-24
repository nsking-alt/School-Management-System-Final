
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Profile | School Management System</title>
</head>
<body>

    <header>
        <h1>My Profile</h1>

        <nav>
            <a href="index.php">Dashboard</a> |
            <a href="index.php?page=profile">My Profile</a> |
            <a href="logout.php">Logout</a>
        </nav>
    </header>

    <?php
    $profile = $data["profile"] ?? null;
    $errors = $data["errors"] ?? [];
    $success = $data["success"] ?? "";
    ?>

    <?php if (!empty($errors)): ?>
        <ul>
            <?php foreach ($errors as $error): ?>
                <li>
                    <?= htmlspecialchars((string)$error, ENT_QUOTES, "UTF-8") ?>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
        <p>
            <strong>
                <?= htmlspecialchars((string)$success, ENT_QUOTES, "UTF-8") ?>
            </strong>
        </p>
    <?php endif; ?>

    <?php if (empty($profile)): ?>

        <p>Student profile not found.</p>

    <?php else: ?>

        <h2>
            <?= htmlspecialchars($profile["name"] ?? "", ENT_QUOTES, "UTF-8") ?>
        </h2>

        <p>
            <strong>Student ID:</strong>
            <?= htmlspecialchars($profile["student_id"] ?? "", ENT_QUOTES, "UTF-8") ?>
        </p>

        <p>
            <strong>Class:</strong>
            <?= htmlspecialchars($profile["class_name"] ?? "", ENT_QUOTES, "UTF-8") ?>
        </p>

        <p>
            <strong>Section:</strong>
            <?= htmlspecialchars($profile["section"] ?? "", ENT_QUOTES, "UTF-8") ?>
        </p>

        <p>
            <strong>Roll:</strong>
            <?= htmlspecialchars((string)($profile["roll"] ?? ""), ENT_QUOTES, "UTF-8") ?>
        </p>

        <p>
            <strong>Guardian:</strong>
            <?= htmlspecialchars($profile["guardian"] ?? "", ENT_QUOTES, "UTF-8") ?>
        </p>

        <p>
            <strong>Address:</strong>
            <?= htmlspecialchars($profile["address"] ?? "", ENT_QUOTES, "UTF-8") ?>
        </p>

        <h2>Update Contact Information</h2>

        <form method="post" action="index.php?page=profile">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars($csrfToken ?? "", ENT_QUOTES, "UTF-8") ?>"
            >

            <p>
                <label for="phone">Phone number</label><br>
                <input
                    id="phone"
                    name="phone"
                    type="tel"
                    maxlength="11"
                    value="<?= htmlspecialchars($profile["phone"] ?? "", ENT_QUOTES, "UTF-8") ?>"
                    required
                >
            </p>

            <p>
                <label for="email">Email address</label><br>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="<?= htmlspecialchars($profile["email"] ?? "", ENT_QUOTES, "UTF-8") ?>"
                    required
                >
            </p>

            <button type="submit">Save Changes</button>

        </form>

    <?php endif; ?>

</body>
</html>
