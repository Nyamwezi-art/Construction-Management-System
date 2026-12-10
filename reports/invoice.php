<?php
include('../config/db.php');

$id = $_GET['id'];

$sale = $conn->query("SELECT * FROM sales WHERE id=$id")->fetch_assoc();

$items = $conn->query("
SELECT si.*, m.name 
FROM sales_items si
JOIN materials m ON si.material_id = m.id
WHERE si.sale_id=$id
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Invoice</title>

<style>
body { font-family: Arial; padding: 20px; }
.box { width: 300px; border:1px solid #000; padding:15px; }
</style>

<link rel="stylesheet" href="../assets/css/app-theme.css">
</head>

<body>

<div class="box">

<h2>🧾 INVOICE</h2>

<p><b>Customer:</b> <?= $sale['customer_name'] ?></p>
<p><b>Payment:</b> <?= $sale['payment_method'] ?></p>
<p><b>Date:</b> <?= $sale['sale_date'] ?></p>

<hr>

<?php while($i = $items->fetch_assoc()) { ?>
<p><?= $i['name'] ?> - <?= $i['quantity'] ?> x <?= $i['price'] ?></p>
<?php } ?>

<hr>

<h3>Total: <?= $sale['total_amount'] ?></h3>

</div>

<br>

<button onclick="window.print()">📄 Download / Print PDF</button>

</body>
</html>
