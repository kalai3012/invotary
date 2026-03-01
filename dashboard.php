<?php
include_once("db.php");

// Total products
$p = mysqli_query($conn, "SELECT COUNT(*) AS total FROM products");
$total_products = mysqli_fetch_assoc($p)['total'];

// Total stock
$s = mysqli_query($conn, "SELECT SUM(quantity) AS stock FROM products");
$total_stock = mysqli_fetch_assoc($s)['stock'] ?? 0;

// Low stock count
$l = mysqli_query($conn, "SELECT COUNT(*) AS low FROM products WHERE quantity < reorder_level");
$low_stock = mysqli_fetch_assoc($l)['low'];

// Total sales
$t = mysqli_query($conn, "SELECT SUM(quantity) AS sold FROM sales");
$total_sales = mysqli_fetch_assoc($t)['sold'] ?? 0;
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard | Smart Inventory</title>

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
    align-items:center;
}

.container{
    padding:30px;
}

/* CARDS */
.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit, minmax(220px, 1fr));
    gap:20px;
    margin-bottom:30px;
}

.card{
    background:white;
    padding:25px;
    border-radius:12px;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
}

.card h3{
    font-size:14px;
    color:#64748b;
    margin-bottom:10px;
}

.card p{
    font-size:28px;
    font-weight:bold;
}

.blue{ border-left:6px solid #3b82f6; }
.green{ border-left:6px solid #22c55e; }
.red{ border-left:6px solid #ef4444; }
.purple{ border-left:6px solid #8b5cf6; }

/* MENU */
.menu{
    display:flex;
    gap:20px;
    flex-wrap:wrap;
    justify-content:center;
}

.menu a{
    width:140px;
    height:140px;
    border-radius:50%;
    background:#6366f1;
    color:white;
    display:flex;
    align-items:center;
    justify-content:center;
    text-align:center;
    text-decoration:none;
    font-weight:bold;
    transition:0.3s;
}

.menu a:hover{
    transform:scale(1.08);
}
</style>
</head>

<body>

<div class="header">
    <h2>Smart Inventory & Supply Chain Forecast System</h2>
    <a href="logout.php" style="color:white;">Logout</a>
</div>

<div class="container">

<!-- SUMMARY CARDS -->
<div class="cards">
    <div class="card blue">
        <h3>Total Products</h3>
        <p><?php echo $total_products; ?></p>
    </div>

    <div class="card green">
        <h3>Total Stock</h3>
        <p><?php echo $total_stock; ?></p>
    </div>

    <div class="card red">
        <h3>Low Stock Items</h3>
        <p><?php echo $low_stock; ?></p>
    </div>

    <div class="card purple">
        <h3>Total Sales</h3>
        <p><?php echo $total_sales; ?></p>
    </div>
</div>

<!-- MENU BUTTONS -->
<div class="menu">
    <a href="add_product.php">Add Product</a>
    <a href="view_products.php">View Products</a>
    <a href="add_sale.php">Record Sale</a>
    <a href="forecast.php">Forecast</a>
</div>

</div>

</body>
</html>