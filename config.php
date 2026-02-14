<?php
// Centralized Configuration File for Jhumka Shop

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'jhumka_shop');
define('DB_USER', 'root');
define('DB_PASS', '');

// SMTP Configuration
define('SMTP_HOST', 'mail.gitachaudhary.com.np');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'info@gitachaudhary.com.np');
define('SMTP_PASSWORD', 'Gita@1234mavi');
define('SMTP_ENCRYPTION', 'tls');
define('SMTP_FROM_EMAIL', 'info@gitachaudhary.com.np');
define('SMTP_FROM_NAME', 'Jhumka Shop');

// Database Connection Function
function getDatabaseConnection() {
    try {
        $pdo = new PDO(
            "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", 
            DB_USER, 
            DB_PASS, 
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]
        );
        return $pdo;
    } catch (PDOException $e) {
        // Error logging
        error_log("Database Connection Error:");
        error_log("Error Message: " . $e->getMessage());
        error_log("Host: " . DB_HOST);
        error_log("Database: " . DB_NAME);
        error_log("User: " . DB_USER);
        
        // Generic error message
        die("A database connection error occurred. Please contact support.");
    }
}

// SMTP Configuration Function
function getSMTPConfiguration() {
    return [
        'host' => SMTP_HOST,
        'port' => SMTP_PORT,
        'username' => SMTP_USERNAME,
        'password' => SMTP_PASSWORD,
        'encryption' => SMTP_ENCRYPTION,
        'from_email' => SMTP_FROM_EMAIL,
        'from_name' => SMTP_FROM_NAME
    ];
}

// Existing menu helper functions
function getActiveMenuClass($currentPage, $targetPage, $type = 'page') {
    $current = basename($_SERVER['PHP_SELF']);
    
    $activePages = [
        'index.php' => 'Home',
        'shop.php' => 'Shop',
        'contact.php' => 'Contact Us'
    ];
    
    $categoryPages = [
        'korean_earring.php' => 'Korean Earrings',
        'Bouquet.php' => 'Bouquet',
        'bracelets.php' => 'Bracelets',
        'Crystal_hair_comb.php' => 'Crystal Hair Comb',
        'necklace.php' => 'Necklaces'
    ];
    
    if ($type === 'page') {
        return ($current === $targetPage || 
                (isset($activePages[$current]) && $activePages[$current] === $targetPage)) 
               ? '#e2b300' : 'white';
    } else if ($type === 'category') {
        return (isset($categoryPages[$current]) && $categoryPages[$current] === $targetPage) 
               ? '#e2b300' : 'white';
    }
    
    return 'white';
}

function getActiveCategoryBackground($targetCategory) {
    $current = basename($_SERVER['PHP_SELF']);
    
    $categoryPages = [
        'korean_earring.php' => 'Korean Earrings',
        'Bouquet.php' => 'Bouquet',
        'bracelets.php' => 'Bracelets',
        'Crystal_hair_comb.php' => 'Crystal Hair Comb',
        'necklace.php' => 'Necklaces'
    ];
    
    return (isset($categoryPages[$current]) && $categoryPages[$current] === $targetCategory) 
           ? 'background-color: #333;' : '';
}
?>
