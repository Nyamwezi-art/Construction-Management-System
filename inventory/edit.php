<?php
include('../config/db.php');

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM materials WHERE id=$id");
$row = $result->fetch_assoc();
?>

<h2>Edit Material</h2>

<form action="update.php" method="POST">
    <input type="hidden" name="id" value="<?= $row['id'] ?>">

    Name: <input type="text" name="name" value="<?= $row['name'] ?>"><br><br>
    Category: <input type="text" name="category" value="<?= $row['category'] ?>"><br><br>
    Price: <input type="number" step="0.01" name="price" value="<?= $row['unit_price'] ?>"><br><br>
    Stock: <input type="number" name="stock" value="<?= $row['stock_quantity'] ?>"><br><br>

    <button type="submit">Update</button>
</form>