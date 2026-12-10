<!DOCTYPE html>
<html>
<head>
    <title>Add Truck</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/app-theme.css">
</head>

<body class="container mt-5">

<h2>➕ Add Truck</h2>

<form action="insert.php" method="POST">

    <label>Plate Number</label>
    <input type="text" name="plate_number" class="form-control" required><br>

    <label>Capacity</label>
    <input type="text" name="capacity" class="form-control"><br>

    <label>Status</label>
    <select name="status" class="form-control">
        <option value="available">Available</option>
        <option value="on_delivery">On Delivery</option>
        <option value="maintenance">Maintenance</option>
    </select><br>

    <button class="btn btn-success">Save Truck</button>

</form>

</body>
</html>
