<?php
$page_title = "Shopping Cart - BookVault";
include 'includes/header.php';
include 'includes/functions.php';

requireLogin();

$user_id = $_SESSION['user_id'];

// Remove item from cart
if (isset($_GET['remove'])) {
    $cart_id = (int)$_GET['remove'];
    $conn->query("DELETE FROM cart WHERE id = $cart_id AND user_id = $user_id");
    showAlert('Item removed from cart', 'success');
    header('Location: cart.php');
    exit();
}

// Update quantity
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_cart'])) {
    foreach ($_POST['quantity'] as $cart_id => $quantity) {
        $quantity = (int)$quantity;
        $cart_id = (int)$cart_id;
        if ($quantity > 0) {
            $conn->query("UPDATE cart SET quantity = $quantity WHERE id = $cart_id AND user_id = $user_id");
        }
    }
    showAlert('Cart updated successfully', 'success');
    header('Location: cart.php');
    exit();
}

// Fetch cart items
$cart_items = $conn->query("
    SELECT c.*, b.title, b.author, b.price, b.stock 
    FROM cart c 
    JOIN books b ON c.book_id = b.id 
    WHERE c.user_id = $user_id
");

$total = 0;
?>

<div class="container">
    <h2 style="text-align: center; font-size: 2.5rem; margin: 2rem 0; color: #a78bfa;">Shopping Cart</h2>
    
    <?php displayAlert(); ?>
    
    <?php if ($cart_items->num_rows > 0): ?>
    <form method="POST" action="">
        <div class="card">
            <table class="table">
                <thead>
                    <tr>
                        <th>Book</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($item = $cart_items->fetch_assoc()): 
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
                        <td style="font-size: 1.1rem; font-weight: 600;">₹<?php echo number_format($item['price']); ?></td>
                        <td>
                            <input type="number" name="quantity[<?php echo $item['id']; ?>]" value="<?php echo $item['quantity']; ?>" min="1" max="<?php echo $item['stock']; ?>" class="form-control" style="width: 80px;">
                        </td>
                        <td style="font-size: 1.1rem; font-weight: 600; color: #7c3aed;">₹<?php echo number_format($subtotal); ?></td>
                        <td>
                            <a href="cart.php?remove=<?php echo $item['id']; ?>" class="btn btn-danger" onclick="return confirm('Remove this item?')">
                                 Remove
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            
            <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 2rem; padding-top: 2rem; border-top: 2px solid rgba(124, 58, 237, 0.3);">
                <button type="submit" name="update_cart" class="btn btn-secondary">Update Cart</button>
                <div style="text-align: right;">
                    <p style="font-size: 1.5rem; margin-bottom: 1rem;">
                        <strong>Total:</strong> 
                        <span style="color: #7c3aed; font-weight: 700; font-size: 2rem;">₹<?php echo number_format($total); ?></span>
                    </p>
                    <a href="checkout.php" class="btn btn-primary" style="padding: 1rem 3rem; font-size: 1.1rem;">
                        Proceed to Checkout 
                    </a>
                </div>
            </div>
        </div>
    </form>
    <?php else: ?>
    <div class="card" style="text-align: center; padding: 4rem;">
        <div style="font-size: 5rem; margin-bottom: 1rem;">🛒</div>
        <h3 style="color: #a78bfa; margin-bottom: 1rem;">Your cart is empty</h3>
        <p style="color: #9ca3af; margin-bottom: 2rem;">Add some books to get started!</p>
        <a href="books.php" class="btn btn-primary">Browse Books</a>
        <a href="cart_remove.php?id=<?php echo $item['id']; ?>" class="btn btn-danger" onclick="return confirm('Remove this item?')">Remove</a>
    </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>