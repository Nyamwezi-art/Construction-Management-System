<?php
include('../auth/guard.php');
allow(['admin','transport manager']);

include('../config/db.php');

/*
    AVAILABLE TRUCKS (for assignment)
*/
$availableTrucks = $conn->query("
    SELECT * FROM trucks 
    WHERE status='available'
");

/*
    ALL DELIVERIES (with truck info)
*/
$deliveries = $conn->query("
    SELECT d.*, t.plate_number, t.status AS truck_status
    FROM deliveries d
    LEFT JOIN trucks t ON d.truck_id = t.id
    ORDER BY d.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Delivery Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f5f5;
        }

        .card {
            border-radius: 10px;
        }
    </style>

<link rel="stylesheet" href="../assets/css/app-theme.css">
</head>

<body class="container mt-4">

<h2>🚚 DELIVERY MANAGEMENT</h2>

<!-- ================= ASSIGN TRUCK ================= -->
<div class="card p-3 mt-3 mb-4">

    <h5>🚛 Assign Truck to Delivery</h5>

    <form action="assign.php" method="POST">

        <select name="truck_id" class="form-control mb-2" required>
            <option value="">Select Truck</option>

            <?php while($t = $availableTrucks->fetch_assoc()) { ?>
                <option value="<?= $t['id'] ?>">
                    <?= $t['plate_number'] ?> (<?= $t['capacity'] ?>)
                </option>
            <?php } ?>

        </select>

        <input type="text" name="destination" class="form-control mb-2" placeholder="Destination" required>

        <button class="btn btn-primary w-100">Assign Truck</button>

    </form>

</div>

<!-- ================= DELIVERY TABLE ================= -->
<div class="card p-3">

<h5>📦 Active Deliveries</h5>

<table class="table table-bordered mt-3">

    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Truck</th>
            <th>Destination</th>
            <th>Delivery Status</th>
            <th>Truck Status</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>

    <?php while($d = $deliveries->fetch_assoc()) { ?>
        <tr>
            <td><?= $d['id'] ?></td>

            <td>
                <?= $d['plate_number'] ?? 'N/A' ?>
            </td>

            <td><?= $d['destination'] ?></td>

            <td>
                <?php if($d['status'] == 'delivered') { ?>
                    <span class="badge bg-success">Delivered</span>
                <?php } else { ?>
                    <span class="badge bg-warning text-dark">
                        <?= $d['status'] ?>
                    </span>
                <?php } ?>
            </td>

            <td>
                <?php if($d['truck_status'] == 'available') { ?>
                    <span class="badge bg-success">Available</span>
                <?php } else { ?>
                    <span class="badge bg-danger">On Delivery</span>
                <?php } ?>
            </td>

            <td>
                <?php if($d['status'] != 'delivered') { ?>
                    <a href="complete.php?id=<?= $d['id'] ?>" class="btn btn-success btn-sm">
                        Mark Delivered
                    </a>
                <?php } else { ?>
                    <span class="text-muted">Completed</span>
                <?php } ?>
            </td>

        </tr>
    <?php } ?>

    </tbody>

</table>

</div>

</body>
</html>
