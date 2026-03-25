<?php
$page_title = "Edit User - BookVault";
include '../includes/header.php';
include '../includes/functions.php';

requireAdmin();

$user_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$user = $conn->query("SELECT * FROM users WHERE id = $user_id AND role = 'user'")->fetch_assoc();

if (!$user) {
    showAlert('User not found', 'danger');
    header('Location: manage_users.php');
    exit();
}

// Update user
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_user'])) {
    $username = clean($_POST['username']);
    $email = clean($_POST['email']);
    $full_name = clean($_POST['full_name']);
    $phone = clean($_POST['phone']);
    $address = clean($_POST['address']);
    
    $stmt = $conn->prepare("UPDATE users SET username = ?, email = ?, full_name = ?, phone = ?, address = ? WHERE id = ?");
    $stmt->bind_param("sssssi", $username, $email, $full_name, $phone, $address, $user_id);
    
    if ($stmt->execute()) {
        showAlert('User updated successfully!', 'success');
        header('Location: manage_users.php');
        exit();
    } else {
        showAlert('Failed to update user', 'danger');
    }
}
?>

<style>
body {
    background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
    color: #ffffff;
}

.card {
    background: rgba(26, 26, 46, 0.8);
    border: 1px solid rgba(124, 58, 237, 0.3);
    backdrop-filter: blur(10px);
}
</style>

<div class="container">
    <h2 style="text-align: center; font-size: 2.5rem; margin: 2rem 0; color: #a78bfa;">Edit User</h2>
    
    <?php displayAlert(); ?>
    
    <div class="card" style="max-width: 800px; margin: 0 auto;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h3 style="color: #a78bfa;">Update User Information</h3>
            <a href="manage_users.php" class="btn btn-secondary" style="border: 2px solid #7c3aed; color: #a78bfa;">← Back to Users</a>
        </div>
        
        <form method="POST" action="">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                <div class="form-group">
                    <label for="username" style="color: #e5e7eb;">Username *</label>
                    <input type="text" id="username" name="username" class="form-control" value="<?php echo htmlspecialchars($user['username']); ?>" required style="background: rgba(26, 26, 46, 0.6); border: 1px solid #7c3aed; color: #ffffff;">
                </div>
                
                <div class="form-group">
                    <label for="email" style="color: #e5e7eb;">Email *</label>
                    <input type="email" id="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" required style="background: rgba(26, 26, 46, 0.6); border: 1px solid #7c3aed; color: #ffffff;">
                </div>
                
                <div class="form-group">
                    <label for="full_name" style="color: #e5e7eb;">Full Name *</label>
                    <input type="text" id="full_name" name="full_name" class="form-control" value="<?php echo htmlspecialchars($user['full_name']); ?>" required style="background: rgba(26, 26, 46, 0.6); border: 1px solid #7c3aed; color: #ffffff;">
                </div>
                
                <div class="form-group">
                    <label for="phone" style="color: #e5e7eb;">Phone *</label>
                    <input type="tel" id="phone" name="phone" class="form-control" value="<?php echo htmlspecialchars($user['phone']); ?>" required style="background: rgba(26, 26, 46, 0.6); border: 1px solid #7c3aed; color: #ffffff;">
                </div>
            </div>
            
            <div class="form-group" style="margin-top: 1rem;">
                <label for="address" style="color: #e5e7eb;">Address *</label>
                <textarea id="address" name="address" class="form-control" rows="4" required style="background: rgba(26, 26, 46, 0.6); border: 1px solid #7c3aed; color: #ffffff;"><?php echo htmlspecialchars($user['address']); ?></textarea>
            </div>
            
            <div style="background: rgba(124, 58, 237, 0.1); padding: 1.5rem; border-radius: 8px; margin-top: 2rem; border-left: 4px solid #7c3aed;">
                <h4 style="color: #a78bfa; margin-bottom: 1rem;">Current User Details</h4>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; color: #e5e7eb;">
                    <div>
                        <p><strong style="color: #9ca3af;">User ID:</strong> <?php echo $user['id']; ?></p>
                        <p><strong style="color: #9ca3af;">Username:</strong> <?php echo htmlspecialchars($user['username']); ?></p>
                        <p><strong style="color: #9ca3af;">Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
                    </div>
                    <div>
                        <p><strong style="color: #9ca3af;">Role:</strong> <?php echo ucfirst($user['role']); ?></p>
                        <p><strong style="color: #9ca3af;">Registered:</strong> <?php echo date('M d, Y', strtotime($user['created_at'])); ?></p>
                    </div>
                </div>
            </div>
            
            <div style="display: flex; gap: 1rem; margin-top: 2rem; justify-content: flex-end;">
                <a href="manage_users.php" class="btn btn-secondary" style="border: 2px solid #7c3aed; color: #a78bfa;">Cancel</a>
                <button type="submit" name="update_user" class="btn btn-primary" style="padding: 0.75rem 2rem; background: linear-gradient(135deg, #7c3aed 0%, #5b21b6 100%);">
                     Update User
                </button>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>