<?php
require_once 'config/database.php';

$bill_id = intval($_GET['id']);
$is_new = isset($_GET['new']);

// Get Bill Details
$bill = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT b.*, c.customer_name, c.phone, c.address 
    FROM bills b 
    LEFT JOIN customers c ON b.customer_id = c.id 
    WHERE b.id = $bill_id
"));

if(!$bill) {
    echo "Bill not found!";
    exit;
}

// Get Bill Items
$items = mysqli_query($conn, "
    SELECT bi.*, p.product_name, p.product_code 
    FROM bill_items bi 
    JOIN products p ON bi.product_id = p.id 
    WHERE bi.bill_id = $bill_id
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bill - <?php echo $bill['bill_number']; ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Courier New', monospace;
            background: #f5f5f5;
            padding: 20px;
        }
        
        .bill-container {
            max-width: 400px;
            margin: 0 auto;
            background: #fff;
            padding: 30px;
            border: 2px dashed #333;
        }
        
        .header {
            text-align: center;
            border-bottom: 2px dashed #333;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }
        
        .header h1 {
            font-size: 24px;
            margin-bottom: 5px;
        }
        
        .header p {
            font-size: 12px;
            color: #666;
        }
        
        .bill-info {
            margin-bottom: 20px;
            font-size: 14px;
        }
        
        .bill-info p {
            margin-bottom: 5px;
        }
        
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 14px;
        }
        
        .items-table th,
        .items-table td {
            padding: 8px;
            text-align: left;
            border-bottom: 1px dashed #ccc;
        }
        
        .items-table th {
            background: #333;
            color: #fff;
        }
        
        .items-table td:last-child,
        .items-table th:last-child {
            text-align: right;
        }
        
        .totals {
            border-top: 2px dashed #333;
            padding-top: 15px;
            font-size: 14px;
        }
        
        .totals .row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
        }
        
        .totals .grand-total {
            font-size: 20px;
            font-weight: bold;
            border-top: 2px solid #333;
            padding-top: 10px;
            margin-top: 10px;
        }
        
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px dashed #333;
        }
        
        .footer p {
            font-size: 12px;
            color: #666;
        }
        
        .btn-group {
            text-align: center;
            margin-top: 20px;
        }
        
        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            margin: 5px;
        }
        
        .btn-primary {
            background: #3498db;
            color: #fff;
        }
        
        .btn-success {
            background: #27ae60;
            color: #fff;
        }
        
        @media print {
            .btn-group {
                display: none;
            }
            
            body {
                background: #fff;
                padding: 0;
            }
            
            .bill-container {
                border: none;
                max-width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="bill-container">
        <div class="header">
            <h1>🏪 MY STORE</h1>
            <p>123 Main Street, City - 600001</p>
            <p>Phone: 9876543210 | GST: 33XXXXX1234X1ZX</p>
        </div>
        
        <div class="bill-info">
            <p><strong>Bill No:</strong> <?php echo $bill['bill_number']; ?></p>
            <p><strong>Date:</strong> <?php echo date('d-M-Y h:i A', strtotime($bill['bill_date'])); ?></p>
            <p><strong>Customer:</strong> <?php echo $bill['customer_name'] ?? 'Walk-in Customer'; ?></p>
            <?php if($bill['phone']): ?>
                <p><strong>Phone:</strong> <?php echo $bill['phone']; ?></p>
            <?php endif; ?>
            <p><strong>Payment:</strong> <?php echo $bill['payment_method']; ?></p>
        </div>
        
        <table class="items-table">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Qty</th>
                    <th>Rate</th>
                    <th>Amount</th>
                </tr>
            </thead>
            <tbody>
                <?php while($item = mysqli_fetch_assoc($items)): ?>
                <tr>
                    <td><?php echo $item['product_name']; ?></td>
                    <td><?php echo $item['quantity']; ?></td>
                    <td>₹<?php echo number_format($item['unit_price'], 2); ?></td>
                    <td>₹<?php echo number_format($item['total_price'], 2); ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        
        <div class="totals">
            <div class="row">
                <span>Subtotal:</span>
                <span>₹<?php echo number_format($bill['total_amount'], 2); ?></span>
            </div>
            <?php if($bill['discount'] > 0): ?>
            <div class="row">
                <span>Discount:</span>
                <span>-₹<?php echo number_format($bill['discount'], 2); ?></span>
            </div>
            <?php endif; ?>
            <?php if($bill['tax'] > 0): ?>
            <div class="row">
                <span>Tax:</span>
                <span>+₹<?php echo number_format($bill['tax'], 2); ?></span>
            </div>
            <?php endif; ?>
            <div class="row grand-total">
                <span>GRAND TOTAL:</span>
                <span>₹<?php echo number_format($bill['grand_total'], 2); ?></span>
            </div>
        </div>
        
        <div class="footer">
            <p>Thank you for shopping with us!</p>
            <p>Visit Again 😊</p>
        </div>
    </div>
    
    <div class="btn-group">
        <button class="btn btn-primary" onclick="window.print()">🖨️ Print Bill</button>
        <a href="billing.php" class="btn btn-success">➕ New Bill</a>
        <a href="index.php" class="btn btn-primary">🏠 Dashboard</a>
    </div>
    
    <?php if($is_new): ?>
    <script>
        // Auto print for new bills
        // window.print();
    </script>
    <?php endif; ?>
</body>
</html>