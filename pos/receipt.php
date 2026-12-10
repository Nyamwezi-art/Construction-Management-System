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
    <title>Receipt</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        .box { border:1px solid #000; padding:15px; width:300px; }
    </style>

<link rel="stylesheet" href="../assets/css/app-theme.css">
</head>

<body>

<div class="box">

<h3>🧾 RECEIPT</h3>

<p>Customer: <?= $sale['customer_name'] ?></p>
<p>Payment: <?= $sale['payment_method'] ?></p>

<hr>

<?php while($i = $items->fetch_assoc()) { ?>
    <p>
        <?= $i['name'] ?> - 
        <?= $i['quantity'] ?> x <?= $i['price'] ?>
    </p>
<?php } ?>

<hr>

<h4>Total: <?= $sale['total_amount'] ?></h4>

</div>

</body>
</html>
