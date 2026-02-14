<?php
session_start();
require_once 'Database/db.php';

$message_sent = false;
$error_message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_contact'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);

    if (!empty($name) && !empty($email) && !empty($subject) && !empty($message)) {
        try {
            $sql = "INSERT INTO contacts (name, email, subject, message) VALUES (:name, :email, :subject, :message)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute(['name' => $name, 'email' => $email, 'subject' => $subject, 'message' => $message]);
            $message_sent = true;
        } catch (PDOException $e) {
            $error_message = "Sorry, there was an error sending your message. Please try again later.";
        }
    } else {
        $error_message = "Please fill out all fields.";
    }
}

// Products Array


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
?>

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
                          
                           
                             
                         <li class="dropdown-show"><a href="#">Categories</a>
                                <ul class="dropdown-nav">
                                     <li><a href="korean_earring.php">Korean Earrings</a></li>
                                    <li><a href="Bouquet.php">Bouquet</a></li>
                                    <li><a href="bracelets.php">Bracelets</a></li>
                                    <li><a href="Crystal_hair_comb.php">Crystal hair comb</a></li>
                                    
                                       <li><a href="necklace.php">Necklaces</a></li>
                                     
                                    
                                   
                                </ul>
                            </li>
                           
                            <li><a href="contact.php" class="active">Contact Us</a></li>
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
      style="display: flex; align-items: center; background-color: #fff; border-radius: 30px; padding: 2px 8px;">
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


<!--== Search Box Area Start ==-->
<div class="body-popup-modal-area">
    <span class="modal-close"><img src="assets/img/cancel.png" alt="Close" class="img-fluid"/></span>
    <div class="modal-container d-flex">
        <div class="search-box-area">
            <div class="search-box-form">
                <form action="#" method="post">
                    <input type="search" placeholder="type keyword and hit enter"/>
                    <button class="btn" type="button"><i class="fa fa-search"></i></button>
                </form>
            </div>
        </div>
    </div>
</div>
<!--== Search Box Area End ==-->

<!--== Page Title Area Start ==-->
<div id="page-title-area">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <div class="page-title-content">
                    <h1>Contact Us</h1>
                    <ul class="breadcrumb">
                        <li><a href="index.php">Home</a></li>
                        <li class="active">Contact</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<!--== Page Title Area End ==-->

<style>
    #page-title-area {
        background-position: center center;
        background-repeat: no-repeat;
        background-size: cover;
        position: relative;
        padding: 100px 0;
    }

    #page-title-area::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: rgba(0, 0, 0, 0.5); /* Semi-transparent dark overlay */
        z-index: 1;
    }

    #page-title-area .container {
        position: relative;
        z-index: 2;
    }

    #page-title-area .page-title-content h1 {
        color: #e2b300; /* Gold color for main heading */
        font-size: 3.5rem;
        font-weight: bold;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        letter-spacing: 2px;
        margin-bottom: 20px;
    }

    #page-title-area .breadcrumb {
        display: flex;
        justify-content: center;
        padding: 0;
        margin: 0;
        list-style: none;
    }

    #page-title-area .breadcrumb li {
        color: white;
        font-size: 1rem;
        margin: 0 10px;
    }

    #page-title-area .breadcrumb li a {
        color: #ffffff;
        text-decoration: none;
        transition: color 0.3s ease;
    }

    #page-title-area .breadcrumb li a:hover {
        color: #e2b300;
    }

    #page-title-area .breadcrumb li.active {
        color: #e2b300;
    }

    #page-title-area .breadcrumb li + li::before {
        content: '/';
        color: #ffffff;
        margin: 0 10px;
    }
</style>

<!--== Page Content Wrapper Start ==-->
<div id="page-content-wrapper" class="p-9">
    <div class="container">
        <div class="row">
            <!-- Contact Page Content Start -->
            <div class="col-lg-12">
                <!-- Contact Method Start -->
                <div class="contact-method-wrap">
                    <div class="row">
                        <!-- Single Method Start -->
                        <div class="col-lg-3 col-sm-6 text-center">
                            <div class="contact-method-item">
                                <span class="method-icon"><i class="fa fa-map-marker"></i></span>
                                <div class="method-info">
                                    <h3> Address</h3>
                                    <p> Tulsipur-5 tulsi boarding Opposite side</p>
                                </div>
                            </div>
                        </div>
                        <!-- Single Method End -->

                        <!-- Single Method Start -->
                        <div class="col-lg-3 col-sm-6 text-center">
                            <div class="contact-method-item">
                                <span class="method-icon"><i class="fa fa-phone"></i></span>
                                <div class="method-info">
                                    <h3>Phone Number</h3>
                                    <a href="tel:0(1234)56789012">977-9866941833</a>
                                   
                                </div>
                            </div>
                        </div>
                        <!-- Single Method End -->

                        <!-- Single Method Start -->
                        <div class="col-lg-3 col-sm-6 text-center">
                            <div class="contact-method-item">
                                <span class="method-icon"><i class="fa fa-envelope-open-o"></i></span>
                                <div class="method-info">
                                    <h3>Number Fax</h3>
                                    <p>+1 323 555 1234 <br> +1 267 555 12342</p>
                                </div>
                            </div>
                        </div>
                        <!-- Single Method End -->

                        <!-- Single Method Start -->
                        <div class="col-lg-3 col-sm-6 text-center">
                            <div class="contact-method-item">
                                <span class="method-icon"><i class="fa fa-envelope"></i></span>
                                <div class="method-info">
                                    <h3>Email Address</h3>
                                    <a href="mailto:your@email.here">Olitika833@gmail.com</a>
                                  
                                </div>
                            </div>
                        </div>
                        <!-- Single Method End -->
                    </div>
                </div>
                <!-- Contact Method End -->
            </div>
            <!-- Contact Page Content End -->
        </div>

        <div class="row contact-section" style="margin-top: 60px;">
                        <!-- Map Section -->
                        <div class="col-lg-6 mb-4 section-container">
                           <h2 class="section-title">Location in Map</h2>
                            <div class="map-container" style="border-radius: 15px; overflow: hidden; box-shadow: 0 15px 30px rgba(0,0,0,0.1); height: 450px; transition: transform 0.3s ease;">
                                <iframe 
                                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3518.3917403680684!2d82.29477287548268!3d28.134560375940396!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3997f50001f28a1b%3A0xf525cd314cd570b2!2sJhumka%20Shop!5e0!3m2!1sen!2snp!4v1750215807981!5m2!1sen!2snp"  
                                    width="100%" 
                                    height="500" 
                                    style="border:0;" 
                                    allowfullscreen="" 
                                    loading="lazy" 
                                    referrerpolicy="no-referrer-when-downgrade">
                                </iframe>
                            </div>
                        </div>

                        <!-- Contact Form -->
                        <div class="col-lg-6 section-container">
                            <h2 class="section-title">Get in Touch</h2>
                            <form id="contact-form" action="contact_process.php" method="POST" class="contact-form" style="background: #fff; padding: 30px; border-radius: 15px; box-shadow: 0 15px 30px rgba(0,0,0,0.1); transition: transform 0.3s ease;">
                                <div class="row">
                                  
                                    <div class="col-md-6 mb-4">
                                        <div class="form-group">
                                            <input type="text" 
                                                   name="first_name" 
                                                   class="form-control" 
                                                   placeholder="First Name *" 
                                                   required
                                                   style="padding: 15px; border-radius: 8px; border: 1px solid #ddd; width: 100%; font-size: 16px; padding: 20px;">
                                        </div>
                                    </div>

                                    <div class="col-md-6 mb-4">
                                        <div class="form-group">
                                            <input type="text" 
                                                   name="last_name" 
                                                   class="form-control" 
                                                   placeholder="Last Name *" 
                                                   required
                                                   style="padding: 15px; border-radius: 8px; border: 1px solid #ddd; width: 100%; font-size: 16px;  padding: 20px;">
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-4">
                                        <div class="form-group">
                                            <input type="email" 
                                                   name="email_address" 
                                                   class="form-control" 
                                                   placeholder="Email Address *" 
                                                   required
                                                   style="padding: 15px; border-radius: 8px; border: 1px solid #ddd; width: 100%; font-size: 16px;  padding: 20px;">
                                        </div>
                                    </div>

                                    <div class="col-md-6 mb-4">
                                        <div class="form-group">
                                            <input type="tel" 
                                                   name="phone" 
                                                   class="form-control" 
                                                   placeholder="Phone Number *" 
                                                   required
                                                   style="padding: 15px; border-radius: 8px; border: 1px solid #ddd; width: 100%; font-size: 16px;  padding: 20px;">
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group mb-4">
                                    <input type="text" 
                                           name="contact_subject" 
                                           class="form-control" 
                                           placeholder="Subject *" 
                                           required
                                           style="padding: 15px; border-radius: 8px; border: 1px solid #ddd; width: 100%; font-size: 16px;  padding: 20px;">
                                </div>

                                <div class="form-group mb-4">
                                    <textarea name="message" 
                                              id="message" 
                                              class="form-control" 
                                              rows="8" 
                                              placeholder="Your Message *" 
                                              required
                                              style="padding: 15px; border-radius: 8px; border: 1px solid #ddd; width: 100%; height: 112px; resize: none; font-size: 16px; min-height: 100px;"></textarea>
                                </div>

                                <div class="form-group text-center">
                                    <button type="submit" 
                                            name="submit" 
                                            class="btn btn-primary" 
                                            style="background-color: #e2b300; 
                                                   color: black; 
                                                   padding: 15px 40px; 
                                                   border: none; 
                                                   border-radius: 30px; 
                                                   font-weight: bold; 
                                                   font-size: 18px;
                                                   transition: all 0.3s ease;
                                                   width: 200px;
                                                   max-width: 300px;">
                                        Send Message
                                    </button>
                                </div>

                                <!-- Form Notification -->
                                <div class="form-messege mt-4" style="text-align: center; font-size: 16px;"></div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Contact Form End -->
        </div>
    </div>
</div>
<!--== Page Content Wrapper End ==-->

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

<style>
    .contact-section {
        position: relative;
        padding-bottom: 50px;
    }

    .section-container {
        opacity: 0;
        transform: translateY(50px);
        transition: opacity 0.8s ease, transform 0.8s ease;
    }

    .section-title {
        font-size: 2.5rem;
        color: #333;
        text-align: center;
        position: relative;
        margin-bottom: 40px;
        font-weight: 600;
        letter-spacing: 1px;
    }

    .section-title::before,
    .section-title::after {
        content: '';
        position: absolute;
        bottom: -10px;
        height: 3px;
        background-color: #e2b300;
    }

    .section-title::before {
        left: 50%;
        transform: translateX(-50%);
        width: 80px;
    }

    .section-title::after {
        left: 50%;
        transform: translateX(-50%);
        width: 40px;
        bottom: -15px;
        background-color: #333;
    }

    .map-container,
    .contact-form {
        position: relative;
        overflow: hidden;
    }

    .map-container:hover,
    .contact-form:hover {
        transform: translateY(-10px);
    }

    @media (max-width: 991px) {
        .contact-section {
            margin-top: 30px !important;
        }

        .section-title {
            font-size: 2rem;
        }
    }

    /* Scroll Animation */
    .section-container.is-visible {
        opacity: 1;
        transform: translateY(0);
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const sections = document.querySelectorAll('.section-container');
        
        const observerOptions = {
            root: null,
            rootMargin: '0px',
            threshold: 0.1
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                }
            });
        }, observerOptions);

        sections.forEach(section => {
            observer.observe(section);
        });
    });
</script>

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
</body>

</html>