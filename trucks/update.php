<?php
include('../config/db.php');

$id = $_POST['id'];
$plate = $_POST['plate_number'];
$capacity = $_POST['capacity'];
$status = $_POST['status'];

$conn->query("UPDATE trucks 
SET plate_number='$plate', capacity='$capacity', status='$status'
WHERE id=$id");

header("Location: index.php");
?>