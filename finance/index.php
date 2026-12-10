<?php
include('../auth/guard.php');
allow(['admin']);

include('../config/db.php');

$income = $conn->query("
    SELECT SUM(total_amount) AS total FROM sales
")->fetch_assoc()['total'] ?? 0;

$today = $conn->query("
    SELECT SUM(total_amount) AS total 
    FROM sales 
    WHERE DATE(sale_date) = CURDATE()
")->fetch_assoc()['total'] ?? 0;

$expenses = 0;
$profit = $income - $expenses;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Finance</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/app-theme.css">
</head>

<body class="container mt-5">

<h2>💰 FINANCE DASHBOARD</h2>

<div class="row">

    <div class="col-md-4">
        <div class="card p-3 text-center">
            <h5>Total Income</h5>
            <h3><?= $income ?></h3>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-3 text-center">
            <h5>Today Sales</h5>
            <h3><?= $today ?></h3>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-3 text-center bg-success text-white">
            <h5>Profit</h5>
            <h3><?= $profit ?></h3>
        </div>
    </div>

</div>

</body>
</html>
