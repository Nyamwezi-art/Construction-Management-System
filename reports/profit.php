<?php
include('../auth/guard.php');
allow(['admin']);

include('../config/db.php');

/*
    TOTAL SALES (INCOME)
*/
$income = $conn->query("
    SELECT SUM(total_amount) AS total FROM sales
")->fetch_assoc()['total'] ?? 0;

/*
    TOTAL MATERIAL COST (APPROX EXPENSE FROM STOCK SOLD)
*/
$cost = $conn->query("
    SELECT SUM(si.quantity * si.price) AS total_cost
    FROM sales_items si
")->fetch_assoc()['total_cost'] ?? 0;

/*
    TRUCK / OPERATION COST (OPTIONAL - if you store it later)
*/
$expenses = 0;

/*
    PROFIT CALCULATION
*/
$profit = $income - ($cost + $expenses);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Profit Report</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f5f5;
        }

        .card {
            border-radius: 12px;
        }
    </style>

<link rel="stylesheet" href="../assets/css/app-theme.css">
</head>

<body class="container mt-5">

<h2>💰 PROFIT REPORT</h2>

<div class="row mt-3">

    <div class="col-md-4">
        <div class="card p-3 text-center">
            <h5>📊 Total Income</h5>
            <h3><?= $income ?></h3>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-3 text-center">
            <h5>📦 Cost of Goods</h5>
            <h3><?= $cost ?></h3>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-3 text-center bg-success text-white">
            <h5>💰 Profit</h5>
            <h3><?= $profit ?></h3>
        </div>
    </div>

</div>

</body>
</html>
