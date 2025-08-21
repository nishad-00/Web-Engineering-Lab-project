<?php
session_start();
include("includes/db/db.php");

// Check if user is logged in
if (!isset($_SESSION['login_user'])) {
    header("Location: login.php");
    exit();
}

// Get user information
$user_email = $_SESSION['login_user'];
$statement = $connect->prepare("SELECT * FROM users WHERE email = ?");
$statement->execute([$user_email]);
$user = $statement->fetch();

// Get user's cart count
$cart_count = 0;
if(isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    foreach($_SESSION['cart'] as $item) {
        $cart_count += $item['quantity'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - Crazy Cart</title>
    <link href="/Crazy_C/includes/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/Crazy_C/includes/assets/css/fontawesome.css">
    <link rel="stylesheet" href="/Crazy_C/includes/assets/css/templatemo-sixteen.css">
    <style>
        .sidebar {
            min-height: 100vh;
            background: #343a40;
        }
        .sidebar .nav-link {
            color: #fff;
            padding: 15px 20px;
        }
        .sidebar .nav-link:hover {
            background: #495057;
        }
        .sidebar .nav-link.active {
            background: #007bff;
        }
        .main-content {
            padding: 20px;
        }
        .stat-card {
            background: linear-gradient(45deg, #007bff, #0056b3);
            color: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .stat-card h3 {
            font-size: 2.5rem;
            margin: 0;
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <nav class="col-md-2 d-none d-md-block sidebar">
            <div class="sidebar-sticky">
                <div class="text-center py-4">
                    <img src="/Crazy_C/includes/assets/images/crazy.png" alt="Logo" height="40" class="mb-2">
                    <h5 class="text-white">User Dashboard</h5>
                </div>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link active" href="dashboard.php">
                            <i class="fa fa-tachometer-alt"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">
                            <i class="fa fa-home"></i> Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="products.php">
                            <i class="fa fa-shopping-cart"></i> Shop Products
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="cart.php">
                            <i class="fa fa-shopping-bag"></i> My Cart
                            <?php if($cart_count > 0): ?>
                                <span class="badge badge-danger"><?php echo $cart_count; ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="orders.php">
                            <i class="fa fa-list"></i> My Orders
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="wishlist.php">
                            <i class="fa fa-heart"></i> Wishlist
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="edit_profile.php">
                            <i class="fa fa-user-edit"></i> Edit Profile
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact.php">
                            <i class="fa fa-envelope"></i> Contact Us
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">
                            <i class="fa fa-sign-out-alt"></i> Logout
                        </a>
                    </li>
                </ul>
            </div>
        </nav>

        <!-- Main content -->
        <main role="main" class="col-md-10 ml-sm-auto px-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Welcome, <?php echo htmlspecialchars($user['username']); ?>!</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <div class="btn-group mr-2">
                        <span class="text-muted">Member since <?php echo date('F j, Y', strtotime($user['created_at'])); ?></span>
                    </div>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="row">
                <div class="col-md-3">
                    <div class="stat-card">
                        <h3><?php echo $cart_count; ?></h3>
                        <p>Items in Cart</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card" style="background: linear-gradient(45deg, #28a745, #1e7e34);">
                        <h3>0</h3>
                        <p>Total Orders</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card" style="background: linear-gradient(45deg, #ffc107, #e0a800);">
                        <h3>0</h3>
                        <p>Wishlist Items</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card" style="background: linear-gradient(45deg, #dc3545, #c82333);">
                        <h3>0</h3>
                        <p>Reviews Given</p>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h5><i class="fa fa-bolt"></i> Quick Actions</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3">
                                    <a href="products.php" class="btn btn-primary btn-block mb-2">
                                        <i class="fa fa-shopping-cart"></i> Shop Now
                                    </a>
                                </div>
                                <div class="col-md-3">
                                    <a href="cart.php" class="btn btn-success btn-block mb-2">
                                        <i class="fa fa-shopping-bag"></i> View Cart
                                    </a>
                                </div>
                                <div class="col-md-3">
                                    <a href="orders.php" class="btn btn-info btn-block mb-2">
                                        <i class="fa fa-list"></i> My Orders
                                    </a>
                                </div>
                                <div class="col-md-3">
                                    <a href="contact.php" class="btn btn-warning btn-block mb-2">
                                        <i class="fa fa-envelope"></i> Contact Us
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Profile Information -->
            <div class="row mt-4">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5><i class="fa fa-user"></i> Profile Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="text-center mb-3">
                                <i class="fa fa-user-circle fa-4x text-primary"></i>
                            </div>
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Username:</strong></td>
                                    <td><?php echo htmlspecialchars($user['username']); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Email:</strong></td>
                                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Member Since:</strong></td>
                                    <td><?php echo date('F j, Y', strtotime($user['created_at'])); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Status:</strong></td>
                                    <td>
                                        <span class="badge badge-<?php echo $user['status'] == '1' ? 'success' : 'warning'; ?>">
                                            <?php echo $user['status'] == '1' ? 'Active' : 'Inactive'; ?>
                                        </span>
                                    </td>
                                </tr>
                            </table>
                            <div class="text-center">
                                <a href="edit_profile.php" class="btn btn-primary">
                                    <i class="fa fa-edit"></i> Edit Profile
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5><i class="fa fa-history"></i> Recent Activity</h5>
                        </div>
                        <div class="card-body">
                            <div class="text-center text-muted">
                                <i class="fa fa-shopping-bag fa-3x"></i>
                                <p>No recent activity</p>
                                <a href="products.php" class="btn btn-primary">Start Shopping</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Account Settings -->
            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h5><i class="fa fa-cog"></i> Account Settings</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3">
                                    <a href="edit_profile.php" class="btn btn-outline-primary btn-block mb-2">
                                        <i class="fa fa-user-edit"></i> Edit Profile
                                    </a>
                                </div>
                                <div class="col-md-3">
                                    <a href="change_password.php" class="btn btn-outline-warning btn-block mb-2">
                                        <i class="fa fa-key"></i> Change Password
                                    </a>
                                </div>
                                <div class="col-md-3">
                                    <a href="addresses.php" class="btn btn-outline-info btn-block mb-2">
                                        <i class="fa fa-map-marker-alt"></i> Manage Addresses
                                    </a>
                                </div>
                                <div class="col-md-3">
                                    <a href="logout.php" class="btn btn-outline-danger btn-block mb-2">
                                        <i class="fa fa-sign-out-alt"></i> Logout
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<script src="/Crazy_C/includes/vendor/jquery/jquery.js"></script>
<script src="/Crazy_C/includes/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html> 