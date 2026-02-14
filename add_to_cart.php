<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $product_id = $_POST['product_id'] ?? null;
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;

    if ($product_id && $quantity > 0) {
        // Initialize cart if not set
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        // Update quantity if already exists
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id] += $quantity;
        } else {
            $_SESSION['cart'][$product_id] = $quantity;
        }

        // ✅ Success message
        $_SESSION['message'] = "✅ Product added to cart successfully!";

        // Redirect to cart page
        header("Location: cart.php");
        exit;
    } else {
        // ❌ Error handling
        $_SESSION['message'] = "❌ Invalid product or quantity.";
        header("Location: cart.php");
        exit;
    }
} else {
    // ❌ Error for wrong request method
    $_SESSION['message'] = "❌ Invalid request method.";
    header("Location: cart.php");
    exit;
}
?>
