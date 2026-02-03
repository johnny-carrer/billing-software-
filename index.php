<?php
include 'includes/header.php';

// Get Statistics
$total_products = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM products"))['count'];
$total_bills = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM bills"))['count'];
$today_sales = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(grand_total), 0) as total FROM bills WHERE DATE(bill_date) = CURDATE()"))['total'];
$total_customers = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM customers"))['count'];

// Recent Bills
$recent_bills = mysqli_query($conn, "SELECT b.*, c.customer_name FROM bills b LEFT JOIN customers c ON b.customer_id = c.id ORDER BY b.bill_date DESC LIMIT 5");
?>

<div class="card">
    <h2>📊 Dashboard - Overview</h2>
    
    <div class="dashboard-cards">
        <div class="stat-card">
            <h3><?php echo $total_products; ?></h3>
            <p>📦 Total Products</p>
        </div>
        <div class="stat-card green">
            <h3><?php echo $total_bills; ?></h3>
            <p>🧾 Total Bills</p>
        </div>
        <div class="stat-card orange">
            <h3>₹<?php echo number_format($today_sales, 2); ?></h3>
            <p>💰 Today's Sales</p>
        </div>
        <div class="stat-card red">
            <h3><?php echo $total_customers; ?></h3>
            <p>👥 Total Customers</p>
        </div>
    </div>
</div>

<div class="card">
    <h2>📋 Recent Bills</h2>
    <table>
        <thead>
            <tr>
                <th>Bill No</th>
                <th>Customer</th>
                <th>Amount</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while($bill = mysqli_fetch_assoc($recent_bills)): ?>
            <tr>
                <td><?php echo $bill['bill_number']; ?></td>
                <td><?php echo $bill['customer_name'] ?? 'Walk-in Customer'; ?></td>
                <td>₹<?php echo number_format($bill['grand_total'], 2); ?></td>
                <td><?php echo date('d-M-Y h:i A', strtotime($bill['bill_date'])); ?></td>
                <td>
                    <a href="bill_print.php?id=<?php echo $bill['id']; ?>" class="btn btn-primary">View</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>