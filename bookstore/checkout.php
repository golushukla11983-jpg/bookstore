<?php
$page_title = "Checkout - BookVault";
include 'includes/header.php';
include 'includes/functions.php';

requireLogin();

$user_id = $_SESSION['user_id'];

// Fetch cart items
$cart_items = $conn->query("
    SELECT c.*, b.title, b.price, b.stock 
    FROM cart c 
    JOIN books b ON c.book_id = b.id 
    WHERE c.user_id = $user_id
");

if ($cart_items->num_rows == 0) {
    header('Location: cart.php');
    exit();
}

// Get user details
$user = $conn->query("SELECT * FROM users WHERE id = $user_id")->fetch_assoc();

$total = 0;
$items = [];
while ($item = $cart_items->fetch_assoc()) {
    $total += $item['price'] * $item['quantity'];
    $items[] = $item;
}

// Process order
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $shipping_address = clean($_POST['shipping_address']);
    
    // Create order
    $stmt = $conn->prepare("INSERT INTO orders (user_id, total_amount, shipping_address) VALUES (?, ?, ?)");
    $stmt->bind_param("ids", $user_id, $total, $shipping_address);
    $stmt->execute();
    $order_id = $stmt->insert_id;
    
    // Add order items
    foreach ($items as $item) {
        $conn->query("INSERT INTO order_items (order_id, book_id, quantity, price) VALUES ($order_id, {$item['book_id']}, {$item['quantity']}, {$item['price']})");
        // Update stock
        $conn->query("UPDATE books SET stock = stock - {$item['quantity']} WHERE id = {$item['book_id']}");
    }
    
    // Clear cart
    $conn->query("DELETE FROM cart WHERE user_id = $user_id");
    
    // Redirect to payment
    $_SESSION['order_id'] = $order_id;
    header('Location: payment.php');
    exit();
}
?>

<div class="container">
    <h2 style="text-align: center; font-size: 2.5rem; margin: 2rem 0; color: #a78bfa;">Checkout</h2>
    
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
        <!-- Shipping Information -->
        <div class="card">
            <h3 style="color: #a78bfa; margin-bottom: 1.5rem;">Shipping Information</h3>
            
            <form method="POST" action="" id="checkoutForm">
                <div class="form-group">
                    <label for="full_name">Full Name</label>
                    <input type="text" id="full_name" class="form-control" value="<?php echo htmlspecialchars($user['full_name']); ?>" readonly>
                </div>
                
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" readonly>
                </div>
                
                <div class="form-group">
                    <label for="phone">Phone</label>
                    <input type="tel" id="phone" class="form-control" value="<?php echo htmlspecialchars($user['phone']); ?>" readonly>
                </div>
                
                <div class="form-group">
                    <label for="shipping_address">Shipping Address</label>
                    <textarea id="shipping_address" name="shipping_address" class="form-control" rows="4" required><?php echo htmlspecialchars($user['address']); ?></textarea>
                </div>
            </form>
        </div>
        
        <!-- Order Summary -->
        <div>
            <div class="card">
                <h3 style="color: #a78bfa; margin-bottom: 1.5rem;">Order Summary</h3>
                
                <div style="max-height: 300px; overflow-y: auto;">
                    <?php foreach ($items as $item): ?>
                    <div style="display: flex; justify-content: space-between; padding: 1rem 0; border-bottom: 1px solid rgba(124, 58, 237, 0.2);">
                        <div>
                            <strong style="color: #e5e7eb;"><?php echo htmlspecialchars($item['title']); ?></strong>
                            <br>
                            <span style="color: #9ca3af; font-size: 0.9rem;">Qty: <?php echo $item['quantity']; ?></span>
                        </div>
                        <span style="color: #7c3aed; font-weight: 600;">₹<?php echo number_format($item['price'] * $item['quantity']); ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <div style="margin-top: 2rem; padding-top: 2rem; border-top: 2px solid rgba(124, 58, 237, 0.3);">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 1rem;">
                        <span>Subtotal:</span>
                        <span style="font-weight: 600;">₹<?php echo number_format($total); ?></span>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 1rem;">
                        <span>Shipping:</span>
                        <span style="font-weight: 600; color: #10b981;">FREE</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; font-size: 1.5rem; color: #7c3aed;">
                        <strong>Total:</strong>
                        <strong>₹<?php echo number_format($total); ?></strong>
                    </div>
                </div>
                
                <button type="submit" form="checkoutForm" class="btn btn-primary" style="width: 100%; margin-top: 2rem; padding: 1rem; font-size: 1.1rem;">
                    Proceed to Payment 
                </button>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>