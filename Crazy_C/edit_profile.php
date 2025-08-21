<?php
session_start();
include("includes/db/db.php");

// Check if user is logged in
if (!isset($_SESSION['login_user'])) {
    header("Location: login.php");
    exit();
}

$user_email = $_SESSION['login_user'];
$message = '';
$error = '';

// Get current user data
$statement = $connect->prepare("SELECT * FROM users WHERE email = ?");
$statement->execute([$user_email]);
$user = $statement->fetch();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $current_password = $_POST['current_password'];
    
    // Validate current password
    if (!password_verify($current_password, $user['password'])) {
        $error = "Current password is incorrect";
    } else {
        // Check if email already exists (excluding current user)
        $check_statement = $connect->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $check_statement->execute([$email, $user['id']]);
        
        if ($check_statement->rowCount() > 0) {
            $error = "Email address already exists";
        } else {
            // Update user profile
            $update_statement = $connect->prepare("UPDATE users SET username = ?, email = ? WHERE id = ?");
            if ($update_statement->execute([$username, $email, $user['id']])) {
                $_SESSION['login_user'] = $email; // Update session with new email
                $message = "Profile updated successfully!";
                
                // Refresh user data
                $statement = $connect->prepare("SELECT * FROM users WHERE email = ?");
                $statement->execute([$email]);
                $user = $statement->fetch();
            } else {
                $error = "Failed to update profile";
            }
        }
    }
}

include("includes/temp/header.php");
?>

<!-- ***** Preloader Start ***** -->
<div id="preloader">
    <div class="jumper">
        <div></div>
        <div></div>
        <div></div>
    </div>
</div>  
<!-- ***** Preloader End ***** -->

<!-- Header -->
<header class="">
    <?php include("includes/temp/navbar.php"); ?>
</header>

<!-- Page Content -->
<div class="page-heading products-heading header-text">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="text-content">
                    <h4>Account Settings</h4>
                    <h2>Edit Profile</h2>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5><i class="fa fa-user-edit"></i> Edit Profile Information</h5>
                </div>
                <div class="card-body">
                    <?php if ($message): ?>
                        <div class="alert alert-success"><?php echo $message; ?></div>
                    <?php endif; ?>
                    
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <div class="form-group">
                            <label for="username"><strong>Username</strong></label>
                            <input type="text" class="form-control" id="username" name="username" 
                                   value="<?php echo htmlspecialchars($user['username']); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="email"><strong>Email Address</strong></label>
                            <input type="email" class="form-control" id="email" name="email" 
                                   value="<?php echo htmlspecialchars($user['email']); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="current_password"><strong>Current Password</strong></label>
                            <input type="password" class="form-control" id="current_password" 
                                   name="current_password" required>
                            <small class="form-text text-muted">Enter your current password to confirm changes</small>
                        </div>
                        
                        <div class="form-group">
                            <label><strong>Member Since</strong></label>
                            <p class="form-control-static"><?php echo date('F j, Y', strtotime($user['created_at'])); ?></p>
                        </div>
                        
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-save"></i> Update Profile
                            </button>
                            <a href="dashboard.php" class="btn btn-secondary">
                                <i class="fa fa-arrow-left"></i> Back to Dashboard
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include("includes/temp/footer.php"); ?> 