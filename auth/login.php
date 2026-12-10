<?php
session_start();
require_once __DIR__ . '/../config/db.php';
$error = '';

if (isset($_POST['login'])) {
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
    $error = 'Invalid username or password.';
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>

<style>
body {
background:#0f172a;
display:flex;
justify-content:center;
align-items:center;
height:100vh;
font-family:Arial;
color:white;
}

.box {
background:white;
color:black;
padding:30px;
border-radius:12px;
width:300px;
}

input {
width:100%;
padding:10px;
margin:5px 0;
}

button {
width:100%;
padding:10px;
background:green;
color:white;
border:none;
}

.error { color:red; }
</style>

<link rel="stylesheet" href="../assets/css/app-theme.css">
</head>

<body>

<div class="box">

<h2>🔐 LOGIN</h2>

<?php if($error != "") echo "<p class='error'>$error</p>"; ?>

<form method="POST">

<input name="username" placeholder="Email or username" required>
<input name="password" type="password" placeholder="Password" required>

<button name="login">Login</button>

</form>

</div>

</body>
</html>


