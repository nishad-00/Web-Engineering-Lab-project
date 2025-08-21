<nav class="navbar navbar-expand-lg">
        <div class="container">
          <a class="navbar-brand" href="index.php">
            <img src="/Crazy_C/includes/assets/images/crazy.png" alt="Crazy Cart Logo" height="40" style="margin-right: 10px;">
            <h2 style="display: inline-block; margin: 0;"> Crazy <em>Cart</em></h2>
          </a>
        
          <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarResponsive">
            <ul class="navbar-nav ml-auto">
              <li class="">
                <a class="nav-link" href="index.php">Home
                  <span class="sr-only">(current)</span>
                </a>
              </li> 
              <li class="nav-item">
                <a class="nav-link" href="products.php">Our Products</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="about.php">About Us</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="cart.php">
                  <i class="fa fa-shopping-cart"></i> Cart
                  <?php
                    $cart_count = 0;
                    if(isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
                      foreach($_SESSION['cart'] as $item) {
                        $cart_count += $item['quantity'];
                      }
                    }
                    if($cart_count > 0) {
                      echo '<span class="badge badge-danger">' . $cart_count . '</span>';
                    }
                  ?>
                </a>
              </li>
              <?php
                if(isset($_SESSION['login_user'])){
                  ?>
                    <li class="nav-item">
                      <a class="nav-link" href="dashboard.php">
                        <i class="fa fa-tachometer-alt"></i> Dashboard
                      </a>
                    </li>
                  <?php
                }
              ?>
              <?php
                if(isset($_SESSION['login_user'])){
                  ?>
                    <li class="nav-item">
                      <a class="nav-link" href="contact.php">Contact Us</a>
                    </li>
                  <?php
                }
              ?>
              <?php
                if(isset($_SESSION['login_admin'])){
                  ?>
                    <li class="nav-item">
                      <a class="nav-link" href="Admin/dashboard.php">
                        <i class="fa fa-user-shield"></i> Admin Panel
                      </a>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link" href="logout.php">Logout</a>
                    </li>
                  <?php
                }elseif(isset($_SESSION['login_user'])){
                  ?>
                    <li class="nav-item">
                      <a class="nav-link" href="logout.php">Logout</a>
                    </li>
                  <?php
                }else{
                  ?>
                    <li class="nav-item">
                      <a class="nav-link" href="login.php">Login</a>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link" href="register.php">Register</a>
                    </li>
                  <?php                  
                }
              ?>
            </ul>
          </div>
        </div>
      </nav>