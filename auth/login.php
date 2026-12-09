<?php
session_start();
include('../config/db.php');

$error = "";

if (isset($_POST['login'])) {

$username = trim($_POST['username']);
$password = trim($_POST['password']);

/* DEBUG: check what DB returns */
$result = $conn->query("SELECT * FROM users WHERE username='$username' LIMIT 1");

if (!$result) {
    die("DB ERROR: " . $conn->error);
}

if ($result->num_rows == 1) {

$user = $result->fetch_assoc();

/* REMOVE SPACES SAFETY */
$db_password = trim($user['password']);
$input_password = trim($password);

if ($input_password === $db_password) {

$_SESSION['user_id'] = $user['id'];
$_SESSION['role'] = $user['role'];

header("Location: ../dashboard/index.php");
exit();

} else {
$error = "❌ Wrong password";
}

} else {
$error = "❌ Username not found";
}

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
</head>

<body>

<div class="box">

<h2>🔐 LOGIN</h2>

<?php if($error != "") echo "<p class='error'>$error</p>"; ?>

<form method="POST">

<input name="username" placeholder="Username" required>
<input name="password" type="password" placeholder="Password" required>

<button name="login">Login</button>

</form>

</div>

</body>
</html>