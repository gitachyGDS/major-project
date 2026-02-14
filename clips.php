<?php
session_start();

// Products Array
$products = [
    ['name' => 'Blue Heart', 'price' => 150, 'image' => 'assets/img/blue heart korean.jpg'],
    ['name' => 'Gold Earring', 'price' => 299, 'image' => 'assets/img/gold earring.jpg'],
    ['name' => 'Stainless Korean', 'price' => 70, 'image' => 'assets/img/img8.jpg'],
    ['name' => 'stainless pearl', 'price' => 70, 'image' => 'assets/img/img15.jpg'],

     ['name' => 'Korean Tops Design', 'price' => 150, 'image' => 'assets/img/korean tops.jpg'],
    ['name' => 'silver needle ', 'price' => 350, 'image' => 'assets/img/silver needle cute earring.jpg'],
    ['name' => 'stud earrring', 'price' => 250, 'image' => 'assets/img/stud earring.jpg'],
    ['name' => 'Stainless tarnish', 'price' => 200, 'image' => 'assets/img/stainless steel tarnish.jpg'],
    
     ['name' => 'Stainless ', 'price' => 350, 'image' => 'assets/img/stainless earrings.jpg'],
    ['name' => 'Red pearl', 'price' => 350, 'image' => 'assets/img/red pearl korean.jpg'],
    ['name' => 'Korean Style cute Earring', 'price' => 350, 'image' => 'assets/img/korean style cute earrings.webp'],
    ['name' => 'gold Plated shiny', 'price' => 250, 'image' => 'assets/img/gold plated shiny trimp.jpg'],
    
     ['name' => 'Black Stund', 'price' => 350, 'image' => 'assets/img/black stund.jpg'],
    ['name' => 'Standless korean', 'price' => 200, 'image' => 'assets/img/stundless korean.jpg'],
    ['name' => 'White Pearl', 'price' => 150, 'image' => 'assets/img/white pearl.jpg'],
    
    
];

// Products Array with numeric IDs matching cart.php
$products = [
    75 => ['name' => 'Blue Heart Clip', 'price' => 150, 'image' => 'assets/img/blue heart korean.jpg'],
    76 => ['name' => 'Stainless Korean Clip', 'price' => 70, 'image' => 'assets/img/img8.jpg'],
    77 => ['name' => 'stainless pearl Clip', 'price' => 70, 'image' => 'assets/img/img15.jpg'],
    78 => ['name' => 'Korean Tops Design Clip', 'price' => 150, 'image' => 'assets/img/korean tops.jpg'],
    79 => ['name' => 'silver needle Clip', 'price' => 350, 'image' => 'assets/img/silver needle cute earring.jpg'],
    80 => ['name' => 'stud earring Clip', 'price' => 250, 'image' => 'assets/img/stud earring.jpg'],
    81 => ['name' => 'Stainless tarnish Clip', 'price' => 200, 'image' => 'assets/img/stainless steel tarnish.jpg'],
    82 => ['name' => 'Stainless Clip', 'price' => 350, 'image' => 'assets/img/stainless earrings.jpg'],
    83 => ['name' => 'Red pearl Clip', 'price' => 350, 'image' => 'assets/img/red pearl korean.jpg'],
    84 => ['name' => 'Korean Style cute Earring Clip', 'price' => 350, 'image' => 'assets/img/korean style cute earrings.webp'],
    85 => ['name' => 'gold Plated shiny Clip', 'price' => 250, 'image' => 'assets/img/gold plated shiny trimp.jpg'],
    86 => ['name' => 'Black Stud Clip', 'price' => 350, 'image' => 'assets/img/black stund.jpg'],
    87 => ['name' => 'Standless korean Clip', 'price' => 200, 'image' => 'assets/img/stundless korean.jpg'],
    88 => ['name' => 'White Pearl Clip', 'price' => 150, 'image' => 'assets/img/white pearl.jpg']
];

// Add to cart logic
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["add_to_cart"])) {
    $productId = $_POST["product_id"];
    if (!isset($_SESSION["cart"])) {
        $_SESSION["cart"] = [];
    }
    if (!isset($_SESSION["cart"][$productId])) {
        $_SESSION["cart"][$productId] = 1;
    } else {
        $_SESSION["cart"][$productId]++;
    }
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Add to cart logic with validation
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["add_to_cart"])) {
    $productId = filter_var($_POST["product_id"], FILTER_VALIDATE_INT);
    if ($productId !== false && isset($products[$productId])) {
        if (!isset($_SESSION["cart"])) {
            $_SESSION["cart"] = [];
        }
        if (!isset($_SESSION["cart"][$productId])) {
            $_SESSION["cart"][$productId] = 1;
        } else {
            $_SESSION["cart"][$productId]++;
        }
        $_SESSION['message'] = "Product added to cart successfully!";
        header("Location: cart.php");
        exit();
    } else {
        $_SESSION['error'] = "Invalid product ID.";
    }
}

// Remove from cart logic
if (isset($_GET["remove"])) {
    $removeId = $_GET["remove"];
    if (isset($_SESSION["cart"][$removeId])) {
        unset($_SESSION["cart"][$removeId]);
    }
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Jhumka Shop</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; }
        #header-area { background: #333; color: #fff; padding: 10px 0; }
        .ruby-container { width: 100%; margin: auto; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; }
        .logo-area img { height: 100px, width:100px; }
        nav ul { list-style: none; margin: 0; padding: 0; display: flex; gap: 15px; }
        nav ul li a { color: white; text-decoration: none; padding: 8px 12px; }
        nav ul li a:hover { background: none; border-radius: 4px; }
        .products { display: flex; flex-wrap: wrap; justify-content: center; gap: 20px; padding: 20px;  padding-bottom: 50px; }
        .product-card { border: 1px solid #ccc; border-radius: 10px; padding: 10px; width: 250px; text-align: center; }
        .product-card img { width: 100%; height: 200px; object-fit: cover; border-radius: 10px; }
        .product-card button { padding: 10px 20px; background-color: black; color: white; border: none; border-radius: 5px; cursor: pointer; }
        .cart { width: 90%; margin: 20px auto; }
        .cart table { width: 100%; border-collapse: collapse; }
        .cart th, .cart td { padding: 10px; border: 1px solid #ccc; text-align: center; }
        .cart img { width: 70px; height: 70px; object-fit: cover; border-radius: 5px; }
        .remove-btn { background: #d9534f; color: white; border: none; padding: 6px 12px; cursor: pointer; border-radius: 4px; }
        footer { background-color:black; color:#fff; padding:60px 40px 20px; position:relative; }
        footer div.shape { background:#b6c9bc; height:80px; width:100%; border-bottom-left-radius:80% 100%; border-bottom-right-radius:80% 100%; margin-top:-80px; }
        footer .footer-flex { display:flex; flex-wrap:wrap; justify-content:space-between; gap:30px; }
        footer h4 { margin-bottom: 10px; }
        footer ul { list-style:none; padding:0; }
        footer ul li a { color:white; text-decoration:none; }
        footer ul li a:hover { text-decoration: underline; }
        footer form input[type=email] { padding:12px 20px; border-radius:30px; border:none; font-size:16px; }
        footer form button { background-color:#e2b300; border:none; padding:12px 25px; border-radius:30px; font-size:16px; font-weight:bold; color:white; cursor:pointer; }
        footer .social-icons a { color:white; font-size:20px; margin-right:15px; }
        footer .social-icons { display:flex; justify-content:center; margin-top:40px; flex-wrap: wrap; }
    </style>
</head>
<body>
<!DOCTYPE html>
<html class="no-js" lang="zxx">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="meta description">

    <title>Jhumka Shop</title>

    <!--=== Favicon ===-->
    <link rel="shortcut icon" href="assets/img/favicon.ico" type="image/x-icon"/>

    <!--== Google Fonts ==-->
    <link rel="stylesheet" type="text/css"
          href="https://fonts.googleapis.com/css?family=Droid+Serif:400,400i,700,700i"/>
    <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Montserrat:400,700"/>
    <link rel="stylesheet" type="text/css"
          href="https://fonts.googleapis.com/css?family=Playfair+Display:400,400i,700,700i"/>

    <!--=== Bootstrap CSS ===-->
    <link href="assets/css/vendor/bootstrap.min.css" rel="stylesheet">
    <!--=== Font-Awesome CSS ===-->
    <link href="assets/css/vendor/font-awesome.css" rel="stylesheet">
    <!--=== Plugins CSS ===-->
    <link href="assets/css/plugins.css" rel="stylesheet">
    <!--=== Main Style CSS ===-->
    <link href="assets/css/style.css" rel="stylesheet">

    <!-- Modernizer JS -->
    <script src="assets/js/vendor/modernizr-2.8.3.min.js"></script>


    <!--[if lt IE 9]>
    <script src="//oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
    <script src="//oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
</head>
<body>

<!--== Header Area Start ==-->
<header id="header-area">
    <div class="ruby-container">
        <div class="row">
            <!-- Logo Area Start -->
            <div class="col-3 col-lg-1 col-xl-2 m-auto">
                <a href="index.html" class="logo-area">
                    <img src="assets/img/photo0.jpg" alt="Logo" class="img-fluid"/>
                </a>
            </div>
            <!-- Logo Area End -->

            <!-- Navigation Area Start -->
            <div class="col-3 col-lg-9 col-xl-8 m-auto">
                <div class="main-menu-wrap">
                    <nav id="mainmenu">
                        <ul>
                            <li><a href="index.html">Home</a></li>
                           <li><a href="shop.php">Shop</a></li>
                          
                           
                             
                         <li class="dropdown-show"><a href="#">Categories</a>
                                <ul class="dropdown-nav">
                                   <li><a href="korean_earring.php">Korean Earrings</a></li>
                                    <li><a href="Bouquet.php">Bouquet</a></li>
                                    <li><a href="bracelets.php">Bracelets</a></li>
                                    <li><a href="Crystal_hair_comb.php">Crystal hair comb</a></li>
                                     <li><a href="Waist_chain.php">Waist chain</a></li>
                                       <li><a href="necklace.php">Necklaces</a></li>
                                     
                                    
                                   
                                </ul>
                            </li>
                           
                            <li><a href="contact.html">Contact Us</a></li>
                        </ul>
                    </nav>
                </div>
            </div>
            <!-- Navigation Area End -->

            <!-- Header Right Meta Start -->
            <div class="col-6 col-lg-2 m-auto">
                <div class="header-right-meta text-right">
                    <ul>
                        <li><a href="#" class="modal-active"><i class="fa fa-search"></i></a></li>
                        <li class="settings"><a href="#"><i class="fa fa-cog"></i></a>
                            <div class="site-settings d-block d-sm-flex">
                                <dl class="currency">
                                    <dt>Currency</dt>
                                    <dd class="current"><a href="#">USD</a></dd>
                                    <dd><a href="#">AUD</a></dd>
                                    <dd><a href="#">CAD</a></dd>
                                    <dd><a href="#">BDT</a></dd>
                                </dl>

                                <dl class="my-account">
                                    <dt>My Account</dt>
                                    <dd><a href="#">Dashboard</a></dd>
                                    <dd><a href="#">Profile</a></dd>
                                    <dd><a href="#">Sign</a></dd>
                                </dl>

                                <dl class="language">
                                    <dt>Language</dt>
                                    <dd class="current"><a href="#">English (US)</a></dd>
                                    <dd><a href="#">English (UK)</a></dd>
                                    <dd><a href="#">Chinees</a></dd>
                                    <dd><a href="#">Bengali</a></dd>
                                    <dd><a href="#">Hindi</a></dd>
                                    <dd><a href="#">Japanees</a></dd>
                                </dl>
                            </div>
                        </li>
                        <li class="shop-cart"><a href="#"><i class="fa fa-shopping-bag"></i> <span
                                class="count">3</span></a>
                            <div class="mini-cart">
                                <div class="mini-cart-body">
                                    <div class="single-cart-item d-flex">
                                        <figure class="product-thumb">
                                            <a href="#"><img class="img-fluid" src="assets/img/product-1.jpg"
                                                             alt="Products"/></a>
                                        </figure>

                                        <div class="product-details">
                                            <h2><a href="#">Sprite Yoga Companion</a></h2>
                                            <div class="cal d-flex align-items-center">
                                                <span class="quantity">3</span>
                                                <span class="multiplication">X</span>
                                                <span class="price">$77.00</span>
                                            </div>
                                        </div>
                                        <a href="#" class="remove-icon"><i class="fa fa-trash-o"></i></a>
                                    </div>
                                    <div class="single-cart-item d-flex">
                                        <figure class="product-thumb">
                                            <a href="#"><img class="img-fluid" src="assets/img/product-2.jpg"
                                                             alt="Products"/></a>
                                        </figure>
                                        <div class="product-details">
                                            <h2><a href="#">Yoga Companion Kit</a></h2>
                                            <div class="cal d-flex align-items-center">
                                                <span class="quantity">2</span>
                                                <span class="multiplication">X</span>
                                                <span class="price">$6.00</span>
                                            </div>
                                        </div>
                                        <a href="#" class="remove-icon"><i class="fa fa-trash-o"></i></a>
                                    </div>
                                    <div class="single-cart-item d-flex">
                                        <figure class="product-thumb">
                                            <a href="#"><img class="img-fluid" src="assets/img/product-3.jpg"
                                                             alt="Products"/></a>
                                        </figure>
                                        <div class="product-details">
                                            <h2><a href="#">Sprite Yoga Companion Kit</a></h2>
                                            <div class="cal d-flex align-items-center">
                                                <span class="quantity">1</span>
                                                <span class="multiplication">X</span>
                                                <span class="price">$116.00</span>
                                            </div>
                                        </div>
                                        <a href="#" class="remove-icon"><i class="fa fa-trash-o"></i></a>
                                    </div>
                                </div>
                                <div class="mini-cart-footer">
                                    <a href="checkout.html" class="btn-add-to-cart">Checkout</a>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
            <!-- Header Right Meta End -->
        </div>
    </div>
</header>
<!--== Header Area End ==-->

<div class="products">
    <?php foreach ($products as $index => $product): ?>
        <form method="post" class="product-card">
            <img src="<?php echo $product['image']; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" />
            <h3><?php echo htmlspecialchars($product['name']); ?></h3>
            <p>Rs. <?php echo $product['price']; ?></p>
            <input type="hidden" name="product_id" value="<?php echo $index; ?>" />
            <button type="submit" name="add_to_cart">Add to Cart</button>
        </form>
    <?php endforeach; ?>
</div>


<!-- Footer Area Start -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>E-commerce Footer with Icons</title>
  <!-- Font Awesome CDN for icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <style>
    body {
      margin: 0;
      font-family: Arial, Helvetica, sans-serif;
      background-color: #f5f5f5;
    }

    .footer {
      background-color: black;
      color: #fff;
      padding: 60px 40px 20px;
      position: relative;
    }

    .footer-wave {
      background: #b6c9bc;
      height: 80px;
      width: 100%;
      border-bottom-left-radius: 80% 100%;
      border-bottom-right-radius: 80% 100%;
      margin-top: -80px;
    }

    .footer-columns {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      gap: 30px;
      padding-top: 20px;
    }

    .footer-columns div {
      flex: 1;
      min-width: 180px;
    }

    .footer-columns h4 {
      font-size: 16px;
      margin-bottom: 15px;
    }

    .footer-columns ul {
      list-style: none;
      padding: 0;
    }

    .footer-columns ul li {
      margin-bottom: 10px;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .footer-columns ul li a {
      color: white;
      text-decoration: none;
      flex: 1;
    }

    .footer-columns ul li a:hover {
      text-decoration: underline;
    }

    /* Icon color and size for list items */
    .footer-columns ul li i {
      color: #e2b300;
      min-width: 18px;
      font-size: 18px;
    }

    .newsletter p {
      margin-bottom: 10px;
    }

    .newsletter form {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
    }

    .newsletter input[type="email"] {
      padding: 12px 20px;
      border-radius: 30px;
      border: none;
      flex: 1;
      font-size: 16px;
    }

    .newsletter button {
      background-color: #e2b300;
      border: none;
      padding: 12px 25px;
      border-radius: 30px;
      font-size: 16px;
      font-weight: bold;
      color: white;
      cursor: pointer;
    }

    .footer-bottom {
      display: flex;
      flex-direction: column;
      align-items: center;
      margin-top: 30px;
      width: 100%;
    }

    .social-icons {
      margin-bottom: 10px;
    }

    .social-icons a {
      color: white;
      font-size: 20px;
      margin-right: 15px;
      transition: color 0.3s;
    }

    .social-icons a:hover {
      color: #e2b300;
    }

    /* Horizontal line spanning full width */
    .footer-divider {
      border-top: 1px solid #555;
      margin: 30px 0 10px;
      width: 100%;
    }

    .copyright {
      font-size: 14px;
      color: #aaa;
      text-align: center;
      width: 100%;
    }

    /* Responsive */
    @media (max-width: 600px) {
      .footer-columns {
        flex-direction: column;
      }
      .footer-columns div {
        min-width: 100%;
      }
      .footer-bottom {
        margin-top: 20px;
      }
      .social-icons a {
        margin-right: 10px;
        font-size: 18px;
      }
    }
  </style>
</head>
<body>

  <footer class="footer">
    <div class="footer-wave"></div>
    <div class="footer-content">
      <div class="footer-columns">
        <div>
          <h4>SHOP</h4>
          <ul>
            <li><a href="korean_earring.php">Korean Earrings </a></li>
            <li><a href="Bouquet.php">Bouquet</a></li>
            <li><a href="bracelets.php">Bracelet</a></li>
            <li><a href="Crystal_hair_comb.php">Crystal hair comb</a></li>
            <li><a href="Waist_chain.php">Waist Chain</a></li>
            <li><a href="necklace.php">Necklaces</a></li>
          </ul>
        </div>
        <div>
          <h4>ABOUT</h4>
          <ul>
            <li><a href="#">Our Story</a></li>
            <li><a href="#">Responsibility</a></li>
            <li><a href="#">Privacy & Policy</a></li>
            <li><a href="#">Wholesale</a></li>
            <li><a href="#">Careers</a></li>
          </ul>
        </div>
        <div>
          <h4>CONTACT</h4>
          <ul>
            <li><i class="fas fa-phone"></i><a href="tel:986941833">986941833</a></li>
            <li><i class="fas fa-map-marker-alt"></i><span>Tulsipur-5 Tulsi Boarding Opposite side Dang, Nepal</span></li>
            <li><i class="fas fa-envelope"></i><a href="mailto:Olitika833@gmail.com">Olitika833@gmail.com</a></li>
          </ul>
        </div>
        <div class="newsletter">
          <p>Sign up to get 10% off your first order</p>
          <form>
            <input type="email" placeholder="Your Email Address" required />
            <button type="submit">Subscribe</button>
          </form>
        </div>
      </div>

      <div class="footer-bottom">
        <div class="social-icons">
          <a href="https://www.instagram.com/jhumkashop123?igsh=ZDd5c3MwM2w4cmo=" target="_blank" aria-label="Instagram">
            <i class="fab fa-instagram"></i>
          </a>
          <a href="https://www.facebook.com/profile.php?id=61572085155528" target="_blank" aria-label="Facebook">
            <i class="fab fa-facebook-f"></i>
          </a>
          <a href="https://www.tiktok.com/@jhumkashop?_t=ZS-8woDPfwpLrr&_r=1" target="_blank" aria-label="TikTok">
            <i class="fab fa-tiktok"></i>
          </a>
        </div>

        <div class="footer-divider"></div>

        <div class="copyright">
          &copy; 2025 Jhumka Shop. All Rights Reserved.
        </div>
      </div>
    </div>
  </footer>

</body>
</html>

<!-- Start All Modal Content -->
<!--== Product Quick View Modal Area Wrap ==-->
<div class="modal fade" id="quickView" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true"><img src="assets/img/cancel.png" alt="Close" class="img-fluid"/></span>
            </button>
            <div class="modal-body">
                <div class="quick-view-content single-product-page-content">
                    <div class="row">
                        <!-- Product Thumbnail Start -->
                        <div class="col-lg-5 col-md-6">
                            <div class="product-thumbnail-wrap">
                                <div class="product-thumb-carousel owl-carousel">
                                    <div class="single-thumb-item">
                                        <a href="single-product.html"><img class="img-fluid"
                                                                           src="assets/img/single-pro-thumb.jpg"
                                                                           alt="Product"/></a>
                                    </div>

                                    <div class="single-thumb-item">
                                        <a href="single-product.html"><img class="img-fluid"
                                                                           src="assets/img/single-pro-thumb-2.jpg"
                                                                           alt="Product"/></a>
                                    </div>

                                    <div class="single-thumb-item">
                                        <a href="single-product.html"><img class="img-fluid"
                                                                           src="assets/img/single-pro-thumb-3.jpg"
                                                                           alt="Product"/></a>
                                    </div>

                                    <div class="single-thumb-item">
                                        <a href="single-product.html"><img class="img-fluid"
                                                                           src="assets/img/single-pro-thumb-4.jpg"
                                                                           alt="Product"/></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Product Thumbnail End -->

                        <!-- Product Details Start -->
                        <div class="col-lg-7 col-md-6 mt-5 mt-md-0">
                            <div class="product-details">
                                <h2><a href="single-product.html">Hair clip</a></h2>

                                <div class="rating">
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star-half"></i>
                                    <i class="fa fa-star-o"></i>
                                </div>

                                <span class="price">250</span>

                                <div class="product-info-stock-sku">
                                    <span class="product-stock-status">In Stock</span>
                                    <span class="product-sku-status ml-5"><strong>SKU</strong> MH03</span>
                                </div>

                                <p class="products-desc">Ideal for cold-weathered training worked lorem ipsum outdoors,
                                    the Chaz Hoodie promises superior warmth with every wear. Thick material blocks out
                                    the wind as ribbed cuffs and bottom band seal in body heat Lorem ipsum dolor sit
                                    amet, consectetur adipisicing elit. Enim, reprehenderit.</p>
                                <div class="shopping-option-item">
                                    <h4>Color</h4>
                                    <ul class="color-option-select d-flex">
                                        <li class="color-item black">
                                            <div class="color-hvr">
                                                <span class="color-fill"></span>
                                                <span class="color-name">Black</span>
                                            </div>
                                        </li>

                                        <li class="color-item green">
                                            <div class="color-hvr">
                                                <span class="color-fill"></span>
                                                <span class="color-name">green</span>
                                            </div>
                                        </li>

                                        <li class="color-item orange">
                                            <div class="color-hvr">
                                                <span class="color-fill"></span>
                                                <span class="color-name">Orange</span>
                                            </div>
                                        </li>
                                    </ul>
                                </div>

                                <div class="product-quantity d-flex align-items-center">
                                    <div class="quantity-field">
                                        <label for="qty">Qty</label>
                                        <input type="number" id="qty" min="1" max="100" value="1"/>
                                    </div>

                                    <a href="cart.html" class="btn btn-add-to-cart">Add to Cart</a>
                                </div>
                            </div>
                        </div>
                        <!-- Product Details End -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--== Product Quick View Modal Area End ==-->
<!-- End All Modal Content -->

<!-- Scroll to Top Start -->
<a href="#" class="scrolltotop"><i class="fa fa-angle-up"></i></a>
<!-- Scroll to Top End -->


<!--=======================Javascript============================-->
<!--=== Jquery Min Js ===-->
<script src="assets/js/vendor/jquery-3.3.1.min.js"></script>
<!--=== Jquery Migrate Min Js ===-->
<script src="assets/js/vendor/jquery-migrate-1.4.1.min.js"></script>
<!--=== Popper Min Js ===-->
<script src="assets/js/vendor/popper.min.js"></script>
<!--=== Bootstrap Min Js ===-->
<script src="assets/js/vendor/bootstrap.min.js"></script>
<!--=== Plugins Min Js ===-->
<script src="assets/js/plugins.js"></script>

<!--=== Active Js ===-->
<script src="assets/js/active.js"></script>
</body>

</html>