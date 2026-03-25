<?php
$page_title = "Home - BookVault";
include 'includes/header.php';
include 'includes/functions.php';

// Fetch featured books
$featured_books = $conn->query("SELECT * FROM books ORDER BY created_at DESC LIMIT 6");

// Fetch new arrivals
$new_arrivals = $conn->query("SELECT * FROM books ORDER BY created_at DESC LIMIT 4");

// Fetch categories
$categories = $conn->query("SELECT DISTINCT category, COUNT(*) as count FROM books GROUP BY category LIMIT 8");

// Get statistics
$total_books = $conn->query("SELECT COUNT(*) as count FROM books")->fetch_assoc()['count'];
$total_users = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'user'")->fetch_assoc()['count'];
$total_orders = $conn->query("SELECT COUNT(*) as count FROM orders")->fetch_assoc()['count'];
?>

<div class="container">
    <?php displayAlert(); ?>
    
    <!-- Hero Section -->
    <div class="hero-section" style="background: linear-gradient(135deg, rgba(154, 50, 235, 0.15) 0%, rgba(108, 22, 179, 0.15) 100%); padding: 5rem 2rem; text-align: center; margin: 2rem 0; border-radius: 16px; position: relative; overflow: hidden;">
        <div style="position: relative; z-index: 2;">
            <h1 style="font-size: 3.5rem; margin-bottom: 1rem; color: #f9f7fa; font-weight: 800;">Welcome to BookVault</h1>
            <p style="font-size: 1.5rem; color: #f5f1f1; margin-bottom: 2.5rem; max-width: 800px; margin-left: auto; margin-right: auto;">Discover Your Next Great Read - Thousands of Books at Your Fingertips</p>
            <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                <a href="books.php" class="btn btn-primary" style="font-size: 1.2rem; padding: 1rem 2.5rem;">📚 Browse Books</a>
                <?php if (!isLoggedIn()): ?>
                <a href="login.php" class="btn btn-secondary" style="font-size: 1.2rem; padding: 1rem 2.5rem;">✨ Get Started</a>
                <?php endif; ?>
            </div>
        </div>
        <!-- Decorative Elements -->
        <div style="position: absolute; top: -50px; right: -50px; width: 200px; height: 200px; background: rgba(124, 179, 66, 0.1); border-radius: 50%; z-index: 1;"></div>
        <div style="position: absolute; bottom: -30px; left: -30px; width: 150px; height: 150px; background: rgba(85, 139, 47, 0.1); border-radius: 50%; z-index: 1;"></div>
    </div>
<?php include 'includes/footer.php'; ?>