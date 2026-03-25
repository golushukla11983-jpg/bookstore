<?php
$page_title = "My Profile - BookVault";
include '../includes/header.php';
include '../includes/functions.php';

requireLogin();

$user_id = $_SESSION['user_id'];
$user = $conn->query("SELECT * FROM users WHERE id = $user_id")->fetch_assoc();

// Update profile
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = clean($_POST['full_name']);
    $phone = clean($_POST['phone']);
    $address = clean($_POST['address']);
    
    $stmt = $conn->prepare("UPDATE users SET full_name = ?, phone = ?, address = ? WHERE id = ?");
    $stmt->bind_param("sssi", $full_name, $phone, $address, $user_id);
    
    if ($stmt->execute()) {
        showAlert('Profile updated successfully!', 'success');
        header('Location: profile.php');
        exit();
    }
}
?>

<div class="container">
    <h2 style="text-align: center; font-size: 2.5rem; margin: 2rem 0; color: #a78bfa;">My Profile</h2>
    
    <?php displayAlert(); ?>
    
    <div style="display: grid; grid-template-columns: 250px 1fr; gap: 2rem;">
        <!-- Sidebar -->
        <div class="card">
            <div style="text-align: center; margin-bottom: 2rem;">
                <div style="width: 100px; height: 100px; background: linear-gradient(135deg, #7c3aed 0%, #5b21b6 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 3rem; margin: 0 auto 1rem;">
                    👤
                </div>
                <h3 style="color: #a78bfa;"><?php echo htmlspecialchars($user['username']); ?></h3>
            </div>
            
            <nav style="display: flex; flex-direction: column; gap: 0.5rem;">
                <a href="profile.php" class="btn btn-primary" style="text-align: left;">Profile</a>
                <a href="my_orders.php" class="btn btn-secondary" style="text-align: left;">My Orders</a>
                <a href="../books.php" class="btn btn-secondary" style="text-align: left;">Browse Books</a>
                <a href="../logout.php" class="btn btn-danger" style="text-align: left;">Logout</a>
            </nav>
        </div>
        
        <!-- Profile Form -->
        <div class="card">
            <h3 style="color: #a78bfa; margin-bottom: 2rem;">Profile Information</h3>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" class="form-control" value="<?php echo htmlspecialchars($user['username']); ?>" readonly>
                </div>
                
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" readonly>
                </div>
                
                <div class="form-group">
                    <label for="full_name">Full Name</label>
                    <input type="text" id="full_name" name="full_name" class="form-control" value="<?php echo htmlspecialchars($user['full_name']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone" class="form-control" value="<?php echo htmlspecialchars($user['phone']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="address">Address</label>
                    <textarea id="address" name="address" class="form-control" rows="4" required><?php echo htmlspecialchars($user['address']); ?></textarea>
                </div>
                
                <button type="submit" class="btn btn-primary">Update Profile</button>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>