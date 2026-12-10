<?php
include('../auth/guard.php');
allow(['admin','storekeeper']);

include('../config/db.php');

$logs = $conn->query("
    SELECT sl.*, m.name
    FROM stock_logs sl
    JOIN materials m ON sl.material_id = m.id
    ORDER BY sl.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Stock Movement</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/app-theme.css">
</head>

<body class="container mt-4">

<h2>📦 STOCK MOVEMENT</h2>

<table class="table table-bordered">

    <tr>
        <th>Material</th>
        <th>Action</th>
        <th>Qty</th>
        <th>Date</th>
    </tr>

    <?php while($l = $logs->fetch_assoc()) { ?>
    <tr>
        <td><?= $l['name'] ?></td>
        <td><?= $l['action'] ?></td>
        <td><?= $l['quantity'] ?></td>
        <td><?= $l['created_at'] ?></td>
    </tr>
    <?php } ?>

</table>

</body>
</html>
