<?php
$page_title = "Admin Dashboard - BookVault";
include '../includes/header.php';
include '../includes/functions.php';

requireAdmin();

// Get statistics
$total_books = $conn->query("SELECT COUNT(*) as count FROM books")->fetch_assoc()['count'];
$total_users = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'user'")->fetch_assoc()['count'];
$total_orders = $conn->query("SELECT COUNT(*) as count FROM orders")->fetch_assoc()['count'];
$total_revenue = $conn->query("SELECT SUM(total_amount) as total FROM orders WHERE payment_status = 'paid'")->fetch_assoc()['total'] ?? 0;

// Recent orders
$recent_orders = $conn->query("SELECT o.*, u.username FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC LIMIT 5");
?>

<div class="container">
    <h2 style="text-align: center; font-size: 2.5rem; margin: 2rem 0; color: #a78bfa;">Admin Dashboard</h2>
    
    <!-- Statistics -->
    <div class="dashboard-grid">
        <div class="stat-card">
            <div style="font-size: 3rem;">📚</div>
            <div class="stat-value"><?php echo $total_books; ?></div>
            <div class="stat-label">Total Books</div>
        </div>
        
        <div class="stat-card">
            <div style="font-size: 3rem;">👥</div>
            <div class="stat-value"><?php echo $total_users; ?></div>
            <div class="stat-label">Total Users</div>
        </div>
        
        <div class="stat-card">
            <div style="font-size: 3rem;">📦</div>
            <div class="stat-value"><?php echo $total_orders; ?></div>
            <div class="stat-label">Total Orders</div>
        </div>
        
        <div class="stat-card">
            <div style="font-size: 3rem;">💰</div>
<div class="stat-value">₹<?php echo number_format($total_revenue); ?></div>            <div class="stat-label">Total Revenue</div>
        </div>
    </div>
    
    <!-- Quick Actions -->
    <div class="card" style="margin: 2rem 0;">
        <h3 style="color: #fdfcfe; margin-bottom: 1.5rem;">Quick Actions</h3>
        <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
            <a href="manage_books.php" class="btn btn-primary">📚 Manage Books</a>
            <a href="manage_orders.php" class="btn btn-primary">📦 Manage Orders</a>
            <a href="manage_users.php" class="btn btn-primary">👥 Manage Users</a>
        </div>
    </div>
    
    <!-- Recent Orders -->
    <div class="card">
        <h3 style="color: #f0eff4; margin-bottom: 1.5rem;">Recent Orders</h3>
        
        <?php if ($recent_orders->num_rows > 0): ?>
        <table class="table">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Date</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($order = $recent_orders->fetch_assoc()): ?>
                <tr>
                    <td><strong>#<?php echo $order['id']; ?></strong></td>
                    <td><?php echo htmlspecialchars($order['username']); ?></td>
                    <td><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                    <td style="font-weight: 600; color: #f7f5fb;">₹<?php echo number_format($order['total_amount']); ?></td>
                    <td>
                        <span style="background: rgba(124, 58, 237, 0.3); padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.85rem;">
                            <?php echo ucfirst($order['order_status']); ?>
                        </span>
                    </td>
                    <td>
                        <a href="manage_orders.php?id=<?php echo $order['id']; ?>" class="btn btn-secondary" style="padding: 0.5rem 1rem;">
                            View
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <?php else: ?>
        <p style="text-align: center; color: #9ca3af; padding: 2rem;">No orders yet</p>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>