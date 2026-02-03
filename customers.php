<?php
include 'includes/header.php';

// Add Customer
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_customer'])) {
    $name = mysqli_real_escape_string($conn, $_POST['customer_name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    
    mysqli_query($conn, "INSERT INTO customers (customer_name, phone, email, address) VALUES ('$name', '$phone', '$email', '$address')");
    echo "<script>alert('Customer Added!'); window.location='customers.php';</script>";
}

// Delete Customer
if(isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM customers WHERE id = $id");
    echo "<script>alert('Customer Deleted!'); window.location='customers.php';</script>";
}

$customers = mysqli_query($conn, "SELECT * FROM customers ORDER BY id DESC");
?>

<div class="card">
    <h2>➕ Add New Customer</h2>
    <form method="POST">
        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px;">
            <div class="form-group">
                <label>Customer Name</label>
                <input type="text" name="customer_name" required>
            </div>
            <div class="form-group">
                <label>Phone</label>
                <input type="text" name="phone">
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email">
            </div>
            <div class="form-group">
                <label>Address</label>
                <input type="text" name="address">
            </div>
        </div>
        <button type="submit" name="add_customer" class="btn btn-success">💾 Add Customer</button>
    </form>
</div>

<div class="card">
    <h2>👥 All Customers</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Phone</th>
                <th>Email</th>
                <th>Address</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while($customer = mysqli_fetch_assoc($customers)): ?>
            <tr>
                <td><?php echo $customer['id']; ?></td>
                <td><?php echo $customer['customer_name']; ?></td>
                <td><?php echo $customer['phone']; ?></td>
                <td><?php echo $customer['email']; ?></td>
                <td><?php echo $customer['address']; ?></td>
                <td>
                    <a href="customers.php?delete=<?php echo $customer['id']; ?>" class="btn btn-danger" onclick="return confirmDelete()">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>