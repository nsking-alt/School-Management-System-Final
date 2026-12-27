<?php
require __DIR__ . '/../config/session.php';
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../config/helpers.php';
require_role('student');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_response(['success'=>false,'message'=>'POST required'],405);
$data = json_decode(file_get_contents('php://input'), true) ?? [];
$phone = trim($data['phone'] ?? '');
$email = trim($data['email'] ?? '');

if (!preg_match('/^01[3-9][0-9]{8}$/', $phone)) json_response(['success'=>false,'message'=>'Use an 11-digit Bangladesh mobile number (013–019).'],422);
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) json_response(['success'=>false,'message'=>'Enter a valid email address.'],422);

$stmt = $pdo->prepare("UPDATE users SET phone=?,email=? WHERE id=? AND role='student'");
$stmt->execute([$phone,$email,(int)$_SESSION['user_id']]);
json_response(['success'=>true,'message'=>'Contact updated successfully.']);
