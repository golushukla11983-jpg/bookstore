<?php
$page_title = "Edit Book - BookVault";
include '../includes/header.php';
include '../includes/functions.php';

requireAdmin();

$book_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$book = $conn->query("SELECT * FROM books WHERE id = $book_id")->fetch_assoc();

if (!$book) {
    showAlert('Book not found', 'danger');
    header('Location: manage_books.php');
    exit();
}

// Update book
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_book'])) {
    $title = clean($_POST['title']);
    $author = clean($_POST['author']);
    $isbn = clean($_POST['isbn']);
    $category = clean($_POST['category']);
    $price = (float)$_POST['price'];
    $stock = (int)$_POST['stock'];
    $description = clean($_POST['description']);
    $image = $book['image']; // Keep existing image by default
    
    // Handle image upload or URL
    if (!empty($_POST['image_url'])) {
        // Use provided URL
        $image = clean($_POST['image_url']);
    } elseif (!empty($_FILES['image_file']['name'])) {
        // Upload new file
        $target_dir = "../assets/images/books/";
        
        // Create directory if it doesn't exist
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $file_extension = strtolower(pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION));
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        
        if (in_array($file_extension, $allowed_extensions)) {
            // Delete old image if it's a local file
            if (!empty($book['image']) && !filter_var($book['image'], FILTER_VALIDATE_URL)) {
                $old_image = $target_dir . $book['image'];
                if (file_exists($old_image)) {
                    unlink($old_image);
                }
            }
            
            $new_filename = uniqid() . '_' . time() . '.' . $file_extension;
            $target_file = $target_dir . $new_filename;
            
            if (move_uploaded_file($_FILES['image_file']['tmp_name'], $target_file)) {
                $image = $new_filename;
            }
        }
    } elseif (isset($_POST['remove_image'])) {
        // Remove image
        if (!empty($book['image']) && !filter_var($book['image'], FILTER_VALIDATE_URL)) {
            $old_image = $target_dir . $book['image'];
            if (file_exists($old_image)) {
                unlink($old_image);
            }
        }
        $image = '';
    }
    
    $stmt = $conn->prepare("UPDATE books SET title = ?, author = ?, isbn = ?, category = ?, price = ?, stock = ?, description = ?, image = ? WHERE id = ?");
    $stmt->bind_param("sssssdiss", $title, $author, $isbn, $category, $price, $stock, $description, $image, $book_id);
    
    if ($stmt->execute()) {
        showAlert('Book updated successfully!', 'success');
        header('Location: manage_books.php');
        exit();
    } else {
        showAlert('Failed to update book', 'danger');
    }
}

// Get current image path
$current_image_path = '';
if (!empty($book['image'])) {
    if (filter_var($book['image'], FILTER_VALIDATE_URL)) {
        $current_image_path = $book['image'];
    } else {
        $current_image_path = BASE_URL . 'assets/images/books/' . $book['image'];
    }
}
?>

<div class="container">
    <h2 style="text-align: center; font-size: 2.5rem; margin: 2rem 0; color: #a78bfa;">Edit Book</h2>
    
    <?php displayAlert(); ?>
    
    <div class="card" style="max-width: 1000px; margin: 0 auto;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h3 style="color: #a78bfa;">Update Book Information</h3>
            <a href="manage_books.php" class="btn btn-secondary"> Back to Books</a>
        </div>
        
        <form method="POST" action="" enctype="multipart/form-data">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                <!-- Title -->
                <div class="form-group">
                    <label for="title">Book Title </label>
                    <input type="text" id="title" name="title" class="form-control" value="<?php echo htmlspecialchars($book['title']); ?>" required>
                </div>
                
                <!-- Author -->
                <div class="form-group">
                    <label for="author">Author Name </label>
                    <input type="text" id="author" name="author" class="form-control" value="<?php echo htmlspecialchars($book['author']); ?>" required>
                </div>
                
                <!-- ISBN -->
                <div class="form-group">
                    <label for="isbn">ISBN </label>
                    <input type="text" id="isbn" name="isbn" class="form-control" value="<?php echo htmlspecialchars($book['isbn']); ?>" required>
                </div>
                
                <!-- Category -->
                <div class="form-group">
                    <label for="category">Category </label>
                    <select id="category" name="category" class="form-control" required>
                        <option value="">Select Category</option>
                        <option value="Fiction" <?php echo $book['category'] == 'Fiction' ? 'selected' : ''; ?>>Fiction</option>
                        <option value="Non-Fiction" <?php echo $book['category'] == 'Non-Fiction' ? 'selected' : ''; ?>>Non-Fiction</option>
                        <option value="Classic" <?php echo $book['category'] == 'Classic' ? 'selected' : ''; ?>>Classic</option>
                        <option value="Mystery" <?php echo $book['category'] == 'Mystery' ? 'selected' : ''; ?>>Mystery</option>
                        <option value="Thriller" <?php echo $book['category'] == 'Thriller' ? 'selected' : ''; ?>>Thriller</option>
                        <option value="Romance" <?php echo $book['category'] == 'Romance' ? 'selected' : ''; ?>>Romance</option>
                        <option value="Science Fiction" <?php echo $book['category'] == 'Science Fiction' ? 'selected' : ''; ?>>Science Fiction</option>
                        <option value="Fantasy" <?php echo $book['category'] == 'Fantasy' ? 'selected' : ''; ?>>Fantasy</option>
                        <option value="Horror" <?php echo $book['category'] == 'Horror' ? 'selected' : ''; ?>>Horror</option>
                        <option value="Biography" <?php echo $book['category'] == 'Biography' ? 'selected' : ''; ?>>Biography</option>
                        <option value="History" <?php echo $book['category'] == 'History' ? 'selected' : ''; ?>>History</option>
                        <option value="Self-Help" <?php echo $book['category'] == 'Self-Help' ? 'selected' : ''; ?>>Self-Help</option>
                        <option value="Business" <?php echo $book['category'] == 'Business' ? 'selected' : ''; ?>>Business</option>
                        <option value="Children" <?php echo $book['category'] == 'Children' ? 'selected' : ''; ?>>Children</option>
                        <option value="Young Adult" <?php echo $book['category'] == 'Young Adult' ? 'selected' : ''; ?>>Young Adult</option>
                        <option value="Dystopian" <?php echo $book['category'] == 'Dystopian' ? 'selected' : ''; ?>>Dystopian</option>
                    </select>
                </div>
                
                <!-- Price -->
                <div class="form-group">
                    <label for="price">Price</label>
                    <input type="number" id="price" name="price" class="form-control" step="0.01" min="0" value="<?php echo $book['price']; ?>" required>
                </div>
                
                <!-- Stock -->
                <div class="form-group">
                    <label for="stock">Stock Quantity </label>
                    <input type="number" id="stock" name="stock" class="form-control" min="0" value="<?php echo $book['stock']; ?>" required>
                </div>
            </div>
            
            <!-- Description -->
            <div class="form-group" style="margin-top: 1rem;">
                <label for="description">Description</label>
                <textarea id="description" name="description" class="form-control" rows="5" placeholder="Enter book description..."><?php echo htmlspecialchars($book['description'] ?? ''); ?></textarea>
            </div>
            
            <!-- Image Upload Section -->
            <div style="background: rgba(26, 26, 26, 0.6); padding: 1.5rem; border-radius: 8px; margin-top: 1.5rem;">
                <h4 style="color: #a78bfa; margin-bottom: 1rem;"> Book Cover Image</h4>
                
                <!-- Current Image Preview -->
                <?php if ($current_image_path): ?>
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; color: #e5e7eb;">Current Image:</label>
                    <div style="position: relative; display: inline-block;">
                        <img src="<?php echo htmlspecialchars($current_image_path); ?>" 
                             alt="Current book cover" 
                             style="width: 200px; height: 280px; object-fit: cover; border-radius: 8px; border: 2px solid #7c3aed;">
                        <div style="margin-top: 0.5rem;">
                            <label style="display: flex; align-items: center; color: #ef4444; cursor: pointer;">
                                <input type="checkbox" name="remove_image" value="1" style="margin-right: 0.5rem;">
                                Remove current image
                            </label>
                        </div>
                    </div>
                </div>
                <?php else: ?>
                <div style="margin-bottom: 1.5rem; padding: 2rem; background: rgba(124, 58, 237, 0.1); border: 2px dashed #7c3aed; border-radius: 8px; text-align: center;">
                    <div style="font-size: 3rem; margin-bottom: 0.5rem;">📖</div>
                    <p style="color: #9ca3af;">No image uploaded yet</p>
                </div>
                <?php endif; ?>
                
                
                <div class="form-group">
                    <label for="image_file"> Upload New Image</label>
                    <input type="file" id="image_file" name="image_file" class="form-control" accept="image/*">
                    <small style="color: #9ca3af; display: block; margin-top: 0.5rem;">
                    </small>
                </div>
            </div>
        
            
            <!-- Action Buttons -->
            <div style="display: flex; gap: 1rem; margin-top: 2rem; justify-content: flex-end;">
                <a href="manage_books.php" class="btn btn-secondary">Cancel</a>
                <button type="submit" name="update_book" class="btn btn-primary" style="padding: 0.75rem 2rem;">
                     Update Book
                </button>
            </div>
        </form>
    </div>
    

<?php include '../includes/footer.php'; ?>