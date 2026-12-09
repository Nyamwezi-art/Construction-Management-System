<?php
session_start();
include('../config/db.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

/* ================= STATS ================= */

$todaySales = $conn->query("
SELECT SUM(total_amount) AS total 
FROM sales 
WHERE DATE(sale_date)=CURDATE()
")->fetch_assoc()['total'] ?? 0;

$totalSales = $conn->query("
SELECT SUM(total_amount) AS total FROM sales
")->fetch_assoc()['total'] ?? 0;

$lowStock = $conn->query("
SELECT COUNT(*) AS total FROM materials WHERE stock_quantity < 10
")->fetch_assoc()['total'] ?? 0;

$activeTrucks = $conn->query("
SELECT COUNT(*) AS total FROM trucks WHERE status='on_delivery'
")->fetch_assoc()['total'] ?? 0;

/* ================= PROFIT ================= */

$income = $totalSales;

$cost = $conn->query("
SELECT SUM(si.quantity * si.price) AS cost
FROM sales_items si
")->fetch_assoc()['cost'] ?? 0;

$profit = $income - $cost;

/* ================= LOW STOCK LIST ================= */

$lowItems = $conn->query("
SELECT name, stock_quantity 
FROM materials 
WHERE stock_quantity < 10
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: #0f172a;
    color: white;
    font-family: Arial;
}

.card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.3);
}

.stat-card {
    padding: 20px;
    text-align: center;
}

.title {
    font-weight: bold;
    margin-bottom: 20px;
}

.section {
    margin-top: 20px;
}

.alert-box {
    background: #dc2626;
    padding: 10px;
    border-radius: 10px;
}
</style>
</head>

<body class="container py-4">

<!-- HEADER -->
<h2 class="title">🏗 Construction ERP Dashboard</h2>

<p>Role: <b><?= $_SESSION['role'] ?></b></p>

<!-- STATS ROW -->
<div class="row g-3">

<div class="col-md-3">
<div class="card bg-primary text-white stat-card">
<h6>📊 Today Sales</h6>
<h3><?= $todaySales ?></h3>
</div>
</div>

<div class="col-md-3">
<div class="card bg-success text-white stat-card">
<h6>💰 Total Sales</h6>
<h3><?= $totalSales ?></h3>
</div>
</div>

<div class="col-md-3">
<div class="card bg-warning text-dark stat-card">
<h6>🚛 Active Trucks</h6>
<h3><?= $activeTrucks ?></h3>
</div>
</div>

<div class="col-md-3">
<div class="card bg-danger text-white stat-card">
<h6>📦 Low Stock Items</h6>
<h3><?= $lowStock ?></h3>
</div>
</div>

</div>

<!-- PROFIT SECTION -->
<div class="section row g-3">

<div class="col-md-4">
<div class="card bg-dark text-white stat-card">
<h6>💰 Income</h6>
<h3><?= $income ?></h3>
</div>
</div>

<div class="col-md-4">
<div class="card bg-dark text-white stat-card">
<h6>📦 Cost</h6>
<h3><?= $cost ?></h3>
</div>
</div>

<div class="col-md-4">
<div class="card bg-success text-white stat-card">
<h6>📈 Profit</h6>
<h3><?= $profit ?></h3>
</div>
</div>

</div>

<!-- LOW STOCK ALERT -->
<?php if($lowItems->num_rows > 0) { ?>

<div class="section alert-box">

<h5>⚠ LOW STOCK ALERT</h5>

<ul>
<?php while($i = $lowItems->fetch_assoc()) { ?>
<li><?= $i['name'] ?> (<?= $i['stock_quantity'] ?> left)</li>
<?php } ?>
</ul>

</div>

<?php } ?>

<!-- MENU -->
<div class="section row g-2">

<div class="col-6 col-md-3">
<a href="../inventory/index.php" class="btn btn-primary w-100">📦 Inventory</a>
</div>

<div class="col-6 col-md-3">
<a href="../pos/index.php" class="btn btn-success w-100">🧾 POS</a>
</div>

<div class="col-6 col-md-3">
<a href="../trucks/index.php" class="btn btn-warning w-100">🚛 Trucks</a>
</div>

<div class="col-6 col-md-3">
<a href="../deliveries/index.php" class="btn btn-info w-100">🚚 Deliveries</a>
</div>

<div class="col-6 col-md-3">
<a href="../reports/sales.php" class="btn btn-secondary w-100">📊 Reports</a>
</div>

<div class="col-6 col-md-3">
<a href="../reports/profit.php" class="btn btn-success w-100">💰 Profit</a>
</div>

<div class="col-6 col-md-3">
<a href="../finance/index.php" class="btn btn-dark w-100">💵 Finance</a>
</div>

<div class="col-6 col-md-3">
<a href="../auth/logout.php" class="btn btn-danger w-100">🚪 Logout</a>
</div>

</div>

<!-- SIGN OFF -->
<div class="text-center mt-4" style="opacity:0.7;">
<small>Designed & Built by @mnyamwezi</small>
</div>

</body>
</html>