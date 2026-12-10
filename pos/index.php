<?php
include('../auth/guard.php');
allow(['admin','cashier']);
include('../config/db.php');

$items = $conn->query("SELECT * FROM materials");
?>

<!DOCTYPE html>
<html>
<head>
    <title>POS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/app-theme.css">
</head>

<body class="container mt-4">

<h2>🧾 POS SYSTEM</h2>

<form action="process_sale.php" method="POST">

    <input type="text" name="customer" class="form-control mb-2" placeholder="Customer Name" required>

    <select name="payment" class="form-control mb-3">
        <option value="cash">Cash</option>
        <option value="mpesa">M-Pesa</option>
    </select>

    <h5>Select Items</h5>

    <table class="table table-bordered">
        <tr>
            <th>Select</th>
            <th>Material</th>
            <th>Stock</th>
            <th>Price</th>
            <th>Qty</th>
        </tr>

        <?php while($row = $items->fetch_assoc()) { ?>
        <tr>
            <td>
                <input type="checkbox" name="materials[]" value="<?= $row['id'] ?>">
            </td>
            <td><?= $row['name'] ?></td>
            <td><?= $row['stock_quantity'] ?></td>
            <td><?= $row['unit_price'] ?></td>
            <td>
                <input type="number" name="qty_<?= $row['id'] ?>" value="0" class="form-control">
            </td>
        </tr>
        <?php } ?>

    </table>

    <button class="btn btn-success w-100">Complete Sale</button>

</form>

</body>
</html>
