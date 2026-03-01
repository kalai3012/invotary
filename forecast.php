<?php
include_once("db.php");

// Get product-wise sales
$sql = "
SELECT 
    p.product_name,
    SUM(s.quantity) AS total_sold,
    COUNT(s.id) AS sale_count
FROM products p
LEFT JOIN sales s ON p.id = s.product_id
GROUP BY p.id
";

$result = mysqli_query($conn, $sql);

if(!$result){
    die("Query Failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Demand Forecast | Smart Inventory</title>

<style>
body{
    font-family:Segoe UI;
    background:#f4f6f9;
}

.header{
    background:#1e293b;
    color:white;
    padding:18px 40px;
    display:flex;
    justify-content:space-between;
}

.container{
    padding:30px;
}

table{
    width:100%;
    border-collapse:collapse;
    background:white;
    box-shadow:0 10px 20px rgba(0,0,0,0.1);
}

th, td{
    padding:12px;
    border-bottom:1px solid #ddd;
    text-align:center;
}

th{
    background:#0ea5e9;
    color:white;
}

.forecast{
    background:#dcfce7;
    color:#166534;
    font-weight:bold;
}
</style>
</head>

<body>

<div class="header">
    <h2>Demand Forecast</h2>
    <a href="dashboard.php" style="color:white;">Dashboard</a>
</div>

<div class="container">
<h3>Product-wise Demand Forecast</h3>

<table>
<tr>
    <th>Product Name</th>
    <th>Total Sales</th>
    <th>No. of Sales</th>
    <th>Average Demand</th>
    <th>Forecasted Demand</th>
</tr>

<?php
while($row = mysqli_fetch_assoc($result)){
    $total = $row['total_sold'] ?? 0;
    $count = $row['sale_count'] ?? 0;

    $average = ($count > 0) ? round($total / $count) : 0;

    // Simple forecast = average demand
    $forecast = $average;

    echo "<tr>";
    echo "<td>".$row['product_name']."</td>";
    echo "<td>".$total."</td>";
    echo "<td>".$count."</td>";
    echo "<td>".$average."</td>";
    echo "<td class='forecast'>".$forecast."</td>";
    echo "</tr>";
}
?>

</table>

</div>

</body>
</html>