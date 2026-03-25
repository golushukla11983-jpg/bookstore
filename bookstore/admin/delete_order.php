<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

requireAdmin();

if (isset($_GET['id'])) {
    $order_id = (int)$_GET['id'];
    
    // Get order details first
    $order = $conn->query("SELECT * FROM orders WHERE id = $order_id")->fetch_assoc();
    
    if (!$order) {
        showAlert('Order not found', 'danger');
        header('Location: manage_orders.php');
        exit();
    }
    
    // Only allow deletion of cancelled or very old pending orders
    if ($order['order_status'] != 'cancelled' && $order['payment_status'] == 'paid') {
        showAlert('Cannot delete paid orders. Cancel the order first.', 'danger');
        header('Location: manage_orders.php');
        exit();
    }
    
    // Delete order items first (foreign key constraint)
    $conn->query("DELETE FROM order_items WHERE order_id = $order_id");
    
    // Delete the order
    $result = $conn->query("DELETE FROM orders WHERE id = $order_id");
    
    if ($result) {
        showAlert('Order deleted successfully!', 'success');
    } else {
        showAlert('Failed to delete order. Error: ' . $conn->error, 'danger');
    }
} else {
    showAlert('Invalid order ID', 'danger');
}

header('Location: manage_orders.php');
exit();
?>