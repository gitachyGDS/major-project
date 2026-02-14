<?php
session_start();

// Security headers
header("X-Frame-Options: DENY");
header("X-XSS-Protection: 1; mode=block");
header("X-Content-Type-Options: nosniff");

// Check if the user should be on this page. If not, redirect to the homepage.
if (!isset($_SESSION['success_message']) || !isset($_SESSION['last_order_details'])) {
    header("Location: index.php");
    exit;
}

// Retrieve order details from the session
$success_message = $_SESSION['success_message'];
$order_details = $_SESSION['last_order_details'];

// If subtotal and tax are not set, calculate them
if (!isset($order_details['subtotal']) || !isset($order_details['tax'])) {
    // Using 2% tax rate instead of 18%
    $order_details['subtotal'] = $order_details['total_price'] / 1.02;
    $order_details['tax'] = $order_details['total_price'] - $order_details['subtotal'];
}

// If items are not set, create a placeholder
if (!isset($order_details['items'])) {
    $order_details['items'] = [
        [
            'name' => 'Order Item',
            'quantity' => 1,
            'price' => $order_details['total_price'],
            'total' => $order_details['total_price']
        ]
    ];
}

// If shipping is not set, default to 0
if (!isset($order_details['shipping_charge'])) {
    $order_details['shipping_charge'] = 0;
}

// Recalculate total with shipping
$order_details['total_with_shipping'] = $order_details['total_price'];

// Clean up the session variables to prevent re-display on refresh
unset($_SESSION['success_message']);
unset($_SESSION['last_order_details']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Successful - Jhumka Shop</title>
    
    <!-- Google Fonts & Font Awesome -->
    <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Montserrat:400,700"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>

    <style>
        body {
            font-family: 'Montserrat', sans-serif;
            background-color: #f4f6f8;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 10px;
            box-sizing: border-box;
        }

        .order-confirmation-container {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.08);
            max-width: 600px;
            width: 100%;
            padding: 30px;
        }

        .order-confirmation-header {
            text-align: center;
            margin-bottom: 20px;
        }

        .order-confirmation-header .check-icon {
            color: #28a745;
            font-size: 48px;
            margin-bottom: 15px;
        }

        .order-confirmation-header h1 {
            font-size: 1.5rem;
            color: #333;
            margin-bottom: 10px;
        }

        .order-info-section {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
        }

        .order-info-section .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 0.95rem;
        }

        .order-info-section .info-row .label {
            color: #666;
        }

        .order-info-section .info-row .value {
            color: #333;
            font-weight: 600;
        }

        .order-items-section {
            border-top: 1px solid #e9ecef;
            padding-top: 15px;
            margin-bottom: 20px;
        }

        .order-items-section h2 {
            font-size: 1.1rem;
            color: #333;
            margin-bottom: 15px;
        }

        .order-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 0.95rem;
        }

        .order-item .item-details {
            flex-grow: 1;
        }

        .order-item .item-price {
            text-align: right;
        }

        .order-total-section {
            border-top: 1px solid #e9ecef;
            padding-top: 15px;
        }

        .order-total-section .total-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 0.95rem;
        }

        .order-total-section .total-row.total-amount {
            font-weight: 700;
            color: #333;
        }

        .action-buttons {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 20px;
        }

        .btn {
            display: inline-block;
            padding: 10px 20px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background-color: #28a745;
            color: white;
        }

        .btn-secondary {
            background-color: #f8f9fa;
            color: #333;
            border: 1px solid #e9ecef;
        }

        @media (max-width: 600px) {
            .order-confirmation-container {
                width: 95%;
                padding: 15px;
            }
        }
    </style>
</head>
<body>

    <div class="order-confirmation-container">
        <div class="order-confirmation-header">
            <div class="check-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <h1>Thank You For Your Order!</h1>
            <p class="success-message"><?php echo htmlspecialchars($success_message); ?></p>
        </div>
        
        <div class="order-info-section">
            <h2>Your Order Details</h2>
            <div class="info-row">
                <span class="label">Full Name:</span>
                <span class="value"><?php echo htmlspecialchars($order_details['name']); ?></span>
            </div>
            <div class="info-row">
                <span class="label">Phone Number:</span>
                <span class="value"><?php echo htmlspecialchars($order_details['phone']); ?></span>
            </div>
            <div class="info-row">
                <span class="label">Delivery Address:</span>
                <span class="value"><?php echo htmlspecialchars($order_details['address']); ?></span>
            </div>
            <div class="info-row">
                <span class="label">Payment Method:</span>
                <span class="value"><?php 
                    $pm = $order_details['payment_method'];
                    if (strtolower($pm) === 'cod') {
                        echo 'COD';
                    } else {
                        echo htmlspecialchars(ucwords(str_replace('_', ' ', $pm)));
                    }
                ?></span>
            </div>
            <div class="info-row">
                <span class="label">Order Date:</span>
                <span class="value"><?php echo htmlspecialchars($order_details['order_date']); ?></span>
            </div>
            <div class="info-row">
                <span class="label">Total Price:</span>
                <span class="value">Rs. <?php echo number_format($order_details['total_price'], 2); ?></span>
            </div>
        </div>

        <div class="order-items-section">
            <h2>Order Items</h2>
            <?php
            if (isset($order_details['items']) && is_array($order_details['items'])) {
                foreach ($order_details['items'] as $item) {
                    $item_name = htmlspecialchars($item['name']);
                    $item_price = number_format($item['price'], 2);
                    $item_quantity = $item['quantity'];
                    $item_total = number_format($item['total'], 2);
                    echo "<div class='order-item'>
                            <div class='item-details'>
                                <p>$item_name (Qty: $item_quantity)</p>
                            </div>
                            <div class='item-price'>
                                <p>Rs. $item_total</p>
                            </div>
                        </div>";
                }
            } else {
                echo "<p>No items in this order.</p>";
            }
            ?>
        </div>

        <div class="order-total-section">
            <h2>Order Summary</h2>
            <div class="total-row">
                <span class="label">Subtotal:</span>
                <span class="value">Rs. <?php echo number_format($order_details['subtotal'], 2); ?></span>
            </div>
            <div class="total-row">
                <span class="label">Tax (2%):</span>
                <span class="value">Rs. <?php echo number_format($order_details['tax'], 2); ?></span>
            </div>
            <div class="total-row">
                <span class="label">Shipping Charge:</span>
                <span class="value">Rs. <?php echo number_format($order_details['shipping_charge'], 2); ?></span>
            </div>
            <div class="total-row total-amount">
                <span class="label">Total:</span>
                <span class="value">Rs. <?php echo number_format($order_details['total_with_shipping'], 2); ?></span>
            </div>
        </div>

        <div class="action-buttons">
            <a href="shop.php" class="btn btn-primary">
                <i class="fas fa-shopping-bag"></i> Continue Shopping
            </a>
            <form action="download_receipt.php" method="POST" style="display:inline;">
                <input type="hidden" name="name" value="<?php echo htmlspecialchars($order_details['name']); ?>">
                <input type="hidden" name="phone" value="<?php echo htmlspecialchars($order_details['phone']); ?>">
                <input type="hidden" name="address" value="<?php echo htmlspecialchars($order_details['address']); ?>">
                <input type="hidden" name="payment_method" value="<?php echo htmlspecialchars($order_details['payment_method']); ?>">
                <input type="hidden" name="order_date" value="<?php echo htmlspecialchars($order_details['order_date']); ?>">
                <input type="hidden" name="total_price" value="<?php echo $order_details['total_price']; ?>">
                <input type="hidden" name="order_id" value="<?php echo $order_details['order_id'] ?? 0; ?>">
                <button type="submit" class="btn btn-secondary">
                    <i class="fas fa-file-pdf"></i> Download Receipt (PDF)
                </button>
            </form>
        </div>
    </div>

</body>
</html>
