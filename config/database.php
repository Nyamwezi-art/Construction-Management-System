<?php
$conn = mysqli_connect("127.0.0.1", "root", "", "construction_system", 3308);

if (!$conn) {
    die("DB Connection failed: " . mysqli_connect_error());
}
?>
