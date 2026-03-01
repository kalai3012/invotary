<?php
include_once("db.php");

$success = "";

if (isset($_POST['add_product'])) {

    $name = $_POST['product_name'];
    $sku = $_POST['sku'];
    $category = $_POST['category'];
    $brand = $_POST['brand'];
    $cost = $_POST['cost_price'];
    $selling = $_POST['selling_price'];
    $gst = $_POST['gst'];
    $quantity = $_POST['quantity'];
    $reorder = $_POST['reorder_level'];
    $warehouse = $_POST['warehouse'];

    $sql = "INSERT INTO products 
    (product_name, sku, category, brand, cost_price, selling_price, gst, quantity, reorder_level, warehouse_location)
    VALUES 
    ('$name','$sku','$category','$brand','$cost','$selling','$gst','$quantity','$reorder','$warehouse')";

    if (mysqli_query($conn, $sql)) {
        $success = "Product added successfully!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Product | Smart Inventory System</title>

<style>
body{
    font-family:'Segoe UI';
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
    display:flex;
    justify-content:center;
    margin-top:40px;
}

.card{
    background:white;
    width:850px;
    padding:35px;
    border-radius:10px;
    box-shadow:0 10px 30px rgba(0,0,0,0.1);
}

.card h3{
    margin-bottom:20px;
    border-left:5px solid #6366f1;
    padding-left:10px;
}

.form-row{
    display:flex;
    gap:20px;
    margin-bottom:15px;
}

.form-group{
    flex:1;
    display:flex;
    flex-direction:column;
}

label{
    font-size:14px;
    margin-bottom:5px;
}

input, select{
    padding:9px;
    border:1px solid #ccc;
    border-radius:5px;
}

button{
    margin-top:20px;
    padding:13px;
    background:#6366f1;
    color:white;
    border:none;
    border-radius:6px;
    width:100%;
    cursor:pointer;
    font-size:16px;
}

.success{
    color:green;
    margin-bottom:15px;
    font-weight:500;
}
</style>
</head>

<body>

<div class="header">
    <h2>Smart Inventory & Supply Chain Forecast System</h2>
    <a href="dashboard.php" style="color:white;text-decoration:none;">Dashboard</a>
</div>

<div class="container">
<div class="card">

<h3>Add New Product (Company Level)</h3>

<?php if($success!=""){ ?>
<p class="success"><?php echo $success; ?></p>
<?php } ?>

<form method="POST">

<div class="form-row">
<div class="form-group">
<label>Product Name</label>
<input type="text" name="product_name" required>
</div>

<div class="form-group">
<label>SKU Code</label>
<input type="text" name="sku" required>
</div>
</div>

<div class="form-row">
<div class="form-group">
<label>Category</label>
<select name="category" required>
  <option value="">Select Category</option>
  <option value="Laptop">Laptop</option>
  <option value="Mobile">Mobile</option>
  <option value="Tablet">Tablet</option>
  <option value="Charger">Charger</option>
  <option value="Headphone">Headphone</option>
  <option value="Keyboard">Keyboard</option>
  <option value="Mouse">Mouse</option>
  <option value="Power Bank">Power Bank</option>
</select>
</div>

<div class="form-group">
<label>Brand</label>
<input type="text" name="brand" placeholder="Samsung / HP / Dell">
</div>
</div>

<div class="form-row">
<div class="form-group">
<label>Cost Price (₹)</label>
<input type="number" step="0.01" name="cost_price">
</div>

<div class="form-group">
<label>Selling Price (₹)</label>
<input type="number" step="0.01" name="selling_price">
</div>
</div>

<div class="form-row">
<div class="form-group">
<label>GST (%)</label>
<input type="number" step="0.01" name="gst">
</div>

<div class="form-group">
<label>Stock Quantity</label>
<input type="number" name="quantity">
</div>
</div>

<div class="form-row">
<div class="form-group">
<label>Reorder Level</label>
<input type="number" name="reorder_level">
</div>

<div class="form-group">
<label>Warehouse Location</label>
<input type="text" name="warehouse">
</div>
</div>

<button type="submit" name="add_product">+ Add Product</button>

</form>
</div>
</div>

</body>
</html>