<?php 
include '../config/connect.php';

session_start();

error_reporting(E_ALL & ~E_WARNING & ~E_NOTICE);
ini_set('display_errors', '1');

$success_msg = [];
$error_msg = [];
$valid_token = false;
$token = isset($_GET['token']) ? trim($_GET['token']) : '';

// Handle form submission - check this BEFORE token validation to preserve token on POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $token = isset($_POST['token']) ? trim($_POST['token']) : $token;
}

// Validate token
if (!empty($token)) {
    $stmt = $conn->prepare("SELECT * FROM password_resets WHERE token = ? AND expires_at > NOW()");
    $stmt->execute([$token]);
    
    if ($stmt->rowCount() > 0) {
        $valid_token = true;
        $reset_data = $stmt->fetch(PDO::FETCH_ASSOC);
    } else {
        $error_msg[] = "Invalid or expired reset link. Please request a new one.";
    }
} else {
    $error_msg[] = "No reset token provided.";
}

// Process password reset
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $valid_token) {
    $new_password = isset($_POST['new_password']) ? trim($_POST['new_password']) : '';
    $confirm_password = isset($_POST['confirm_password']) ? trim($_POST['confirm_password']) : '';
    
    if (empty($new_password) || empty($confirm_password)) {
        $error_msg[] = "Please fill in all fields.";
    } elseif (strlen($new_password) < 8) {
        $error_msg[] = "Password must be at least 8 characters long.";
    } elseif ($new_password !== $confirm_password) {
        $error_msg[] = "Passwords do not match.";
    } else {
        // Hash the new password
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        
        // Update user's password
        $update = $conn->prepare("UPDATE users SET password_hash = ? WHERE email = ?");
        $update->execute([$hashed_password, $reset_data['email']]);
        
        // Delete the used token
        $delete = $conn->prepare("DELETE FROM password_resets WHERE email = ?");
        $delete->execute([$reset_data['email']]);
        
        $success_msg[] = "Your password has been reset successfully!";
        $valid_token = false; // Hide the form
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Melody Master - Reset Password</title>

    <link rel="stylesheet" type="text/css" href="../assets/css/userstyles.css">
    <link rel="shortcut icon" href="../assets/images/favicon.png" type="image/svg+xml">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">
</head>
<body>

<div class="form-container">
    <form action="" method="post" class="login">
        <h3>Reset Password</h3>
        
        <?php if (!empty($success_msg)): ?>
            <div class="success-box" style="background: #d4edda; border: 1px solid #c3e6cb; padding: 15px; border-radius: 5px; margin-bottom: 20px; text-align: center;">
                <?php foreach ($success_msg as $msg): ?>
                    <p style="color: #155724; margin: 5px 0;"><?= htmlspecialchars($msg); ?></p>
                <?php endforeach; ?>
                <a href="login.php" class="btn" style="display: inline-block; margin-top: 15px;">Login Now</a>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($error_msg)): ?>
            <div class="error-box" style="background: #f8d7da; border: 1px solid #f5c6cb; padding: 15px; border-radius: 5px; margin-bottom: 20px; text-align: center;">
                <?php foreach ($error_msg as $msg): ?>
                    <p style="color: #721c24; margin: 5px 0;"><?= htmlspecialchars($msg); ?></p>
                <?php endforeach; ?>
                <?php if (!$valid_token && empty($success_msg)): ?>
                    <a href="forgot_password.php" class="btn" style="display: inline-block; margin-top: 15px;">Request New Link</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        
        <?php if ($valid_token): ?>
            <p style="text-align: center; margin-bottom: 20px; color: #666;">
                Enter your new password below.
            </p>
            
            <input type="hidden" name="token" value="<?= htmlspecialchars($token); ?>">
            
            <div class="input-field">
                <p>New Password <span>*</span></p>
                <input type="password" name="new_password" placeholder="Enter new password (min 8 characters)" minlength="8" maxlength="50" required class="box">
            </div>
            
            <div class="input-field">
                <p>Confirm Password <span>*</span></p>
                <input type="password" name="confirm_password" placeholder="Confirm new password" minlength="8" maxlength="50" required class="box">
            </div>
            
            <input type="submit" value="Reset Password" class="btn">
        <?php endif; ?>
        
        <p class="link" style="margin-top: 15px;">
            <a href="login.php"><i class="bx bx-arrow-back"></i> Back to Login</a>
        </p>
    </form>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
<script src="../assets/js/user.js"></script>

</body>
</html>
