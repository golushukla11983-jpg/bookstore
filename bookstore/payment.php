<?php
$page_title = "Payment - BookVault";
include 'includes/header.php';
include 'includes/functions.php';

requireLogin();

if (!isset($_SESSION['order_id'])) {
    header('Location: cart.php');
    exit();
}

$order_id = $_SESSION['order_id'];
$order = $conn->query("SELECT * FROM orders WHERE id = $order_id")->fetch_assoc();

// Process payment
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $payment_method = clean($_POST['payment_method']);
    
    // Update order status
    $conn->query("UPDATE orders SET payment_status = 'paid', order_status = 'processing' WHERE id = $order_id");
    
    unset($_SESSION['order_id']);
    showAlert('Payment successful! Your order has been placed.', 'success');
    header('Location: user/my_orders.php');
    exit();
}
?>

<div class="container">
    
    <div class="card" style="max-width: 600px; margin: 0 auto;">
        <div style="text-align: center; margin-bottom: 2rem;">
            <div style="font-size: 4rem; margin-bottom: 1rem;"></div>
        </div>
        
        <form method="POST" action="">
            <div class="form-group">
                <label>Payment Method</label>
                <select name="payment_method" class="form-control" required>
                    <option value="">Select Payment Method</option>
                    <option value="debit_card">Debit Card</option>
                    <option value="upi">UPI</option>
                    <option value="cod">Cash on Delivery</option>
                </select>
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 1rem; font-size: 1.1rem; margin-top: 2rem;">
                 Complete Payment
            </button>
        </form>
        
    </div>
</div>

<?php include 'includes/footer.php'; ?>