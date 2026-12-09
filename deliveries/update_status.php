<?php
include('../config/db.php');

$id = $_GET['id'];
$status = $_GET['status'];

// update delivery status
$conn->query("UPDATE deliveries SET status='$status' WHERE id=$id");

// if delivered → free truck again
if ($status == "delivered") {
    $delivery = $conn->query("SELECT truck_id FROM deliveries WHERE id=$id")->fetch_assoc();
    $truck_id = $delivery['truck_id'];

    $conn->query("UPDATE trucks SET status='available' WHERE id=$truck_id");
}

header("Location: index.php");
?>