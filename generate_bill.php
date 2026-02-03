<?php
require_once 'config/database.php';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $customer_id = !empty($_POST['customer_id']) ? intval($_POST['customer_id']) : 'NULL';
    $cart_data = json_decode($_POST['cart_data'], true);
    $subtotal = floatval($_POST['subtotal']);
    $discount = floatval($_POST['discount']);
    $tax = floatval($_POST['tax']);
    $grand_total = floatval($_POST['grand_total']);
    $payment_method = mysqli_real_escape_string($conn, $_POST['payment_method']);
    
    // Generate Bill Number
    $bill_number = 'BILL-' . date('Ymd') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
    
    // Calculate discount and tax amounts
    $discount_amount = ($subtotal * $discount) / 100;
    $after_discount = $subtotal - $discount_amount;
    $tax_amount = ($after_discount * $tax) / 100;
    
    // Insert Bill
    $customer_sql = $customer_id == 'NULL' ? 'NULL' : $customer_id;
    $query = "INSERT INTO bills (bill_number, customer_id, total_amount, discount, tax, grand_total, payment_method) 
              VALUES ('$bill_number', $customer_sql, $subtotal, $discount_amount, $tax_amount, $grand_total, '$payment_method')";
    
    if(mysqli_query($conn, $query)) {
        $bill_id = mysqli_insert_id($conn);
        
        // Insert Bill Items
        foreach($cart_data as $item) {
            $product_id = intval($item['id']);
            $quantity = intval($item['quantity']);
            $unit_price = floatval($item['price']);
            $total_price = $unit_price * $quantity;
            
            $item_query = "INSERT INTO bill_items (bill_id, product_id, quantity, unit_price, total_price) 
                          VALUES ($bill_id, $product_id, $quantity, $unit_price, $total_price)";
            mysqli_query($conn, $item_query);
            
            // Update Stock
            mysqli_query($conn, "UPDATE products SET stock = stock - $quantity WHERE id = $product_id");
        }
        
        // Redirect to print bill
        header("Location: bill_print.php?id=$bill_id&new=1");
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    header("Location: billing.php");
    exit;
}
?>