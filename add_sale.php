<?php
include_once("db.php");

// Handle sale submit
if(isset($_POST['add_sale'])){
    $product_id = $_POST['product_id'];
    $sale_qty   = $_POST['quantity'];

    // Get current stock
    $check = mysqli_query($conn, "SELECT quantity FROM products WHERE id='$product_id'");
    $row = mysqli_fetch_assoc($check);
    $current_stock = $row['quantity'];

    if($sale_qty > $current_stock){
        $error = "Not enough stock available!";
    } else {
        // Insert sale
        mysqli_query($conn, 
            "INSERT INTO sales (product_id, quantity) 
             VALUES ('$product_id','$sale_qty')"
        );

        // Update stock
        mysqli_query($conn, 
            "UPDATE products 
             SET quantity = quantity - $sale_qty 
             WHERE id='$product_id'"
        );

        $success = "Sale recorded and stock updated!";
    }
}

// Fetch products
$products = mysqli_query($conn, "SELECT * FROM products");
?>

<!DOCTYPE html>
<html>
<head>
<title>Record Sale | Smart Inventory</title>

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
    display:flex;
    justify-content:center;
    margin-top:40px;
}

.card{
    background:white;
    width:500px;
    padding:30px;
    border-radius:10px;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
}

.card h3{
    margin-bottom:20px;
    border-left:5px solid #6366f1;
    padding-left:10px;
}

select, input{
    width:100%;
    padding:10px;
    margin-bottom:15px;
    border-radius:5px;
    border:1px solid #ccc;
}

button{
    width:100%;
    padding:12px;
    background:#22c55e;
    color:white;
    border:none;
    border-radius:6px;
    cursor:pointer;
}

.msg-success{
    color:green;
    margin-bottom:10px;
}
.msg-error{
    color:red;
    margin-bottom:10px;
}
</style>
</head>

<body>

<div class="header">
    <h2>Smart Inventory & Supply Chain Forecast System</h2>
    <a href="dashboard.php" style="color:white;">Dashboard</a>
</div>

<div class="container">
<div class="card">

<h3>Record Sale</h3>

<?php if(!empty($success)) echo "<p class='msg-success'>$success</p>"; ?>
<?php if(!empty($error)) echo "<p class='msg-error'>$error</p>"; ?>

<form method="POST">

<label>Select Product</label>
<select name="product_id" required>
    <option value="">-- Select Product --</option>
    <?php while($p = mysqli_fetch_assoc($products)){ ?>
        <option value="<?php echo $p['id']; ?>">
            <?php echo $p['product_name']; ?> (Stock: <?php echo $p['quantity']; ?>)
        </option>
    <?php } ?>
</select>

<label>Sale Quantity</label>
<input type="number" name="quantity" required min="1">

<button type="submit" name="add_sale">
Record Sale
</button>

</form>

</div>
</div>

</body>
</html>