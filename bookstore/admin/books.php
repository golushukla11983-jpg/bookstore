<?php
$page_title = "Browse Books - BookVault";
include 'includes/header.php';
include 'includes/functions.php';

$search = isset($_GET['search']) ? clean($_GET['search']) : '';
$category = isset($_GET['category']) ? clean($_GET['category']) : '';

$query = "SELECT * FROM books WHERE 1=1";
if ($search) {
    $query .= " AND (title LIKE '%$search%' OR author LIKE '%$search%')";
}
if ($category) {
    $query .= " AND category = '$category'";
}
$query .= " ORDER BY created_at DESC";

$books = $conn->query($query);
$categories = $conn->query("SELECT DISTINCT category FROM books");
?>

<div class="container">
    <h2 style="text-align: center; font-size: 2.5rem; margin: 2rem 0; color: #a78bfa;">Browse Our Collection</h2>
    
    <!-- Search and Filter -->
    <div class="search-container">
        <form method="GET" action="" class="search-box">
            <input type="text" name="search" class="form-control" placeholder="Search books..." value="<?php echo htmlspecialchars($search); ?>">
            <select name="category" class="form-control" style="max-width: 200px;">
                <option value="">All Categories</option>
                <?php while ($cat = $categories->fetch_assoc()): ?>
                <option value="<?php echo $cat['category']; ?>" <?php echo $category == $cat['category'] ? 'selected' : ''; ?>>
                    <?php echo $cat['category']; ?>
                </option>
                <?php endwhile; ?>
            </select>
            <button type="submit" class="btn btn-primary">Search</button>
        </form>
    </div>

    <!-- Books Grid -->
    <div class="book-grid">
        <?php while ($book = $books->fetch_assoc()): ?>
        <div class="book-card fade-in">
            <div class="book-image" style="display: flex; align-items: center; justify-content: center; font-size: 4rem;">
                📖
            </div>
            <div class="book-info">
                <h3 class="book-title"><?php echo htmlspecialchars($book['title']); ?></h3>
                <p class="book-author">by <?php echo htmlspecialchars($book['author']); ?></p>
                <p class="book-price"><?php echo formatPrice($book['price']); ?></p>
                <span style="background: rgba(124, 58, 237, 0.3); padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.85rem; display: inline-block; margin-bottom: 1rem;">
                    <?php echo $book['category']; ?>
                </span>
                <br>
                <a href="book_details.php?id=<?php echo $book['id']; ?>" class="btn btn-primary" style="width: 100%;">View Details</a>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
    
    <?php if ($books->num_rows == 0): ?>
    <div class="card" style="text-align: center; padding: 4rem; margin-top: 2rem;">
        <div style="font-size: 5rem; margin-bottom: 1rem;">📚</div>
        <h3 style="color: #a78bfa; margin-bottom: 1rem;">No books found</h3>
        <p style="color: #9ca3af; margin-bottom: 2rem;">Try adjusting your search or browse all books</p>
        <a href="books.php" class="btn btn-primary">View All Books</a>
    </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>