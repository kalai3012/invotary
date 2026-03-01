<?php
include("config/db.php");

$sql = "SELECT sales.id, products.product_name, sales.quantity_sold, sales.sale_date
        FROM sales
        JOIN products ON sales.product_id = products.id
        ORDER BY sales.sale_date DESC";

$result = $conn->query($sql);
?>

<h2>Sales Report</h2>
<h3>🛒 Record Product Sale</h3>


<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Product</th>
    <th>Quantity Sold</th>
    <th>Date</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['product_name']; ?></td>
    <td><?php echo $row['quantity_sold']; ?></td>
    <td><?php echo $row['sale_date']; ?></td>
</tr>
<?php } ?>

</table>

<br>
<a href="dashboard.php">Back to Dashboard</a>
