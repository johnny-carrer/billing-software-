<?php
include 'includes/header.php';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_name = mysqli_real_escape_string($conn, $_POST['product_name']);
    $product_code = mysqli_real_escape_string($conn, $_POST['product_code']);
    $price = floatval($_POST['price']);
    $stock = intval($_POST['stock']);
    
    $query = "INSERT INTO products (product_name, product_code, price, stock) 
              VALUES ('$product_name', '$product_code', $price, $stock)";
    
    if(mysqli_query($conn, $query)) {
        echo "<script>alert('Product Added Successfully!'); window.location='products.php';</script>";
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}
?>

<div class="card">
    <h2>➕ Add New Product</h2>
    
    <?php if(isset($error)): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <form method="POST">
        <div class="form-group">
            <label>Product Name</label>
            <input type="text" name="product_name" required placeholder="Enter product name">
        </div>
        
        <div class="form-group">
            <label>Product Code</label>
            <input type="text" name="product_code" required placeholder="Enter unique product code">
        </div>
        
        <div class="form-group">
            <label>Price (₹)</label>
            <input type="number" name="price" step="0.01" required placeholder="Enter price">
        </div>
        
        <div class="form-group">
            <label>Stock Quantity</label>
            <input type="number" name="stock" required placeholder="Enter stock quantity">
        </div>
        
        <button type="submit" class="btn btn-success">💾 Save Product</button>
        <a href="products.php" class="btn btn-danger">❌ Cancel</a>
    </form>
</div>

<?php include 'includes/footer.php'; ?>