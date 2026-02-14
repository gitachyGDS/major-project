<?php
session_start();

// Set timezone for Nepal to ensure accurate, real-time date
date_default_timezone_set('Asia/Kathmandu');

// Security headers for best practice
header("X-Frame-Options: DENY");
header("X-XSS-Protection: 1; mode=block");
header("X-Content-Type-Options: nosniff");
header("Referrer-Policy: strict-origin-when-cross-origin");
header("Content-Security-Policy: default-src 'self'");

// Simple input validation function
function validateInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Ensure the request is a POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    // Redirect non-POST requests back to the checkout page
    header("Location: checkout.php");
    exit;
}

// Check for an empty cart
if (empty($_SESSION['cart'])) {
    $_SESSION['error'] = "Your cart is empty. Cannot place an order.";
    header("Location: shop.php"); // Redirect to shop if cart is empty
    exit;
}

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error'] = "Please login to place an order.";
    header("Location: login/login.php");
    exit;
}

require_once 'Database/db.php';
$user_id = $_SESSION['user_id'];

// Validate that required fields are filled
$required_fields = ['full_name', 'phone', 'address', 'payment_method'];
foreach ($required_fields as $field) {
    if (empty($_POST[$field])) {
        $_SESSION['error'] = "Please fill in all required fields to place an order.";
        header("Location: checkout.php");
        exit;
    }
}

// Sanitize and gather form data
$full_name = validateInput($_POST['full_name']);
$phone = validateInput($_POST['phone']);
$email = validateInput($_POST['email'] ?? ''); // Email is optional
$address = validateInput($_POST['address']);
$payment_method = validateInput($_POST['payment_method']);
$total_price = validateInput($_POST['total_price'] ?? '0.00'); // Capture total price
$cart_items = $_SESSION['cart'];

// Conditional validation for bank transfer
if ($payment_method === 'mobile_banking') {
    if (empty($_POST['bank_name']) || empty($_POST['transaction_id'])) {
        $_SESSION['error'] = "For bank transfers, please select your bank and enter the transaction ID.";
        header("Location: checkout.php");
        exit;
    }
}

try {
    // Insert into orders table
    $sql = "INSERT INTO orders (user_id, total, status, created_at) VALUES (?, ?, 'pending', NOW())";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$user_id, $total_price]);
    $order_id = $pdo->lastInsertId();

    // Insert each item into order_items table
    foreach ($cart_items as $product_id => $quantity) {
        // Get product details from the products array (same as in cart.php)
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
        ];
        
        if (isset($products[$product_id])) {
            $price = $products[$product_id]['price'];
            $sql = "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$order_id, $product_id, $quantity, $price]);
        }
    }

    // After successfully processing the order, clear the cart
    $_SESSION['cart'] = [];

    // Store a success message and order details for the success page
    $_SESSION['success_message'] = "Thank you! Your order has been placed successfully.";
    $_SESSION['last_order_details'] = [
        'name' => $full_name,
        'phone' => $phone,
        'email' => $email, // Add email here
        'address' => $address,
        'payment_method' => $payment_method,
        'order_date' => date('Y-m-d H:i:s'),
        'total_price' => $total_price,
        'order_id' => $order_id,
        'items' => array_map(function($product_id, $quantity) use ($products) {
            return [
                'name' => $products[$product_id]['name'],
                'quantity' => $quantity,
                'price' => $products[$product_id]['price'],
                'total' => $products[$product_id]['price'] * $quantity
            ];
        }, array_keys($cart_items), $cart_items)
    ];

    // Redirect to the order success page
    header("Location: order_success.php");
    exit;
} catch (Exception $e) {
    $_SESSION['error'] = "Order failed: " . $e->getMessage();
    header("Location: checkout.php");
    exit;
}
?>
