<?php
// Security headers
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

// Input validation function
function validateInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Products Array (matching index.php and shop.php)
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
    
    // Crystal Hair Comb (from Crystal_hair_comb.php)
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
    
    // Bracelets (from bracelets.php)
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
    
    // Necklaces (from necklace.php)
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
    
    // Korean Earrings (from korean_earring.php)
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
    
    // Bouquets (from Bouquet.php)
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
    
    // Clips (from clips.php)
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
    
    // Waist Chains (from Waist_chain.php)
    89 => ['name' => 'Brass evil chain', 'price' => 450, 'image' => 'assets/img/brass evil chaim.jpeg'],
    90 => ['name' => 'Butterfly wings evil chain', 'price' => 350, 'image' => 'assets/img/butterfly wings evil chaim.jpeg'],
    91 => ['name' => 'Evil eye wind chain', 'price' => 300, 'image' => 'assets/img/evil eye wind chaim.jpg'],
    92 => ['name' => 'Evil wind chain', 'price' => 250, 'image' => 'assets/img/evil wind chaim.jpg'],
    93 => ['name' => 'Sunflower evil chain', 'price' => 400, 'image' => 'assets/img/sunflower evel chaim.jpeg']
];

// Handle remove with validation
if (isset($_GET['remove'])) {
    $remove_id = filter_var($_GET['remove'], FILTER_VALIDATE_INT);
    if ($remove_id !== false && isset($_SESSION['cart'][$remove_id])) {
        unset($_SESSION['cart'][$remove_id]);
        $_SESSION['message'] = "Item removed from cart.";
    } else {
        $_SESSION['error'] = "Invalid product ID.";
    }
    header("Location: cart.php");
    exit;
}

// Handle quantity update with validation
if (isset($_POST['update_cart'])) {
    foreach ($_POST['quantities'] as $product_id => $qty) {
        $product_id = filter_var($product_id, FILTER_VALIDATE_INT);
        $qty = filter_var($qty, FILTER_VALIDATE_INT);
        
        if ($product_id !== false && $qty !== false) {
            if ($qty > 0 && isset($products[$product_id])) {
                $_SESSION['cart'][$product_id] = $qty;
            } else {
                unset($_SESSION['cart'][$product_id]);
            }
        }
    }
    $_SESSION['message'] = "Cart updated.";
    header("Location: cart.php");
    exit;
}

// Handle checkout with validation
if (isset($_POST['checkout'])) {
    if (!empty($_SESSION['cart'])) {
        $_SESSION['message'] = "Checkout successful!";
        $_SESSION['cart'] = [];
    } else {
        $_SESSION['error'] = "Your cart is empty.";
    }
    header("Location: cart.php");
    exit;
}

// Messages
$message = $_SESSION['message'] ?? "";
$error = $_SESSION['error'] ?? "";
unset($_SESSION['message'], $_SESSION['error']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Your Cart</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(120deg, #e0e7ff 0%, #f5f7fa 100%);
      margin: 0;
      padding: 0;
      color: #222;
    }

    .cart-container {
      width: 90%;
      max-width: 900px;
      margin: 40px auto;
      background: rgba(255,255,255,0.85);
      padding: 25px 30px;
      box-shadow: 0 2px 12px rgba(22,119,255,0.07);
      border-radius: 18px;
    }

    h2 {
      text-align: center;
      margin-bottom: 25px;
      font-weight: 700;
      color: #222;
      letter-spacing: 1px;
    }

    .message {
      background-color: #d4edda;
      color: #155724;
      padding: 12px 15px;
      border-radius: 6px;
      margin-bottom: 20px;
      border: 1px solid #c3e6cb;
      font-weight: 600;
      text-align: center;
    }

    .error {
      background-color: #f8d7da;
      color: #721c24;
      padding: 12px 15px;
      border-radius: 6px;
      margin-bottom: 20px;
      border: 1px solid #f5c6cb;
      font-weight: 600;
      text-align: center;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 20px;
    }

    table thead tr {
      background-color: #f8f9fa;
      color: #222;
      font-weight: 700;
      text-align: left;
      border-bottom: 1px solid #dee2e6;
    }

    table thead th, table tbody td {
      padding: 12px 15px;
      border-bottom: 1px solid #ddd;
      vertical-align: middle;
    }

    table tbody tr:hover {
      background-color: #f1f9ff;
    }

    .product-image {
      width: 70px;
      height: 70px;
      border-radius: 8px;
      object-fit: cover;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    input[type="number"] {
      width: 60px;
      padding: 6px;
      border: 1px solid #ccc;
      border-radius: 5px;
      font-size: 14px;
      
  text-align: center;
}
    

    .remove-btn {
      background-color: #dc3545;
      border: none;
      color: white;
      padding: 7px 14px;
      border-radius: 5px;
      cursor: pointer;
      font-weight: 600;
      transition: background-color 0.3s ease;
    }

    .remove-btn:hover {
      background-color: #b02a37;
    }

    .product-cell {
      display: flex;
      align-items: center;
      gap: 15px;
    }

    .btn-container {
      display: flex;
      justify-content: flex-end;
      gap: 15px;
      margin-top: 15px;
    }

    .update-btn, .checkout-btn {
      padding: 12px 20px;
      border-radius: 8px;
      cursor: pointer;
      font-weight: 700;
      font-size: 16px;
      transition: all 0.3s ease;
      text-decoration: none;
      text-align: center;
      display: inline-block;
      box-sizing: border-box;
      border: 2px solid transparent;
    }
    
    .checkout-btn {
        background-color: #2980b9;
        color: white;
        border-color: #2980b9;
    }
    
    .checkout-btn:hover {
      background-color: #1e6ca3;
      border-color: #1e6ca3;
    }

    .update-btn {
      background-color: #f8f9fa;
      color: #2980b9;
      border-color: #2980b9;
    }

    .update-btn:hover {
      background-color: #e9ecef;
      color: #1e6ca3;
    }

    .continue-shopping-btn {
      background-color: #f1c40f;
      color: #222;
      font-weight: 700;
    }

    .continue-shopping-btn:hover {
      background-color: #e0b400;
    }

    .total-row {
      font-weight: 700;
      font-size: 20px;
      text-align: right;
      padding-top: 10px;
      color: black;
    }

    /* Cart icon top right */
    .cart-icon {
      position: fixed;
      top: 20px;
      right: 25px;
      font-size: 36px;
      color:#040404;
      cursor: pointer;
      z-index: 999;
    }

    @media screen and (max-width: 768px) {
      .cart-container {
        width: 95%;
        padding: 20px 15px;
        margin: 20px auto;
      }

      h2 {
        font-size: 24px;
      }

      table {
        border: 0;
      }

      table thead {
        display: none;
      }

      table tr {
        display: block;
        margin-bottom: 20px;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        background: #fff;
        border: 1px solid #e0e0e0;
      }

      table td {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 15px;
        text-align: right;
        border-bottom: 1px solid #f0f0f0;
        font-size: 15px;
      }

      table td:before {
        content: attr(data-label);
        font-weight: 700;
        text-align: left;
        color: #333;
        margin-right: 10px;
      }
      
      table td:last-child {
          border-bottom: none;
      }

      .product-cell {
        justify-content: flex-end; /* right-align the content within the cell */
        flex-grow: 1; /* Allow content to fill space */
      }
      
      .product-image {
          width: 50px;
          height: 50px;
      }

      input[type="number"] {
        width: 55px;
        padding: 8px;
      }

      .btn-container {
        flex-direction: row;
        gap: 15px;
        margin-top: 20px;
      }

      .update-btn, .checkout-btn {
        flex: 1;
        padding: 12px 10px;
        font-size: 15px;
        margin-bottom: 0;
        width: auto;
      }

      .total-row {
        font-size: 20px;
        padding-top: 15px;
        text-align: center;
      }
    }

    @media screen and (max-width: 480px) {
      h2 {
        font-size: 20px;
      }
      .cart-container {
        padding: 15px 10px;
      }
      table td {
        font-size: 14px;
        flex-direction: column;
        align-items: flex-start;
        gap: 5px;
        text-align: left;
      }
      table td::before {
        margin-right: 0;
        margin-bottom: 5px;
      }
      .product-cell {
        flex-direction: row;
        align-items: center;
        width: 100%;
        justify-content: flex-start;
      }
      input[type="number"] {
          width: 100%;
          text-align: left;
      }
      .remove-btn, .update-btn, .checkout-btn {
          width: 100%;
          text-align: center;
      }
    }
  </style>
</head>
<body>

  <div class="cart-icon" title="Cart">
    <i class="fas fa-cart-shopping"></i>
  </div>

  <div class="cart-container">
    <h2>Your Shopping Cart</h2>

    <?php if ($message): ?>
      <div class="message"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
      <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if (!empty($_SESSION['cart'])): ?>
      <form method="POST" action="cart.php" onsubmit="return validateForm()">
        <table>
          <thead>
            <tr>
              <th>Product</th>
              <th>Price (Rs.)</th>
              <th>Quantity</th>
              <th>Subtotal (Rs.)</th>
              <th>Remove</th>
            </tr>
          </thead>
          <tbody>
            <?php 
            $total = 0.0; // Initialize total as float
            foreach ($_SESSION['cart'] as $product_id => $quantity): 
                if (!isset($products[$product_id])) continue;
                $product = $products[$product_id];
                $price = (float)$product['price'];
                $quantity = (int)$quantity;
                $subtotal = $price * $quantity;
                $total += $subtotal;
            ?>
              <tr>
                <td data-label="Product">
                  <div class="product-cell">
                    <img src="<?= htmlspecialchars($product['image']) ?>" 
                         alt="<?= htmlspecialchars($product['name']) ?>" 
                         class="product-image"
                         onerror="this.src='assets/img/placeholder.jpg'" />
                    <span><?= htmlspecialchars($product['name']) ?></span>
                  </div>
                </td>
                <td data-label="Price (Rs.)"><?= number_format($price, 2) ?></td>
                <td data-label="Quantity">
                  <input type="number" 
                         name="quantities[<?= $product_id ?>]" 
                         value="<?= $quantity ?>" 
                         min="1" 
                         max="99"
                         required />
                </td>
                <td data-label="Subtotal (Rs.)"><?= number_format($subtotal, 2) ?></td>
                <td data-label="Remove">
                  <a href="cart.php?remove=<?= $product_id ?>" 
                     class="remove-btn" 
                     onclick="return confirm('Are you sure you want to remove this item?')"
                     title="Remove item">
                     <i class="fas fa-trash-alt"></i>
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>

        <div class="total-row">Total: Rs. <?= number_format($total, 2) ?></div>

        <div class="btn-container" style="justify-content: space-between;">
          <a href="shop.php" class="update-btn continue-shopping-btn">Continue Shopping</a>
          <button type="submit" name="update_cart" class="update-btn">Update Cart</button>
          <a href="checkout.php" class="checkout-btn">Checkout</a>
        </div>
      </form>
    <?php else: ?>
      <p style="text-align:center; font-size: 18px; margin-top: 40px;">Your cart is empty.</p>
    <?php endif; ?>
  </div>

  <script>
    function validateForm() {
      const quantities = document.getElementsByName('quantities[]');
      for (let qty of quantities) {
        if (qty.value < 1 || qty.value > 99) {
          alert('Please enter a valid quantity between 1 and 99');
          return false;
        }
      }
      return true;
    }
  </script>

</body>
</html>
