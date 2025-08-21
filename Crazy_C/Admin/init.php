<?php
// Admin Initialization File

// 1. Start the session
session_start();

// 2. Include the database connection
// The ../ goes up one directory to the root, then into includes/db/
include("../includes/db/db.php");

// 3. IMPORTANT: Check if an admin is logged in
if (!isset($_SESSION['login_admin'])) {
    // If not, redirect them to the login page
    header("Location: ../login.php");
    exit(); // Stop the script from running further
}

// 4. Get the logged-in admin's information from the database
$admin_email = $_SESSION['login_admin'];
$statement = $connect->prepare("SELECT * FROM users WHERE email = ? AND role = 'admin'");
$statement->execute([$admin_email]);
$admin = $statement->fetch();

// 5. Security check: If the admin account was deleted or changed, log them out
if (!$admin) {
    session_destroy();
    header("Location: ../login.php");
    exit();
}

// This file is now ready. Any admin page that includes it will be secure.
?>