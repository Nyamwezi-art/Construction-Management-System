<?php
session_start();
require_once __DIR__ . '/../config/db.php';
$username = trim($_POST['username'] ?? '');
$password = (string)($_POST['password'] ?? '');
$stmt = $conn->prepare('SELECT id, username, password, role FROM users WHERE username = ? LIMIT 1');
$stmt->bind_param('s', $username);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stored = (string)($user['password'] ?? '');
$verified = $user && (password_verify($password, $stored) || hash_equals($stored, $password));
if ($verified) {
    if (!password_verify($password, $stored)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $update = $conn->prepare('UPDATE users SET password = ? WHERE id = ?');
        $update->bind_param('si', $hash, $user['id']);
        $update->execute();
    }
    session_regenerate_id(true);
    $_SESSION['user_id'] = (int)$user['id'];
    $_SESSION['role'] = $user['role'];
    header('Location: ../dashboard/index.php');
    exit();
}
http_response_code(401);
echo 'Invalid username or password.';
