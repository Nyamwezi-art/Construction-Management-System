<?php
include('../config/db.php');

$truck_id = $_POST['truck_id'];
$destination = $_POST['destination'];

/*
    CREATE DELIVERY
*/
$conn->query("
    INSERT INTO deliveries (truck_id, destination, status)
    VALUES ('$truck_id', '$destination', 'in_transit')
");

/*
    UPDATE TRUCK STATUS
*/
$conn->query("
    UPDATE trucks 
    SET status='on_delivery'
    WHERE id='$truck_id'
");

header("Location: index.php");
exit();
?>