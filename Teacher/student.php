<?php
require __DIR__ . '/config/session.php';
require __DIR__ . '/config/helpers.php';
require_role('student');
?>
<!DOCTYPE html><html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Student Dashboard</title><link rel="stylesheet" href="style.css"></head>
<body>
<header><span id="welcome">Student Dashboard</span><a class="small" href="api/logout.php">Logout</a></header>
<div class="layout"><nav>
<button class="active" data-section="home">Dashboard</button>
<button data-section="profile">My Profile</button><button data-section="routine">Class Routine</button>
<button data-section="attendance">Attendance</button><button data-section="results">Results</button>
<button data-section="notices">Notices</button>
</nav><main id="content"><p>Loading dashboard...</p></main></div>
<script src="student.js"></script></body></html>
