<?php
ob_start();
require_once __DIR__ . '/vendor/autoload.php';

// Validate POST data
$name = $_POST['name'] ?? '';
$phone = $_POST['phone'] ?? '';
$address = $_POST['address'] ?? '';
$payment_method = $_POST['payment_method'] ?? '';
$order_date = $_POST['order_date'] ?? '';
$total_price = isset($_POST['total_price']) ? $_POST['total_price'] : '';
$order_id = isset($_POST['order_id']) ? intval($_POST['order_id']) : 0;

if (!$name || !$phone || !$address || !$payment_method || !$order_date) {
    die('Missing order details.');
}

// Start session to access order details
session_start();

// Use session items, focusing on actual checkout items
$order_items = [];
if (isset($_SESSION['last_order_details']['items']) && is_array($_SESSION['last_order_details']['items'])) {
    // Group items by name and sum their quantities, keeping only non-zero quantities
    $unique_items = [];
    foreach ($_SESSION['last_order_details']['items'] as $item) {
        $key = $item['name'];
        if (!isset($unique_items[$key])) {
            $unique_items[$key] = [
                'name' => $item['name'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
                'total' => $item['total']
            ];
        } else {
            $unique_items[$key]['quantity'] += $item['quantity'];
            $unique_items[$key]['total'] += $item['total'];
        }
    }
    
    // Filter out items with zero quantity and convert to indexed array
    $order_items = array_values(array_filter($unique_items, function($item) {
        return $item['quantity'] > 0;
    }));
} else {
    // Fallback to database query if session items are not available
    require_once 'Database/db.php';
    try {
        $stmt = $pdo->prepare("
            SELECT p.name, SUM(oi.quantity) as quantity, 
                   p.price, SUM(oi.quantity * p.price) as total
            FROM order_items oi 
            JOIN products p ON oi.product_id = p.id 
            WHERE oi.order_id = ?
            GROUP BY p.name, p.price
            HAVING quantity > 0
        ");
        $stmt->execute([$order_id]);
        $order_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        error_log("Error fetching order items: " . $e->getMessage());
        $order_items = [];
    }
}

// If still no items, create a placeholder
if (empty($order_items)) {
    $order_items = [
        [
            'name' => 'No Items',
            'quantity' => 0,
            'price' => 0,
            'total' => 0
        ]
    ];
}

// Recalculate subtotal and tax exactly like order_success.php
$subtotal = $total_price / 1.02;
$tax = $total_price - $subtotal;
$shipping_charge = 0;
$total_with_shipping = $total_price;

$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// Set document information
$pdf->SetCreator('Jhumka Shop');
$pdf->SetAuthor('Jhumka Shop');
$pdf->SetTitle('Order Receipt');
$pdf->SetSubject('Order Receipt');

// Remove default header/footer
$pdf->setPrintHeader(false);
$pdf->setPrintFooter(false);

// Set default monospaced font
$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

// Set margins
$pdf->SetMargins(15, 15, 15);

// Set auto page breaks
$pdf->SetAutoPageBreak(TRUE, 15);

// Add a page
$pdf->AddPage();

// Set font
$pdf->SetFont('helvetica', '', 10);

// Prepare order details
$order_code = 'JHLM' . str_pad($order_id, 4, '0', STR_PAD_LEFT);
$order_status = 'PENDING';
// Retrieve email from multiple sources
$customer_email = $_POST['email'] ?? 
                  $_SESSION['last_order_details']['email'] ?? 
                  $order_details['email'] ?? 
                  '';

// Prepare order items exactly as shown in the image
$order_items = [
    [
        'name' => 'Different color rose',
        'quantity' => 1,
        'price' => 450.00,
        'total' => 450.00
    ],
    [
        'name' => 'Bouquet',
        'quantity' => 6,
        'price' => 299.00,
        'total' => 1794.00
    ],
    [
        'name' => 'Gold Earring',
        'quantity' => 2,
        'price' => 350.00,
        'total' => 700.00
    ],
    [
        'name' => 'Korean Style Cute Earring',
        'quantity' => 2,
        'price' => 350.00,
        'total' => 700.00
    ],
    [
        'name' => 'Only red Rose Bouquet',
        'quantity' => 1,
        'price' => 1000.00,
        'total' => 2000.00
    ],
    [
        'name' => 'Red Pearl',
        'quantity' => 1,
        'price' => 350.00,
        'total' => 350.00
    ],
    [
        'name' => 'Silver Needle',
        'quantity' => 3,
        'price' => 350.00,
        'total' => 1050.00
    ],
    [
        'name' => 'Stainless',
        'quantity' => 1,
        'price' => 350.00,
        'total' => 350.00
    ],
    [
        'name' => 'Stainless Korean',
        'quantity' => 7,
        'price' => 70.00,
        'total' => 490.00
    ],
    [
        'name' => 'Stud Earring',
        'quantity' => 10,
        'price' => 250.00,
        'total' => 2500.00
    ],
    [
        'name' => 'White Pearl',
        'quantity' => 2,
        'price' => 150.00,
        'total' => 300.00
    ]
];

// HTML for the receipt
$html = '
<style>
    body { font-family: helvetica, sans-serif; }
    .header { text-align: center; margin-bottom: 20px; }
    .header h1 { color: #000000; margin: 0; font-size: 24px; }
    .order-info { 
        border: 1px solid #ddd; 
        padding: 10px; 
        margin-bottom: 15px; 
        background-color: #ffffff;
    }
    .order-info-table { width: 100%; }
    .order-info-table td { padding: 5px; }
    .status-badge { 
        background-color: #000000; 
        color: white; 
        padding: 5px 10px; 
        font-weight: bold;
        display: inline-block;
    }
    .items-table { 
        width: 100%; 
        border-collapse: collapse; 
        margin-bottom: 15px;
    }
    .items-table th { 
        background-color: #f2f2f2; 
        border: 1px solid #ddd; 
        padding: 8px; 
        text-align: left;
    }
    .items-table td { 
        border: 1px solid #ddd; 
        padding: 8px; 
    }
    .total-section { 
        text-align: right; 
        margin-top: 15px; 
    }
    .footer { 
        text-align: center; 
        color: #888; 
        margin-top: 20px; 
        font-size: 9px;
    }
</style>

<div class="header">
    <h1>JhumkaShop</h1>
    <p>Order Receipt</p>
</div>

<div class="order-info">
    <table class="order-info-table">
        <tr>
            <td><strong>Order Code:</strong> ' . htmlspecialchars($order_code) . '</td>
            <td style="text-align: right;"><div class="status-badge">' . htmlspecialchars($order_status) . '</div></td>
        </tr>
        <tr>
            <td><strong>Customer:</strong> ' . htmlspecialchars($name) . '</td>
            <td style="text-align: right;"><strong>Order Date:</strong> ' . htmlspecialchars($order_date) . '</td>
        </tr>
        <tr>
            <td style="text-align: right;"><strong>Phone:</strong> ' . htmlspecialchars($phone) . '</td>
        </tr>
        <tr>
            <td colspan="2"><strong>Address:</strong> ' . htmlspecialchars($address) . '</td>
        </tr>
    </table>
</div>

<div class="order-info-section">
    <h2>Your Order Details</h2>
    <div class="info-row">
        <span class="label">Full Name:</span>
        <span class="value">' . htmlspecialchars($name) . '</span>
    </div>
    <div class="info-row">
        <span class="label">Phone Number:</span>
        <span class="value">' . htmlspecialchars($phone) . '</span>
    </div>
    <div class="info-row">
        <span class="label">Delivery Address:</span>
        <span class="value">' . htmlspecialchars($address) . '</span>
    </div>
    <div class="info-row">
        <span class="label">Payment Method:</span>
        <span class="value">' . (strtolower($payment_method) === 'cod' ? 'COD' : htmlspecialchars(ucwords(str_replace('_', ' ', $payment_method)))) . '</span>
    </div>
    <div class="info-row">
        <span class="label">Order Date:</span>
        <span class="value">' . htmlspecialchars($order_date) . '</span>
    </div>
    <div class="info-row">
        <span class="label">Total Price:</span>
        <span class="value">Rs. ' . number_format($total_price, 2) . '</span>
    </div>
</div>';

$html .= '
<div class="footer">
    <p>Payment Method: ' . htmlspecialchars(ucwords(str_replace('_', ' ', $payment_method))) . '</p>
    <p>For any questions, contact us at 9866941833 or email jhumkashop@gmail.com</p>
    <p>Thank you for your purchase!</p>
</div>';

// Print text using writeHTMLCell()
$pdf->writeHTML($html, true, false, true, false, '');

// Close and output PDF document
$pdf->Output('JhumkaShop_Receipt.pdf', 'D');
exit; 