<?php
$page_title = "Login - BookVault";
include 'includes/header.php';
include 'includes/functions.php';

if (isLoggedIn()) {
    header('Location: index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = clean($_POST['email']);
    $password = $_POST['password'];
    
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            
            if ($user['role'] == 'admin') {
                header('Location: admin/index.php');
            } else {
                header('Location: books.php');
            }
            exit();
        }
    }
    showAlert('Invalid email or password', 'danger');
}
?>

<div class="container">
    <div class="card" style="max-width: 500px; margin: 4rem auto;">
        <h2 style="text-align: center; color: #faf9fc; margin-bottom: 2rem;">Login to BookVault</h2>
        
        <?php displayAlert(); ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" required>
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">Login</button>
        </form>
        
        <p style="text-align: center; margin-top: 2rem; color: #e5e7eb;">
            Don't have an account? <a href="register.php" style="color: #f5f3fa; text-decoration: none; font-weight: 600;">Register here</a>
        </p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>