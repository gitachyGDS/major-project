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
    
     ['name' => 'Black Stund', 'price' => 1200, 'image' => 'assets/img/black stund.jpg'],
    ['name' => 'Korean style cute Earring', 'price' => 400, 'image' => 'assets/img/korean style cute earrings.webp'],
    ['name' => 'White Pearl', 'price' => 1450, 'image' => 'assets/img/white pearl.jpg'],
    
    
];

// Products Array with numeric IDs matching cart.php
$products = [
    51 => ['name' => 'Blue Heart', 'price' => 150, 'image' => 'assets/img/blue heart korean.jpg'],
    52 => ['name' => 'Stainless Korean', 'price' => 70, 'image' => 'assets/img/img8.jpg'],
    53 => ['name' => 'stainless pearl', 'price' => 70, 'image' => 'assets/img/img15.jpg'],
    54 => ['name' => 'Korean Tops Design', 'price' => 150, 'image' => 'assets/img/korean tops.jpg'],
    55 => ['name' => 'silver needle', 'price' => 350, 'image' => 'assets/img/silver needle cute earring.jpg'],
    56 => ['name' => 'stud earring', 'price' => 250, 'image' => 'assets/img/stud earring.jpg'],
    57 => ['name' => 'Stainless tarnish', 'price' => 200, 'image' => 'assets/img/stainless steel tarnish.jpg'],
    58 => ['name' => 'Stainless', 'price' => 350, 'image' => 'assets/img/stainless earrings.jpg'],
    59 => ['name' => 'Red pearl', 'price' => 350, 'image' => 'assets/img/red pearl korean.jpg'],
    60 => ['name' => 'Korean Style cute Earring', 'price' => 350, 'image' => 'assets/img/korean style cute earrings.webp'],
    61 => ['name' => 'gold Plated shiny', 'price' => 250, 'image' => 'assets/img/gold plated shiny trimp.jpg'],
    62 => ['name' => 'Black Stud', 'price' => 1200, 'image' => 'assets/img/black stund.jpg'],
    63 => ['name' => 'Korean style cute Earring', 'price' => 400, 'image' => 'assets/img/korean style cute earrings.webp'],
    64 => ['name' => 'White Pearl', 'price' => 1450, 'image' => 'assets/img/white pearl.jpg']
];

// Pagination setup
$items_per_page = 9; // Number of products per page
$total_products = count($products);
$total_pages = ceil($total_products / $items_per_page);

// Get current page from URL, default to 1
$current_page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;

// Calculate offset
$offset = ($current_page - 1) * $items_per_page;

// Slice products for current page
$page_products = array_slice($products, $offset, $items_per_page, true);

// Update the add to cart logic with validation (lines 50-65):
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
        header("Location: " . $_SERVER['PHP_SELF']);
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

<!-- Floating toast message like home page -->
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
            animation: slideInRight 0.5s ease-out;"
        >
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
            animation: slideInRight 0.5s ease-out;"
        >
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

.footer-column.shop {
  margin-left: -10px;
}
.footer-column.contact {
  min-width: 180px;
  margin-left: -35px;
}
.social-media-column {
  min-width: 150px;
  margin-left: 50px;
}
.social-links a {
  color: white;
  font-size: 20px;
  margin-right: 15px;
  display: inline-block;
}

        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-top: 20px;
            gap: 10px;
            flex-wrap: wrap;
            width: 100%; /* Full width */
            text-align: center; /* Fallback for older browsers */
            padding: 0 15px;
        }
        
        .pagination-container {
            display: flex;
            justify-content: center;
            width: 100%;
            margin-top: -20px; /* Move pagination up */
            margin-bottom: 40px; /* Add more bottom margin */
            padding: 0 15px;
        }
        
        .pagination a,
        .pagination span {
            color: #333;
            text-decoration: none;
            padding: 8px 12px;
            border-radius: 4px;
            border: 1px solid #ddd;
            transition: all 0.3s ease;
            margin: 5px;
            display: inline-block;
        }
        
        .pagination a:hover {
            background-color: #f0f0f0;
        }
        
        .pagination .active {
            background-color: #e2b300;
            color: black;
            border-color: #e2b300;
            font-weight: bold;
        }
        
        .pagination .disabled {
            color: #999;
            cursor: not-allowed;
        }
        
        @media (max-width: 600px) {
            .pagination {
                gap: 5px;
            }
            
            .pagination a,
            .pagination span {
                padding: 6px 10px;
                font-size: 14px;
            }
            .pagination-container {
                margin-top: -10px; /* Adjust for smaller screens */
                margin-bottom: 30px;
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

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Jhumka Shop</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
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
        li a.active {
    color: #d82e2e !important;      /* Optional: make it stand out */
    text-decoration: none !important;/* Optional: remove underline */
}

li a.active:hover {
    color: #b91f1f !important;       /* Slightly darker on hover */
}
          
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
                <a href="index.php" class="logo-area">
                    <img src="assets/img/photo0.jpg" alt="Logo" class="img-fluid"/>
                </a>
            </div>
            <!-- Logo Area End -->

            <!-- Navigation Area Start -->
            <div class="col-3 col-lg-9 col-xl-8 m-auto">
                <div class="main-menu-wrap">
                    <nav id="mainmenu">
                        <ul>
                            <li><a href="index.php">Home</a></li>
                           <li><a href="shop.php">Shop</a></li>
                          
                           
                             
                         <li class="dropdown-show"><a href="#" class="active">Categories</a>
                                <ul class="dropdown-nav">
                                     <li><a href="korean_earring.php" class="active">Korean Earrings</a></li>
                                    <li><a href="Bouquet.php">Bouquet</a></li>
                                    <li><a href="bracelets.php">Bracelets</a></li>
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
      style="display: flex; align-items: center; background-color: #fff; border-radius: 30px; padding: 2px 8px; margin-bottom: 3px;">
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

<!-- Korean Earrings Heading Start -->
<div style="width:100%;text-align:center;margin:40px 0 10px 0;">
  <h1 style="font-family:'Playfair Display',serif;font-size:2rem;font-weight:700;color:#222;letter-spacing:1px;text-shadow:0 2px 8px rgba(0,0,0,0.08);margin-bottom:8px;display:inline-block;border-bottom:3px solid #e2b300;border-radius:3px;padding-bottom:8px;">Korean Earrings</h1>
</div>
<!-- Korean Earrings Heading End -->

<div class="products">
    <?php foreach (
        $page_products as $product_id => $product): ?>
        <?php if (isset($_SESSION['username'])): ?>
            <form method="post" class="product-card">
                <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" />
                <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                <p>Rs. <?php echo number_format($product['price'], 0); ?></p>
                <input type="hidden" name="product_id" value="<?php echo $product_id; ?>" />
                <button type="submit" name="add_to_cart">Add to Cart</button>
            </form>
        <?php else: ?>
            <div class="product-card">
                <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" />
                <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                <p>Rs. <?php echo number_format($product['price'], 0); ?></p>
                <a href="login/login.php" class="add-to-cart-btn" style="display:block;text-align:center;background:rgb(8, 8, 7);color:white;font-weight:600;padding:10px;border-radius:5px;text-decoration:none;">Add to Cart</a>
            </div>
        <?php endif; ?>
    <?php endforeach; ?>
</div>
<!-- Pagination -->
<div class="pagination-container">
    <div class="pagination">
        <?php if ($current_page > 1): ?>
            <a href="?page=<?= $current_page - 1 ?>" class="prev">Previous</a>
        <?php endif; ?>

        <?php 
        // Show page numbers
        for ($i = 1; $i <= $total_pages; $i++): 
            if ($i == $current_page): 
        ?>
            <span class="active"><?= $i ?></span>
        <?php 
            else: 
        ?>
            <a href="?page=<?= $i ?>"><?= $i ?></a>
        <?php 
            endif; 
        endfor; 
        ?>

        <?php if ($current_page < $total_pages): ?>
            <a href="?page=<?= $current_page + 1 ?>" class="next">Next</a>
        <?php endif; ?>
    </div>
</div>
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
<script src="assets/js/plugins.js"></script>

<!--=== Active Js ===-->
<script src="assets/js/active.js"></script>
</body>

</html>