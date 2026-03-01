<?php
include_once("db.php");

$sql = "SELECT * FROM products";
$result = mysqli_query($conn, $sql);

if(!$result){
    die("Query Failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
<title>View Products | Smart Inventory</title>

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
    background:#6366f1;
    color:white;
}

.low-stock{
    background:#fee2e2;
    color:#b91c1c;
    font-weight:bold;
}

a{
    padding:6px 10px;
    background:red;
    color:white;
    border-radius:4px;
    text-decoration:none;
}
</style>
</head>

<body>

<div class="header">
    <h2>Smart Inventory & Supply Chain Forecast System</h2>
    <a href="dashboard.php" style="color:white;">Dashboard</a>
</div>

<div class="container">
<h3>Product List</h3>

<table>
<tr>
    <th>S.No</th>
    <th>Product Name</th>
    <th>Category</th>
    <th>Brand</th>
    <th>Stock</th>
    <th>Reorder Level</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php
$sn = 1; // SERIAL NUMBER START

while($row = mysqli_fetch_assoc($result)){
    $low = ($row['quantity'] < $row['reorder_level']);

    echo "<tr class='".($low ? "low-stock" : "")."'>";
    echo "<td>".$sn."</td>";   // SERIAL NUMBER
    echo "<td>".$row['product_name']."</td>";
    echo "<td>".$row['category']."</td>";
    echo "<td>".$row['brand']."</td>";
    echo "<td>".$row['quantity']."</td>";
    echo "<td>".$row['reorder_level']."</td>";
    echo "<td>".($low ? "LOW STOCK ⚠️" : "OK")."</td>";
    echo "<td>
        <a href='delete_product.php?id=".$row['id']."' 
        onclick=\"return confirm('Delete this product?')\">Delete</a>
    </td>";
    echo "</tr>";

    $sn++; // INCREMENT
}
?>

</table>
</div>

</body>
</html>