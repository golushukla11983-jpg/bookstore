<?php
$page_title = "Manage Orders - BookVault";
include '../includes/header.php';
include '../includes/functions.php';

requireAdmin();

// Update order status
if (isset($_POST['update_status'])) {
    $order_id = (int)$_POST['order_id'];
    $status = clean($_POST['status']);
    
    $conn->query("UPDATE orders SET order_status = '$status' WHERE id = $order_id");
    showAlert('Order status updated!', 'success');
    header('Location: manage_orders.php');
    exit();
}

// Fetch all orders
$orders = $conn->query("SELECT o.*, u.username, u.email FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC");
?>

<style>
body {
    background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
    color: #ffffff;
}

.container {
    max-width: 1400px;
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
    <h2 style="text-align: center; font-size: 2.5rem; margin: 2rem 0; color: #a78bfa;">Manage Orders</h2>
    
    <?php displayAlert(); ?>
    
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <h3 style="color: #a78bfa;">All Orders</h3>
            <a href="index.php" class="btn btn-secondary" style="border: 2px solid #7c3aed; color: #a78bfa;"> Dashboard</a>
        </div>
        
        <?php if ($orders->num_rows > 0): ?>
        <div style="overflow-x: auto;">
            <table class="table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Date</th>
                        <th>Total</th>
                        <th>Payment</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($order = $orders->fetch_assoc()): ?>
                    <tr>
                        <td><strong style="color: #ffffff;">#<?php echo $order['id']; ?></strong></td>
                        <td>
                            <strong style="color: #ffffff;"><?php echo htmlspecialchars($order['username']); ?></strong><br>
                            <small style="color: #9ca3af;"><?php echo htmlspecialchars($order['email']); ?></small>
                        </td>
                        <td style="color: #e5e7eb;"><?php echo date('M d, Y H:i', strtotime($order['created_at'])); ?></td>
                        <td style="font-weight: 600; color: #a78bfa; font-size: 1.1rem;">₹<?php echo number_format($order['total_amount']); ?></td>
                        <td>
                            <span style="background: <?php echo $order['payment_status'] == 'paid' ? 'rgba(16, 185, 129, 0.2)' : 'rgba(239, 68, 68, 0.2)'; ?>; padding: 0.5rem 1rem; border-radius: 20px; font-size: 0.9rem; color: <?php echo $order['payment_status'] == 'paid' ? '#10b981' : '#ef4444'; ?>; border: 1px solid <?php echo $order['payment_status'] == 'paid' ? '#10b981' : '#ef4444'; ?>; font-weight: 600;">
                                <?php echo ucfirst($order['payment_status']); ?>
                            </span>
                        </td>
                        <td>
                            <form method="POST" action="" style="display: inline;">
                                <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                <select name="status" class="form-control" style="width: 150px; display: inline-block; padding: 0.75rem; background: rgba(26, 26, 46, 0.6); border: 1px solid #7c3aed; color: #ffffff; font-weight: 600; border-radius: 8px;" onchange="this.form.submit()">
                                    <option value="processing" <?php echo $order['order_status'] == 'processing' ? 'selected' : ''; ?>>Processing</option>
                                    <option value="shipped" <?php echo $order['order_status'] == 'shipped' ? 'selected' : ''; ?>>Shipped</option>
                                    <option value="delivered" <?php echo $order['order_status'] == 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                                    <option value="cancelled" <?php echo $order['order_status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                </select>
                                <input type="hidden" name="update_status" value="1">
                            </form>
                        </td>
                        <td>
                            <a href="order_details.php?id=<?php echo $order['id']; ?>" class="btn btn-primary" style="padding: 0.75rem 1.5rem; background: linear-gradient(135deg, #7c3aed 0%, #5b21b6 100%); border: none; border-radius: 8px; font-weight: 600;">
                                View
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <div style="text-align: center; padding: 3rem;">
            <div style="font-size: 4rem; margin-bottom: 1rem;">📦</div>
            <h3 style="color: #a78bfa; margin-bottom: 0.5rem;">No Orders Yet</h3>
            <p style="color: #9ca3af;">Orders will appear here once customers make purchases.</p>
        </div>
        <?php endif; ?>
    </div>
    
    <!-- Order Statistics -->
    <div class="card" style="margin-top: 2rem;">
        <h3 style="color: #a78bfa; margin-bottom: 1.5rem;">Order Statistics</h3>
        
        <?php
        $total_orders = $conn->query("SELECT COUNT(*) as count FROM orders")->fetch_assoc()['count'];
        $pending_orders = $conn->query("SELECT COUNT(*) as count FROM orders WHERE order_status = 'processing'")->fetch_assoc()['count'];
        $delivered_orders = $conn->query("SELECT COUNT(*) as count FROM orders WHERE order_status = 'delivered'")->fetch_assoc()['count'];
        $total_revenue = $conn->query("SELECT SUM(total_amount) as total FROM orders WHERE payment_status = 'paid'")->fetch_assoc()['total'] ?? 0;
        ?>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem;">
            <div style="background: linear-gradient(135deg, #7c3aed 0%, #5b21b6 100%); padding: 2rem; border-radius: 12px; text-align: center; box-shadow: 0 8px 24px rgba(124, 58, 237, 0.3);">
                <div style="font-size: 2.5rem; font-weight: 700; color: #ffffff; margin-bottom: 0.5rem;">
                    <?php echo $total_orders; ?>
                </div>
                <div style="color: #e5e7eb;">Total Orders</div>
            </div>
            
            <div style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); padding: 2rem; border-radius: 12px; text-align: center; box-shadow: 0 8px 24px rgba(239, 68, 68, 0.3);">
                <div style="font-size: 2.5rem; font-weight: 700; color: #ffffff; margin-bottom: 0.5rem;">
                    <?php echo $pending_orders; ?>
                </div>
                <div style="color: #e5e7eb;">Pending Orders</div>
            </div>
            
            <div style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); padding: 2rem; border-radius: 12px; text-align: center; box-shadow: 0 8px 24px rgba(16, 185, 129, 0.3);">
                <div style="font-size: 2.5rem; font-weight: 700; color: #ffffff; margin-bottom: 0.5rem;">
                    <?php echo $delivered_orders; ?>
                </div>
                <div style="color: #e5e7eb;">Delivered</div>
            </div>
            
            <div style="background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); padding: 2rem; border-radius: 12px; text-align: center; box-shadow: 0 8px 24px rgba(139, 92, 246, 0.3);">
                <div style="font-size: 2.5rem; font-weight: 700; color: #ffffff; margin-bottom: 0.5rem;">
                    ₹<?php echo number_format($total_revenue); ?>
                </div>
                <div style="color: #e5e7eb;">Total Revenue</div>
            </div>
        </div>
    </div>
</div>

<script>
// Show loading indicator when status changes
document.addEventListener('DOMContentLoaded', function() {
    const statusSelects = document.querySelectorAll('select[name="status"]');
    
    statusSelects.forEach(select => {
        select.addEventListener('change', function() {
            this.style.opacity = '0.6';
            this.style.cursor = 'wait';
            this.disabled = true;
            
            // Show updating message
            const row = this.closest('tr');
            const actionsCell = row.querySelector('td:last-child');
            const originalContent = actionsCell.innerHTML;
            actionsCell.innerHTML = '<span style="color: #a78bfa;">Updating...</span>';
        });
    });
});
</script>

<?php include '../includes/footer.php'; ?>