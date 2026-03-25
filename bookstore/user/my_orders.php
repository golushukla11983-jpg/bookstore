<?php
$page_title = "My Orders - BookVault";
include '../includes/header.php';
include '../includes/functions.php';

requireLogin();

$user_id = $_SESSION['user_id'];
$orders = $conn->query("SELECT * FROM orders WHERE user_id = $user_id ORDER BY created_at DESC");
?>

<div class="container">
    <h2 style="text-align: center; font-size: 2.5rem; margin: 2rem 0; color: #a78bfa;">My Orders</h2>
    
    <?php displayAlert(); ?>
    
    <?php if ($orders->num_rows > 0): ?>
    <div class="card">
        <table class="table">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Date</th>
                    <th>Total</th>
                    <th>Payment Status</th>
                    <th>Order Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($order = $orders->fetch_assoc()): ?>
                <tr>
                    <td><strong>#<?php echo $order['id']; ?></strong></td>
                    <td><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                    <td style="font-weight: 600; color: #7c3aed;">₹<?php echo number_format($order['total_amount']); ?></td>
                    <td>
                        <span style="background: <?php echo $order['payment_status'] == 'paid' ? 'rgba(16, 185, 129, 0.3)' : 'rgba(239, 68, 68, 0.3)'; ?>; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.85rem;">
                            <?php echo ucfirst($order['payment_status']); ?>
                        </span>
                    </td>
                    <td>
                        <span style="background: rgba(124, 58, 237, 0.3); padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.85rem;">
                            <?php echo ucfirst($order['order_status']); ?>
                        </span>
                    </td>
                    <td>
                        <a href="order_details.php?id=<?php echo $order['id']; ?>" class="btn btn-secondary" style="padding: 0.5rem 1rem;">
                            View Details
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
    <div class="card" style="text-align: center; padding: 4rem;">
        <div style="font-size: 5rem; margin-bottom: 1rem;">📦</div>
        <h3 style="color: #a78bfa; margin-bottom: 1rem;">No orders yet</h3>
        <p style="color: #9ca3af; margin-bottom: 2rem;">Start shopping to see your orders here!</p>
        <a href="../books.php" class="btn btn-primary">Browse Books</a>
    </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>