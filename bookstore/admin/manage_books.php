<?php
$page_title = "Manage Books - BookVault";
include '../includes/header.php';
include '../includes/functions.php';

requireAdmin();

// Add new book with image upload
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_book'])) {
    $title = clean($_POST['title']);
    $author = clean($_POST['author']);
    $isbn = clean($_POST['isbn']);
    $category = clean($_POST['category']);
    $price = (float)$_POST['price'];
    $stock = (int)$_POST['stock'];
    $description = clean($_POST['description']);
    $image = '';
    
    // Handle image upload or URL
    if (!empty($_POST['image_url'])) {
        // Use provided URL
        $image = clean($_POST['image_url']);
    } elseif (!empty($_FILES['image_file']['name'])) {
        // Upload file
        $target_dir = "../assets/images/books/";
        
        // Create directory if it doesn't exist
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $file_extension = strtolower(pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION));
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        
        if (in_array($file_extension, $allowed_extensions)) {
            $new_filename = uniqid() . '_' . time() . '.' . $file_extension;
            $target_file = $target_dir . $new_filename;
            
            if (move_uploaded_file($_FILES['image_file']['tmp_name'], $target_file)) {
                $image = $new_filename;
            }
        }
    }
    
    $stmt = $conn->prepare("INSERT INTO books (title, author, isbn, category, price, stock, description, image) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssdss", $title, $author, $isbn, $category, $price, $stock, $description, $image);
    
    if ($stmt->execute()) {
        showAlert('Book added successfully!', 'success');
    } else {
        showAlert('Failed to add book', 'danger');
    }
    header('Location: manage_books.php');
    exit();
}

// Delete book
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    
    // Get image filename to delete
    $book = $conn->query("SELECT image FROM books WHERE id = $id")->fetch_assoc();
    if ($book && !empty($book['image']) && !filter_var($book['image'], FILTER_VALIDATE_URL)) {
        $image_path = "../assets/images/books/" . $book['image'];
        if (file_exists($image_path)) {
            unlink($image_path);
        }
    }
    
    $conn->query("DELETE FROM books WHERE id = $id");
    showAlert('Book deleted successfully!', 'success');
    header('Location: manage_books.php');
    exit();
}

// Fetch all books
$books = $conn->query("SELECT * FROM books ORDER BY created_at DESC");
?>

<div class="container">
    <h2 style="text-align: center; font-size: 2.5rem; margin: 2rem 0; color: #a78bfa;">Manage Books</h2>
    
    <?php displayAlert(); ?>
    
    <!-- Add Book Form -->
    <div class="card" style="margin-bottom: 2rem;">
        <h3 style="color: #a78bfa; margin-bottom: 1.5rem;">Add New Book</h3>
        
        <form method="POST" action="" enctype="multipart/form-data">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label for="title">Title</label>
                    <input type="text" id="title" name="title" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="author">Author</label>
                    <input type="text" id="author" name="author" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="isbn">ISBN</label>
                    <input type="text" id="isbn" name="isbn" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="category">Category</label>
                    <input type="text" id="category" name="category" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="price">Price </label>
                    <input type="number" id="price" name="price" class="form-control" step="0.01" required>
                </div>
                
                <div class="form-group">
                    <label for="stock">Stock Quantity</label>
                    <input type="number" id="stock" name="stock" class="form-control" required>
                </div>
            </div>
            
            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" class="form-control" rows="3"></textarea>
            </div>
            
            <!-- Image Upload Section -->
            <div style="background: rgba(26, 26, 26, 0.6); padding: 1.5rem; border-radius: 8px; margin-top: 1rem;">
                <h4 style="color: #a78bfa; margin-bottom: 1rem;"> Book Cover Image</h4>
                                
                <div class="form-group">
                    <label for="image_file"> Upload Image File</label>
                    <input type="file" id="image_file" name="image_file" class="form-control" accept="image/*">
                    <small style="color: #9ca3af; display: block; margin-top: 0.5rem;">
                    </small>
                </div>
            </div>
            
            <button type="submit" name="add_book" class="btn btn-primary" style="margin-top: 1rem;">Add Book</button>
        </form>
    </div>
    
    <!-- Books List -->
    <div class="card">
        <h3 style="color: #a78bfa; margin-bottom: 1.5rem;">All Books</h3>
        
        <table class="table">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($book = $books->fetch_assoc()): 
                    $image_path = '';
                    if (!empty($book['image'])) {
                        if (filter_var($book['image'], FILTER_VALIDATE_URL)) {
                            $image_path = $book['image'];
                        } else {
                            $image_path = BASE_URL . 'assets/images/books/' . $book['image'];
                        }
                    }
                ?>
                <tr>
                    <td>
                        <?php if ($image_path): ?>
                            <img src="<?php echo htmlspecialchars($image_path); ?>" 
                                 alt="<?php echo htmlspecialchars($book['title']); ?>" 
                                 style="width: 50px; height: 70px; object-fit: cover; border-radius: 4px;"
                                 onerror="this.src='data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%2250%22 height=%2270%22><text x=%2250%%22 y=%2250%%22 font-size=%2230%22 text-anchor=%22middle%22 dy=%22.3em%22>📖</text></svg>';">
                        <?php else: ?>
                            <div style="width: 50px; height: 70px; background: linear-gradient(135deg, #7c3aed 0%, #5b21b6 100%); border-radius: 4px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                                📖
                            </div>
                        <?php endif; ?>
                    </td>
                    <td><strong style="color: #fafafc;"><?php echo htmlspecialchars($book['title']); ?></strong></td>
                    <td><?php echo htmlspecialchars($book['author']); ?></td>
                    <td><?php echo $book['category']; ?></td>
                    <td style="font-weight: 600;">₹<?php echo number_format($book['price']); ?></td>
                    <td><?php echo $book['stock']; ?></td>
                    <td>
                        <a href="edit_book.php?id=<?php echo $book['id']; ?>" class="btn btn-secondary" style="padding: 0.5rem 1rem;">Edit</a>
                        <a href="manage_books.php?delete=<?php echo $book['id']; ?>" class="btn btn-danger" style="padding: 0.5rem 1rem;" onclick="return confirm('Delete this book?')">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>