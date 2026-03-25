<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

requireAdmin();

if (!isset($_GET['id'])) {
    showAlert('Invalid book ID', 'danger');
    header('Location: manage_books.php');
    exit();
}

$book_id = (int)$_GET['id'];

// Check if book exists
$book_query = $conn->query("SELECT * FROM books WHERE id = $book_id");
if ($book_query->num_rows == 0) {
    showAlert('Book not found', 'danger');
    header('Location: manage_books.php');
    exit();
}

$book = $book_query->fetch_assoc();

// Check if book exists in any orders
$check_orders = $conn->query("SELECT COUNT(*) as count FROM order_items WHERE book_id = $book_id");
$order_count = $check_orders->fetch_assoc()['count'];

// If confirmed, delete the book
if (isset($_GET['confirm']) && $_GET['confirm'] == 'yes') {
    // Start transaction
    $conn->begin_transaction();
    
    try {
        // Delete from cart first (foreign key constraint)
        $conn->query("DELETE FROM cart WHERE book_id = $book_id");
        
        // Delete book image if it's a local file
        if (!empty($book['image']) && !filter_var($book['image'], FILTER_VALIDATE_URL)) {
            $image_path = "../assets/images/books/" . $book['image'];
            if (file_exists($image_path)) {
                unlink($image_path);
            }
        }
        
        // Delete the book
        $result = $conn->query("DELETE FROM books WHERE id = $book_id");
        
        if (!$result) {
            throw new Exception($conn->error);
        }
        
        // Commit transaction
        $conn->commit();
        
        showAlert('Book deleted successfully!', 'success');
        header('Location: manage_books.php');
        exit();
        
    } catch (Exception $e) {
        // Rollback on error
        $conn->rollback();
        showAlert('Failed to delete book: ' . $e->getMessage(), 'danger');
    }
}

// Get image path for preview
$image_path = '';
if (!empty($book['image'])) {
    if (filter_var($book['image'], FILTER_VALIDATE_URL)) {
        $image_path = $book['image'];
    } else {
        $image_path = BASE_URL . 'assets/images/books/' . $book['image'];
    }
}

$page_title = "Delete Book - BookVault";
include '../includes/header.php';
?>

<div class="container">
    <h2 style="text-align: center; font-size: 2.5rem; margin: 2rem 0; color: #558b2f;">Delete Book</h2>
    
    <?php displayAlert(); ?>
    
    <div style="max-width: 800px; margin: 0 auto;">
        <!-- Warning Message -->
        <div style="background: rgba(229, 57, 53, 0.1); border: 2px solid #e53935; border-radius: 12px; padding: 2rem; margin-bottom: 2rem;">
            <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem;">
                <div style="font-size: 3rem;">⚠️</div>
                <h3 style="color: #e53935; margin: 0;">Warning: This action cannot be undone!</h3>
            </div>
            <p style="color: #666; font-size: 1.1rem; line-height: 1.8;">
                You are about to permanently delete this book from the system. All associated data will be removed.
            </p>
        </div>

        <!-- Book Details Card -->
        <div class="card" style="margin-bottom: 2rem;">
            <h3 style="color: #558b2f; margin-bottom: 2rem;">Book to be Deleted</h3>
            
            <div style="display: grid; grid-template-columns: 200px 1fr; gap: 2rem; align-items: start;">
                <!-- Book Image -->
                <div>
                    <?php if ($image_path): ?>
                        <img src="<?php echo htmlspecialchars($image_path); ?>" 
                             alt="<?php echo htmlspecialchars($book['title']); ?>" 
                             style="width: 100%; height: 280px; object-fit: cover; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);"
                             onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                        <div style="width: 100%; height: 280px; background: linear-gradient(135deg, #7cb342 0%, #558b2f 100%); border-radius: 8px; display: none; align-items: center; justify-content: center; font-size: 4rem;">
                            📖
                        </div>
                    <?php else: ?>
                        <div style="width: 100%; height: 280px; background: linear-gradient(135deg, #7cb342 0%, #558b2f 100%); border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 4rem;">
                            📖
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Book Details -->
                <div>
                    <div style="margin-bottom: 1rem;">
                        <strong style="color: #558b2f; font-size: 1.5rem; display: block; margin-bottom: 0.5rem;">
                            <?php echo htmlspecialchars($book['title']); ?>
                        </strong>
                        <p style="color: #666; font-size: 1.1rem;">by <?php echo htmlspecialchars($book['author']); ?></p>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-top: 1.5rem;">
                        <div>
                            <p style="color: #999; font-size: 0.9rem; margin-bottom: 0.25rem;">ISBN</p>
                            <p style="color: #2e2e2e; font-weight: 600;"><?php echo htmlspecialchars($book['isbn']); ?></p>
                        </div>
                        <div>
                            <p style="color: #999; font-size: 0.9rem; margin-bottom: 0.25rem;">Category</p>
                            <p style="color: #2e2e2e; font-weight: 600;"><?php echo htmlspecialchars($book['category']); ?></p>
                        </div>
                        <div>
                            <p style="color: #999; font-size: 0.9rem; margin-bottom: 0.25rem;">Price</p>
                            <p style="color: #7cb342; font-weight: 700; font-size: 1.2rem;"><?php echo formatPrice($book['price']); ?></p>
                        </div>
                        <div>
                            <p style="color: #999; font-size: 0.9rem; margin-bottom: 0.25rem;">Stock</p>
                            <p style="color: #2e2e2e; font-weight: 600;"><?php echo $book['stock']; ?> units</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Check Warning -->
        <?php if ($order_count > 0): ?>
        <div style="background: rgba(255, 152, 0, 0.1); border: 2px solid #ff9800; border-radius: 12px; padding: 1.5rem; margin-bottom: 2rem;">
            <div style="display: flex; align-items: center; gap: 1rem;">
                <div style="font-size: 2rem;">📦</div>
                <div>
                    <strong style="color: #f57c00; font-size: 1.1rem;">Order History Alert</strong>
                    <p style="color: #666; margin-top: 0.5rem;">
                        This book appears in <strong><?php echo $order_count; ?></strong> order(s). 
                        Consider setting stock to 0 instead of deleting.
                    </p>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- What Will Be Deleted -->
        <div class="card" style="margin-bottom: 2rem;">
            <h3 style="color: #e53935; margin-bottom: 1.5rem;">The following will be deleted:</h3>
            <ul style="color: #666; line-height: 2.5; font-size: 1.05rem;">
                <li>✗ Book information and details</li>
                <li>✗ Book cover image (if uploaded locally)</li>
                <li>✗ All cart items containing this book</li>
                <li>✗ Stock and inventory records</li>
                <?php if ($order_count > 0): ?>
                <li style="color: #f57c00;">⚠️ Order history will keep references (may cause issues)</li>
                <?php endif; ?>
            </ul>
        </div>

        <!-- Action Buttons -->
        <div style="display: flex; gap: 1rem; justify-content: space-between; margin-bottom: 3rem;">
            <a href="manage_books.php" class="btn btn-secondary" style="padding: 1rem 2rem; font-size: 1.1rem;">
                ← Cancel & Go Back
            </a>
            <a href="delete_book.php?id=<?php echo $book_id; ?>&confirm=yes" 
               class="btn btn-danger" 
               style="padding: 1rem 3rem; font-size: 1.1rem;"
               onclick="return confirm('Are you absolutely sure you want to delete this book?\n\nTitle: <?php echo addslashes($book['title']); ?>\nAuthor: <?php echo addslashes($book['author']); ?>\n\nThis action CANNOT be undone!');">
                🗑️ Yes, Delete Permanently
            </a>
        </div>

        <!-- Alternative Options -->
        <div style="background: rgba(3, 169, 244, 0.1); border-left: 4px solid #03a9f4; padding: 1.5rem; border-radius: 8px;">
            <h4 style="color: #0277bd; margin-bottom: 1rem;">💡 Alternative Options:</h4>
            <p style="color: #666; margin-bottom: 0.5rem;">
                <strong>Instead of deleting:</strong>
            </p>
            <ul style="color: #666; line-height: 2;">
                <li>Set stock to 0 to make it unavailable</li>
                <li>Edit the book details if information is incorrect</li>
                <li>Keep it for order history reference</li>
            </ul>
            <div style="margin-top: 1rem;">
                <a href="edit_book.php?id=<?php echo $book_id; ?>" class="btn btn-primary">
                    ✏️ Edit Book Instead
                </a>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>