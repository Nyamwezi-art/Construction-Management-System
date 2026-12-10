<?php
include('../auth/guard.php');
allow(['admin','transport manager']);
include('../config/db.php');

$trucks = $conn->query("SELECT * FROM trucks");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Trucks</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/app-theme.css">
</head>

<body class="container mt-5">

<h2>🚛 TRUCKS</h2>

<a href="add.php" class="btn btn-primary mb-3">+ Add Truck</a>

<table class="table table-bordered">
    <tr>
        <th>Plate</th>
        <th>Capacity</th>
        <th>Status</th>
        <th>Action</th>
    </tr>

    <?php while($t = $trucks->fetch_assoc()) { ?>
    <tr>
        <td><?= $t['plate_number'] ?></td>
        <td><?= $t['capacity'] ?></td>
        <td><?= $t['status'] ?></td>
        <td>
            <a href="delete.php?id=<?= $t['id'] ?>" class="btn btn-danger btn-sm">Delete</a>
        </td>
    </tr>
    <?php } ?>

</table>

</body>
</html>
