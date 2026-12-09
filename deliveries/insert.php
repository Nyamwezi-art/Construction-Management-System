<?php
include('../config/db.php');

$truck_id = $_POST['truck_id'];
$destination = $_POST['destination'];

// create delivery
$conn->query("
    INSERT INTO deliveries (truck_id, sale_id, destination, status)
    VALUES ('$truck_id', '$sale_id', 'Auto from POS', 'pending')
");

// mark truck as busy
$conn->query("UPDATE trucks SET status='on_delivery' WHERE id=$truck_id");

header("Location: index.php");
?>