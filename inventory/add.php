<?php
include('../auth/guard.php');
allow(['admin','storekeeper']);
include('../config/db.php');

if (isset($_POST['save'])) {
    $name = $_POST['name'];
    $stock = $_POST['stock'];
    $price = $_POST['price'];

    $conn->query("
        INSERT INTO materials (name, stock_quantity, unit_price)
        VALUES ('$name','$stock','$price')
    ");

    header("Location: index.php");
}
?>

<form method="POST">
    <input name="name" placeholder="Name" class="form-control mb-2">
    <input name="stock" placeholder="Stock" class="form-control mb-2">
    <input name="price" placeholder="Price" class="form-control mb-2">
    <button name="save" class="btn btn-success">Save</button>
</form>