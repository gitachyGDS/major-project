<?php
session_start();
require_once 'config.php';
include 'Database/db.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer-master/src/Exception.php';
require 'PHPMailer-master/src/PHPMailer.php';
require 'PHPMailer-master/src/SMTP.php';

// Create subscribers table if it doesn't exist
try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS subscribers (
        id INT AUTO_INCREMENT PRIMARY KEY,
        email VARCHAR(255) NOT NULL UNIQUE,
        subscribed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
} catch (PDOException $e) {
    $_SESSION['error'] = "Error preparing database: " . $e->getMessage();
    header("Location: index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['email'])) {
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = "❌ Invalid email format.";
        header("Location: index.php");
        exit();
    }

    try {
        // Check if email already exists
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM subscribers WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetchColumn() > 0) {
            $_SESSION['message'] = "✅ You are already subscribed!";
            header("Location: index.php");
            exit();
        }

        // Insert new subscriber
        $stmt = $pdo->prepare("INSERT INTO subscribers (email) VALUES (?)");
        $stmt->execute([$email]);

        // -- START: Send email notifications --
        $mail = new PHPMailer(true);

        try {
            // Load SMTP configuration
            $smtp_config = getSMTPConfiguration();

            //Server settings
            $mail->isSMTP();
            $mail->Host       = $smtp_config['host'];
            $mail->SMTPAuth   = true;
            $mail->Username   = $smtp_config['username'];
            $mail->Password   = $smtp_config['password'];
            $mail->SMTPSecure = $smtp_config['encryption'] === 'tls' 
                ? PHPMailer::ENCRYPTION_STARTTLS 
                : PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port       = $smtp_config['port'];

            // --- Email to Subscriber ---
            $mail->setFrom($smtp_config['from_email'], $smtp_config['from_name']);
            $mail->addAddress($email);

            $mail->isHTML(true);
            $mail->Subject = 'Thank you for subscribing to Jhumka Shop!';
            $mail->Body    = '
                <div style="font-family: Arial, sans-serif; line-height: 1.6;">
                    <h2 style="color: #333;">Welcome to the Jhumka Shop Family!</h2>
                    <p>Thank you for subscribing to our newsletter.</p>
                    <p>You\'ll now be the first to know about our new arrivals, exclusive offers, and special promotions.</p>
                    <p>Happy Shopping!</p>
                    <br>
                    <p>Best regards,<br>The Jhumka Shop Team</p>
                </div>';
            
            $mail->send();

            // --- Email to Owner ---
            $mail->clearAddresses();
            $mail->addAddress($smtp_config['from_email']);
            $mail->Subject = 'New Newsletter Subscriber';
            $mail->Body    = "A new user has subscribed to your newsletter with the following email address: " . htmlspecialchars($email);

            $mail->send();

            $_SESSION['message'] = "✅ Thank you for subscribing! A confirmation has been sent to your email.";

        } catch (Exception $e) {
            // Don't overwrite the main success message if email fails.
            // Log error or notify user of partial success.
            error_log("Mailer Error for subscriber " . $email . ": " . $mail->ErrorInfo);
            $_SESSION['message'] = "✅ Thank you for subscribing! (Confirmation email could not be sent.)";
        }
        // -- END: Send email notifications --

    } catch (PDOException $e) {
        $_SESSION['error'] = "❌ Subscription failed: " . $e->getMessage();
    }

    header("Location: index.php");
    exit();
} else {
    // Redirect if accessed directly
    header("Location: index.php");
    exit();
}
?> 