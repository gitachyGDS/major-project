<?php
session_start();

// Include centralized configuration
require_once 'config.php';

// Create database connection using centralized configuration
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Calculate total items in cart
$cart_count = 0;
if (isset($_SESSION['cart'])) {
    $cart_count = array_sum($_SESSION['cart']);
}

// Get search parameters
$search_query = $_GET['query'] ?? '';
$category = $_GET['category'] ?? '';
?>
<!DOCTYPE html>
<html class="no-js" lang="zxx">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Search Korean Accessories">

    <title>Jhumka Shop - Search</title>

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
        /* Search Page Specific Styles - Isolated to prevent header interference */
        .search-page-container .search-container {
            margin: 20px 0;
            padding: 15px;
            background-color: #f9f9f9;
            border-radius: 8px;
        }
        .search-page-container .search-form {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .search-page-container .search-input {
            flex-grow: 1;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .search-page-container .category-select {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .search-page-container .search-btn {
            padding: 10px 15px;
            background-color: #e2b300;
            color: black;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .search-page-container .category-tabs {
            display: flex;
            justify-content: center;
            margin: 20px 0;
            gap: 10px;
        }
        .search-page-container .category-tab {
            padding: 10px 15px;
            background-color: #f1f1f1;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .search-page-container .category-tab.active {
            background-color: #e2b300;
            color: black;
        }
        .search-page-container .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 20px;
        }
        .search-page-container .product-card {
            border: 1px solid #ddd;
            border-radius: 8px;
            overflow: hidden;
            transition: transform 0.3s;
        }
        .search-page-container .product-card:hover {
            transform: scale(1.05);
        }
        .search-page-container .product-image {
            width: 100%;
            height: 250px;
            object-fit: cover;
        }
        .search-page-container .product-info {
            padding: 15px;
            text-align: center;
        }
        .search-page-container .no-results {
            text-align: center;
            padding: 50px;
            background-color: #f9f9f9;
            border-radius: 8px;
        }
    </style>
</head>
<body>
    <!-- Include Header -->
    <?php include_once 'includes/header.php'; ?>

    <div class="container search-page-container">
        <div class="search-container">
            <form method="GET" class="search-form">
                <input type="text" 
                       name="query" 
                       class="search-input" 
                       placeholder="Search products..."
                       value="<?= htmlspecialchars($search_query) ?>">
                
                <select name="category" class="category-select">
                    <option value="">All Categories</option>
                    <option value="Korean Earring" <?= $category == 'Korean Earring' ? 'selected' : '' ?>>Korean Earrings</option>
                    <option value="Bouquet" <?= $category == 'Bouquet' ? 'selected' : '' ?>>Bouquets</option>
                    <option value="Necklace" <?= $category == 'Necklace' ? 'selected' : '' ?>>Necklaces</option>
                    <option value="Crystal Hair Comb" <?= $category == 'Crystal Hair Comb' ? 'selected' : '' ?>>Hair Accessories</option>
                    <option value="Bracelet" <?= $category == 'Bracelet' ? 'selected' : '' ?>>Bracelets</option>
                </select>
                
                <button type="submit" class="search-btn">Search</button>
            </form>
        </div>

        <div class="category-tabs">
            <div class="category-tab <?= empty($category) ? 'active' : '' ?>" onclick="window.location='search_bar.php'">All Items</div>
            <div class="category-tab <?= $category == 'Korean Earring' ? 'active' : '' ?>" onclick="window.location='search_bar.php?category=Korean Earring'">Earrings</div>
            <div class="category-tab <?= $category == 'Bouquet' ? 'active' : '' ?>" onclick="window.location='search_bar.php?category=Bouquet'">Bouquets</div>
            <div class="category-tab <?= $category == 'Necklace' ? 'active' : '' ?>" onclick="window.location='search_bar.php?category=Necklace'">Necklaces</div>
            <div class="category-tab <?= $category == 'Crystal Hair Comb' ? 'active' : '' ?>" onclick="window.location='search_bar.php?category=Crystal Hair Comb'">Hair Combs</div>
            <div class="category-tab <?= $category == 'Bracelet' ? 'active' : '' ?>" onclick="window.location='search_bar.php?category=Bracelet'">Bracelets</div>
        </div>

        <div class="products-grid">
            <?php
            // Build SQL query
            $sql = "SELECT * FROM products WHERE 1=1";
            $params = [];
            $types = '';
            
            if (!empty($search_query)) {
                $sql .= " AND name LIKE ?";
                $search_param = "%$search_query%";
                $params[] = $search_param;
                $types .= 's';
            }
            
            if (!empty($category)) {
                $sql .= " AND category = ?";
                $params[] = $category;
                $types .= 's';
            }
            
            $stmt = $conn->prepare($sql);
            if ($stmt === false) {
                echo '<div class="no-results"><h3>SQL Error</h3><p>' . htmlspecialchars($conn->error) . '</p></div>';
                $conn->close();
                exit;
            }
            
            if (!empty($params)) {
                $stmt->bind_param($types, ...$params);
            }
            
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo '
                    <div class="product-card">
                        <img src="'.htmlspecialchars($row['image']).'" 
                             alt="'.htmlspecialchars($row['name']).'" 
                             class="product-image">
                        <div class="product-info">
                            <div class="product-category">'.$row['category'].'</div>
                            <h3 class="product-name">'.htmlspecialchars($row['name']).'</h3>
                            <div class="product-price">₹'.$row['price'].'</div>
                        </div>
                    </div>';
                }
            } else {
                echo '
                <div class="no-results">
                    <h3>No products found</h3>
                    <p>Try adjusting your search or select a different category</p>
                </div>';
            }
            
            $stmt->close();
            $conn->close();
            ?>
        </div>
    </div>

    <!-- Footer from index.php -->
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

    <script>
        // JavaScript for better tab interaction
        document.querySelectorAll('.category-tab').forEach(tab => {
            tab.addEventListener('click', function() {
                document.querySelectorAll('.category-tab').forEach(t => t.classList.remove('active'));
                this.classList.add('active');
            });
        });
    </script>
</body>
</html>