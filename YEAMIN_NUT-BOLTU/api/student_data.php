<?php
require __DIR__ . '/../config/session.php';
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../config/helpers.php';
require_role('student');

$userId = (int)$_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT u.user_code,u.full_name,u.email,u.phone,s.class_name,s.section_name,
                       s.roll_no,s.guardian,s.address,s.id AS student_id
                       FROM users u JOIN students s ON s.user_id=u.id WHERE u.id=?");
$stmt->execute([$userId]);
$student = $stmt->fetch();
if (!$student) json_response(['success'=>false,'message'=>'Student record not found'],404);

$coursesStmt = $pdo->prepare("SELECT c.course_name,c.teacher_name,sc.marks
                              FROM student_courses sc JOIN courses c ON c.id=sc.course_id
                              WHERE sc.student_id=? ORDER BY c.course_name");
$coursesStmt->execute([$student['student_id']]);
$student['courses'] = $coursesStmt->fetchAll();

$attendanceStmt = $pdo->prepare("SELECT attendance_date,status FROM attendance
                                WHERE student_id=? ORDER BY attendance_date DESC");
$attendanceStmt->execute([$student['student_id']]);
$student['attendance'] = $attendanceStmt->fetchAll();

$notices = $pdo->query("SELECT title,notice_text,notice_date FROM notices ORDER BY notice_date DESC")->fetchAll();
json_response(['success'=>true,'student'=>$student,'notices'=>$notices]);
