<?php
include('../config/db.php');

$name = $_POST['name'];
$category = $_POST['category'];
$price = $_POST['price'];
$stock = $_POST['stock'];
$supplier = $_POST['supplier'];

$sql = "INSERT INTO materials (name, category, unit_price, stock_quantity, supplier)
VALUES ('$name', '$category', '$price', '$stock', '$supplier')";

$conn->query($sql);

header("Location: index.php");
?>