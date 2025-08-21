<?php
include("includes/db/db.php");

// Check if admin already exists
$admin_check = $connect->query("SELECT COUNT(*) FROM users WHERE role = 'admin'")->fetchColumn();

if ($admin_check > 0) {
    echo "<h2>Admin already exists!</h2>";
    echo "<p>An admin user already exists in the system. Please login with existing admin credentials.</p>";
    echo "<a href='login.php' class='btn btn-primary'>Go to Login</a>";
    exit();
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    if ($password !== $confirm_password) {
        $error = "Passwords do not match!";
    } else {
        // Check if email already exists
        $check = $connect->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute([$email]);
        
        if ($check->rowCount() > 0) {
            $error = "Email already exists!";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $insert = $connect->prepare("INSERT INTO users (username, email, password, role, status, created_at) VALUES (?, ?, ?, 'admin', '1', NOW())");
            
            if ($insert->execute([$username, $email, $hashed_password])) {
                $message = "Admin user created successfully! You can now login.";
            } else {
                $error = "Failed to create admin user!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Admin - Crazy Cart</title>
    <link href="/Crazy_C/includes/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/Crazy_C/includes/assets/css/fontawesome.css">
    <link rel="stylesheet" href="/Crazy_C/includes/assets/css/templatemo-sixteen.css">
</head>
<body>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4><i class="fa fa-user-shield"></i> Create First Admin User</h4>
                </div>
                <div class="card-body">
                    <?php if ($message): ?>
                        <div class="alert alert-success">
                            <?php echo $message; ?>
                            <br><br>
                            <a href="login.php" class="btn btn-success">Go to Login</a>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="form-group">
                            <label><strong>Username</strong></label>
                            <input type="text" name="username" class="form-control" required>
                        </div>
                        
                        <div class="form-group">
                            <label><strong>Email Address</strong></label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        
                        <div class="form-group">
                            <label><strong>Password</strong></label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        
                        <div class="form-group">
                            <label><strong>Confirm Password</strong></label>
                            <input type="password" name="confirm_password" class="form-control" required>
                        </div>
                        
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary btn-block">
                                <i class="fa fa-user-shield"></i> Create Admin User
                            </button>
                        </div>
                    </form>
                    
                    <div class="text-center mt-3">
                        <a href="index.php" class="btn btn-secondary">
                            <i class="fa fa-home"></i> Back to Home
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="/Crazy_C/includes/vendor/jquery/jquery.js"></script>
<script src="/Crazy_C/includes/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html> 