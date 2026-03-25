<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

requireLogin();

$user_id = $_SESSION['user_id'];

// Delete all cart items for the current user
$result = $conn->query("DELETE FROM cart WHERE user_id = $user_id");

if ($result) {
    showAlert('Cart cleared successfully!', 'success');
} else {
    showAlert('Failed to clear cart', 'danger');
}

header('Location: cart.php');
exit();
?>