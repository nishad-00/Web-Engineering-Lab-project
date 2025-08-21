<?php
include("init_user.php");

$error_message = ''; // Variable to hold any error messages

// --- FORM PROCESSING ---
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // --- Server-side Validation ---
    if (empty($username) || empty($email) || empty($password)) {
        $error_message = "Please fill in all required fields.";
    } elseif ($password !== $confirm_password) {
        $error_message = "The passwords you entered do not match.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = "Please enter a valid email address.";
    } else {
        // Check if the email is already used
        $stmt = $connect->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        
        if ($stmt->rowCount() > 0) {
            $error_message = "An account with this email already exists. Please <a href='login.php'>login</a>.";
        } else {
            // --- Securely Hash the Password ---
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // --- Insert the New User into the Database ---
            $insert_stmt = $connect->prepare(
                "INSERT INTO users (username, email, password, role, status, created_at) VALUES (?, ?, ?, 'user', '1', NOW())"
            );
            
            if ($insert_stmt->execute([$username, $email, $hashed_password])) {
                // SUCCESS: Automatically log the user in and redirect
                $_SESSION['login_user'] = $email;
                header("Location: dashboard.php");
                exit();
            } else {
                $error_message = "Registration failed. Please try again.";
            }
        }
    }
}
?>

<div id="preloader">
    <div class="jumper">
        <div></div>
        <div></div>
        <div></div>
    </div>
</div>  
<header class="">
  <?php include("includes/temp/navbar.php"); ?>
</header>

<div class="container">
    <div class="row">
      <div class="col-md-12 mt-5 p-5">
        <div class="section-heading">
          <h2>Create Your Account</h2>
        </div>
        
        <?php if (!empty($error_message)): ?>
            <div class="alert alert-danger text-center"><?php echo $error_message; ?></div>
        <?php endif; ?>

      </div>
      <div class="col-md-12">
        <div class="contact-form">
          <form id="contact" action="register.php" method="post">
            <div class="row">
              <div class="col-lg-12 col-md-12 col-sm-12">
                <fieldset>
                  <input name="username" type="text" class="form-control" placeholder="Username" required="">
                </fieldset>
              </div>
              <div class="col-lg-12 col-md-12 col-sm-12">
                <fieldset>
                  <input name="email" type="email" class="form-control" placeholder="E-Mail Address" required="">
                </fieldset>
              </div>
              <div class="col-lg-12 col-md-12 col-sm-12">
                <fieldset>
                  <input name="password" type="password" class="form-control" placeholder="Password" required="">
                </fieldset>
              </div>
              <div class="col-lg-12 col-md-12 col-sm-12">
                <fieldset>
                  <input name="confirm_password" type="password" class="form-control" placeholder="Confirm Password" required="">
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset>
                  <button type="submit" id="form-submit" class="btn btn-danger btn-block">Register</button>
                </fieldset>
              </div>
               <div class="col-lg-12 mt-3 text-center">
                <a href="login.php">Already have an account? Login here</a>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
</div>

<footer>
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <div class="inner-content">
          <p>Copyright &copy; 2025 Crazy Cart Ltd.</p>
        </div>
      </div>
    </div>
  </div>
</footer>

<?php include("includes/temp/footer.php"); ?>