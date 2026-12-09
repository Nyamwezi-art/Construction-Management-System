<?php
include('../config/db.php');

$id = $_GET['id'];

/*
    GET DELIVERY
*/
$delivery = $conn->query("
    SELECT * FROM deliveries WHERE id=$id
")->fetch_assoc();

$truck_id = $delivery['truck_id'];

/*
    UPDATE DELIVERY
*/
$conn->query("
    UPDATE deliveries 
    SET status='delivered'
    WHERE id=$id
");

/*
    FREE TRUCK
*/
$conn->query("
    UPDATE trucks 
    SET status='available'
    WHERE id=$truck_id
");

header("Location: index.php");
exit();
?>