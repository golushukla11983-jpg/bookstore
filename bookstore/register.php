<?php
$page_title = "Register - BookVault";
include 'includes/header.php';
include 'includes/functions.php';

if (isLoggedIn()) {
    header('Location: index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = clean($_POST['username']);
    $email = clean($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $full_name = clean($_POST['full_name']);
    $phone = clean($_POST['phone']);
    $address = clean($_POST['address']);
    
    $stmt = $conn->prepare("INSERT INTO users (username, email, password, full_name, phone, address) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $username, $email, $password, $full_name, $phone, $address);
    
    if ($stmt->execute()) {
        showAlert('Registration successful! Please login.', 'success');
        header('Location: login.php');
        exit();
    } else {
        showAlert('Registration failed. Email or username may already exist.', 'danger');
    }
}
?>

<div class="container">
    <div class="card" style="max-width: 600px; margin: 4rem auto;">
        <h2 style="text-align: center; color: #f9f9fa; margin-bottom: 2rem;">Create Account</h2>
        
        <?php displayAlert(); ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" required minlength="6">
            </div>
            
            <div class="form-group">
                <label for="full_name">Full Name</label>
                <input type="text" id="full_name" name="full_name" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label for="phone">Phone Number</label>
                <input type="tel" id="phone" name="phone" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label for="address">Address</label>
                <textarea id="address" name="address" class="form-control" rows="3" required></textarea>
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">Register</button>
        </form>
        
        <p style="text-align: center; margin-top: 2rem; color: #e5e7eb;">
            Already have an account? <a href="login.php" style="color: #e8e5ef; text-decoration: none; font-weight: 600;">Login here</a>
        </p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>