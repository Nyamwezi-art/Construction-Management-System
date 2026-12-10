<?php
/** First-admin initializer for a local PHP CLI only. Never expose account setup over HTTP. */
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/../config/db.php';
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$count = (int)$conn->query('SELECT COUNT(*) AS total FROM users')->fetch_assoc()['total'];
if ($count > 0) {
    fwrite(STDERR, "An account already exists; no changes were made.\n");
    exit(1);
}

$name = trim((string)readline('Your full name: '));
$username = trim((string)readline('Choose a username or email: '));
$password = (string)readline('Choose a password (8+ characters): ');
$confirmation = (string)readline('Type the password again: ');
if ($name === '' || $username === '' || strlen($username) > 60 || strlen($password) < 8 || !hash_equals($password, $confirmation)) {
    fwrite(STDERR, "Enter a name and valid username; passwords must match and contain at least 8 characters.\n");
    exit(1);
}
$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $conn->prepare("INSERT INTO users (name, username, password, role) VALUES (?, ?, ?, 'admin')");
$stmt->bind_param('sss', $name, $username, $hash);
$stmt->execute();
fwrite(STDOUT, "First administrator created.\n");
