<?php
include('../config/db.php');

// check if admin exists
$check = $conn->query("SELECT * FROM users WHERE username='admin'");

if ($check->num_rows == 0) {

    $password = password_hash("1234", PASSWORD_DEFAULT);

    $conn->query("
        INSERT INTO users (name, username, password, role)
        VALUES ('Admin User', 'admin', '$password', 'admin')
    ");

    echo "✅ Admin created";
} else {
    echo "⚠️ Admin already exists";
}
?>