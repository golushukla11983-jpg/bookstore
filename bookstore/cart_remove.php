<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

requireLogin();

if (isset($_GET['id'])) {
    $cart_id = (int)$_GET['id'];
    $user_id = $_SESSION['user_id'];
    
    // Delete cart item (only if it belongs to the current user)
    $result = $conn->query("DELETE FROM cart WHERE id = $cart_id AND user_id = $user_id");
    
    if ($result && $conn->affected_rows > 0) {
        showAlert('Item removed from cart', 'success');
    } else {
        showAlert('Failed to remove item', 'danger');
    }
} else {
    showAlert('Invalid cart item', 'danger');
}

header('Location: cart.php');
exit();
?>