<?php
    include("init_user.php");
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
      <?php
        include("includes/temp/navbar.php");
      ?>
    </header>

    <!-- Page Content -->
    <div class="page-heading products-heading header-text">
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div class="text-content">
              <h4>new arrivals</h4>
              <h2>Crazy products</h2>
            </div>
          </div>
        </div>
      </div>
    </div>

    
    <div class="products">
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div class="filters">
              <ul>
                  <li class="active" data-filter="*">All Products</li>
                  <li data-filter=".des">Featured</li>
                  <li data-filter=".dev">Flash Deals</li>
                  <li data-filter=".gra">Last Minute</li>
              </ul>
            </div>
          </div>
          <div class="col-md-12">
            <div class="filters-content">
                <div class="row grid">
                    <div class="col-lg-4 col-md-4 all des">
                      <div class="product-item">
                        <a href="#"><img src="includes/assets/images/sho.png" alt=""></a>
                        <div class="down-content">
                          <a href="#"><h4>Men Sport Sneaker </h4></a>
                          <h6>Tk 5,999.00</h6>
                          <p>Sleek white sneaker with perforated toe, leather upper, rubber sole.</p>
                          <ul class="stars">
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                          </ul>
                          <!-- <span>Reviews (12)</span> -->
                          <form method="POST" action="cart.php" style="margin-top: 10px;">
                            <input type="hidden" name="product_id" value="1">
                            <input type="hidden" name="product_name" value="Men Sport Sneaker">
                            <input type="hidden" name="product_price" value="5999.00">
                            <input type="hidden" name="product_image" value="includes/assets/images/sho.png">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" name="add_to_cart" class="btn btn-primary btn-sm" style="width: 100%;">
                              <i class="fa fa-shopping-cart"></i> Add to Cart
                            </button>
                          </form>
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-4 col-md-4 all dev">
                      <div class="product-item">
                        <a href="#"><img src="includes/assets/images/pen.png" alt=""></a>
                        <div class="down-content">
                          <a href="#"><h4>Formal Pant</h4></a>
                          <h6>Tk 2,999.00</h6>
                          <p>Men's Super Premium Official Formal Pants – Elegance Meets Excellence.</p>
                          <ul class="stars">
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                          </ul>
                          <!-- <span>Reviews (24)</span> -->
                          <form method="POST" action="cart.php" style="margin-top: 10px;">
                            <input type="hidden" name="product_id" value="2">
                            <input type="hidden" name="product_name" value="Formal Pant">
                            <input type="hidden" name="product_price" value="2999.00">
                            <input type="hidden" name="product_image" value="includes/assets/images/pen.png">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" name="add_to_cart" class="btn btn-primary btn-sm" style="width: 100%;">
                              <i class="fa fa-shopping-cart"></i> Add to Cart
                            </button>
                          </form>
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-4 col-md-4 all gra">
                      <div class="product-item">
                        <a href="#"><img src="includes/assets/images/shart.jpg" alt=""></a>
                        <div class="down-content">
                          <a href="#"><h4>Formal Shart</h4></a>
                          <h6>TK 2,499.00</h6>
                          <p>Slim Fit Blank Cotton Long Sleeve Formal Shirt For Menr.</p>
                          <ul class="stars">
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                          </ul>
                          <!-- <span>Reviews (36)</span> -->
                          <form method="POST" action="cart.php" style="margin-top: 10px;">
                            <input type="hidden" name="product_id" value="3">
                            <input type="hidden" name="product_name" value="Formal Shart">
                            <input type="hidden" name="product_price" value="2499.00">
                            <input type="hidden" name="product_image" value="includes/assets/images/shart.jpg">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" name="add_to_cart" class="btn btn-primary btn-sm" style="width: 100%;">
                              <i class="fa fa-shopping-cart"></i> Add to Cart
                            </button>
                          </form>
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-4 col-md-4 all gra">
                      <div class="product-item">
                        <a href="#"><img src="includes/assets/images/t-shart.avif" alt=""></a>
                        <div class="down-content">
                          <a href="#"><h4>T-Shart</h4></a>
                          <h6>TK 999.00</h6>
                          <p>Stylish Short Sleave T Shirt For Men - T Shirt.</p>
                          <ul class="stars">
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                          </ul>
                          <!-- <span>Reviews (48)</span> -->
                          <form method="POST" action="cart.php" style="margin-top: 10px;">
                            <input type="hidden" name="product_id" value="4">
                            <input type="hidden" name="product_name" value="T-Shart">
                            <input type="hidden" name="product_price" value="999.00">
                            <input type="hidden" name="product_image" value="includes/assets/images/t-shart.avif">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" name="add_to_cart" class="btn btn-primary btn-sm" style="width: 100%;">
                              <i class="fa fa-shopping-cart"></i> Add to Cart
                            </button>
                          </form>
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-4 col-md-4 all dev">
                      <div class="product-item">
                        <a href="#"><img src="includes/assets/images/half_pant.webp" alt=""></a>
                        <div class="down-content">
                          <a href="#"><h4>Short Pant</h4></a>
                          <h6>Tk 699.00</h6>
                          <p>Two Quarter Fashionable Cotton Short Pant for Men.</p>
                          <ul class="stars">
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                          </ul>
                          <!-- <span>Reviews (60)</span> -->
                          <form method="POST" action="cart.php" style="margin-top: 10px;">
                            <input type="hidden" name="product_id" value="5">
                            <input type="hidden" name="product_name" value="Short Pant">
                            <input type="hidden" name="product_price" value="699.00">
                            <input type="hidden" name="product_image" value="includes/assets/images/half_pant.webp">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" name="add_to_cart" class="btn btn-primary btn-sm" style="width: 100%;">
                              <i class="fa fa-shopping-cart"></i> Add to Cart
                            </button>
                          </form>
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-4 col-md-4 all des">
                      <div class="product-item">
                        <a href="#"><img src="includes/assets/images/panjabi.png" alt=""></a>
                        <div class="down-content">
                          <a href="#"><h4>Panjabi</h4></a>
                          <h6>TK 2,999.00</h6>
                          <p>Panjabi -Black embroidered hand-chest and neck Feshwari cotton.</p>
                          <ul class="stars">
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                            <li><i class="fa fa-star"></i></li>
                          </ul>
                          <!-- <span>Reviews (72)</span> -->
                          <form method="POST" action="cart.php" style="margin-top: 10px;">
                            <input type="hidden" name="product_id" value="6">
                            <input type="hidden" name="product_name" value="Panjabi">
                            <input type="hidden" name="product_price" value="2999.00">
                            <input type="hidden" name="product_image" value="includes/assets/images/panjabi.png">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" name="add_to_cart" class="btn btn-primary btn-sm" style="width: 100%;">
                              <i class="fa fa-shopping-cart"></i> Add to Cart
                            </button>
                          </form>
                        </div>
                      </div>
                    </div>
                </div>
            </div>
          </div>
          <div class="col-md-12">
            <ul class="pages">
              <li><a href="#">1</a></li>
              <li class="active"><a href="#">2</a></li>
              <li><a href="#">3</a></li>
              <li><a href="#">4</a></li>
              <li><a href="#"><i class="fa fa-angle-double-right"></i></a></li>
            </ul>
          </div>
        </div>
      </div>
    </div>

    
    <footer>
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div class="inner-content">
              <p>Copyright &copy; 2020 Crazy Cart Ltd.</p>
            </div>
          </div>
        </div>
      </div>
    </footer>


<?php
    include("includes/temp/footer.php");
?>