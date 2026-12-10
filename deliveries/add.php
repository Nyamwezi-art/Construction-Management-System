<?php
include('../config/db.php');

$trucks = $conn->query("SELECT * FROM trucks WHERE status='available'");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Delivery</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/app-theme.css">
</head>

<body class="container mt-5">

<h2>➕ New Delivery</h2>

<form action="insert.php" method="POST">

    <label>Truck</label>
    <select name="truck_id" class="form-control">

        <?php while($t = $trucks->fetch_assoc()) { ?>
            <option value="<?= $t['id'] ?>">
                <?= $t['plate_number'] ?>
            </option>
        <?php } ?>

    </select><br>

    <label>Destination</label>
    <input type="text" name="destination" class="form-control" required><br>

    <button class="btn btn-success">Create Delivery</button>

</form>

</body>
</html>
