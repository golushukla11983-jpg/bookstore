<?php
$page_title = "Order Details - BookVault";
include '../includes/header.php';
include '../includes/functions.php';

requireLogin();

$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$user_id = $_SESSION['user_id'];

// Fetch order details
$order_query = $conn->query("SELECT o.*, u.username, u.email, u.phone FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id = $order_id AND o.user_id = $user_id");

if ($order_query->num_rows == 0) {
    header('Location: my_orders.php');
    exit();
}

$order = $order_query->fetch_assoc();

// Fetch order items
$items = $conn->query("
    SELECT oi.*, b.title, b.author, b.category 
    FROM order_items oi 
    JOIN books b ON oi.book_id = b.id 
    WHERE oi.order_id = $order_id
");
?>

<div class="container">
    <h2 style="text-align: center; font-size: 2.5rem; margin: 2rem 0; color: #a78bfa;">Order Details</h2>
    
    <!-- Order Information -->
    <div class="card" style="margin-bottom: 2rem;">
        <div style="display: flex; justify-content: space-between; align-items: start; flex-wrap: wrap; gap: 2rem;">
            <div>
                <h3 style="color: #a78bfa; margin-bottom: 1rem;">Order #<?php echo $order['id']; ?></h3>
                <p style="color: #9ca3af; margin-bottom: 0.5rem;">
                    <strong>Order Date:</strong> <?php echo date('F d, Y - h:i A', strtotime($order['created_at'])); ?>
                </p>
                <p style="color: #9ca3af; margin-bottom: 0.5rem;">
                    <strong>Customer:</strong> <?php echo htmlspecialchars($order['username']); ?>
                </p>
                <p style="color: #9ca3af; margin-bottom: 0.5rem;">
                    <strong>Email:</strong> <?php echo htmlspecialchars($order['email']); ?>
                </p>
                <p style="color: #9ca3af;">
                    <strong>Phone:</strong> <?php echo htmlspecialchars($order['phone']); ?>
                </p>
            </div>
    </div>
</div>
    <!-- Shipping Address -->
    <div class="card" style="margin-bottom: 2rem;">
        <h3 style="color: #a78bfa; margin-bottom: 1rem;">Shipping Address</h3>
        <p style="color: #e5e7eb; line-height: 1.8;">
            <?php echo nl2br(htmlspecialchars($order['shipping_address'])); ?>
        </p>
    </div>
    
    <!-- Order Items -->
    <div class="card">
        <h3 style="color: #a78bfa; margin-bottom: 1.5rem;">Order Items</h3>
        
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
                            <strong style="color: #a78bfa; font-size: 1.1rem;"><?php echo htmlspecialchars($item['title']); ?></strong>
                            <br>
                            <span style="color: #9ca3af;">by <?php echo htmlspecialchars($item['author']); ?></span>
                        </div>
                    </td>
                    <td>
                        <span style="background: rgba(124, 58, 237, 0.3); padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.85rem;">
                            <?php echo htmlspecialchars($item['category']); ?>
                        </span>
                    </td>
                    <td style="font-weight: 600;">₹<?php echo number_format($item['price']); ?></td>
                    <td><?php echo $item['quantity']; ?></td>
                    <td style="font-weight: 600; color: #7c3aed;">₹<?php echo number_format($subtotal); ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        
        <!-- Order Summary -->
        <div style="margin-top: 2rem; padding-top: 2rem; border-top: 2px solid rgba(124, 58, 237, 0.3);">
            <div style="display: flex; justify-content: space-between; max-width: 400px; margin-left: auto;">
                <div>
                    <p style="margin-bottom: 1rem; font-size: 1.1rem;">Subtotal:</p>
                    <p style="margin-bottom: 1rem; font-size: 1.1rem;">Shipping:</p>
                    <p style="font-size: 1.5rem;"><strong>Total:</strong></p>
                </div>
                <div style="text-align: right;">
                    <p style="margin-bottom: 1rem; font-size: 1.1rem; font-weight: 600;">₹<?php echo number_format($total); ?></p>
                    <p style="margin-bottom: 1rem; font-size: 1.1rem; font-weight: 600; color: #10b981;">FREE</p>
                    <p style="font-size: 1.5rem; font-weight: 700; color: #7c3aed;">₹<?php echo number_format($order['total_amount']); ?></p>
                </div>
            </div>
        </div>
    </div>
    
    
    <!-- Action Buttons -->
    <div style="text-align: center; margin: 2rem 0;">
        <a href="my_orders.php" class="btn btn-secondary"> Back to Orders</a>
        <a href="../books.php" class="btn btn-primary" style="margin-left: 1rem;">Continue Shopping</a>
    </div>
</div>

<?php include '../includes/footer.php'; ?>