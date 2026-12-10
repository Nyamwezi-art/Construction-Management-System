<?php
include('../config/db.php');

$sales = $conn->query("
SELECT DATE(sale_date) as day, SUM(total_amount) as total
FROM sales
GROUP BY DATE(sale_date)
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Charts</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<link rel="stylesheet" href="../assets/css/app-theme.css">
</head>

<body>

<h2>📊 Sales Chart</h2>

<canvas id="chart"></canvas>

<script>
let ctx = document.getElementById('chart');

new Chart(ctx, {
type: 'bar',
data: {
labels: [
<?php while($s = $sales->fetch_assoc()) {
echo "'".$s['day']."',";
} ?>
],
datasets: [{
label: 'Sales',
data: [
<?php
$sales = $conn->query("
SELECT DATE(sale_date) as day, SUM(total_amount) as total
FROM sales
GROUP BY DATE(sale_date)
");

while($s = $sales->fetch_assoc()) {
echo $s['total'].",";
}
?>
],
backgroundColor: 'green'
}]
}
});
</script>

</body>
</html>
