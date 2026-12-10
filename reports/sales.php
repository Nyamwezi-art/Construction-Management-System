<?php
include('../auth/guard.php');
allow(['admin']);

include('../config/db.php');

$sales = $conn->query("SELECT * FROM sales ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Sales Report</title>

<style>
body { font-family: Arial; }
table { width:100%; border-collapse: collapse; }
th,td { border:1px solid #000; padding:8px; }
button { margin:10px; padding:10px; }
</style>

<link rel="stylesheet" href="../assets/css/app-theme.css">
</head>

<body>

<h2>📊 SALES REPORT</h2>

<button onclick="window.print()">🖨 Print Report</button>

<table>
<tr>
<th>ID</th>
<th>Customer</th>
<th>Payment</th>
<th>Total</th>
<th>Date</th>
</tr>

<?php while($s = $sales->fetch_assoc()) { ?>
<tr>
<td><?= $s['id'] ?></td>
<td><?= $s['customer_name'] ?></td>
<td><?= $s['payment_method'] ?></td>
<td><?= $s['total_amount'] ?></td>
<td><?= $s['sale_date'] ?></td>
</tr>
<?php } ?>

</table>

</body>
</html>
