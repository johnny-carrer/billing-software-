<?php
include 'includes/header.php';

// Delete Product
if(isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM products WHERE id = $id");
    echo "<script>alert('Product Deleted!'); window.location='products.php';</script>";
}

// Get All Products
$products = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
?>

<div class="card">
    <h2>📦 Products Management</h2>
    <a href="add_product.php" class="btn btn-success">➕ Add New Product</a>
    
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Product Code</th>
                <th>Product Name</th>
                <th>Price (₹)</th>
                <th>Stock</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while($product = mysqli_fetch_assoc($products)): ?>
            <tr>
                <td><?php echo $product['id']; ?></td>
                <td><?php echo $product['product_code']; ?></td>
                <td><?php echo $product['product_name']; ?></td>
                <td>₹<?php echo number_format($product['price'], 2); ?></td>
                <td><?php echo $product['stock']; ?></td>
                <td>
                    <a href="edit_product.php?id=<?php echo $product['id']; ?>" class="btn btn-primary">Edit</a>
                    <a href="products.php?delete=<?php echo $product['id']; ?>" class="btn btn-danger" onclick="return confirmDelete('Delete this product?')">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>