<?php
require_once 'config.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer-master/src/Exception.php';
require 'PHPMailer-master/src/PHPMailer.php';
require 'PHPMailer-master/src/SMTP.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $Firstname = trim($_POST['first_name'] ?? '');
    $Lastname = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email_address'] ?? '');
    $Subject = trim($_POST['contact_subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    $name = $Firstname . ' ' . $Lastname;

    $errors = [];
    if (empty($Firstname)) $errors[] = "First name is required.";
    if (empty($Lastname)) $errors[] = "Last name is required.";
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email is required.";
    if (empty($Subject)) $errors[] = "Subject is required.";
    if (empty($message)) $errors[] = "Message is required.";

    if (!empty($errors)) {
        foreach ($errors as $error) {
            echo "<p style='color:red;'>$error</p>";
        }
        exit;
    }

    try {
        // Load SMTP configuration
        $smtp_config = getSMTPConfiguration();

        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = $smtp_config['host'];
        $mail->SMTPAuth = true;
        $mail->Username = $smtp_config['username'];
        $mail->Password = $smtp_config['password'];
        $mail->SMTPSecure = $smtp_config['encryption'] === 'tls' 
            ? PHPMailer::ENCRYPTION_STARTTLS 
            : PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port = $smtp_config['port'];

        // Email to User (Confirmation)
        $mail->clearAddresses(); // Clear previous addresses
        $mail->setFrom($smtp_config['from_email'], $smtp_config['from_name']);
        $mail->addAddress($email); // User email
        $mail->isHTML(true);
        $mail->Subject = "Thank you for contacting Jhumka Shop";
        $mail->Body = "
            <h3>Dear $name,</h3>
            <p>Thank you for contacting <strong>Jhumka Shop</strong>.</p>
            <p>We have received your message with the subject: <strong>$Subject</strong>.</p>
            <p>Our team will get back to you shortly.</p>
            <br>
            <p>Best regards,<br><strong>Jhumka Shop Team</strong></p>
        ";

        $mail->send();
        echo "Thank you email sent successfully to user!";

        // Email to Admin/Receiver
        $mail->clearAddresses(); // Clear previous addresses
        $mail->setFrom($email, $name); // Set sender's email as from address
        $mail->addAddress($smtp_config['from_email']); // Admin's email
        $mail->isHTML(true);
        $mail->Subject = "New Contact Form Submission: $Subject";
        $mail->Body = "
            <h3>New Contact Form Submission</h3>
            <p><strong>Name:</strong> $name</p>
            <p><strong>Email:</strong> $email</p>
            <p><strong>Subject:</strong> $Subject</p>
            <p><strong>Message:</strong></p>
            <p>$message</p>
        ";

        $mail->send();
        echo "Notification email sent successfully to admin!";

    } catch (Exception $e) {
        echo "<p style='color:red;'>Message could not be sent. Mailer Error: {$mail->ErrorInfo}</p>";
    }
} else {
    echo "<p style='color:red;'>Invalid request method.</p>";
}
?>
