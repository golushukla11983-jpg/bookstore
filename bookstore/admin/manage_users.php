<?php
$page_title = "Manage Users - BookVault";
include '../includes/header.php';
include '../includes/functions.php';

requireAdmin();

// Delete user
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM users WHERE id = $id AND role = 'user'");
    showAlert('User deleted successfully!', 'success');
    header('Location: manage_users.php');
    exit();
}

// Fetch all users
$users = $conn->query("SELECT * FROM users WHERE role = 'user' ORDER BY created_at DESC");
?>

<style>
body {
    background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
    color: #ffffff;
}

.container {
    max-width: 1400px;
}

.card {
    background: rgba(26, 26, 46, 0.8);
    border: 1px solid rgba(124, 58, 237, 0.3);
    backdrop-filter: blur(10px);
}

.table {
    background: transparent;
}

.table thead {
    background: linear-gradient(90deg, #7c3aed 0%, #5b21b6 100%);
}

.table thead th {
    color: #ffffff;
    font-weight: 600;
    padding: 1rem;
    border: none;
}

.table tbody tr {
    border-bottom: 1px solid rgba(124, 58, 237, 0.2);
}

.table tbody tr:hover {
    background: rgba(124, 58, 237, 0.1);
}

.table tbody td {
    color: #e5e7eb;
    padding: 1rem;
    vertical-align: middle;
}
</style>

<div class="container">
    <h2 style="text-align: center; font-size: 2.5rem; margin: 2rem 0; color: #a78bfa;">Manage Users</h2>
    
    <?php displayAlert(); ?>
    
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <h3 style="color: #a78bfa;">All Registered Users</h3>
            <a href="index.php" class="btn btn-secondary" style="border: 2px solid #7c3aed; color: #a78bfa;"> Dashboard</a>
        </div>
        
        <?php if ($users->num_rows > 0): ?>
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Full Name</th>
                    <th>Phone</th>
                    <th>Registered</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($user = $users->fetch_assoc()): ?>
                <tr>
                    <td style="color: #ffffff;"><?php echo $user['id']; ?></td>
                    <td><strong style="color: #a78bfa;"><?php echo htmlspecialchars($user['username']); ?></strong></td>
                    <td style="color: #e5e7eb;"><?php echo htmlspecialchars($user['email']); ?></td>
                    <td style="color: #e5e7eb;"><?php echo htmlspecialchars($user['full_name']); ?></td>
                    <td style="color: #e5e7eb;"><?php echo htmlspecialchars($user['phone']); ?></td>
                    <td style="color: #e5e7eb;"><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                    <td>
                        <div style="display: flex; gap: 0.5rem;">
                            <a href="edit_user.php?id=<?php echo $user['id']; ?>" class="btn btn-primary" style="padding: 0.5rem 1rem; background: linear-gradient(135deg, #7c3aed 0%, #5b21b6 100%); border: none;">
                                 Edit
                            </a>
                            <a href="manage_users.php?delete=<?php echo $user['id']; ?>" class="btn btn-danger" style="padding: 0.5rem 1rem;" onclick="return confirm('Delete this user?')">
                                 Delete
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <?php else: ?>
        <div style="text-align: center; padding: 3rem;">
            <div style="font-size: 4rem; margin-bottom: 1rem;">👥</div>
            <h3 style="color: #a78bfa; margin-bottom: 0.5rem;">No Users Found</h3>
            <p style="color: #9ca3af;">No users have registered yet.</p>
        </div>
        <?php endif; ?>
    </div>

<?php include '../includes/footer.php'; ?>