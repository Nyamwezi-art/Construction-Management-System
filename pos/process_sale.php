<?php
include('../config/db.php');
session_start();

$customer = $_POST['customer'];
$payment = $_POST['payment'];

$total = 0;

/* CREATE SALE */
$conn->query("
INSERT INTO sales (customer_name, payment_method, total_amount, sale_date, created_by)
VALUES ('$customer', '$payment', 0, NOW(), {$_SESSION['user_id']})
");

$sale_id = $conn->insert_id;

/* ITEMS */
foreach ($_POST['materials'] as $mid) {

$qty = $_POST['qty_'.$mid];

if ($qty > 0) {

$item = $conn->query("SELECT * FROM materials WHERE id=$mid")->fetch_assoc();

$price = $item['unit_price'];
$subtotal = $price * $qty;

$total += $subtotal;

/* SAVE ITEM */
$conn->query("
INSERT INTO sales_items (sale_id, material_id, quantity, price)
VALUES ($sale_id, $mid, $qty, $price)
");

/* REDUCE STOCK */
$conn->query("
UPDATE materials 
SET stock_quantity = stock_quantity - $qty
WHERE id=$mid
");

/* STOCK LOG */
$conn->query("
INSERT INTO stock_logs (material_id, action, quantity, created_by)
VALUES ($mid, 'SALE', $qty, {$_SESSION['user_id']})
");
}
}

/* UPDATE TOTAL */
$conn->query("
UPDATE sales 
SET total_amount=$total 
WHERE id=$sale_id
");

/* AUTO DELIVERY (optional if truck exists) */
$truck = $conn->query("
SELECT id FROM trucks WHERE status='available' LIMIT 1
")->fetch_assoc();

if ($truck) {

$truck_id = $truck['id'];

$conn->query("
INSERT INTO deliveries (truck_id, destination, status, sale_id)
VALUES ($truck_id, '$customer', 'in_transit', $sale_id)
");

$conn->query("
UPDATE trucks SET status='on_delivery' WHERE id=$truck_id
");
}

/* 🔥 FINAL REDIRECT TO INVOICE */
header("Location: ../reports/invoice.php?id=$sale_id");
exit();
?>