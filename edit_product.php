<?php
include 'includes/header.php';

$id = intval($_GET['id']);
$product = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM products WHERE id = $id"));

if(!$product) {
    echo "<script>alert('Product not found!'); window.location='products.php';</script>";
    exit;
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_name = mysqli_real_escape_string($conn, $_POST['product_name']);
    $product_code = mysqli_real_escape_string($conn, $_POST['product_code']);
    $price = floatval($_POST['price']);
    $stock = intval($_POST['stock']);
    
    $query = "UPDATE products SET 
              product_name = '$product_name',
              product_code = '$product_code',
              price = $price,
              stock = $stock
              WHERE id = $id";
    
    if(mysqli_query($conn, $query)) {
        echo "<script>alert('Product Updated Successfully!'); window.location='products.php';</script>";
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}
?>

<div class="card">
    <h2>✏️ Edit Product</h2>
    
    <?php if(isset($error)): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <form method="POST">
        <div class="form-group">
            <label>Product Name</label>
            <input type="text" name="product_name" value="<?php echo $product['product_name']; ?>" required>
        </div>
        
        <div class="form-group">
            <label>Product Code</label>
            <input type="text" name="product_code" value="<?php echo $product['product_code']; ?>" required>
        </div>
        
        <div class="form-group">
            <label>Price (₹)</label>
            <input type="number" name="price" step="0.01" value="<?php echo $product['price']; ?>" required>
        </div>
        
        <div class="form-group">
            <label>Stock Quantity</label>
            <input type="number" name="stock" value="<?php echo $product['stock']; ?>" required>
        </div>
        
        <button type="submit" class="btn btn-success">💾 Update Product</button>
        <a href="products.php" class="btn btn-danger">❌ Cancel</a>
    </form>
</div>

<?php include 'includes/footer.php'; ?>