<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

requireAdmin();

if (isset($_GET['id'])) {
    $book_id = (int)$_GET['id'];
    
    // Check if book exists in any orders
    $check_orders = $conn->query("SELECT COUNT(*) as count FROM order_items WHERE book_id = $book_id");
    $order_count = $check_orders->fetch_assoc()['count'];
    
    if ($order_count > 0) {
        showAlert("Cannot delete this book. It exists in $order_count order(s). Consider setting stock to 0 instead.", 'danger');
        header('Location: manage_books.php');
        exit();
    }
    
    // Delete from cart first (foreign key constraint)
    $conn->query("DELETE FROM cart WHERE book_id = $book_id");
    
    // Delete the book
    $result = $conn->query("DELETE FROM books WHERE id = $book_id");
    
    if ($result) {
        showAlert('Book deleted successfully!', 'success');
    } else {
        showAlert('Failed to delete book. Error: ' . $conn->error, 'danger');
    }
} else {
    showAlert('Invalid book ID', 'danger');
}

header('Location: manage_books.php');
exit();
?>