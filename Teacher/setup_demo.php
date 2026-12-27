<?php
require __DIR__ . '/config/db.php';

$accounts = [
    ['admin', 'admin123', 'admin', 'School Admin', null],
    ['24-59867-3', '12345678', 'student', 'Ramisa Anjum Ara Islam', 1],
    ['1234-5678-9', '12345678', 'teacher', 'Demo Teacher', null],
];

foreach ($accounts as [$code, $password, $role, $name, $roll]) {
    $check = $pdo->prepare("SELECT id FROM users WHERE user_code = ?");
    $check->execute([$code]);
    if ($check->fetch()) continue;

    $stmt = $pdo->prepare("INSERT INTO users (user_code,password_hash,role,full_name,email,phone)
                           VALUES (?,?,?,?,?,?)");
    $stmt->execute([$code, password_hash($password, PASSWORD_DEFAULT), $role, $name,
                    $role === 'student' ? 'student@example.com' : null,
                    $role === 'student' ? '01700000000' : null]);
    $userId = (int)$pdo->lastInsertId();

    if ($role === 'student') {
        $pdo->prepare("INSERT INTO students (user_id,class_name,section_name,roll_no,guardian,address)
                       VALUES (?,?,?,?,?,?)")
            ->execute([$userId, 'Ten', 'A', $roll, 'Mr. Anjum', 'Dhaka, Bangladesh']);
        $studentId = (int)$pdo->lastInsertId();

        $courses = [
            ['INTRODUCTION TO PROGRAMMING','Mr. Rahim',85],
            ['INTRODUCTION TO PROGRAMMING LAB','Ms. Salma',91],
            ['DATA STRUCTURE','Mr. Karim',72],
            ['WEB TECHNOLOGIES','Ms. Nasrin',88],
            ['PRINCIPLES OF ECONOMICS','Mr. Hasan',66]
        ];
        foreach ($courses as [$courseName,$teacherName,$marks]) {
            $pdo->prepare("INSERT INTO courses (course_name,teacher_name) VALUES (?,?)")
                ->execute([$courseName,$teacherName]);
            $courseId = (int)$pdo->lastInsertId();
            $pdo->prepare("INSERT INTO student_courses (student_id,course_id,marks) VALUES (?,?,?)")
                ->execute([$studentId,$courseId,$marks]);
        }
        foreach ([
            ['2026-11-08','Present'],['2026-11-09','Present'],
            ['2026-11-10','Absent'],['2026-11-11','Present'],['2026-11-12','Present']
        ] as [$date,$status]) {
            $pdo->prepare("INSERT INTO attendance (student_id,attendance_date,status) VALUES (?,?,?)")
                ->execute([$studentId,$date,$status]);
        }
    }
}
foreach ([
    ['Annual Exam Routine','Annual exam starts from 1 December.','2026-11-15'],
    ['Sports Day','Sports day will be held on 20 November.','2026-11-12'],
    ['Fee Submission','Last date for fee submission is 25 November.','2026-11-05']
] as [$title,$body,$date]) {
    $pdo->prepare("INSERT INTO notices (title,notice_text,notice_date) VALUES (?,?,?)")
        ->execute([$title,$body,$date]);
}
echo "Demo setup complete. Delete setup_demo.php after use.";
