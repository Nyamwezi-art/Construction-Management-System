<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

function allow($roles) {
    if (!in_array($_SESSION['role'], $roles)) {
        echo "<h2 style='color:red;text-align:center;margin-top:50px;'>❌ Access Denied</h2>";
        exit();
    }
}
?>