<?php
include('../config/db.php');

$id = $_POST['id'];
$name = $_POST['name'];
$category = $_POST['category'];
$price = $_POST['price'];
$stock = $_POST['stock'];

$sql = "UPDATE materials 
SET name='$name', category='$category', unit_price='$price', stock_quantity='$stock'
WHERE id=$id";

$conn->query($sql);

header("Location: index.php");
?>