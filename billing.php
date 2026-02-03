<?php
include 'includes/header.php';

// Get Products
$products = mysqli_query($conn, "SELECT * FROM products WHERE stock > 0 ORDER BY product_name");

// Get Customers
$customers = mysqli_query($conn, "SELECT * FROM customers ORDER BY customer_name");
?>

<div class="card">
    <h2>🛒 Create New Bill</h2>
    
    <form id="billingForm" method="POST" action="generate_bill.php">
        
        <!-- Customer Selection -->
        <div class="form-group">
            <label>Select Customer (Optional)</label>
            <select name="customer_id" id="customer_id">
                <option value="">-- Walk-in Customer --</option>
                <?php while($customer = mysqli_fetch_assoc($customers)): ?>
                    <option value="<?php echo $customer['id']; ?>">
                        <?php echo $customer['customer_name']; ?> - <?php echo $customer['phone']; ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        
        <div class="billing-grid">
            <!-- Products List -->
            <div>
                <h3>📦 Available Products</h3>
                <input type="text" id="searchProduct" placeholder="🔍 Search product..." style="width:100%; padding:10px; margin-bottom:15px; border-radius:5px; border:2px solid #ddd;">
                
                <div class="product-list" id="productList">
                    <?php while($product = mysqli_fetch_assoc($products)): ?>
                    <div class="product-item" onclick="addToCart(<?php echo $product['id']; ?>, '<?php echo addslashes($product['product_name']); ?>', <?php echo $product['price']; ?>, <?php echo $product['stock']; ?>)">
                        <div>
                            <strong><?php echo $product['product_name']; ?></strong>
                            <br>
                            <small>Code: <?php echo $product['product_code']; ?> | Stock: <?php echo $product['stock']; ?></small>
                        </div>
                        <div>
                            <strong>₹<?php echo number_format($product['price'], 2); ?></strong>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>
            
            <!-- Cart -->
            <div>
                <h3>🛒 Cart Items</h3>
                <div id="cartItems">
                    <p style="text-align:center; color:#999;">Click products to add to cart</p>
                </div>
                
                <div class="cart-total">
                    <table style="width:100%; color:#fff;">
                        <tr>
                            <td>Subtotal:</td>
                            <td style="text-align:right;">₹<span id="subtotal">0.00</span></td>
                        </tr>
                        <tr>
                            <td>Discount (%):</td>
                            <td style="text-align:right;">
                                <input type="number" name="discount" id="discount" value="0" min="0" max="100" style="width:80px; padding:5px; text-align:right;" onchange="calculateTotal()">
                            </td>
                        </tr>
                        <tr>
                            <td>Tax (%):</td>
                            <td style="text-align:right;">
                                <input type="number" name="tax" id="tax" value="0" min="0" max="100" style="width:80px; padding:5px; text-align:right;" onchange="calculateTotal()">
                            </td>
                        </tr>
                        <tr>
                            <td><strong>GRAND TOTAL:</strong></td>
                            <td style="text-align:right;"><h3>₹<span id="grandTotal">0.00</span></h3></td>
                        </tr>
                    </table>
                </div>
                
                <div class="form-group" style="margin-top:20px;">
                    <label style="color:#fff;">Payment Method</label>
                    <select name="payment_method" required>
                        <option value="Cash">💵 Cash</option>
                        <option value="Card">💳 Card</option>
                        <option value="UPI">📱 UPI</option>
                        <option value="Net Banking">🏦 Net Banking</option>
                    </select>
                </div>
                
                <!-- Hidden inputs for cart data -->
                <input type="hidden" name="cart_data" id="cartData">
                <input type="hidden" name="subtotal" id="subtotalInput">
                <input type="hidden" name="grand_total" id="grandTotalInput">
                
                <button type="submit" class="btn btn-success" style="width:100%; padding:15px; font-size:18px;" onclick="return validateBill()">
                    🧾 Generate Bill
                </button>
            </div>
        </div>
    </form>
</div>

<script>
let cart = [];

function addToCart(id, name, price, stock) {
    // Check if product already in cart
    let existingItem = cart.find(item => item.id === id);
    
    if(existingItem) {
        if(existingItem.quantity < stock) {
            existingItem.quantity++;
        } else {
            alert('Not enough stock!');
            return;
        }
    } else {
        cart.push({
            id: id,
            name: name,
            price: price,
            quantity: 1,
            stock: stock
        });
    }
    
    renderCart();
}

function removeFromCart(id) {
    cart = cart.filter(item => item.id !== id);
    renderCart();
}

function updateQuantity(id, change) {
    let item = cart.find(item => item.id === id);
    if(item) {
        let newQty = item.quantity + change;
        if(newQty > 0 && newQty <= item.stock) {
            item.quantity = newQty;
            renderCart();
        } else if(newQty > item.stock) {
            alert('Not enough stock!');
        } else {
            removeFromCart(id);
        }
    }
}

function renderCart() {
    let cartHtml = '';
    let subtotal = 0;
    
    if(cart.length === 0) {
        cartHtml = '<p style="text-align:center; color:#999;">Click products to add to cart</p>';
    } else {
        cart.forEach(item => {
            let itemTotal = item.price * item.quantity;
            subtotal += itemTotal;
            
            cartHtml += `
                <div class="cart-item">
                    <div>
                        <strong>${item.name}</strong><br>
                        <small>₹${item.price.toFixed(2)} x ${item.quantity}</small>
                    </div>
                    <div>
                        <button type="button" class="btn btn-danger" style="padding:5px 10px;" onclick="updateQuantity(${item.id}, -1)">-</button>
                        <span style="padding:0 10px;">${item.quantity}</span>
                        <button type="button" class="btn btn-success" style="padding:5px 10px;" onclick="updateQuantity(${item.id}, 1)">+</button>
                        <strong style="margin-left:15px;">₹${itemTotal.toFixed(2)}</strong>
                        <button type="button" class="btn btn-danger" style="padding:5px 10px; margin-left:10px;" onclick="removeFromCart(${item.id})">✕</button>
                    </div>
                </div>
            `;
        });
    }
    
    document.getElementById('cartItems').innerHTML = cartHtml;
    document.getElementById('subtotal').textContent = subtotal.toFixed(2);
    
    calculateTotal();
}

function calculateTotal() {
    let subtotal = parseFloat(document.getElementById('subtotal').textContent);
    let discount = parseFloat(document.getElementById('discount').value) || 0;
    let tax = parseFloat(document.getElementById('tax').value) || 0;
    
    let discountAmount = (subtotal * discount) / 100;
    let afterDiscount = subtotal - discountAmount;
    let taxAmount = (afterDiscount * tax) / 100;
    let grandTotal = afterDiscount + taxAmount;
    
    document.getElementById('grandTotal').textContent = grandTotal.toFixed(2);
    
    // Update hidden inputs
    document.getElementById('cartData').value = JSON.stringify(cart);
    document.getElementById('subtotalInput').value = subtotal.toFixed(2);
    document.getElementById('grandTotalInput').value = grandTotal.toFixed(2);
}

function validateBill() {
    if(cart.length === 0) {
        alert('Please add products to cart!');
        return false;
    }
    return true;
}

// Search functionality
document.getElementById('searchProduct').addEventListener('input', function() {
    let search = this.value.toLowerCase();
    let products = document.querySelectorAll('.product-item');
    
    products.forEach(product => {
        let name = product.textContent.toLowerCase();
        if(name.includes(search)) {
            product.style.display = 'flex';
        } else {
            product.style.display = 'none';
        }
    });
});
</script>

<?php include 'includes/footer.php'; ?>