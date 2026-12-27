<?php
require_once "adminsession.php";
require_once "adminconfig.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST["action"] ?? "";
    if ($action == "add_student") {
        $id = trim($_POST["student_id"]);
        $name = trim($_POST["name"]);
        $class = trim($_POST["class_name"]);
        $q = $conn->prepare("INSERT INTO students (student_id, name, class_name) VALUES (?, ?, ?)");
        $q->bind_param("sss", $id, $name, $class);
        $q->execute();
    } elseif ($action == "delete_student") {
        $id = (int)$_POST["id"];
        $q = $conn->prepare("DELETE FROM students WHERE id=?");
        $q->bind_param("i", $id);
        $q->execute();
    } elseif ($action == "add_teacher") {
        $id = trim($_POST["teacher_id"]);
        $name = trim($_POST["name"]);
        $subject = trim($_POST["subject"]);
        $q = $conn->prepare("INSERT INTO teachers (teacher_id, name, subject) VALUES (?, ?, ?)");
        $q->bind_param("sss", $id, $name, $subject);
        $q->execute();
    } elseif ($action == "delete_teacher") {
        $id = (int)$_POST["id"];
        $q = $conn->prepare("DELETE FROM teachers WHERE id=?");
        $q->bind_param("i", $id);
        $q->execute();
    } elseif ($action == "add_notice") {
        $title = trim($_POST["title"]);
        $details = trim($_POST["details"]);
        $q = $conn->prepare("INSERT INTO notices (title, details) VALUES (?, ?)");
        $q->bind_param("ss", $title, $details);
        $q->execute();
    } elseif ($action == "delete_notice") {
        $id = (int)$_POST["id"];
        $q = $conn->prepare("DELETE FROM notices WHERE id=?");
        $q->bind_param("i", $id);
        $q->execute();
    } elseif ($action == "update_admission") {
        $id = (int)$_POST["id"];
        $status = $_POST["status"] ?? "";
        if ($status == "Accepted" || $status == "Rejected") {
            $q = $conn->prepare("UPDATE admissions SET status=? WHERE id=?");
            $q->bind_param("si", $status, $id);
            $q->execute();
        }
    }
    header("Location: admin.php" . (isset($_POST["section"]) ? "#" . $_POST["section"] : ""));
    exit;
}

$students = $conn->query("SELECT * FROM students ORDER BY id DESC");
$teachers = $conn->query("SELECT * FROM teachers ORDER BY id DESC");
$notices = $conn->query("SELECT * FROM notices ORDER BY id DESC");
$admissions = $conn->query("SELECT * FROM admissions ORDER BY id DESC");
$sc = $conn->query("SELECT COUNT(*) total FROM students")->fetch_assoc()["total"];
$tc = $conn->query("SELECT COUNT(*) total FROM teachers")->fetch_assoc()["total"];
$nc = $conn->query("SELECT COUNT(*) total FROM notices")->fetch_assoc()["total"];
$ac = $conn->query("SELECT COUNT(*) total FROM admissions")->fetch_assoc()["total"];
?>
<!doctype html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <title>Admin Portal</title>
        <link rel="stylesheet" href="admin.css">
    </head>
<body>
    <header class="topbar">
        <div class="scl-logo">
            <span class="logo-icon">🎓</span>
            <h2>School Management System</h2>
        </div>
        <div class="top-actions">
            <span class="prf-icon">👤</span>
            <?php echo htmlspecialchars($_SESSION["admin"]); ?>
        </div>
    </header>
    <div class="main-container">
        <aside class="sidebar">
            <div class="admin-info">
                <div class="admin-pic">👤</div>
                <div>
                    <h3>Admin</h3>
                    <p>Administrator</p>
                </div>
            </div>
            <nav class="sidebar-menu">
                <a class="menu-item" href="#dashboard">▦ Dashboard</a>
                <a class="menu-item" href="#students">👥 Students</a>
                <a class="menu-item" href="#teachers">👨‍🏫 Teachers</a>
                <a class="menu-item" href="#admissions">📄 Admissions</a>
                <a class="menu-item" href="#notices">📢 Notices</a>
                <a class="menu-item logout" href="adminlogout.php">↪️ Logout</a>
            </nav>
        </aside>
    <main class="content">
        <section id="dashboard" class="page-section">
            <div class="admin-heading">
                <h1>▥ Admin Dashboard</h1>
                <div class="date-box">
                    <?php echo date("d M Y"); ?>
                </div>
            </div>
            <section class="stats-container">
                <div class="stat-card students-card">
                    <span class="stat-icon">👥</span>
                    <div>
                        <h2><?php echo $sc; ?></h2>
                        <p>Total Students</p>
                    </div>
                </div>
                <div class="stat-card teachers-card">
                    <span class="stat-icon">👨‍🏫</span>
                    <div>
                        <h2><?php echo $tc; ?></h2>
                        <p>Total Teachers</p>
                    </div>
                </div>
                <div class="stat-card applications-card">
                    <span class="stat-icon">📑</span>
                    <div>
                        <h2><?php echo $ac; ?></h2>
                        <p>Total Applications</p>
                    </div>
                </div>
                <div class="stat-card notices-card">
                    <span class="stat-icon">🔔</span>
                    <div>
                        <h2><?php echo $nc; ?></h2>
                        <p>Total Notices</p>
                    </div>
                </div>
            </section>
            <section class="dashboard-grid">
                <div class="panel">
                    <h2>◔ Overview</h2>
                    <div class="overview-totals">
                        <div class="overview-total">
                            <span>👥</span>
                            <div>
                                <h3><?php echo $sc; ?></h3>
                                <p>Students</p>
                            </div>
                        </div>
                        <div class="overview-total">
                            <span>👨‍🏫</span>
                            <div>
                                <h3><?php echo $tc; ?></h3>
                                <p>Teachers</p>
                            </div>
                        </div>
                        <div class="overview-total">
                            <span>📄</span>
                            <div>
                                <h3><?php echo $ac; ?></h3>
                                <p>Applications</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="panel">
                    <h2>Admin Guide</h2>
                    <p>Use the menu to manage students, teachers, notices and admission applications.</p>
                </div>
            </section>
        </section>
        <section id="students" class="page-section">
            <div class="page-heading">
                <div>
                    <h1>Students</h1>
                    <p>Add or remove student records.</p>
                </div>
            </div>
            <div class="form-card">
                <h2>Add Student</h2>
                <form method="post">
                    <input type="hidden" name="action" value="add_student">
                    <input type="hidden" name="section" value="students">
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Student ID</label>
                            <input name="student_id" required>
                        </div>
                        <div class="form-group">
                            <label>Name</label>
                            <input name="name" required>
                        </div>
                        <div class="form-group">
                            <label>Class</label>
                            <input name="class_name" required>
                        </div>
                    </div>
                    <button class="primary-btn">Add Student</button>
                </form>
            </div>
            <div class="table-wrap">
                <table>
                    <tr>
                        <th>ID</th>
                        <th>Student ID</th>
                        <th>Name</th>
                        <th>Class</th>
                        <th>Action</th>
                    </tr>
                    <?php while($s=$students->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $s["id"]; ?></td>
                        <td><?php echo htmlspecialchars($s["student_id"]); ?></td>
                        <td><?php echo htmlspecialchars($s["name"]); ?></td>
                        <td><?php echo htmlspecialchars($s["class_name"]); ?></td>
                        <td>
                            <form method="post">
                                <input type="hidden" name="action" value="delete_student">
                                <input type="hidden" name="id" value="<?php echo $s["id"]; ?>">
                                <input type="hidden" name="section" value="students">
                                <button class="danger-btn">Remove</button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </table>
            </div>
        </section>
        <section id="teachers" class="page-section">
            <div class="page-heading">
                <div>
                    <h1>Teachers</h1>
                    <p>Add or remove teacher records.</p>
                </div>
            </div>
            <div class="form-card">
                <h2>Add Teacher</h2>
                <form method="post">
                    <input type="hidden" name="action" value="add_teacher">
                    <input type="hidden" name="section" value="teachers">
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Teacher ID</label>
                            <input name="teacher_id" required>
                        </div>
                        <div class="form-group">
                            <label>Name</label>
                            <input name="name" required>
                        </div>
                        <div class="form-group">
                            <label>Subject</label>
                            <input name="subject" required>
                        </div>
                    </div>
                  <button class="primary-btn">Add Teacher</button>
                </form>
            </div>
            <div class="table-wrap">
                <table>
                    <tr>
                        <th>ID</th>
                        <th>Teacher ID</th>
                        <th>Name</th>
                        <th>Subject</th>
                        <th>Action</th>
                    </tr>
                    <?php while($t=$teachers->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $t["id"]; ?></td>
                        <td><?php echo htmlspecialchars($t["teacher_id"]); ?></td>
                        <td><?php echo htmlspecialchars($t["name"]); ?></td>
                        <td><?php echo htmlspecialchars($t["subject"]); ?></td>
                        <td>
                            <form method="post">
                                <input type="hidden" name="action" value="delete_teacher">
                                <input type="hidden" name="id" value="<?php echo $t["id"]; ?>">
                                <input type="hidden" name="section" value="teachers">
                                <button class="danger-btn">Remove</button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </table>
            </div>
        </section>
        <section id="admissions" class="page-section">
            <div class="page-heading">
                <div>
                    <h1>Admissions</h1>
                    <p>Accept or reject admission applications.</p>
                </div>
            </div>
            <div class="table-wrap">
                <table>
                    <tr>
                        <th>ID</th>
                        <th>Applicant</th>
                        <th>Email</th>
                        <th>Class</th>
                        <th>Phone</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                    <?php while($a=$admissions->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $a["id"]; ?></td>
                        <td><?php echo htmlspecialchars($a["applicant_name"]); ?></td>
                        <td><?php echo htmlspecialchars($a["applicant_email"]); ?></td>
                        <td><?php echo htmlspecialchars($a["class_name"]); ?></td>
                        <td><?php echo htmlspecialchars($a["phone"]); ?></td>
                        <td><?php echo htmlspecialchars($a["status"]); ?></td>
                        <td>
                            <?php if($a["status"]=="Pending"): ?>
                                <form method="post" class="inline-form">
                                    <input type="hidden" name="action" value="update_admission">
                                    <input type="hidden" name="id" value="<?php echo $a["id"]; ?>">
                                    <input type="hidden" name="section" value="admissions">
                                    <button class="success-btn" name="status" value="Accepted">Accept</button>
                                    <button class="danger-btn" name="status" value="Rejected">Reject</button>
                                </form>
                            <?php else: ?>
                                Completed
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </table>
            </div>
        </section>
        <section id="notices" class="page-section">
            <div class="page-heading">
                <div>
                    <h1>Notices</h1>
                    <p>Add or remove school notices.</p>
                </div>
            </div>
            <div class="form-card">
                <h2>Add Notice</h2>
                <form method="post">
                    <input type="hidden" name="action" value="add_notice">
                    <input type="hidden" name="section" value="notices">
                    <div class="form-group">
                        <label>Title</label>
                        <input name="title" required>
                    </div>
                    <div class="form-group">
                        <label>Details</label>
                        <textarea name="details" rows="4" required></textarea>
                    </div>
                    <button class="primary-btn">Publish Notice</button>
                </form>
            </div>
            <div class="notice-list">
                <?php while($n=$notices->fetch_assoc()): ?>
                <div class="notice-item">
                    <div>
                        <h3><?php echo htmlspecialchars($n["title"]); ?></h3>
                        <p><?php echo nl2br(htmlspecialchars($n["details"])); ?></p>
                    </div>
                    <form method="post">
                        <input type="hidden" name="action" value="delete_notice">
                        <input type="hidden" name="id" value="<?php echo $n["id"]; ?>">
                        <input type="hidden" name="section" value="notices">
                        <button class="danger-btn">Remove</button>
                    </form>
                </div>
                <?php endwhile; ?>
            </div>
        </section>
    </main>
    </div>
</body>
</html>
