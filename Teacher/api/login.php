<?php
require __DIR__ . '/../config/session.php';
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../config/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_response(['success'=>false,'message'=>'POST required'],405);
$data = json_decode(file_get_contents('php://input'), true) ?? [];
$code = trim($data['uid'] ?? '');
$password = $data['password'] ?? '';

$stmt = $pdo->prepare("SELECT id,user_code,password_hash,role,full_name FROM users WHERE user_code = ?");
$stmt->execute([$code]);
$user = $stmt->fetch();

if (!$user || !password_verify($password, $user['password_hash'])) {
    json_response(['success'=>false,'message'=>'Invalid ID or password.'],401);
}

session_regenerate_id(true);
$_SESSION['user_id'] = (int)$user['id'];
$_SESSION['user_code'] = $user['user_code'];
$_SESSION['role'] = $user['role'];
$_SESSION['full_name'] = $user['full_name'];

// Remember-me style cookie is intentionally not used for authentication.
// The PHP session cookie is HttpOnly, SameSite=Lax, and expires at browser close.
$redirect = ['student'=>'student.php','teacher'=>'teacher.php','admin'=>'admin.php'][$user['role']];
json_response(['success'=>true,'redirect'=>$redirect]);
