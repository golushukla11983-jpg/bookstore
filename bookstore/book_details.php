<?php
$page_title = "Book Details - BookVault";
include 'includes/header.php';
include 'includes/functions.php';

$book_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$book = $conn->query("SELECT * FROM books WHERE id = $book_id")->fetch_assoc();

if (!$book) {
    header('Location: books.php');
    exit();
}

// Add to cart functionality
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_to_cart'])) {
    if (!isLoggedIn()) {
        showAlert('Please login to add items to cart', 'danger');
        header('Location: login.php');
        exit();
    }
    
    $user_id = $_SESSION['user_id'];
    $quantity = (int)$_POST['quantity'];
    
    // Check if item already in cart
    $check = $conn->query("SELECT * FROM cart WHERE user_id = $user_id AND book_id = $book_id");
    
    if ($check->num_rows > 0) {
        $conn->query("UPDATE cart SET quantity = quantity + $quantity WHERE user_id = $user_id AND book_id = $book_id");
    } else {
        $conn->query("INSERT INTO cart (user_id, book_id, quantity) VALUES ($user_id, $book_id, $quantity)");
    }
    
    showAlert('Book added to cart successfully!', 'success');
    header('Location: cart.php');
    exit();
}

// Get image path
$image_path = '';
if (!empty($book['image'])) {
    if (filter_var($book['image'], FILTER_VALIDATE_URL)) {
        $image_path = $book['image'];
    } else {
        $image_path = BASE_URL . 'assets/images/books/' . $book['image'];
    }
}
?>

<div class="container">
    <?php displayAlert(); ?>
    
    <div class="card" style="margin: 2rem 0;">
        <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 3rem; align-items: start;">
            <!-- Book Image -->
            <div>
                <?php if ($image_path): ?>
                    <img src="<?php echo htmlspecialchars($image_path); ?>" 
                         alt="<?php echo htmlspecialchars($book['title']); ?>" 
                         style="width: 100%; height: 500px; object-fit: cover; border-radius: 12px; box-shadow: 0 8px 24px rgba(124, 58, 237, 0.3);"
                         onerror="this.onerror=null; this.style.display='none'; this.nextElementSibling.style.display='flex';">
                    <div style="background: linear-gradient(135deg, #5b21b6 0%, #0f0f0f 100%); height: 500px; border-radius: 12px; display: none; align-items: center; justify-content: center; font-size: 8rem;">
                        📖
                    </div>
                <?php else: ?>
                    <div style="background: linear-gradient(135deg, #5b21b6 0%, #0f0f0f 100%); height: 500px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 8rem;">
                        📖
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Book Details -->
            <div>
                <h1 style="font-size: 2.5rem; color: #a78bfa; margin-bottom: 1rem;"><?php echo htmlspecialchars($book['title']); ?></h1>
                <p style="font-size: 1.3rem; color: #e5e7eb; margin-bottom: 1.5rem;">by <?php echo htmlspecialchars($book['author']); ?></p>
                
                <div style="display: flex; gap: 1rem; margin-bottom: 2rem; flex-wrap: wrap;">
                    <span style="background: rgba(124, 58, 237, 0.3); padding: 0.5rem 1rem; border-radius: 20px;">
                         <?php echo htmlspecialchars($book['category']); ?>
                    </span>
                    <span style="background: rgba(124, 58, 237, 0.3); padding: 0.5rem 1rem; border-radius: 20px;">
                         ISBN: <?php echo htmlspecialchars($book['isbn']); ?>
                    </span>
                    <span style="background: <?php echo $book['stock'] > 0 ? 'rgba(16, 185, 129, 0.3)' : 'rgba(239, 68, 68, 0.3)'; ?>; padding: 0.5rem 1rem; border-radius: 20px;">
                        <?php echo $book['stock'] > 0 ? "In Stock": ' Out of Stock'; ?>
                    </span>
                </div>
                
                <div style="font-size: 3rem; font-weight: 700; color: #7c3aed; margin-bottom: 2rem;">
                    ₹<?php echo number_format($book['price']); ?>
                </div>
                
                <div style="background: rgba(26, 26, 26, 0.6); padding: 1.5rem; border-radius: 8px; margin-bottom: 2rem;">
                    <h3 style="color: #f6f5fa; margin-bottom: 1rem;">Description</h3>
                    <p style="line-height: 1.8; color: #e5e7eb;">
                        <?php echo nl2br(htmlspecialchars($book['description'] ?? 'No description available for this book.')); ?>
                    </p>
                </div>
                
                <?php if ($book['stock'] > 0): ?>
                <form method="POST" action="">
                    <div style="display: flex; gap: 1rem; align-items: center; flex-wrap: wrap;">
                        <div class="form-group" style="margin: 0;">
                            <label for="quantity">Quantity</label>
                            <input type="number" id="quantity" name="quantity" class="form-control" value="1" min="1" max="<?php echo $book['stock']; ?>" style="width: 100px;">
                        </div>
                        <button type="submit" name="add_to_cart" class="btn btn-primary" style="padding: 1rem 3rem; font-size: 1.1rem; margin-top: 1.5rem;">
                             Add to Cart
                        </button>
                    </div>
                </form>
                <?php else: ?>
                <button class="btn btn-secondary" disabled style="padding: 1rem 3rem; font-size: 1.1rem; cursor: not-allowed; opacity: 0.5;">
                    Out of Stock
                </button>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div style="text-align: center; margin: 2rem 0;">
        <a href="books.php" class="btn btn-secondary"> Back to Books</a>
    </div>
</div>

<?php include 'includes/footer.php'; ?>