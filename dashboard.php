
<?php
// Make sure dashboard data is available.
$profile = $data["profile"] ?? null;
$attendance = $data["attendance"] ?? [];
$results = $data["results"] ?? [];
$routine = $data["routine"] ?? [];
$notices = $data["notices"] ?? [];

// Escape output safely.
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
</head>

<body>

<header>
    <h1>Student Dashboard</h1>

    <p>
        Welcome,
        <?= htmlspecialchars($profile["name"] ?? "Student", ENT_QUOTES, "UTF-8") ?>
    </p>

    <nav>
        <a href="index.php">Dashboard</a> |
        <a href="index.php?page=profile">My Profile</a> |
        <a href="logout.php">Logout</a>
    </nav>
</header>

<hr>

<?php if (!$profile): ?>

    <p>Student profile not found. Please contact the administrator.</p>

<?php else: ?>

    <!-- STUDENT INFORMATION -->
    <section>
        <h2>Student Information</h2>

        <p><strong>Student ID:</strong>
            <?= htmlspecialchars($profile["student_id"] ?? "", ENT_QUOTES, "UTF-8") ?>
        </p>

        <p><strong>Name:</strong>
            <?= htmlspecialchars($profile["name"] ?? "", ENT_QUOTES, "UTF-8") ?>
        </p>

        <p><strong>Class:</strong>
            <?= htmlspecialchars($profile["class_name"] ?? "", ENT_QUOTES, "UTF-8") ?>
        </p>

        <p><strong>Section:</strong>
            <?= htmlspecialchars($profile["section"] ?? "", ENT_QUOTES, "UTF-8") ?>
        </p>

        <p><strong>Roll:</strong>
            <?= htmlspecialchars((string)($profile["roll"] ?? ""), ENT_QUOTES, "UTF-8") ?>
        </p>

        <p><strong>Guardian:</strong>
            <?= htmlspecialchars($profile["guardian"] ?? "", ENT_QUOTES, "UTF-8") ?>
        </p>
    </section>

    <hr>

    <!-- ATTENDANCE -->
    <section>
        <h2>Attendance</h2>

        <?php if (empty($attendance)): ?>

            <p>No attendance records found.</p>

        <?php else: ?>

            <table border="1" cellpadding="8">
                <tr>
                    <th>Date</th>
                    <th>Status</th>
                </tr>

                <?php foreach ($attendance as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row["att_date"] ?? "", ENT_QUOTES, "UTF-8") ?></td>
                        <td><?= htmlspecialchars($row["status"] ?? "", ENT_QUOTES, "UTF-8") ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>

        <?php endif; ?>
    </section>

    <hr>

    <!-- RESULTS -->
    <section>
        <h2>Examination Results</h2>

        <?php if (empty($results)): ?>

            <p>No examination results found.</p>

        <?php else: ?>

            <table border="1" cellpadding="8">
                <tr>
                    <th>Subject</th>
                    <th>Marks</th>
                </tr>

                <?php foreach ($results as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row["subject"] ?? "", ENT_QUOTES, "UTF-8") ?></td>
                        <td><?= htmlspecialchars((string)($row["marks"] ?? ""), ENT_QUOTES, "UTF-8") ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>

        <?php endif; ?>
    </section>

    <hr>

    <!-- CLASS ROUTINE -->
    <section>
        <h2>Class Routine</h2>

        <?php if (empty($routine)): ?>

            <p>No class routine found.</p>

        <?php else: ?>

            <table border="1" cellpadding="8">
                <tr>
                    <th>Day</th>
                    <th>Time</th>
                    <th>Subject</th>
                    <th>Teacher</th>
                </tr>

                <?php foreach ($routine as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row["day_name"] ?? "", ENT_QUOTES, "UTF-8") ?></td>
                        <td><?= htmlspecialchars($row["time_slot"] ?? "", ENT_QUOTES, "UTF-8") ?></td>
                        <td><?= htmlspecialchars($row["subject"] ?? "", ENT_QUOTES, "UTF-8") ?></td>
                        <td><?= htmlspecialchars($row["teacher"] ?? "", ENT_QUOTES, "UTF-8") ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>

        <?php endif; ?>
    </section>

    <hr>

    <!-- NOTICES -->
    <section>
        <h2>Notices</h2>

        <?php if (empty($notices)): ?>

            <p>No notices available.</p>

        <?php else: ?>

            <?php foreach ($notices as $notice): ?>

                <article>
                    <h3><?= htmlspecialchars($notice["title"] ?? "", ENT_QUOTES, "UTF-8") ?></h3>

                    <p>
                        <strong>Date:</strong>
                        <?= htmlspecialchars($notice["notice_date"] ?? "", ENT_QUOTES, "UTF-8") ?>
                    </p>

                    <p>
                        <?= nl2br(htmlspecialchars($notice["body"] ?? "", ENT_QUOTES, "UTF-8")) ?>
                    </p>
                </article>

                <hr>

            <?php endforeach; ?>

        <?php endif; ?>
    </section>

<?php endif; ?>

</body>
</html>
