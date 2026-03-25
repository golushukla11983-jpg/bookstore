<?php
$page_title = "Order Details - Admin - BookVault";
include '../includes/header.php';
include '../includes/functions.php';

requireAdmin();

$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Fetch order details
$order_query = $conn->query("SELECT o.*, u.username, u.email, u.phone, u.address FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id = $order_id");

if ($order_query->num_rows == 0) {
    showAlert('Order not found', 'danger');
    header('Location: manage_orders.php');
    exit();
}

$order = $order_query->fetch_assoc();

// Fetch order items
$items = $conn->query("
    SELECT oi.*, b.title, b.author, b.category, b.isbn 
    FROM order_items oi 
    JOIN books b ON oi.book_id = b.id 
    WHERE oi.order_id = $order_id
");

// Update order status
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $new_status = clean($_POST['order_status']);
    $conn->query("UPDATE orders SET order_status = '$new_status' WHERE id = $order_id");
    showAlert('Order status updated successfully!', 'success');
    header('Location: order_details.php?id=' . $order_id);
    exit();
}

// Update payment status
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_payment'])) {
    $payment_status = clean($_POST['payment_status']);
    $conn->query("UPDATE orders SET payment_status = '$payment_status' WHERE id = $order_id");
    showAlert('Payment status updated successfully!', 'success');
    header('Location: order_details.php?id=' . $order_id);
    exit();
}
?>

<style>
body {
    background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
    color: #ffffff;
}

.container {
    max-width: 1200px;
}

.card {
    background: rgba(26, 26, 46, 0.8);
    border: 1px solid rgba(124, 58, 237, 0.3);
    backdrop-filter: blur(10px);
}

.table {
    background: transparent;
}

.table thead {
    background: linear-gradient(90deg, #7c3aed 0%, #5b21b6 100%);
}

.table thead th {
    color: #ffffff;
    font-weight: 600;
    padding: 1rem;
    border: none;
}

.table tbody tr {
    border-bottom: 1px solid rgba(124, 58, 237, 0.2);
}

.table tbody tr:hover {
    background: rgba(124, 58, 237, 0.1);
}

.table tbody td {
    color: #e5e7eb;
    padding: 1rem;
    vertical-align: middle;
}
</style>

<div class="container">
    <h2 style="text-align: center; font-size: 2.5rem; margin: 2rem 0; color: #a78bfa;">Order Details - Admin</h2>
    
    <?php displayAlert(); ?>
    
    <div style="display: flex; justify-content: space-between; margin-bottom: 2rem;">
        <a href="manage_orders.php" class="btn btn-secondary" style="border: 2px solid #7c3aed; color: #a78bfa;"> Back to Orders</a>
        <a href="index.php" class="btn btn-primary" style="background: linear-gradient(135deg, #7c3aed 0%, #5b21b6 100%);">Admin Dashboard</a>
    </div>
    
    <!-- Order Information -->
    <div class="card" style="margin-bottom: 2rem;">
        <div style="display: flex; justify-content: space-between; align-items: start; flex-wrap: wrap; gap: 2rem;">
            <div>
                <h3 style="color: #a78bfa; margin-bottom: 1rem;"> Order #<?php echo $order['id']; ?></h3>
                <p style="color: #9ca3af; margin-bottom: 0.5rem;">
                    <strong style="color: #e5e7eb;">Order Date:</strong> <?php echo date('F d, Y - h:i A', strtotime($order['created_at'])); ?>
                </p>
                <p style="color: #9ca3af; margin-bottom: 0.5rem;">
                    <strong style="color: #e5e7eb;">Customer:</strong> <?php echo htmlspecialchars($order['username']); ?>
                </p>
                <p style="color: #9ca3af; margin-bottom: 0.5rem;">
                    <strong style="color: #e5e7eb;">Email:</strong> <?php echo htmlspecialchars($order['email']); ?>
                </p>
                <p style="color: #9ca3af;">
                    <strong style="color: #e5e7eb;">Phone:</strong> <?php echo htmlspecialchars($order['phone']); ?>
                </p>
            </div>
            
            <div style="text-align: right;">
                <p style="margin-bottom: 1rem;">
                    <span style="background: <?php echo $order['payment_status'] == 'paid' ? 'rgba(16, 185, 129, 0.2)' : 'rgba(239, 68, 68, 0.2)'; ?>; padding: 0.5rem 1rem; border-radius: 20px; font-size: 0.9rem; color: <?php echo $order['payment_status'] == 'paid' ? '#10b981' : '#ef4444'; ?>; border: 1px solid <?php echo $order['payment_status'] == 'paid' ? '#10b981' : '#ef4444'; ?>; font-weight: 600; display: inline-block;">
                        Payment: <?php echo ucfirst($order['payment_status']); ?>
                    </span>
                </p>
                <p style="margin-bottom: 0;">
                    <span style="background: rgba(124, 58, 237, 0.3); padding: 0.5rem 1rem; border-radius: 20px; font-size: 0.9rem; color: #a78bfa; border: 1px solid #7c3aed; font-weight: 600; display: inline-block;">
                        Status: <?php echo ucfirst($order['order_status']); ?>
                    </span>
                </p>
            </div>
        </div>
    </div>
    
    <!-- Status Management -->
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 2rem;">
        
        <!-- Payment Status -->
        <div class="card">
            <h3 style="color: #a78bfa; margin-bottom: 1.5rem;"> Payment Status</h3>
            <form method="POST" action="">
                <div class="form-group">
                    <label for="payment_status" style="color: #e5e7eb;">Current Payment Status</label>
                    <select name="payment_status" id="payment_status" class="form-control" required style="background: rgba(26, 26, 46, 0.6); border: 1px solid #7c3aed; color: #ffffff;">
                        <option value="pending" <?php echo $order['payment_status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                        <option value="paid" <?php echo $order['payment_status'] == 'paid' ? 'selected' : ''; ?>>Paid</option>
                        <option value="failed" <?php echo $order['payment_status'] == 'failed' ? 'selected' : ''; ?>>Failed</option>
                    </select>
                </div>
                <button type="submit" name="update_payment" class="btn btn-primary" style="width: 100%; background: linear-gradient(135deg, #7c3aed 0%, #5b21b6 100%);">
                    Update Payment Status
                </button>
            </form>
        </div>
    </div>
    
    <!-- Shipping Address -->
    <div class="card" style="margin-bottom: 2rem;">
        <h3 style="color: #a78bfa; margin-bottom: 1rem;">📍 Shipping Address</h3>
        <div style="background: rgba(124, 58, 237, 0.1); padding: 1.5rem; border-radius: 8px; border-left: 4px solid #7c3aed;">
            <p style="color: #e5e7eb; line-height: 1.8;">
                <?php echo nl2br(htmlspecialchars($order['shipping_address'])); ?>
            </p>
        </div>
    </div>
    
    <!-- Order Items -->
    <div class="card">
        <h3 style="color: #a78bfa; margin-bottom: 1.5rem;"> Order Items</h3>
        
        <table class="table">
            <thead>
                <tr>
                    <th>Book</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $total = 0;
                while ($item = $items->fetch_assoc()): 
                    $subtotal = $item['price'] * $item['quantity'];
                    $total += $subtotal;
                ?>
                <tr>
                    <td>
                        <div>
                            <strong style="color: #ffffff; font-size: 1.1rem;"><?php echo htmlspecialchars($item['title']); ?></strong>
                            <br>
                            <span style="color: #9ca3af;">by <?php echo htmlspecialchars($item['author']); ?></span>
                        </div>
                    </td>
                    <td>
                        <span style="background: rgba(124, 58, 237, 0.3); padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.85rem; color: #a78bfa; border: 1px solid #7c3aed;">
                            <?php echo htmlspecialchars($item['category']); ?>
                        </span>
                    </td>
                    <td style="font-weight: 600; color: #e5e7eb;">₹<?php echo number_format($item['price']); ?></td>
                    <td style="text-align: center; color: #ffffff;"><?php echo $item['quantity']; ?></td>
                    <td style="font-weight: 600; color: #a78bfa;">₹<?php echo number_format($subtotal); ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        
        <!-- Order Summary -->
        <div style="margin-top: 2rem; padding-top: 2rem; border-top: 2px solid rgba(124, 58, 237, 0.3);">
            <div style="display: flex; justify-content: space-between; max-width: 400px; margin-left: auto;">
                <div>
                    <p style="margin-bottom: 1rem; font-size: 1.1rem; color: #e5e7eb;">Subtotal:</p>
                    <p style="margin-bottom: 1rem; font-size: 1.1rem; color: #e5e7eb;">Shipping:</p>
                    <p style="font-size: 1.5rem; color: #ffffff;"><strong>Total:</strong></p>
                </div>
                <div style="text-align: right;">
                    <p style="margin-bottom: 1rem; font-size: 1.1rem; font-weight: 600; color: #e5e7eb;">₹<?php echo number_format($total); ?></p>
                    <p style="margin-bottom: 1rem; font-size: 1.1rem; font-weight: 600; color: #10b981;">FREE</p>
                    <p style="font-size: 1.5rem; font-weight: 700; color: #a78bfa;">₹<?php echo number_format($order['total_amount']); ?></p>
                </div>
            </div>
        </div>
    </div>
    
        <?php if ($order['order_status'] == 'cancelled'): ?>
        <div style="text-align: center; padding: 1rem; background: rgba(239, 68, 68, 0.2); border-radius: 8px; margin-top: 1rem; border: 1px solid #ef4444;">
            <p style="color: #ef4444; font-size: 1.1rem; font-weight: 600;"> This order has been cancelled</p>
        </div>
        <?php endif; ?>
    </div>
    
    <!-- Action Buttons -->
    <div style="text-align: center; margin: 2rem 0;">
        <a href="manage_orders.php" class="btn btn-secondary" style="border: 2px solid #7c3aed; color: #a78bfa;"> Back to All Orders</a>
    </div>
</div>

<style>
@media print {
    .navbar, .btn, form { display: none !important; }
    .card { border: 1px solid #000 !important; background: white !important; }
    body { background: white !important; color: #000 !important; }
}
</style>

<?php include '../includes/footer.php'; ?>