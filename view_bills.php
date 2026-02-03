<?php
include 'includes/header.php';

// Date Filter
$where = "";
if(isset($_GET['date_from']) && isset($_GET['date_to'])) {
    $date_from = $_GET['date_from'];
    $date_to = $_GET['date_to'];
    $where = "WHERE DATE(bill_date) BETWEEN '$date_from' AND '$date_to'";
}

// Get Bills
$bills = mysqli_query($conn, "
    SELECT b.*, c.customer_name 
    FROM bills b 
    LEFT JOIN customers c ON b.customer_id = c.id 
    $where
    ORDER BY b.bill_date DESC
");

// Calculate Total
$total_result = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(grand_total) as total FROM bills $where"));
$total_sales = $total_result['total'] ?? 0;
?>

<div class="card">
    <h2>📋 All Bills</h2>
    
    <!-- Date Filter -->
    <form method="GET" style="margin-bottom: 20px; display: flex; gap: 15px; align-items: center;">
        <div class="form-group" style="margin: 0;">
            <label>From Date</label>
            <input type="date" name="date_from" value="<?php echo $_GET['date_from'] ?? ''; ?>">
        </div>
        <div class="form-group" style="margin: 0;">
            <label>To Date</label>
            <input type="date" name="date_to" value="<?php echo $_GET['date_to'] ?? ''; ?>">
        </div>
        <button type="submit" class="btn btn-primary">🔍 Filter</button>
        <a href="view_bills.php" class="btn btn-danger">✕ Clear</a>
    </form>
    
    <div style="background: #27ae60; color: #fff; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
        <strong>Total Sales: ₹<?php echo number_format($total_sales, 2); ?></strong>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>Bill No</th>
                <th>Customer</th>
                <th>Amount</th>
                <th>Payment</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while($bill = mysqli_fetch_assoc($bills)): ?>
            <tr>
                <td><?php echo $bill['bill_number']; ?></td>
                <td><?php echo $bill['customer_name'] ?? 'Walk-in'; ?></td>
                <td>₹<?php echo number_format($bill['grand_total'], 2); ?></td>
                <td><?php echo $bill['payment_method']; ?></td>
                <td><?php echo date('d-M-Y h:i A', strtotime($bill['bill_date'])); ?></td>
                <td>
                    <a href="bill_print.php?id=<?php echo $bill['id']; ?>" class="btn btn-primary">👁️ View</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>