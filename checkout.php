<?php
// Security headers and session start
header("X-Frame-Options: DENY");
header("X-XSS-Protection: 1; mode=block");
header("X-Content-Type-Options: nosniff");
header("Referrer-Policy: strict-origin-when-cross-origin");
header("Content-Security-Policy: default-src 'self'; img-src 'self' data: https:; style-src 'self' 'unsafe-inline' https://cdnjs.cloudflare.com; font-src 'self' https://cdnjs.cloudflare.com; script-src 'self' 'unsafe-inline'");

session_start();

// Error handling
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', 'error.log');

// Products Array (copied from cart.php for consistency)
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
    21 => ['name' => 'Baby hair crown', 'price' => 440, 'image' => 'assets/img/baby crown.jpeg'],
    22 => ['name' => 'diamond hair accessories', 'price' => 650, 'image' => 'assets/img/crystal hair accessories3.webp'],
    23 => ['name' => 'Simple crystal', 'price' => 300, 'image' => 'assets/img/crystal hair accessories2.webp'],
    24 => ['name' => 'One Side hair crystal', 'price' => 350, 'image' => 'assets/img/crystal hair accessories5.webp'],
    25 => ['name' => 'Colorful crystal', 'price' => 450, 'image' => 'assets/img/crystal hair accessories.jpeg'],
    26 => ['name' => 'Birthday queen crystal', 'price' => 450, 'image' => 'assets/img/birthday queen crown.jpeg'],
    27 => ['name' => 'Short Diamond hair crystal', 'price' => 399, 'image' => 'assets/img/crystal hair accessories1.webp'],
    28 => ['name' => 'Royal blue bridal', 'price' => 350, 'image' => 'assets/img/blue royal.jpeg'],
    29 => ['name' => 'Crystal crown', 'price' => 899, 'image' => 'assets/img/crystal crown.webp'],
    30 => ['name' => 'Sapphire tiara bridal', 'price' => 600, 'image' => 'assets/img/sapphire tiara bridal crown.avif'],
    31 => ['name' => 'luxury flower zircon bracelet', 'price' => 650, 'image' => 'assets/img/luxury flower zircon adjustable bracelet.png'],
    32 => ['name' => 'bead multilayer bracelet', 'price' => 300, 'image' => 'assets/img/bead multilayer bracelet.jpg'],
    33 => ['name' => 'Whirl silver bracelet', 'price' => 399, 'image' => 'assets/img/whirl design silver bracelet.jpg'],
    34 => ['name' => 'large pave diamond', 'price' => 1250, 'image' => 'assets/img/large Pave Diamond Gold bangle bracelet.jpg'],
    35 => ['name' => 'Glass bead bracelet', 'price' => 150, 'image' => 'assets/img/glass bead bracelet.jpg'],
    36 => ['name' => '2pcs Glowing couple bracelets', 'price' => 1299, 'image' => 'assets/img/2pcs Glowing couple bracelets.jpeg'],
    37 => ['name' => 'evil eye bracelet', 'price' => 200, 'image' => 'assets/img/evil eye bracelet.webp'],
    38 => ['name' => 'multi-layer bracelets', 'price' => 799, 'image' => 'assets/img/multi-layer bracelets.webp'],
    39 => ['name' => 'Magnetic couple matching bracelets', 'price' => 330, 'image' => 'assets/img/magnetic couple matching bracelets.webp'],
    40 => ['name' => 'korean gelang crystal bracelet', 'price' => 999, 'image' => 'assets/img/korean gelang crystal bracelet.jpeg'],
    41 => ['name' => 'stainless steel necklace', 'price' => 650, 'image' => 'assets/img/stainless steel necklace.jpeg'],
    42 => ['name' => 'silver tiara & bridal necklace', 'price' => 1150, 'image' => 'assets/img/silver tiara & bridal necklace.jpg'],
    43 => ['name' => 'chunky bridal necklace', 'price' => 350, 'image' => 'assets/img/chunky bridal necklace.webp'],
    44 => ['name' => 'luxury pearl necklace', 'price' => 450, 'image' => 'assets/img/luxury pearl necklace.jpg'],
    45 => ['name' => 'long layer necklace', 'price' => 1200, 'image' => 'assets/img/necklace.jpg'],
    46 => ['name' => 'Elegant bridal necklace', 'price' => 1950, 'image' => 'assets/img/elegant bridal necklace.jpg'],
    47 => ['name' => 'Pearl necklace', 'price' => 1199, 'image' => 'assets/img/pearl necklace.jpg'],
    48 => ['name' => 'Chain collar necklace', 'price' => 899, 'image' => 'assets/img/chain collar bib.jpg'],
    49 => ['name' => 'double layer necklace', 'price' => 200, 'image' => 'assets/img/double layer necklace.jpeg'],
    50 => ['name' => 'Rose gold bridal', 'price' => 430, 'image' => 'assets/img/rose gold bridal necklace.webp'],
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
    64 => ['name' => 'White Pearl', 'price' => 1450, 'image' => 'assets/img/white pearl.jpg'],
    65 => ['name' => 'Pink with black wrapper', 'price' => 800, 'image' => 'assets/img/bouquet5.png'],
    66 => ['name' => 'Small & cute Bouquet', 'price' => 350, 'image' => 'assets/img/bouquet6.jpg'],
    67 => ['name' => 'Red Rose with blue wrapper', 'price' => 800, 'image' => 'assets/img/bouquet7.jpg'],
    68 => ['name' => 'Only red Rose Bouquet', 'price' => 1000, 'image' => 'assets/img/bouquet4.jpeg'],
    69 => ['name' => 'Different color rose Bouquet', 'price' => 450, 'image' => 'assets/img/bouquet9.jpg'],
    70 => ['name' => 'Red rose with white wrapper bouquet', 'price' => 450, 'image' => 'assets/img/bouquet10.jpg'],
    71 => ['name' => 'Blue rose with white wrapper', 'price' => 750, 'image' => 'assets/img/bouquet8.jpg'],
    72 => ['name' => 'Pink Rose bouquet', 'price' => 850, 'image' => 'assets/img/bouquet2.jpg'],
    73 => ['name' => 'Money Bouquet', 'price' => 2000, 'image' => 'assets/img/money bouquet3.jpg'],
    74 => ['name' => 'Money bouquet', 'price' => 15000, 'image' => 'assets/img/money boquet1.jpeg'],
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
    88 => ['name' => 'White Pearl Clip', 'price' => 150, 'image' => 'assets/img/white pearl.jpg'],
    89 => ['name' => 'Brass evil chain', 'price' => 450, 'image' => 'assets/img/brass evil chaim.jpeg'],
    90 => ['name' => 'Butterfly wings evil chain', 'price' => 350, 'image' => 'assets/img/butterfly wings evil chaim.jpeg'],
    91 => ['name' => 'Evil eye wind chain', 'price' => 300, 'image' => 'assets/img/evil eye wind chaim.jpg'],
    92 => ['name' => 'Evil wind chain', 'price' => 250, 'image' => 'assets/img/evil wind chaim.jpg'],
    93 => ['name' => 'Sunflower evil chain', 'price' => 400, 'image' => 'assets/img/sunflower evel chaim.jpeg']
];

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$cart = $_SESSION['cart'] ?? [];
$subtotal = 0;
$delivery = 0;

// Calculate subtotal from session cart
if (!empty($cart)) {
    foreach ($cart as $product_id => $quantity) {
        if (isset($products[$product_id])) {
            $subtotal += (float)$products[$product_id]['price'] * (int)$quantity;
        }
    }
}

$total = $subtotal + $delivery;

// Calculate total items in cart for header
$cart_count = 0;
if (isset($_SESSION['cart'])) {
    $cart_count = array_sum($_SESSION['cart']);
}

// Process payment if form submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['place_order'])) {
    $payment_method = $_POST['payment_method'] ?? '';
    
    // Validate payment method
    $valid_methods = ['cod', 'esewa', 'khalti', 'mobile_banking'];
    if (!in_array($payment_method, $valid_methods)) {
        die("Invalid payment method");
    }
    
    // Process payment
    header("Location: order_success.php?method=" . urlencode($payment_method));
    exit();
}
?>
<!DOCTYPE html>
<html class="no-js" lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Checkout - Jhumka Shop">

    <title>Checkout - Jhumka Shop</title>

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

    <style>
        /* Simplified header styles */
        .simple-header {
            background: black;
            padding: 2px 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 2px solid #e0e0e0;
        }
        
        .header-content {
            display: flex;
            justify-content: flex-start;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        .logo-area {
            margin-left: -40px;
        }
        
        .logo-area img {
            height: 60px;
            width: 150px;
        }
        
        .header-actions {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .search-form {
            display: flex;
            align-items: center;
            background-color: #fff;
            border-radius: 30px;
            padding: 2px 8px;
        }
        
        .search-form input {
            border: none;
            outline: none;
            padding: 5px 8px;
            border-radius: 30px;
            font-size: 14px;
            width: 160px;
        }
        
        .search-form button {
            border: none;
            background: none;
            cursor: pointer;
            font-size: 16px;
            color: #333;
        }
        
        .user-actions {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .btn-login, .btn-signup {
            text-decoration: none;
            background-color: #e2b300;
            color: black;
            font-weight: 500;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 15px;
            border: none;
            transition: background-color 0.3s;
        }
        
        .btn-cart {
            text-decoration: none;
            color: white;
            font-size: 16px;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .cart-count {
            background: #e2b300;
            color: black;
            border-radius: 50%;
            padding: 2px 6px;
            font-size: 12px;
        }
        
        /* Checkout specific styles */
        .checkout-section {
            padding: 6px 0;
            background: #f8f9fa;
            min-height: 80vh;
        }
        
        .checkout-container {
            max-width: 1200px;
            margin: 0 auto;
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .checkout-header {
            background: linear-gradient(135deg, #e2b300 0%, #f4d03f 100%);
            color: #000;
            padding: 30px;
            text-align: center;
        }
        
        .checkout-header h2 {
            margin: 0;
            font-size: 2.5rem;
            font-weight: 700;
        }
        
        .checkout-content {
            padding: 40px;
        }
        
        .payment-methods {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin: 25px 0;
        }
        
        .payment-option-small {
            padding: 10px;
        }
        
        .payment-option-small .payment-icon {
            width: 35px;
            height: 35px;
            margin-bottom: 8px !important;
            font-size: 18px;
        }
        
        .payment-option {
            border: 2px solid #e9ecef;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
            background: #fff;
            position: relative;
        }
        
        .payment-option:hover, .payment-option.active {
            border-color: #e2b300;
            background: linear-gradient(135deg, #fff9e6 0%, #fff5cc 100%);
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(226, 179, 0, 0.2);
        }
        
        .payment-icon {
            width: 35px;
            height: 35px;
            margin: 0 auto 8px;
            font-size: 18px;
            color: #333;
            transition: all 0.3s ease;
        }
        
        .payment-option.active .payment-icon {
            background: #e2b300;
            color: #000;
        }
        
        .payment-badge {
            font-weight: bold;
            padding: 5px 15px;
            border-radius: 20px;
            margin-top: 10px;
            font-size: 12px;
            display: inline-block;
        }
        
        .esewa-badge { background: #28a745; color: white; }
        .khalti-badge { background: #5C2D91; color: white; }
        .cod-badge { background: #212529; color: white; }
        .bank-badge { background: #0d6efd; color: white; }
        
        .payment-details {
            display: none;
            padding: 25px;
            background: #f8f9fa;
            border-radius: 12px;
            margin-top: 20px;
            border: 1px solid #e9ecef;
        }
        
        .place-order-btn {
            margin-top: 20px;
            padding: 10px 20px;
            font-size: 14px;
            font-weight: bold;
            width: 200px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-left: auto;
            margin-right: auto;
            text-shadow: 0 -1px 1px rgba(0,0,0,0.2);
            box-shadow: 0 4px 6px rgba(0,0,0,0.1), inset 0 1px 0 rgba(255,255,255,0.2);
        }
        
        .place-order-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 10px rgba(0,0,0,0.15), inset 0 1px 0 rgba(255,255,255,0.2);
        }

        /* Specific shiny gradients for different buttons */
        .place-order-btn.btn-dark {
            background-image: linear-gradient(to top, #212529, #424649);
            border: 1px solid #212529;
        }

        .place-order-btn.btn-success {
            background-image: linear-gradient(to top, #28a745, #34ce57);
            border: 1px solid #28a745;
        }

        .place-order-btn[style*="#5C2D91"] { /* For Khalti button */
            background-image: linear-gradient(to top, #5C2D91, #7a49b6) !important;
            border: 1px solid #5C2D91;
        }

        .place-order-btn.btn-primary {
            background-image: linear-gradient(to top, #0d6efd, #2e81fc);
            border: 1px solid #0d6efd;
        }
        
        .shipping-form {
            padding: 30px;
            border-radius: 12px;
            border: 1px solid #e9ecef;
            margin-bottom: 30px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-label {
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
            display: block;
        }
        
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.3s ease;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #e2b300;
            box-shadow: 0 0 0 3px rgba(226, 179, 0, 0.1);
        }
        
        .order-summary {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 12px;
            border: 1px solid #e9ecef;
        }
        
        .order-summary h4 {
            color: #333;
            margin-bottom: 20px;
            font-weight: 600;
        }
        
        .cart-item {
            display: flex;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid #e9ecef;
        }
        
        .cart-item:last-child {
            border-bottom: none;
        }
        
        .cart-item img {
            width: 60px;
            height: 60px;
            border-radius: 8px;
            object-fit: cover;
            margin-right: 15px;
        }
        
        .cart-item-details {
            flex: 1;
        }
        
        .cart-item-name {
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
        }
        
        .cart-item-price {
            color: #e2b300;
            font-weight: bold;
        }
        
        .total-section {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 2px solid #e9ecef;
        }
        
        .total-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 16px;
        }
        
        .total-row.final {
            font-size: 20px;
            font-weight: bold;
            color: #e2b300;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid #e9ecef;
        }
        
        .section-title {
            font-size: 1.8rem;
            font-weight: 600;
            margin-bottom: 20px;
            padding-bottom: 10px;
            background-color: transparent;
            margin-top: 0;
            height: auto;
        }
        
        .shipping-form .section-title:after,
        .payment-section .section-title:after {
            display: none;
        }
        
        @media (max-width: 991px) {
            .col-lg-7, .col-lg-5 {
                flex: 0 0 100%;
                max-width: 100%;
            }

            .order-summary {
                margin-top: 30px;
            }
        }

        @media (max-width: 768px) {
            .checkout-content {
                padding: 20px;
            }
            
            .payment-methods {
                grid-template-columns: 1fr;
            }
            
            .checkout-header h2 {
                font-size: 2rem;
            }
            
            .section-title {
                font-size: 1.5rem;
            }
            
            .header-content {
                flex-direction: column;
                gap: 15px;
            }
            
            .user-actions {
                flex-wrap: wrap;
                justify-content: center;
            }
        }

        @media (max-width: 480px) {
            .payment-option {
                /* On very small screens, let them take full width */
                min-width: 100%;
            }

            .place-order-btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>

<!--== Simple Header Start ==-->
<header class="simple-header">
    <div class="header-content">
        <!-- Logo Area -->
        <div class="logo-area">
            <a href="index.php">
                <img src="assets/img/bg-remover.png" alt="Jhumka Shop Logo"/>
            </a>
        </div>
    </div>
</header>
<!--== Simple Header End ==-->

<!--== Checkout Section Start ==-->
<section class="checkout-section">
    <div class="checkout-container">
       
        
        <div class="checkout-content">
            <div class="row">
                <!-- Left Section - Shipping Info -->
                <div class="col-lg-7">
                    
                    <form method="post" id="checkoutForm" action="place_order.php">
                        <div class="shipping-form">
                            <h2 style="font-size: 2.5rem; font-weight: 700; margin-bottom: 30px; text-align: center;">CHECKOUT</h2>
                            <h3 class="section-title">Shipping Information</h3>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Full Name *</label>
                                        <input type="text" name="full_name" class="form-control" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Phone Number *</label>
                                        <input type="text" name="phone" class="form-control" required>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">Email Address</label>
                                <input type="email" name="email" class="form-control">
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">Delivery Address *</label>
                                <textarea name="address" class="form-control" rows="4" required></textarea>
                            </div>
                        </div>

                        <div class="payment-section">
                            <h3 class="section-title">Payment Method</h3>
                            <div class="payment-methods">
                                <!-- Cash on Delivery -->
                                <div class="payment-option payment-option-small active" onclick="selectPayment('cod')">
                                    <div class="payment-icon"><i class="fas fa-truck"></i></div>
                                    <div>Cash on Delivery</div>
                                    <span class="payment-badge cod-badge">COD</span>
                                </div>

                                <!-- eSewa -->
                                <div class="payment-option payment-option-small" onclick="selectPayment('esewa')">
                                    <div class="payment-icon" style="background: #28a745;"><i class="fas fa-wallet" style="color: white;"></i></div>
                                    <div>eSewa</div>
                                    <span class="payment-badge esewa-badge">eSewa</span>
                                </div>

                                <!-- Khalti -->
                                <div class="payment-option payment-option-small" onclick="selectPayment('khalti')">
                                    <div class="payment-icon" style="background: #5C2D91;"><i class="fas fa-mobile-alt" style="color: white;"></i></div>
                                    <div>Khalti</div>
                                    <span class="payment-badge khalti-badge">Khalti</span>
                                </div>

                                <!-- Mobile Banking -->
                                <div class="payment-option payment-option-small" onclick="selectPayment('mobile_banking')">
                                    <div class="payment-icon"><i class="fas fa-university"></i></div>
                                    <div>Bank Transfer</div>
                                    <span class="payment-badge bank-badge">Bank</span>
                                </div>
                            </div>

                            <!-- Payment Details Sections -->
                            <div id="cod-details" class="payment-details">
                                <h5><i class="fas fa-truck"></i> Cash on Delivery</h5>
                                <p>Pay when you receive your order. An additional delivery charge may apply.</p>
                                <button type="submit" name="place_order" class="btn btn-dark place-order-btn">
                                    <i class="fas fa-check-circle"></i> (Place COD Order)
                                </button>
                            </div>

                            <div id="esewa-details" class="payment-details">
                                <h5><i class="fas fa-wallet"></i> eSewa Payment</h5>
                                <p>Pay securely with your eSewa account</p>
                                <button type="submit" name="place_order" class="btn btn-success place-order-btn" onclick="return processEsewa()">
                                    <i class="fas fa-wallet"></i>  (Pay with eSewa)
                                </button>
                            </div>

                            <div id="khalti-details" class="payment-details">
                                <h5><i class="fas fa-mobile-alt"></i> Khalti Payment</h5>
                                <p>Pay with Khalti mobile banking</p>
                                <button type="submit" name="place_order" class="btn place-order-btn" style="background: #5C2D91; color: white;" onclick="return processKhalti()">
                                    <i class="fas fa-mobile-alt"></i> (Pay with Khalti)
                                </button>
                            </div>

                            <div id="mobile_banking-details" class="payment-details">
                                <h5><i class="fas fa-university"></i> Mobile Banking Transfer</h5>
                                <div class="form-group">
                                    <label class="form-label">Select Bank</label>
                                    <select class="form-control" name="bank_name">
                                        <option value="">Select your bank</option>
                                        <option value="nabil">Nabil Bank</option>
                                        <option value="nicasia">NIC Asia Bank</option>
                                        <option value="himalayan">Himalayan Bank</option>
                                        <option value="global_ime">Global IME Bank</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Transaction ID</label>
                                    <input type="text" class="form-control" name="transaction_id" placeholder="Enter transaction reference">
                                </div>
                                <button type="submit" name="place_order" class="btn btn-primary place-order-btn">
                                    <i class="fas fa-check-circle"></i>(Confirm Bank Payment)
                                </button>
                            </div>

                            <input type="hidden" id="payment_method" name="payment_method" value="cod">
                            <input type="hidden" name="total_price" value="<?php echo htmlspecialchars($total); ?>">
                        </div>
                    </form>
                </div>

                <!-- Right Section: Order Summary -->
                <div class="col-lg-5">
                    <div class="order-summary">
                        <h4><i class="fas fa-receipt"></i> Order Summary</h4>
                        
                        <?php if (!empty($cart)): ?>
                            <?php foreach ($cart as $product_id => $quantity): ?>
                                <?php if (isset($products[$product_id])): 
                                    $product = $products[$product_id];
                                ?>
                                    <div class="cart-item">
                                        <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" onerror="this.src='assets/img/placeholder.jpg'">
                                        <div class="cart-item-details">
                                            <div class="cart-item-name"><?php echo htmlspecialchars($product['name']); ?></div>
                                            <div class="cart-item-price">Rs. <?php echo number_format($product['price'], 0); ?> × <?php echo (int)$quantity; ?></div>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            <?php endforeach; ?>
                            
                            <div class="total-section">
                                <div class="total-row">
                                    <span>Subtotal:</span>
                                    <strong>Rs. <?php echo number_format($subtotal, 2); ?></strong>
                                </div>
                                <div class="total-row">
                                    <span>Delivery Charge:</span>
                                    <strong>Rs. <?php echo number_format($delivery, 2); ?></strong>
                                </div>
                                <div class="total-row final">
                                    <span>Total:</span>
                                    <strong>Rs. <?php echo number_format($total, 2); ?></strong>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-info">
                                <i class="fas fa-shopping-cart"></i> Your cart is empty!
                            </div>
                            <a href="shop.php" class="btn btn-primary w-100">
                                <i class="fas fa-shopping-bag"></i> Continue Shopping
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--== Checkout Section End ==-->
<!-- Footer Area Start -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Jhumka Shop Footer</title>
  <!-- Font Awesome CDN for icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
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
    .footer-column {
      flex: 1;
      min-width: 120px;
      padding-right: 15px;
    }
    .social-media-column {
      min-width: 150px;
      margin-right: -5px; /* Shift 5px to the right */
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
    .footer-columns-container {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      gap: 20px;
      padding-top: 20px;
      width: 100%;
      max-width: 1100px;
      margin: 0 auto;
    }
  </style>
</head>
<body>

  <footer style="background-color: black; color: #fff; padding: 60px 20px 20px; position: relative; font-family: Arial, Helvetica, sans-serif;">
    <div style="background: #b6c9bc; height: 80px; width: 100%; border-bottom-left-radius: 80% 100%; border-bottom-right-radius: 80% 100%; margin-top: -80px;"></div>
    
    <div class="footer-columns-container">
      <!-- SHOP Column -->
      <div class="footer-column" style="margin-left: -10px;">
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
      <div class="footer-column" style="min-width: 180px;">
        <h4 class="section-heading">CONTACT</h4>
        <ul style="list-style: none; padding: 0;">
          <li style="margin-bottom: 10px; display: flex; align-items: center; gap: 10px;">
            <i class="fas fa-phone" style="color: #e2b300; min-width: 18px; font-size: 18px;"></i>
            <a href="tel:9866941833" style="color: white; text-decoration: none;">9866941833</a>
          </li>
          <li style="margin-bottom: 10px; display: flex; align-items: center; gap: 10px;">
            <i class="fas fa-map-marker-alt" style="color: #e2b300; min-width: 18px; font-size: 18px;"></i>
            <span style="font-size: 14px;">Tulsipur-5 Tulsi Boarding <br>Opposite side Dang, Nepal</span>
          </li>
          <li style="margin-bottom: 10px; display: flex; align-items: center; gap: 10px;">
            <i class="fas fa-envelope" style="color: #e2b300; min-width: 18px; font-size: 18px;"></i>
            <a href="mailto:Oilfka83@gmail.com" style="color: white; text-decoration: none;">Olitika833@gmail.com</a>
          </li>
        </ul>
      </div>
      
      <!-- NEWSLETTER Column -->
      <div class="footer-column" style="min-width: 220px;">
        <h4 class="section-heading">NEWS LETTER</h4>
        <p style="margin-bottom: 15px; font-size: 14px;">Sign up to get 10% off your first order</p>
        <form action="subscribe.php" method="POST" style="display: flex; align-items: center; gap: 5px; width: 100%;">
          <input type="email" name="email" placeholder="Your Email Address" required style="padding: 10px 15px; border-radius: 30px; border: none; flex: 1; font-size: 14px; min-width: 150px;">
          <button type="submit" style="background-color: #e2b300; border: none; padding: 10px 15px; border-radius: 30px; font-size: 14px; font-weight: bold; color: white; cursor: pointer; white-space: nowrap; height: 40px;">Subscribe</button>
        </form>
      </div>
      
      <!-- SOCIAL MEDIA Column (new column) shifted 5px right -->
      <div class="footer-column social-media-column" style="margin-left: 50px;">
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
    
    <div style="display: flex; flex-direction: column; align-items: center; margin-top: 30px; width: 100%;">
      <div style="border-top: 1px solid #555; margin: 1px 0 1px; width: 100%;"></div>
      
      <div style="font-size: 14px; color: #aaa; text-align: center; width: 100%; padding-top: 15px;">
        &copy; 2025 GP BR Groups. All Rights Reserved.
      </div>
    </div>
  </footer>
  <style>
  /* Add this to your style section */
  footer {
    font-family: Arial, Helvetica, sans-serif;
    font-size: 14px; /* Base font size */
  }
  
  .section-heading {
    font-size: 16px; /* Consistent section headings */
  }
  
  .social-media h6 {
    font-size: 14px; /* Match base font size */
  }
  
  .copyright {
    font-size: 14px; /* Explicitly set copyright text size */
  }
</style>

</body>
</html>
<!--== Footer Area End ==-->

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

<script>
  // Initialize with COD selected
  document.addEventListener('DOMContentLoaded', function() {
    selectPayment('cod');
  });

  function selectPayment(method) {
    document.getElementById('payment_method').value = method;
    
    // Update active state for payment options
    document.querySelectorAll('.payment-option').forEach(el => {
      el.classList.remove('active');
    });
    
    // Find the corresponding payment option and activate it
    const options = document.querySelectorAll('.payment-option');
    for (const option of options) {
        // A bit more robust check to find the right option
        const textContent = option.textContent || option.innerText;
        if (textContent.toLowerCase().includes(method.replace('_', ' '))) {
            option.classList.add('active');
            break; 
        }
    }
    
    // Show/hide payment details
    document.querySelectorAll('.payment-details').forEach(el => {
      el.style.display = 'none';
    });
    document.getElementById(method + '-details').style.display = 'block';
  }

  // Payment processing functions (simulated)
  function processEsewa() {
    // In a real implementation, this would connect to the eSewa API
    alert('Redirecting to eSewa payment gateway for processing...');
    return true; // Allows the form to submit
  }

  function processKhalti() {
    // In a real implementation, this would connect to the Khalti API
    alert('Redirecting to Khalti payment gateway for processing...');
    return true; // Allows the form to submit
  }
</script>

</body>
</html>