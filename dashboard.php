<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
require_once __DIR__ . '/Database/db.php';
// Fetch user profile info
$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'] ?? '';
$email = $_SESSION['email'] ?? '';
$profile_picture = $_SESSION['profile_picture'] ?? '';
if (empty($email) || empty($profile_picture)) {
    // Fetch from DB if not in session
    $stmt = $pdo->prepare("SELECT email, profile_picture FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();
    if ($user) {
        $email = $user['email'];
        $profile_picture = $user['profile_picture'];
        $_SESSION['email'] = $email;
        $_SESSION['profile_picture'] = $profile_picture;
    }
}
// Fetch user's order history
$orders = [];
try {
    $stmt = $pdo->prepare("
        SELECT o.id, o.total, o.status, o.created_at, 
               COUNT(oi.id) as item_count
        FROM orders o
        LEFT JOIN order_items oi ON o.id = oi.order_id
        WHERE o.user_id = ?
        GROUP BY o.id
        ORDER BY o.created_at DESC
        LIMIT 5
    ");
    $stmt->execute([$user_id]);
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $orders = [];
}

// Fetch user's favorite or most purchased categories
$top_categories = [];
try {
    $stmt = $pdo->prepare("
        SELECT p.category, 
               COUNT(oi.id) as category_count, 
               SUM(oi.quantity) as total_quantity
        FROM order_items oi
        JOIN products p ON oi.product_id = p.id
        JOIN orders o ON oi.order_id = o.id
        WHERE o.user_id = ?
        GROUP BY p.category
        ORDER BY total_quantity DESC
        LIMIT 3
    ");
    $stmt->execute([$user_id]);
    $top_categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $top_categories = [];
}

// Signup success message handling
$signup_success = '';
if (isset($_SESSION['signup_success'])) {
    $signup_success = $_SESSION['signup_success'];
    unset($_SESSION['signup_success']);
}

// Signup popup script handling
$signup_popup_script = '';
if (isset($_SESSION['signup_popup_script'])) {
    $signup_popup_script = $_SESSION['signup_popup_script'];
    unset($_SESSION['signup_popup_script']);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Jhumka Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body {
            font-family: 'Montserrat', sans-serif;
            background: linear-gradient(120deg,rgb(5, 48, 79),rgb(17, 17, 18),rgb(5, 48, 79),rgb(18, 7, 61));
            background-size: 300% 300%;
            animation: moveBackground 15s ease infinite;
            color: #ecf0f1;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }

        @keyframes moveBackground {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .card {
            background: rgba(44, 62, 80, 0.85);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 30px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.6);
        }

        .card-header {
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            color: white;
            border-top-left-radius: 15px;
            border-top-right-radius: 15px;
            padding: 15px 20px;
            display: flex;
            align-items: center;
            font-weight: 600;
        }

        .card-header i {
            margin-right: 10px;
            font-size: 1.2rem;
        }

        .card-body {
            padding: 20px;
        }

        .table {
            color: #ecf0f1;
        }

        .table thead th {
            background-color: rgba(37, 117, 252, 0.2);
            color: #fff;
            border-color: rgba(255, 255, 255, 0.1);
        }

        .table-hover tbody tr:hover {
            background-color: rgba(37, 117, 252, 0.1);
        }

        .badge {
            font-size: 0.8rem;
            padding: 0.4em 0.6em;
            color: white;
        }

        .btn-outline-primary {
            color: #2575fc;
            border-color: #2575fc;
            transition: all 0.3s ease;
        }

        .btn-outline-primary:hover {
            background-color: #2575fc;
            color: white;
        }

        .btn-outline-success {
            color: #28a745;
            border-color: #28a745;
            transition: all 0.3s ease;
        }

        .btn-outline-success:hover {
            background-color: #28a745;
            color: white;
        }

        .btn-outline-danger {
            color: #dc3545;
            border-color: #dc3545;
            transition: all 0.3s ease;
        }

        .btn-outline-danger:hover {
            background-color: #dc3545;
            color: white;
        }

        .list-group-item {
            background-color: rgba(44, 62, 80, 0.6);
            color: #ecf0f1;
            border-color: rgba(255, 255, 255, 0.1);
        }

        .list-group-item:hover {
            background-color: rgba(37, 117, 252, 0.1);
        }

        .section-heading {
            position: relative;
            display: inline-block;
            padding-bottom: 8px;
            margin-bottom: 15px;
            font-size: 16px;
            font-weight: bold;
            color: #ecf0f1;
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

        @media (max-width: 768px) {
            .row {
                flex-direction: column;
            }
        }

        /* Ensure text is light-colored */
        .text-muted {
            color: rgba(236, 240, 241, 0.7) !important;
        }

        .list-group-item {
            color: #ecf0f1 !important;
        }

        .btn-outline-primary,
        .btn-outline-success,
        .btn-outline-danger {
            color: white !important;
        }

        .btn-outline-primary:hover,
        .btn-outline-success:hover,
        .btn-outline-danger:hover {
            color: white !important;
        }
    </style>
</head>
<body class="container py-4">
    <div class="profile-section mb-4" style="
        background: rgba(44, 62, 80, 0.85);
        backdrop-filter: blur(10px);
        border-radius: 16px;
        padding: 24px;
        display: flex;
        align-items: center;
        gap: 24px;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.5);
        border: 1px solid rgba(255, 255, 255, 0.1);
    ">
        <?php if ($profile_picture): ?>
            <img src="<?= htmlspecialchars($profile_picture) ?>" alt="Profile Picture" style="
                width: 120px;
                height: 120px;
                border-radius: 50%;
                object-fit: cover;
                border: 4px solid #2575fc;
                box-shadow: 0 10px 20px rgba(0,0,0,0.3);
            ">
        <?php else: ?>
            <img src="uploads/profilepic/defaultprofilepic.jpg" alt="Default Profile Picture" style="
                width: 120px;
                height: 120px;
                border-radius: 50%;
                object-fit: cover;
                border: 4px solid #2575fc;
                box-shadow: 0 10px 20px rgba(0,0,0,0.3);
            ">
        <?php endif; ?>
        <div>
            <h4 class="mb-1" style="
                color: #ecf0f1;
                font-size: 1.5rem;
                margin-bottom: 0.5rem;
                display: flex;
                align-items: center;
            ">
                <i class="fas fa-user me-2" style="color: #2575fc; margin-right: 10px;"></i>
                <?= htmlspecialchars($user_name) ?>
            </h4>
            <div class="text-muted" style="
                color: rgba(236, 240, 241, 0.7);
                display: flex;
                align-items: center;
            ">
                <i class="fas fa-envelope me-2" style="color: #2575fc; margin-right: 10px;"></i>
                <?= htmlspecialchars($email) ?>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-12 mb-4">
            <h2 class="section-heading">Dashboard</h2>
        </div>
    </div>

    <div class="row">
        <!-- Order History Section -->
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header">
                    <i class="fas fa-shopping-cart me-2"></i>Recent Orders
                </div>
                <div class="card-body">
                    <?php if (count($orders) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Order ID</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                        <th>Items</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($orders as $order): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($order['id']) ?></td>
                                            <td>₹<?= number_format($order['total'], 2) ?></td>
                                            <td>
                                                <span class="badge 
                                                    <?= 
                                                    $order['status'] == 'pending' ? 'bg-warning' : 
                                                    ($order['status'] == 'completed' ? 'bg-success' : 'bg-secondary') 
                                                ?>">
                                                    <?= htmlspecialchars(ucfirst($order['status'])) ?>
                                                </span>
                                            </td>
                                            <td><?= htmlspecialchars($order['item_count']) ?></td>
                                            <td><?= date('d M Y', strtotime($order['created_at'])) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-muted text-center">No recent orders</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Favorite Categories Section -->
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header">
                    <i class="fas fa-heart me-2"></i>Favorite Categories
                </div>
                <div class="card-body">
                    <?php if (count($top_categories) > 0): ?>
                        <div class="list-group">
                            <?php foreach ($top_categories as $category): ?>
                                <div class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                    <?= htmlspecialchars(ucwords($category['category'])) ?>
                                    <span class="badge bg-primary rounded-pill">
                                        <?= htmlspecialchars($category['total_quantity']) ?> items
                                    </span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-muted text-center">No purchase history yet</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions Section -->
    <div class="row">
        <div class="col-12 mb-4">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-bolt me-2"></i>Quick Actions
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <a href="profile.php" class="btn btn-outline-primary w-100">
                                <i class="fas fa-user-edit me-2"></i>Edit Profile
                            </a>
                        </div>
                        <div class="col-md-4 mb-3">
                            <a href="shop.php" class="btn btn-outline-success w-100">
                                <i class="fas fa-shopping-bag me-2"></i>Shop Now
                            </a>
                        </div>
                        <div class="col-md-4 mb-3">
                            <a href="login/logout.php" class="btn btn-outline-danger w-100">
                                <i class="fas fa-sign-out-alt me-2"></i>Logout
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <a href="logout.php" class="btn btn-outline-danger mt-3 d-none"><i class="fas fa-sign-out-alt me-2"></i>Logout</a>

    <?php if ($signup_success): ?>
    <div id="signup-success-notification" class="position-fixed top-0 start-50 translate-middle-x p-3" style="z-index: 9999;">
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>Success!</strong> <?= htmlspecialchars($signup_success) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>
    <?php endif; ?>

    <!-- Signup Popup Script -->
    <?php echo $signup_popup_script; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-dismiss success notification after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const successNotification = document.getElementById('signup-success-notification');
            if (successNotification) {
                setTimeout(() => {
                    const bsAlert = new bootstrap.Alert(successNotification.querySelector('.alert'));
                    bsAlert.close();
                }, 5000);
            }
        });
    </script>
</body>
</html>
