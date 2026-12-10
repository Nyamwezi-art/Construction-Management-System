<?php
include('../auth/guard.php');
allow(['admin','storekeeper']);
include('../config/db.php');

$result = $conn->query("SELECT * FROM materials");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Inventory</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/app-theme.css">
</head>

<body class="container mt-5">

<h2>📦 INVENTORY</h2>

<a href="add.php" class="btn btn-primary mb-3">+ Add Material</a>

<table class="table table-bordered">
    <tr>
        <th>Name</th>
        <th>Stock</th>
        <th>Price</th>
        <th>Actions</th>
    </tr>

    <?php while($row = $result->fetch_assoc()) { ?>
    <tr>
        <td><?= $row['name'] ?></td>
        <td><?= $row['stock_quantity'] ?></td>
        <td><?= $row['unit_price'] ?></td>
        <td>
            <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
            <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm">Delete</a>
        </td>
    </tr>
    <?php } ?>

</table>

</body>
</html>
