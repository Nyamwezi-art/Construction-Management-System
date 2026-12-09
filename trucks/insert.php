<?php
include('../config/db.php');

$plate = $_POST['plate_number'];
$capacity = $_POST['capacity'];
$status = $_POST['status'];

$conn->query("INSERT INTO trucks (plate_number, capacity, status)
VALUES ('$plate', '$capacity', '$status')");

header("Location: index.php");
?>