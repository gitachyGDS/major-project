<?php
session_start();
require_once 'login/db.php'; // Correct DB connection

if (!isset($_SESSION["user_id"])) {
    header("Location: login/login.php");
    exit;
}

$user_id = $_SESSION["user_id"];

// Retrieve message from session and clear it
$message = '';
if (isset($_SESSION['form_message'])) {
    $message = $_SESSION['form_message'];
    unset($_SESSION['form_message']);
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $messages = [];

    // Handle password update
    if (!empty($_POST["new_password"])) {
        $new_password = password_hash($_POST["new_password"], PASSWORD_DEFAULT);
        try {
            $update = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
            $update->execute([$new_password, $user_id]);
            $messages[] = "Password updated successfully.";
        } catch (PDOException $e) {
            $messages[] = "Error updating password: " . $e->getMessage();
        }
    }

    // Handle profile picture upload
    if (isset($_FILES["profile_picture"]) && $_FILES["profile_picture"]["error"] == 0) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $image_name = uniqid() . '_' . basename($_FILES["profile_picture"]["name"]);
        $target_file = $target_dir . $image_name;
        
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $valid_extensions = ["jpg", "jpeg", "png", "gif"];
        if (in_array($imageFileType, $valid_extensions)) {
            if (move_uploaded_file($_FILES["profile_picture"]["tmp_name"], $target_file)) {
                try {
                    $update = $pdo->prepare("UPDATE users SET profile_picture = ? WHERE id = ?");
                    $update->execute([$target_file, $user_id]);
                    $_SESSION['profile_picture'] = $target_file;
                    $messages[] = "Profile picture updated successfully.";
                } catch (PDOException $e) {
                    $messages[] = "Error updating profile picture in database: " . $e->getMessage();
                }
            } else {
                $messages[] = "Sorry, there was an error uploading your file.";
            }
        } else {
            $messages[] = "Invalid file type. Only JPG, JPEG, PNG, & GIF files are allowed.";
        }
    }

    if (!empty($messages)) {
        // If nothing was submitted, don't show a message
        if (empty($_POST["new_password"]) && $_FILES["profile_picture"]["error"] != 0) {
             // Let the page reload without a message
        } else {
            $_SESSION['form_message'] = implode("<br>", $messages);
        }
    }
    
    header("Location: profile.php");
    exit();
}

// Fetch latest user data
$stmt = $pdo->prepare("SELECT email, profile_picture FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Update session with potentially new data
$_SESSION['email'] = $user['email'];
$_SESSION['profile_picture'] = $user['profile_picture'];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Profile</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        @keyframes moveBackground {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(120deg,rgb(5, 48, 79),rgb(17, 17, 18),rgb(5, 48, 79),rgb(18, 7, 61));
            background-size: 300% 300%;
            animation: moveBackground 15s ease infinite;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            color: #ecf0f1;
        }

        .profile-container {
            background: rgba(44, 62, 80, 0.85);
            backdrop-filter: blur(10px);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.5);
            width: 100%;
            max-width: 320px;
            text-align: center;
            animation: fadeIn 0.8s ease-out;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }

        .profile-header h2 {
            margin-bottom: 10px;
            color: #ecf0f1;
            font-size: 1.8rem;
        }

        .profile-header p {
            color: #bdc3c7;
            margin-bottom: 30px;
        }

        .profile-picture-container {
            margin-bottom: 25px;
            position: relative;
            display: inline-block;
        }
        
        .profile-picture {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #34495e;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }

        .upload-icon {
            position: absolute;
            bottom: 5px;
            right: 5px;
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            color: white;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: transform 0.3s;
        }

        .upload-icon:hover {
            transform: scale(1.1);
        }
        
        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #bdc3c7;
            font-weight: 600;
        }

        .form-group input {
            width: 290px;
            padding: 8px 15px;
            border: 1px solid #34495e;
            background: #1d2b3a;
            color: #ecf0f1;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.3s, box-shadow 0.3s;
        }
        
        .form-group input:disabled {
            background: #34495e;
            cursor: not-allowed;
        }

        .form-group input:focus {
            outline: none;
            border-color: #2575fc;
            box-shadow: 0 0 0 3px rgba(37, 117, 252, 0.3);
        }

        .btn {
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            color: white;
            padding: 8px 18px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            width: 100%;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 6px 20px rgba(0,0,0,0.3);
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(37, 117, 252, 0.2);
        }

        .logout-btn {
            background: linear-gradient(135deg, #ffd700, #ffb300);
            color: #1d2b3a;
            padding: 8px 18px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            width: auto;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 6px 20px rgba(255, 215, 0, 0.3);
            border: 2px solid #ffd700;
            display: inline-block;
            text-decoration: none;
            margin-left: 10px;
        }
        .logout-btn:hover {
            background: linear-gradient(135deg, #ffb300, #ffd700);
            color: #fff;
            border-color: #ffb300;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(255, 215, 0, 0.2);
        }

        .home-btn {
            display: inline-block;
            padding: 8px 18px;
            background: linear-gradient(135deg, #28a745, #43e97b);
            color: #fff;
            text-decoration: none;
            font-weight: 600;
            border-radius: 8px;
            border: 2px solid #28a745;
            transition: all 0.3s;
            font-size: 14px;
            margin-right: 10px;
            box-shadow: 0 4px 15px rgba(40, 167, 69, 0.15);
        }
        .home-btn:hover {
            background: linear-gradient(135deg, #43e97b, #38f9d7);
            color: #1d2b3a;
            border-color: #43e97b;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(67, 233, 123, 0.2);
        }

        .message {
            margin-bottom: 20px;
            padding: 15px;
            border-radius: 8px;
            background: #1d2b3a;
            color: #ecf0f1;
            font-weight: 500;
            border: 1px solid #34495e;
            text-align: center;
        }

        @media (max-width: 500px) {
            .button-row { flex-direction: column; gap: 10px; }
            .home-btn, .logout-btn { width: 100%; margin: 0 0 5px 0; text-align: center; }
            .form-group input { width: 100%; }
        }
    </style>
</head>
<body>
    <div class="profile-container">
        <div class="profile-header">
            <h2>Edit Profile</h2>
            <p>Welcome, <?= htmlspecialchars($_SESSION['username']) ?></p>
        </div>
        
        <?php if ($message): ?>
            <div class="message"><?= $message ?></div>
        <?php endif; ?>

       

        <form method="post" enctype="multipart/form-data">
            <div class="profile-picture-container">
                <img src="<?= 
                    (!empty($_SESSION['profile_picture']) && file_exists($_SESSION['profile_picture'])) 
                    ? htmlspecialchars($_SESSION['profile_picture']) 
                    : 'uploads/profilepic/defaultprofilepic.jpg' 
                ?>" 
                     alt="Profile Picture" class="profile-picture" id="profile-pic-preview">
                <label for="profile_picture" class="upload-icon">
                    <i class="fas fa-camera"></i>
                </label>
                <input type="file" id="profile_picture" name="profile_picture" style="display:none;" onchange="previewImage(event)">
            </div>
            
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" value="<?= htmlspecialchars($_SESSION['email']) ?>" disabled>
            </div>

            <div class="form-group">
                <label for="new_password">New Password</label>
                <input name="new_password" type="password" id="new_password" placeholder="Enter new password to change">
            </div>

            <button type="submit" class="btn">Save Changes</button>



             <!-- Button Row -->
        <div class="button-row" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; padding-top: 20px;">
            <a href="index.php" class="home-btn">Back to Home</a>
            <a href="login/logout.php" class="logout-btn">Logout</a>
        </div>

</form>

    </div>

    <script>
        function previewImage(event) {
            const reader = new FileReader();
            reader.onload = function(){
                const output = document.getElementById('profile-pic-preview');
                output.src = reader.result;
            };
            reader.readAsDataURL(event.target.files[0]);
        }
    </script>
</body>
</html>
