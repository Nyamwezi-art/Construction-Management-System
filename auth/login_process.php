<?php
session_start();
include('../config/db.php');

$username = $_POST['username'];
$password = $_POST['password'];

$result = $conn->query("SELECT * FROM users WHERE username='$username'");

if ($result->num_rows > 0) {

    $user = $result->fetch_assoc();

    // 🔐 SECURE CHECK
    if (password_verify($password, $user['password'])) {

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];

        header("Location: ../dashboard/index.php");

    } else {
        echo "❌ Wrong password";
    }

} else {
    echo "❌ User not found";
}
?>