<?php
session_start();

// Products Array (matching shop.php and cart.php)
$products = [
    1 => ['name' => 'Pearl Necklace', 'price' => 1200, 'image' => 'assets/img/pearl necklace.jpg'],
    2 => ['name' => 'Gold Earring', 'price' => 299, 'image' => 'assets/img/gold earring.jpg'],
    3 => ['name' => 'Black Stud', 'price' => 350, 'image' => 'assets/img/black stund.jpg'],
    4 => ['name' => 'Stud Earring', 'price' => 250, 'image' => 'assets/img/stud earring.jpg'],
    5 => ['name' => 'Korean Tops Design', 'price' => 250, 'image' => 'assets/img/korean tops design.jpg'],
    6 => ['name' => 'Rahima Earring', 'price' => 400, 'image' => 'assets/img/rahima.jpg'],
    7 => ['name' => 'Pinjada Earring', 'price' => 450, 'image' => 'assets/img/pinjada earring.jpg'],
    8 => ['name' => 'Korean Tops', 'price' => 250, 'image' => 'assets/img/korean tops.jpg'],
    9 => ['name' => 'Saira Sahara Earring', 'price' => 1199, 'image' => 'assets/img/saira sahara jhumka set.jpg'],
    10 => ['name' => 'Long layer Earrings', 'price' => 200, 'image' => 'assets/img/long layer earrings.jpg'],
    11 => ['name' => 'Korean Style cute Earring', 'price' => 350, 'image' => 'assets/img/korean style cute earrings.webp'],
    12 => ['name' => 'long Earring Design', 'price' => 300, 'image' => 'assets/img/long earring design.jpg'],
    13 => ['name' => 'Rani Necklace', 'price' => 1200, 'image' => 'assets/img/necklace.jpg'],
    14 => ['name' => 'Polki Jhumkas', 'price' => 400, 'image' => 'assets/img/polki jhumka.jpg'],
    15 => ['name' => 'Heavy Earrings set', 'price' => 1450, 'image' => 'assets/img/heavy earring jhumka set.jpg'],
    16 => ['name' => 'Gold Plated Shiny Trimp', 'price' => 250, 'image' => 'assets/img/gold plated shiny trimp.jpg'],
    17 => ['name' => 'Pearl Korean', 'price' => 150, 'image' => 'assets/img/img15.jpg'],
    18 => ['name' => 'Silver Needle Earrings', 'price' => 350, 'image' => 'assets/img/silver needle cute earring.jpg'],
    19 => ['name' => 'Gold Flower Korean Earring', 'price' => 200, 'image' => 'assets/img/Gold Flower korean.jpg'],
    20 => ['name' => 'Diverse Earring', 'price' => 599, 'image' => 'assets/img/diverse.jpg'],
    
    // Additional products for New Products section
    25 => ['name' => 'Colorful crystal', 'price' => 450, 'image' => 'assets/img/crystal hair accessories.jpeg'],
    51 => ['name' => 'Blue Heart', 'price' => 150, 'image' => 'assets/img/blue heart korean.jpg'],
    56 => ['name' => 'Stud earring', 'price' => 250, 'image' => 'assets/img/stud earring.jpg'],
    57 => ['name' => 'Stainless tarnish', 'price' => 200, 'image' => 'assets/img/stainless steel tarnish.jpg'],
    59 => ['name' => 'Red pearl', 'price' => 350, 'image' => 'assets/img/red pearl korean.jpg'],
    75 => ['name' => 'Blue Heart Clip', 'price' => 150, 'image' => 'assets/img/blue heart korean.jpg'],
    91 => ['name' => 'Evil eye wind chain', 'price' => 300, 'image' => 'assets/img/evil eye wind chaim.jpg'],
    
    // New product for Featured Products section
    29 => ['name' => 'Crystal crown', 'price' => 899, 'image' => 'assets/img/crystal crown.webp']
];

// Add to cart logic - stay on same page and show message
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["add_to_cart"])) {
    if (!isset($_SESSION['username'])) {
        $_SESSION['error'] = "Please login to add items to cart.";
        header("Location: login/login.php");
        exit();
    }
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
        $_SESSION['message'] = "✅ Product added to cart successfully!";
    } else {
        $_SESSION['error'] = "❌ Invalid product ID.";
    }
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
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

// Calculate total items in cart
$cart_count = 0;
if (isset($_SESSION['cart'])) {
    $cart_count = array_sum($_SESSION['cart']);
}

// Messages
$message = $_SESSION['message'] ?? "";
$error = $_SESSION['error'] ?? "";
unset($_SESSION['message'], $_SESSION['error']);
?>

<style>
       /* Navigation styles */
        nav ul { list-style: none; margin: 0; padding: 0; display: flex; gap: 15px; }
        nav ul li { position: relative; }
        nav ul li a { color: white; text-decoration: none; padding: 8px 12px; display: block; }
        nav ul li a:hover { background: none; border-radius: 4px; }
        
        /* Dropdown styles */
        nav ul li ul.dropdown-nav { 
            display: none;
            position: absolute;
            background: #333;
            min-width: 200px;
            z-index: 1000;
            top: 100%;
            left: 0;
            border-radius: 0 0 5px 5px;
        }
        nav ul li:hover ul.dropdown-nav {
            display: block;
        }
        nav ul li ul.dropdown-nav li {
            padding: 5px 0;
            border-bottom: 1px solid #444;
        }
        nav ul li ul.dropdown-nav li:last-child {
            border-bottom: none;
        }
        .products {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 30px;
            padding: 40px 20px;
            max-width: 1200px;
            margin: 0 auto;
        }
        .product-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow: hidden;
            transition: transform 0.3s ease;
        }
        .product-card:hover {
            transform: translateY(-5px);
        }
        .product-card img {
            width: 100%;
            height: 250px;
            object-fit: cover;
        }
        .product-info {
            padding: 15px;
        }
        .product-info h3 {
            margin: 0 0 10px;
            font-size: 1.1em;
            color: #333;
            text-align: center; /* Add this line to center the product names */
        }
        .product-price {
            color: #e2b300;
            font-weight: bold;
            font-size: 1.2em;
            margin-bottom: 15px;
            text-align: center; /* Add this line to center the product prices */
        }
        .add-to-cart-btn {
            width: 100%;
            padding: 10px;
            background: #000;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        .add-to-cart-btn:hover {
            background: #333;
        }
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

         /* Cart count badge */
        .cart-count {
            background: #e2b300;
            color: black;
            border-radius: 50%;
            padding: 2px 6px;
            font-size: 12px;
            margin-left: 5px;
            position: relative;
            top: -2px;
        }

        .featured-products {
            padding: 4px 0;
            background: #f8f9fa;
            margin-bottom: 0; /* Remove bottom margin since it's before banner */
        }
        
        .section-title {
            margin-bottom: 30px;
            background: none;
            height: auto;
        }
        
        .section-title:after {
            display: none;
        }
        
        .section-title h2 {
            font-size: 28px;
            font-weight: 700;
            color: #333;
            margin-bottom: 15px;
        }
        
        .products {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 25px;
            padding: 15px 0;
        }
        
        .product-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow: hidden;
            transition: transform 0.3s ease;
        }
        
        .product-card:hover {
            transform: translateY(-5px);
        }
        
        .product-card img {
            width: 100%;
            height: 250px;
            object-fit: cover;
        }
        
        .product-info {
            padding: 15px;
        }
        
        .product-info h3 {
            margin: 0 0 10px;
            font-size: 1.1em;
            color: #333;
            text-align: center; /* Add this line to center the product names */
        }
        
        .product-price {
            color: #e2b300;
            font-weight: bold;
            font-size: 1.2em;
            margin-bottom: 15px;
            text-align: center; /* Add this line to center the product prices */
        }
        
        .add-to-cart-btn {
            width: 100%;
            padding: 10px;
            background: #000;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        
        .add-to-cart-btn:hover {
            background: #333;
        }
        
        @media (max-width: 768px) {
            .products {
                grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
                gap: 20px;
                padding: 10px;
            }
            
            .section-title h2 {
                font-size: 24px;
            }
            
            .featured-products {
                padding: 30px 0;
            }
        }
        
        /* Profile Dropdown Styles */
        .profile-dropdown {
            position: relative;
            display: inline-block;
        }

        .profile-drop-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            color: white;
            font-weight: 500;
            font-size: 15px;
            padding: 8px;
        }

        .profile-dropdown-content {
            display: none;
            position: absolute;
            right: 0;
            background-color: #2c2c2c;
            min-width: 170px;
            box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.3);
            z-index: 1001;
            border-radius: 5px;
            margin-top: 5px;
        }

        .profile-dropdown-content a {
            color: white;
            padding: 12px 16px;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
        }

        .profile-dropdown-content a:hover {
            background-color: #444;
        }
        
        .profile-dropdown:hover .profile-dropdown-content {
            display: block;
        }
        
        .profile-drop-btn span {
            white-space: nowrap;
        }

        .profile-picture {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            object-fit: cover;
        }

        .profile-icon-placeholder {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background-color: #6c757d;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }

        .profile-icon-placeholder .fa-user {
            font-size: 16px;
        }

        /* Footer Styles */
        footer {
            background-color: black;
            color: #fff;
            padding: 60px 20px 20px;
            position: relative;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 14px;
        }
        .section-heading {
            position: relative;
            display: inline-block;
            padding-bottom: 8px;
            margin-bottom: 15px;
            font-size: 16px;
            font-weight: bold;
        }
        .section-heading:after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 100%;
            height: 2px;
            background-color: #e2b300;
        }
        .footer-columns-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 30px;
            padding-top: 20px;
            width: 100%;
            max-width: 1300px;
            margin: 0 auto;
            padding-left: 30px;
            padding-right: 30px;
        }
        .footer-column {
            flex: 1;
            min-width: 200px;
        }
        .footer-column.shop {
            margin-left: -10px;
        }
        .footer-column.contact {
            min-width: 180px;
            margin-left: -35px;
        }
        .footer-column.newsletter {
            flex: 0.8; /* Reduce width of newsletter column */
        }
        .footer-column.social-media-column {
            min-width: 150px;
            margin-left: 50px;
        }
        .social-media h6 {
            font-size: 12px;
            color: white;
            margin-bottom: 10px;
        }
        .social-links a {
            color: white;
            font-size: 20px;
            margin-right: 15px;
            display: inline-block;
        }
        .copyright {
            font-size: 14px;
        }
        .new-collection-tabs .product-name {
            color: black !important;
            font-weight: 600;
        }
        .new-collection-tabs .add-to-cart-btn {
            background-color: black !important;
            color: white !important;
            border: none;
            padding: 10px 16px;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        
        .new-collection-tabs .add-to-cart-btn:hover {
            background-color: #333 !important;
        }

        .new-products-area .add-to-cart-btn,
        #new-products-area .add-to-cart-btn {
            background-color: black !important;
            color: white !important;
            border: none;
            padding: 10px 16px;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        
        .new-products-area .add-to-cart-btn:hover,
        #new-products-area .add-to-cart-btn:hover {
            background-color: #333 !important;
        }

        .new-products-area .product-name,
        #new-products-area .product-name {
            color: black !important;
            font-weight: 600;
        }
        li a.active {
    color: #d82e2e !important;      /* Optional: make it stand out */
    text-decoration: none !important;/* Optional: remove underline */
}

li a.active:hover {
    color: #b91f1f !important;       /* Slightly darker on hover */
}
        </style>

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

    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>
<body>

<!--== Header Area Start ==-->
<header id="header-area">
    <div class="ruby-container">
        <div class="row">
            <!-- Logo Area Start -->
            <div class="col-3 col-lg-1 col-xl-2 m-auto">
                <a href="index.php" class="logo-area">
                    <img src="assets/img/bg-remover.png" alt="Logo" class="img-fluid"/>
                </a>
            </div>
            <!-- Logo Area End -->

            <!-- Navigation Area Start -->
            <div class="col-3 col-lg-9 col-xl-8 m-auto">
                <div class="main-menu-wrap">
                    <nav id="mainmenu">
                        <ul>
                            <li><a href="index.php" class="active">Home</a></li>
                           <li><a href="shop.php">Shop</a></li>
                          
                           
                             
                            <li class="dropdown-show"><a href="#">Categories</a>
                                <ul class="dropdown-nav">
                                    <li><a href="korean_earring.php">Korean Earrings</a></li>
                                    <li><a href="Bouquet.php">Bouquet</a></li>
                                    <li><a href="bracelets.php">bracelets</a> </li>
                                    <li><a href="Crystal_hair_comb.php">Crystal hair comb</a></li>
                                  
                                       <li><a href="necklace.php">Necklaces</a></li>
                                     
                                    
                                   
                                </ul>
                            </li>
                           
                            <li><a href="contact.php">Contact Us</a></li>
                        </ul>
                    </nav>
                </div>
            </div>
            <!-- Navigation Area End -->

           
            <!-- Header Right Meta Start -->
            <div class="col-6 col-lg-2 m-auto">
                <div class="header-right-meta text-right">
                    <ul>
                        
                     <!-- Font Awesome CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<!-- Header Section -->
<div class="header-right-meta text-right" 
     style="display: flex; justify-content: flex-end; align-items: center; gap: 25px; padding: 12px 20px;">
  
<!-- Search Bar -->
<form action="search_bar.php" method="GET" 
      style="display: flex; align-items: center; background-color: #fff; border-radius: 30px; padding: 2px 8px; margin-bottom: 2px;">
  <input type="text" name="query" placeholder="Search..." 
         style="border: none; outline: none; padding: 5px 8px; border-radius: 30px; font-size: 14px; width: 160px;" />
  <button type="submit" 
          style="border: none; background: none; cursor: pointer; font-size: 16px; color: #333;">
    <i class="fas fa-search"></i>
  </button>
</form>


  <!-- User Options -->
  <div class="user_option" style="display: flex; align-items: center; gap: 20px;">

    <?php if (isset($_SESSION['username'])): ?>
        <div class="profile-dropdown">
            <div class="profile-drop-btn">
                <?php if (!empty($_SESSION['profile_picture']) && file_exists($_SESSION['profile_picture'])): ?>
                    <img src="<?php echo htmlspecialchars($_SESSION['profile_picture']); ?>" alt="Profile" class="profile-picture">
                <?php else: ?>
                    <div class="profile-icon-placeholder">
                        <i class="fa fa-user"></i>
                    </div>
                <?php endif; ?>
                <span><?php echo htmlspecialchars($_SESSION['username']); ?></span>
            </div>
            <div class="profile-dropdown-content">
                <a href="dashboard.php">
                    <i class="fa fa-home"></i> Dashboard
                </a>
                <a href="profile.php">
                    <i class="fa fa-edit"></i> Edit Profile
                </a>
                <a href="login/logout.php">
                    <i class="fa fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
    <?php else: ?>
        <!-- Slim Login Button -->
        <a href="login/login.php" 
           style="
            text-decoration: none;
            background-color: #e2b300;
            color: black;
            font-weight: 500;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 15px;
            border: none;
            box-shadow: none;
            transition: background-color 0.3s;">
          LOGIN
        </a>

         <!-- Slim Sign up Button -->
        <a href="login/signup.php" 
           style="
           width: 100px;
            text-decoration: none;
            background-color: #e2b300;
            color: black;
            font-weight: 500;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 15px;
            border: none;
            box-shadow: none;
            transition: background-color 0.3s;">
          SIGN UP
        </a>
    <?php endif; ?>

    <!-- Cart Icon -->
    <!-- Cart Icon -->
                    <a href="cart.php" 
                       style="text-decoration: none; color: white; font-size: 16px; display: flex; align-items: center;">
                      <i class="fas fa-cart-shopping" style="font-size: 18px; margin-right: 6px;"></i>CART
                      <?php if ($cart_count > 0): ?>
                        <span class="cart-count"><?php echo $cart_count; ?></span>
                      <?php endif; ?>
                    </a>
                  </div>
                </div>
          
            </div>
            <!-- Header Right Meta End -->
        </div>
    </div>
</header>
<!--== Header Area End ==-->

<!-- Message Display Section -->
<?php if ($message || $error): ?>
<div style="position: fixed; bottom: 20px; right: 20px; z-index: 9999; max-width: 400px;">
    <?php if ($message): ?>
        <div style="
            background-color: #d4edda;
            color: #155724;
            padding: 15px 20px;
            border-radius: 8px;
            border: 1px solid #c3e6cb;
            margin-bottom: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            font-weight: 600;
            font-size: 14px;
            animation: slideInRight 0.5s ease-out;
        ">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>
    
    <?php if ($error): ?>
        <div style="
            background-color: #f8d7da;
            color: #721c24;
            padding: 15px 20px;
            border-radius: 8px;
            border: 1px solid #f5c6cb;
            margin-bottom: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            font-weight: 600;
            font-size: 14px;
            animation: slideInRight 0.5s ease-out;
        ">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>
</div>

<style>
@keyframes slideInRight {
    from {
        transform: translateX(100%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

/* Auto-hide messages after 5 seconds */
.message-auto-hide {
    animation: slideInRight 0.5s ease-out, fadeOut 0.5s ease-out 4.5s forwards;
}

@keyframes fadeOut {
    from {
        opacity: 1;
    }
    to {
        opacity: 0;
    }
}
</style>

<script>
// Auto-hide messages after 5 seconds
setTimeout(function() {
    const messages = document.querySelectorAll('[style*="position: fixed"]');
    messages.forEach(function(message) {
        message.style.animation = 'fadeOut 0.5s ease-out forwards';
        setTimeout(function() {
            message.remove();
        }, 500);
    });
}, 5000);
</script>
<?php endif; ?>

<!--== Banner Slider Start ==-->
<section id="banner-area">
    <div class="ruby-container">
        <div class="row">
            <div class="col-lg-12">
                <div id="banner-carousel" class="owl-carousel">
                    <!-- Banner Single Carousel Start -->
                    <div class="single-carousel-wrap slide-item-1" style="background-image: url('assets/img/slide-img-1.jpg'); background-size: cover; background-position: center; height: 160px;">
                        <div class="banner-caption text-center text-lg-left">
                            <?php if (isset($_SESSION['username'])): ?>
                                <h2 style="color: yellow; text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.5);">
                                    Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!
                                </h2>
                              
                            <?php else: ?>
                               
                            <?php endif; ?>
                
                        </div>
                    </div>
                    <!-- Banner Single Carousel End -->
                    
                    <!-- Banner Single Carousel Start -->
                    <div class="single-carousel-wrap slide-item-2" style="background-image: url('assets/img/slide-img-2.jpg'); background-size: cover; background-position: center; min-height: 350px;">
                        <div class="banner-caption text-center text-lg-left">
                           
                        </div>
                    </div>
                    <!-- Banner Single Carousel End -->
                </div>
            </div>
        </div>
    </div>
</section>
<!--== Banner Slider End ==-->

<!-- Products section after banner -->
<section class="featured-products">
    <div class="ruby-container">
        <div class="row">
            <div class="col-12">
                <div class="section-title text-center">
                    <h2>Featured Products</h2>
                </div>
            </div>
        </div>
        
        <div class="products">
            <?php foreach ($products as $id => $product): ?>
            <div class="product-card">
                <img src="<?= htmlspecialchars($product['image']) ?>" 
                     alt="<?= htmlspecialchars($product['name']) ?>"
                     onerror="this.src='assets/img/placeholder.jpg'">
                <div class="product-info">
                    <h3><?= htmlspecialchars($product['name']) ?></h3>
                    <div class="product-price">Rs. <?= number_format($product['price'], 0) ?></div>
                    <?php if (isset($_SESSION['username'])): ?>
                        <form method="POST" action="">
                            <input type="hidden" name="product_id" value="<?= $id ?>">
                            <button type="submit" name="add_to_cart" class="add-to-cart-btn">
                                Add to Cart
                            </button>
                        </form>
                    <?php else: ?>
                        <a href="login/login.php" class="add-to-cart-btn" style="display:block;text-align:center;background:rgb(8, 8, 7) ;color:white;font-weight:600;padding:10px;border-radius:5px;text-decoration:none;">Add to Cart</a>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!--== New Collection Area Start ==-->
<section id="new-collection-area" class="p-9">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <!-- Section Title Start -->
                <div class="section-title">
                    <h2>New Collection Products</h2>
                    <p>Best products on sale.</p>
                </div>
                <style>
/* Quantity Input Styling */
.single-product-item input[type="number"] {
    width: 70px;
     width: 60px;
      padding: 6px;
      margin-bottom: 10px;
      border-radius: 6px;
      border: 1px solid #ccc;
      
       text-align: center;
}

/* Button Styling */
.single-product-item form button {
 
    background-color: #000;
    color: #fff;
    border: none;
    padding: 10px 16px;
    border-radius: 8px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}


.single-product-item form button:hover {
background-color: #000;
      color: #fff;
      border: none;
      padding: 10px 16px;
      border-radius: 8px;
      cursor: pointer;
      transition: background-color 0.3s ease;
}

.single-product-item form button:active {
    transform: translateY(0);
    box-shadow: 0 1px 3px rgba(0,0,0,0.2);
}

/* Focus style for input */
.single-product-item input[type="number"]:focus {
    border-color: #555;
    outline: none;
    background-color: #fff;
}
</style>
                <!-- Section Title End -->
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12">
                <div class="new-collection-tabs">

                    <!-- Tab Menu Area Start -->
                    <ul class="nav tab-menu-wrap" id="myTab" role="tablist">
                        <li class="nav-item">
                            <a class="active" id="feature-products-tab" data-toggle="tab" href="#feature-products"
                               role="tab" aria-controls="feature-products-tab" aria-selected="true">Feature Products</a>
                        </li>
                        <li class="nav-item">
                            <a id="new-products-tab" data-toggle="tab" href="#new-products" role="tab"
                               aria-controls="new-products" aria-selected="false">New Products</a>
                        </li>
                        <li class="nav-item">
                            <a id="onsale-tab" data-toggle="tab" href="#onsale" role="tab" aria-controls="onsale"
                               aria-selected="false">Onsale</a>
                        </li>
                    </ul>
                    <!-- Tab Menu Area End -->
                    <!-- Tab Content Area Start -->
                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show active" id="feature-products" role="tabpanel"
                             aria-labelledby="feature-products-tab">
                            <div class="products-wrapper">
                                <div class="products-carousel owl-carousel">
                                    <!-- Single Product Item -->
                                     
                                    <div class="single-product-item text-center">
                                        

                                        <div class="product-details">
                                          
                                                                                  
                                            
    <img src="assets/img/saira sahara jhumka set.jpg" alt="saira sahara jhumka set">
    <div class="product-name" style="text-align: center;">Saira sahara jhumka set</div>
    <div class="product-price" style="text-align: center;">Rs. 1199</div>
    <?php if (isset($_SESSION['username'])): ?>
        <form method="POST" action="">
            <input type="hidden" name="product_id" value="9">
            <input type="number" name="quantity" value="1" min="1">
            <br>
            <button type="submit" name="add_to_cart" class="add-to-cart-btn">
                Add to Cart
            </button>
        </form>
    <?php else: ?>
        <a href="login/login.php" class="add-to-cart-btn" style="display:block;text-align:center;background:#e2b300;color:black;font-weight:600;padding:10px;border-radius:5px;text-decoration:none;">Add to Cart</a>
    <?php endif; ?>
                                        </div>

                                        <!-- Removed quick view button -->
                                        <!-- Removed wishlist and compare links -->
                                    </div>
                                    <!-- Single Product Item -->

                                    <!-- Single Product Item -->
                                    <div class="single-product-item text-center">
                                       

                                        <div class="product-details">
                                           
                                                                                                                                                                 
    <img src="assets/img/rahima.jpg" alt="rahima earring">
    <div class="product-name" style="text-align: center;">Rahima earring</div>
    <div class="product-price" style="text-align: center;">Rs. 400</div>
    <?php if (isset($_SESSION['username'])): ?>
        <form method="POST" action="">
            <input type="hidden" name="product_id" value="6">
            <input type="number" name="quantity" value="1" min="1">
            <br>
            <button type="submit" name="add_to_cart" class="add-to-cart-btn">
                Add to Cart
            </button>
        </form>
    <?php else: ?>
        <a href="login/login.php" class="add-to-cart-btn" style="display:block;text-align:center;background:#e2b300;color:black;font-weight:600;padding:10px;border-radius:5px;text-decoration:none;">Add to Cart</a>
    <?php endif; ?>
      
                                        </div>

                                        <!-- Removed quick view button -->
                                        <!-- Removed wishlist and compare links -->
                                    </div>
                                    <!-- Single Product Item -->

                                    <!-- Single Product Item -->
                                    <div class="single-product-item text-center">
                                        <div class="product-details">

<img src="assets/img/gold earring.jpg" alt="Gold earring">
    <div class="product-name" style="text-align: center;">Gold earring</div>
    <div class="product-price" style="text-align: center;">Rs. 299</div>
    <?php if (isset($_SESSION['username'])): ?>
        <form method="POST" action="">
            <input type="hidden" name="product_id" value="2">
            <input type="number" name="quantity" value="1" min="1">
            <br>
            <button type="submit" name="add_to_cart" class="add-to-cart-btn">
                Add to Cart
            </button>
        </form>
    <?php else: ?>
        <a href="login/login.php" class="add-to-cart-btn" style="display:block;text-align:center;background:#e2b300;color:black;font-weight:600;padding:10px;border-radius:5px;text-decoration:none;">Add to Cart</a>
    <?php endif; ?>
                                        </div>
                                        <!-- Removed quick view button -->
                                        <!-- Removed wishlist and compare links -->
                                    </div>
                                    <!-- Single Product Item -->

                                    <!-- Single Product Item -->
                                    <div class="single-product-item text-center">
                                      

                                        <div class="product-details">

<img src="assets/img/korean tops design.jpg" alt="korean_earring">
    <div class="product-name" style="text-align: center;">Korean tops design</div>
    <div class="product-price" style="text-align: center;">Rs. 250</div>
    <?php if (isset($_SESSION['username'])): ?>
        <form method="POST" action="">
            <input type="hidden" name="product_id" value="5">
            <input type="number" name="quantity" value="1" min="1">
            <br>
            <button type="submit" name="add_to_cart" class="add-to-cart-btn">
                Add to Cart
            </button>
        </form>
    <?php else: ?>
        <a href="login/login.php" class="add-to-cart-btn" style="display:block;text-align:center;background:#e2b300;color:black;font-weight:600;padding:10px;border-radius:5px;text-decoration:none;">Add to Cart</a>
    <?php endif; ?>             
                                        </div>

                                        <!-- Removed quick view button -->
                                        <!-- Removed wishlist and compare links -->
                                    </div>
                                    <!-- Single Product Item -->
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="new-products" role="tabpanel" aria-labelledby="new-products-tab">
                            <div class="products-wrapper">
                                <div class="products-carousel owl-carousel">
                                    <!-- Single Product Item -->
                                    <div class="single-product-item text-center">
                                        <figure class="product-thumb">
                                          
                                        <div class="product-details">
                                                                        
                                                
    <img src="assets/img/crystal hair accessories.jpeg" alt="Products">
    <div class="product-name" style="text-align: center;">Colorful crystal</div>
    <div class="product-price" style="text-align: center;">Rs. 450</div>
    <?php if (isset($_SESSION['username'])): ?>
        <form method="POST" action="">
            <input type="hidden" name="product_id" value="25">
            <input type="number" name="quantity" value="1" min="1">
            <br>
            <button type="submit" name="add_to_cart" class="add-to-cart-btn">
                Add to Cart
            </button>
        </form>
    <?php else: ?>
        <a href="login/login.php" class="add-to-cart-btn" style="display:block;text-align:center;background:#e2b300;color:black;font-weight:600;padding:10px;border-radius:5px;text-decoration:none;">Add to Cart</a>
    <?php endif; ?>          
                                     
                               
                            </div>

                            <!-- Removed quick view button -->
                            <!-- Removed wishlist and compare links -->
                        </div>
                                    <!-- Single Product Item -->

                                    <!-- Single Product Item -->
                                    <div class="single-product-item text-center">
                                      
      <div class="product-details">
                                                
                                                
    <img src="assets/img/pearl necklace.jpg" alt="Products">
    <div class="product-name" style="text-align: center;">Pearl Necklace</div>
    <div class="product-price" style="text-align: center;">Rs. 1200</div>
    <?php if (isset($_SESSION['username'])): ?>
        <form method="POST" action="">
            <input type="hidden" name="product_id" value="1">
            <input type="number" name="quantity" value="1" min="1">
            <br>
            <button type="submit" name="add_to_cart" class="add-to-cart-btn">
                Add to Cart
            </button>
        </form>
    <?php else: ?>
        <a href="login/login.php" class="add-to-cart-btn" style="display:block;text-align:center;background:#e2b300;color:black;font-weight:600;padding:10px;border-radius:5px;text-decoration:none;">Add to Cart</a>
    <?php endif; ?>        
                                        </div>

                                        <!-- Removed quick view button -->
                                        <!-- Removed wishlist and compare links -->
                                    </div>
                                    <!-- Single Product Item -->
                                    <!-- Single Product Item -->
                                    <div class="single-product-item text-center">
                                      
                                        <div class="product-details">

    <img src="assets/img/evil eye wind chaim.jpg" alt="Products">
    <div class="product-name" style="text-align: center;">Evil eye wind chain</div>
    <div class="product-price" style="text-align: center;">Rs. 300</div>
    <?php if (isset($_SESSION['username'])): ?>
        <form method="POST" action="">
            <input type="hidden" name="product_id" value="91">
            <input type="number" name="quantity" value="1" min="1">
            <br>
            <button type="submit" name="add_to_cart" class="add-to-cart-btn">
                Add to Cart
            </button>
        </form>
    <?php else: ?>
        <a href="login/login.php" class="add-to-cart-btn" style="display:block;text-align:center;background:#e2b300;color:black;font-weight:600;padding:10px;border-radius:5px;text-decoration:none;">Add to Cart</a>
    <?php endif; ?>          
                              
                               
                            </div>

                            <!-- Removed quick view button -->
                            <!-- Removed wishlist and compare links -->
                        </div>
                                    <!-- Single Product Item -->

                                    <!-- Single Product Item -->
                                    <div class="single-product-item text-center">
                                        
                                   <div class="product-details">

    <img src="assets/img/blue heart korean.jpg" alt="Products">
    <div class="product-name" style="text-align: center;">Blue Heart Clip</div>
    <div class="product-price" style="text-align: center;">Rs. 150</div>
    <?php if (isset($_SESSION['username'])): ?>
        <form method="POST" action="">
            <input type="hidden" name="product_id" value="75">
            <input type="number" name="quantity" value="1" min="1">
            <br>
            <button type="submit" name="add_to_cart" class="add-to-cart-btn">
                Add to Cart
            </button>
        </form>
    <?php else: ?>
        <a href="login/login.php" class="add-to-cart-btn" style="display:block;text-align:center;background:#e2b300;color:black;font-weight:600;padding:10px;border-radius:5px;text-decoration:none;">Add to Cart</a>
    <?php endif; ?>            

                                        </div>

                                        <!-- Removed quick view button -->
                                        <!-- Removed wishlist and compare links -->
                                    </div>
                                    <!-- Single Product Item -->

                                    <!-- Single Product Item -->
                                    <div class="single-product-item text-center">
                                        
                                         <div class="product-details">

    <img src="assets/img/stainless steel tarnish.jpg" alt="Products">
    <div class="product-name" style="text-align: center;">Stainless tarnish</div>
    <div class="product-price" style="text-align: center;">Rs. 200</div>
    <?php if (isset($_SESSION['username'])): ?>
        <form method="POST" action="">
            <input type="hidden" name="product_id" value="57">
            <input type="number" name="quantity" value="1" min="1">
            <br>
            <button type="submit" name="add_to_cart" class="add-to-cart-btn">
                Add to Cart
            </button>
        </form>
    <?php else: ?>
        <a href="login/login.php" class="add-to-cart-btn" style="display:block;text-align:center;background:#e2b300;color:black;font-weight:600;padding:10px;border-radius:5px;text-decoration:none;">Add to Cart</a>
    <?php endif; ?>      
                                  
                            </div>

                            <!-- Removed quick view button -->
                            <!-- Removed wishlist and compare links -->
                        </div>
                                    <!-- Single Product Item -->
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="onsale" role="tabpanel" aria-labelledby="onsale-tab">
                            <div class="products-wrapper">
                                <div class="products-carousel owl-carousel">




                                    <!-- Single Product Item -->
                                    <div class="single-product-item text-center">
                                      
                <div class="product-details">

    <img src="assets/img/gold heart.jpg" alt="Products">
    <div class="product-name" style="text-align: center;">Gold Heart</div>
    <div class="product-price" style="text-align: center;">Rs. 350</div>
    <?php if (isset($_SESSION['username'])): ?>
        <form method="POST" action="">
            <input type="hidden" name="product_id" value="51">
            <input type="number" name="quantity" value="1" min="1">
            <br>
            <button type="submit" name="add_to_cart" class="add-to-cart-btn">
                Add to Cart
            </button>
        </form>
    <?php else: ?>
        <a href="login/login.php" class="add-to-cart-btn" style="display:block;text-align:center;background:#e2b300;color:black;font-weight:600;padding:10px;border-radius:5px;text-decoration:none;">Add to Cart</a>
    <?php endif; ?>        
                                        </div>

                                        <!-- Removed quick view button -->
                                        <!-- Removed wishlist and compare links -->
                                    </div>
                                    <!-- Single Product Item -->

                                    <!-- Single Product Item -->
                                    <div class="single-product-item text-center">
                                      
                                        <div class="product-details">

    <img src="assets/img/korean tops design.jpg" alt="Products">
    <div class="product-name" style="text-align: center;">Korean Tops Design</div>
    <div class="product-price" style="text-align: center;">Rs. 250</div>
    <?php if (isset($_SESSION['username'])): ?>
        <form method="POST" action="">
            <input type="hidden" name="product_id" value="5">
            <input type="number" name="quantity" value="1" min="1">
            <br>
            <button type="submit" name="add_to_cart" class="add-to-cart-btn">
                Add to Cart
            </button>
        </form>
    <?php else: ?>
        <a href="login/login.php" class="add-to-cart-btn" style="display:block;text-align:center;background:#e2b300;color:black;font-weight:600;padding:10px;border-radius:5px;text-decoration:none;">Add to Cart</a>
    <?php endif; ?>                          
                                           
                                        </div>

                                        <!-- Removed quick view button -->
                                        <!-- Removed wishlist and compare links -->
                                    </div>
                                    <!-- Single Product Item -->

                                    <!-- Single Product Item -->
                                    <div class="single-product-item text-center">
                                        
                                         <div class="product-details">

    <img src="assets/img/red pearl korean.jpg" alt="products">
    <div class="product-name" style="text-align: center;">Red pearl</div>
    <div class="product-price" style="text-align: center;">Rs. 350</div>
    <?php if (isset($_SESSION['username'])): ?>
        <form method="POST" action="">
            <input type="hidden" name="product_id" value="59">
            <input type="number" name="quantity" value="1" min="1">
            <br>
            <button type="submit" name="add_to_cart" class="add-to-cart-btn">
                Add to Cart
            </button>
        </form>
    <?php else: ?>
        <a href="login/login.php" class="add-to-cart-btn" style="display:block;text-align:center;background:#e2b300;color:black;font-weight:600;padding:10px;border-radius:5px;text-decoration:none;">Add to Cart</a>
    <?php endif; ?>            

                                        </div>

                                        <!-- Removed quick view button -->
                                        <!-- Removed wishlist and compare links -->
                                    </div>
                                    <!-- Single Product Item -->
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Tab Content Area End -->
                </div>
            </div>
        </div>
    </div>
</section>
<!--== New Collection Area End ==-->


<!--== New Products Area Start ==-->
<section id="new-products-area" class="p-9">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <!-- Section Title Start -->
                <div class="section-title">
                    <h2>New Products</h2>
                    
                   
                </div>
                <!-- Section Title End -->
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12">
                <div class="products-wrapper">
                    <div class="new-products-carousel owl-carousel">
                        <!-- Single Product Item -->
                        <div class="single-product-item text-center">
                            <figure class="product-thumb">
                              
                            <div class="product-details">
                                                                        
                                                
    <img src="assets/img/crystal hair accessories.jpeg" alt="Products">
    <div class="product-name" style="text-align: center;">Colorful crystal</div>
    <div class="product-price" style="text-align: center;">Rs. 450</div>
    <?php if (isset($_SESSION['username'])): ?>
        <form method="POST" action="">
            <input type="hidden" name="product_id" value="25">
            <input type="number" name="quantity" value="1" min="1">
            <br>
            <button type="submit" name="add_to_cart" class="add-to-cart-btn">
                Add to Cart
            </button>
        </form>
    <?php else: ?>
        <a href="login/login.php" class="add-to-cart-btn" style="display:block;text-align:center;background:#e2b300;color:black;font-weight:600;padding:10px;border-radius:5px;text-decoration:none;">Add to Cart</a>
    <?php endif; ?>          
                                     
                               
                            </div>

                            <!-- Removed quick view button -->
                            <!-- Removed wishlist and compare links -->
                        </div>
                        <!-- Single Product Item -->

                        <!-- Single Product Item -->
                        <div class="single-product-item text-center">
                            

                            <div class="product-details">
                                                                                                  
    <img src="assets/img/pearl necklace.jpg" alt="Products">
    <div class="product-name" style="text-align: center;">Pearl Necklace</div>
    <div class="product-price" style="text-align: center;">Rs. 1200</div>
    <?php if (isset($_SESSION['username'])): ?>
        <form method="POST" action="">
            <input type="hidden" name="product_id" value="1">
            <input type="number" name="quantity" value="1" min="1">
            <br>
            <button type="submit" name="add_to_cart" class="add-to-cart-btn">
                Add to Cart
            </button>
        </form>
    <?php else: ?>
        <a href="login/login.php" class="add-to-cart-btn" style="display:block;text-align:center;background:#e2b300;color:black;font-weight:600;padding:10px;border-radius:5px;text-decoration:none;">Add to Cart</a>
    <?php endif; ?>          
                    

                               
                            </div>

                            <!-- Removed quick view button -->
                            <!-- Removed wishlist and compare links -->
                        </div>
                        <!-- Single Product Item -->

                        <!-- Single Product Item -->
                        <div class="single-product-item text-center">
                            

                            <div class="product-details">
                                                                                                                                
    <img src="assets/img/evil eye wind chaim.jpg" alt="Products">
    <div class="product-name" style="text-align: center;">Evil eye wind chain</div>
    <div class="product-price" style="text-align: center;">Rs. 300</div>
    <?php if (isset($_SESSION['username'])): ?>
        <form method="POST" action="">
            <input type="hidden" name="product_id" value="91">
            <input type="number" name="quantity" value="1" min="1">
            <br>
            <button type="submit" name="add_to_cart" class="add-to-cart-btn">
                Add to Cart
            </button>
        </form>
    <?php else: ?>
        <a href="login/login.php" class="add-to-cart-btn" style="display:block;text-align:center;background:#e2b300;color:black;font-weight:600;padding:10px;border-radius:5px;text-decoration:none;">Add to Cart</a>
    <?php endif; ?>          
                              
                               
                            </div>

                            <!-- Removed quick view button -->
                            <!-- Removed wishlist and compare links -->
                        </div>
                        <!-- Single Product Item -->

                        <!-- Single Product Item -->
                        <div class="single-product-item text-center">
                            

                            <div class="product-details">

                              
                                                                                                                                                            
    <img src="assets/img/blue heart korean.jpg" alt="Products">
    <div class="product-name" style="text-align: center;">Blue Heart Clip</div>
    <div class="product-price" style="text-align: center;">Rs. 150</div>
    <?php if (isset($_SESSION['username'])): ?>
        <form method="POST" action="">
            <input type="hidden" name="product_id" value="75">
            <input type="number" name="quantity" value="1" min="1">
            <br>
            <button type="submit" name="add_to_cart" class="add-to-cart-btn">
                Add to Cart
            </button>
        </form>
    <?php else: ?>
        <a href="login/login.php" class="add-to-cart-btn" style="display:block;text-align:center;background:#e2b300;color:black;font-weight:600;padding:10px;border-radius:5px;text-decoration:none;">Add to Cart</a>
    <?php endif; ?>      
                    
              
                            </div>

                            <!-- Removed quick view button -->
                            <!-- Removed wishlist and compare links -->
                        </div>
                        <!-- Single Product Item -->

                        <!-- Single Product Item -->
                        <div class="single-product-item text-center">
                           

                            <div class="product-details">

                                                                                                                                                            
    <img src="assets/img/stainless steel tarnish.jpg" alt="Products">
    <div class="product-name" style="text-align: center;">Stainless tarnish</div>
    <div class="product-price" style="text-align: center;">Rs. 200</div>
    <?php if (isset($_SESSION['username'])): ?>
        <form method="POST" action="">
            <input type="hidden" name="product_id" value="57">
            <input type="number" name="quantity" value="1" min="1">
            <br>
            <button type="submit" name="add_to_cart" class="add-to-cart-btn">
                Add to Cart
            </button>
        </form>
    <?php else: ?>
        <a href="login/login.php" class="add-to-cart-btn" style="display:block;text-align:center;background:#e2b300;color:black;font-weight:600;padding:10px;border-radius:5px;text-decoration:none;">Add to Cart</a>
    <?php endif; ?>      
                                  
                            </div>

                            <!-- Removed quick view button -->
                            <!-- Removed wishlist and compare links -->
                        </div>
                        <!-- Single Product Item -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--== New Products Area End ==-->

<!--== Blog Area Start ==-->
<section id="blog-area">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <!-- Section Title Start -->
                <div class="section-title">
                    <h2>From Our Blog</h2>
                </div>
                <!-- Section Title End -->
            </div>
        </div>

        <div class="blog-content-wrap">
            <div class="row">
                <div class="col-lg-3 col-md-6">
                    <!-- Single Blog Item Start -->
                    <div class="single-blog-wrap">
                        <figure class="blog-thumb">
                            <a href="#"><img src="assets/img/clip (2).jpg" alt="blog"
                                                            class="img-fluid"/></a>
                            <figcaption class="blog-icon">
                                <a href="single-blog.html"><i class="fa fa-file-image-o"></i></a>
                            </figcaption>
                        </figure>

                        <div class="blog-details">
                            <h3><a href="#">Hair Clips</a></h3>
                            
                        </div>
                    </div>
                    <!-- Single Blog Item End -->
                </div>

                <div class="col-lg-6 col-md-6">
                    <!-- Single Blog Item Start -->
                    <div class="single-blog-wrap">
                        <figure class="blog-thumb">
                            <a href="#"><img src="assets/img/about-img1.jpg" alt="blog"
                                                            class="img-fluid"/></a>
                            <figcaption class="blog-icon">
                                <a href="#"><i class="fa fa-file-image-o"></i></a>
                            </figcaption>
                        </figure>

                        <div class="blog-details">
                            <h3><a href="#"></a>Mix Items</h3>
                           
                        </div>
                    </div>
                    <!-- Single Blog Item End -->
                </div>

                <div class="col-lg-3 col-md-6">
                    <!-- Single Blog Item Start -->
                    <div class="single-blog-wrap">
                        <figure class="blog-thumb">
                            <a href="#"><img src="assets/img/bouquet.jpg" alt="blog"
                                                            class="img-fluid"/></a>
                            <figcaption class="blog-icon">
                                <a href="#"><i class="fa fa-file-image-o"></i></a>
                            </figcaption>
                        </figure>

                        <div class="blog-details">
                            <h3><a href="#">Bouquet</a></h3>
                          
                        </div>
                    </div>
                    <!-- Single Blog Item End -->
                </div>
            </div>
        </div>
    </div>
</section>
<!--== Blog Area End ==-->

<!-- Footer Area Start -->
  <footer style="background-color: black; color: #fff; padding: 60px 20px 20px; position: relative; font-family: Arial, Helvetica, sans-serif;">
    <div style="background: #b6c9bc; height: 80px; width: 100%; border-bottom-left-radius: 80% 100%; border-bottom-right-radius: 80% 100%; margin-top: -80px;"></div>
    <div class="footer-columns-container">
      <!-- SHOP Column -->
      <div class="footer-column shop">
        <h4 class="section-heading">SHOP</h4>
        <ul style="list-style: none; padding: 0;">
          <li style="margin-bottom: 10px;"><a href="korean_earring.php" style="color: white; text-decoration: none;">Korean Earrings</a></li>
          <li style="margin-bottom: 10px;"><a href="Bouquet.php" style="color: white; text-decoration: none;">Bouquet</a></li>
          <li style="margin-bottom: 10px;"><a href="bracelets.php" style="color: white; text-decoration: none;">Bracelet</a></li>
          <li style="margin-bottom: 10px;"><a href="Crystal_hair_comb.php" style="color: white; text-decoration: none;">Crystal hair comb</a></li>
          <li style="margin-bottom: 10px;"><a href="necklace.php" style="color: white; text-decoration: none;">Necklaces</a></li>
        </ul>
      </div>
      <!-- ABOUT Column -->
      <div class="footer-column">
        <h4 class="section-heading">ABOUT</h4>
        <ul style="list-style: none; padding: 0;">
          <li style="margin-bottom: 10px;"><a href="index.php" style="color: white; text-decoration: none;">Home</a></li>
          <li style="margin-bottom: 10px;"><a href="shop.php" style="color: white; text-decoration: none;">Shop</a></li>
          <li style="margin-bottom: 10px;"><a href="contact.php" style="color: white; text-decoration: none;">Contact</a></li>
          <li style="margin-bottom: 10px;"><a href="login/login.php" style="color: white; text-decoration: none;">Login</a></li>
          <li style="margin-bottom: 10px;"><a href="login/signup.php" style="color: white; text-decoration: none;">Register</a></li>
        </ul>
      </div>
      <!-- CONTACT Column -->
      <div class="footer-column contact">
        <h4 class="section-heading">CONTACT</h4>
        <ul style="list-style: none; padding: 0;">
          <li style="margin-bottom: 10px; display: flex; align-items: center; gap: 10px;">
            <i class="fas fa-phone" style="color: #e2b300; min-width: 18px; font-size: 18px;"></i>
            <a href="tel:9866941833" style="color: white; text-decoration: none;">9866941833</a>
          </li>
          <li style="margin-bottom: 10px; display: flex; align-items: center; gap: 10px;">
            <i class="fas fa-map-marker-alt" style="color: #e2b300; min-width: 18px; font-size: 18px;"></i>
            <span style="font-size: 14px;">Tulsipur-5 Dang</span>
          </li>
          <li style="margin-bottom: 10px; display: flex; align-items: center; gap: 10px;">
            <i class="fas fa-envelope" style="color: #e2b300; min-width: 18px; font-size: 18px;"></i>
            <a href="mailto:Oiltika83@gmail.com" style="color: white; text-decoration: none;">Olitika833@gmail.com</a>
          </li>
        </ul>
      </div>
      <!-- NEWSLETTER Column -->
      <div class="footer-column newsletter">
        <h4 class="section-heading">NEWS LETTER</h4>
        <p style="margin-bottom: 15px; font-size: 14px;">Sign up to get 10% off your first order</p>
        <form action="subscribe.php" method="POST" style="display: flex; align-items: center; gap: 5px; width: 200px;">
          <input type="email" name="email" placeholder="Your Email Address" required style="padding: 10px 15px; border-radius: 30px; border: none; flex: 1; font-size: 14px; width:120px;">
          <button type="submit" style="background-color: #e2b300; border: none; padding: 10px 15px; border-radius: 30px; font-size: 14px; font-weight: bold; color: white; cursor: pointer; white-space: nowrap; height: 40px; width:100px;">Subscribe</button>
        </form>
      </div>
      <!-- SOCIAL MEDIA Column -->
      <div class="footer-column social-media-column">
        <h4 class="section-heading">FOLLOW US</h4>
        <div class="social-media">
          <div class="social-links">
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
          <p style="font-size: 14px; margin-top: 15px;">Connect with us on social media for latest updates</p>
        </div>
      </div>
    </div>
    <div style="display: flex; flex-direction: column; align-items: center; margin-top: 10px; width: 100%;">
      <div style="border-top: 1px solid #555; margin: 1px 0 1px; width: 100%;"></div>
      <div class="copyright" style="color: #aaa; text-align: center; width: 100%; padding-top: 15px;">
        &copy; 2025 GP BR Groups. All Rights Reserved.
      </div>
    </div>
  </footer>
  <style>
    .section-heading {
      position: relative;
      display: inline-block;
      padding-bottom: 8px;
      margin-bottom: 15px;
      font-size: 16px;
      font-weight: bold;
    }
    .section-heading:after {
      content: '';
      position: absolute;
      left: 0;
      bottom: 0;
      width: 100%;
      height: 2px;
      background-color: #e2b300;
    }
    .footer-columns-container {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      gap: 30px;
      padding-top: 20px;
      width: 100%;
      max-width: 1300px;
      margin: 0 auto;
      padding-left: 30px;
      padding-right: 30px;
    }
    .footer-column {
      flex: 1;
      min-width: 200px;
    }
    .footer-column.shop {
      margin-left: -10px;
    }

    .footer-column.about {
        margin-left: -20px;
    }
    .footer-column.contact {
      min-width: 180px;
      margin-left: -35px;
    }
    .social-media-column {
      min-width: 150px;
      margin-left: 50px;
    }
    .social-media h6 {
      font-size: 12px;
      color: white;
      margin-bottom: 10px;
    }
    .social-links a {
      color: white;
      font-size: 20px;
      margin-right: 15px;
      display: inline-block;
    }
  </style>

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
<!--=== Ajax Mail Js ===-->
<script src="assets/js/ajax-mail.js"></script>
<!--=== Plugins Min Js ===-->
<script src="assets/js/plugins.js"></script>

<!--=== Active Js ===-->
<script src="assets/js/active.js"></script>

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
                      <!--  Product Thumbnail Start -->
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

                                <p class="products-desc"></p>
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

<!-- Login Success Popup -->
<?php
if (isset($_SESSION['login_popup'])) {
    $popup = $_SESSION['login_popup'];
    unset($_SESSION['login_popup']);
?>
<div id="login-popup" class="popup <?php echo $popup['type']; ?>">
    <div class="popup-content">
        <span class="close-popup">&times;</span>
        <p><?php echo htmlspecialchars($popup['message']); ?></p>
    </div>
</div>
<style>
.popup {
    position: fixed;
    top: 20px;
    left: 50%;
    transform: translateX(-50%);
    z-index: 1000;
    padding: 15px 30px;
    border-radius: 8px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    opacity: 0;
    transition: opacity 0.3s ease, top 0.3s ease;
    max-width: 400px;
    width: 100%;
    text-align: center;
}

.popup.success {
    background-color: #4CAF50;
    color: white;
}

.popup.error {
    background-color: #f44336;
    color: white;
}

.popup-content {
    position: relative;
}

.close-popup {
    position: absolute;
    top: -10px;
    right: -15px;
    font-size: 24px;
    cursor: pointer;
    color: white;
}

.popup.show {
    opacity: 1;
    top: 30px;
}
</style>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const popup = document.getElementById('login-popup');
    if (popup) {
        setTimeout(() => {
            popup.classList.add('show');
        }, 100);

        const closeBtn = popup.querySelector('.close-popup');
        closeBtn.addEventListener('click', function() {
            popup.classList.remove('show');
            setTimeout(() => {
                popup.remove();
            }, 300);
        });

        // Auto-hide after 5 seconds
        setTimeout(() => {
            if (popup.classList.contains('show')) {
                popup.classList.remove('show');
                setTimeout(() => {
                    popup.remove();
                }, 300);
            }
        }, 5000);
    }
});
</script>
<?php } ?>

<!-- Signup Success Popup -->
<?php
if (isset($_SESSION['signup_popup'])) {
    $signup_popup = $_SESSION['signup_popup'];
    unset($_SESSION['signup_popup']);
?>
<div id="signup-popup" class="popup signup-success">
    <div class="popup-content">
        <span class="close-popup">&times;</span>
        <p><?php echo htmlspecialchars($signup_popup['message']); ?></p>
    </div>
</div>
<style>
.popup.signup-success {
    position: fixed;
    top: 20px;
    left: 50%;
    transform: translateX(-50%);
    z-index: 1000;
    padding: 15px 30px;
    border-radius: 8px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    background-color: #4CAF50;
    color: white;
    opacity: 0;
    transition: opacity 0.3s ease, top 0.3s ease;
    max-width: 400px;
    width: 100%;
    text-align: center;
}

.popup.signup-success .popup-content {
    position: relative;
}

.popup.signup-success .close-popup {
    position: absolute;
    top: -10px;
    right: -15px;
    font-size: 24px;
    cursor: pointer;
    color: white;
}

.popup.signup-success.show {
    opacity: 1;
    top: 30px;
}
</style>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const popup = document.getElementById('signup-popup');
    if (popup) {
        setTimeout(() => {
            popup.classList.add('show');
        }, 100);

        const closeBtn = popup.querySelector('.close-popup');
        closeBtn.addEventListener('click', function() {
            popup.classList.remove('show');
            setTimeout(() => {
                popup.remove();
            }, 300);
        });

        // Auto-hide after 5 seconds
        setTimeout(() => {
            if (popup.classList.contains('show')) {
                popup.classList.remove('show');
                setTimeout(() => {
                    popup.remove();
                }, 300);
            }
        }, 5000);
    }
});
</script>
<?php } ?>
</body>

</html>
