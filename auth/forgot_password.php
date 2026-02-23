<?php 
include '../config/connect.php';

session_start();

error_reporting(E_ALL & ~E_WARNING & ~E_NOTICE);
ini_set('display_errors', '1');

$success_msg = [];
$error_msg = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';

    if (empty($email)) {
        $error_msg[] = "Please enter your email address.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_msg[] = "Please enter a valid email address.";
    } else {
        // Check if email exists
        $stmt = $conn->prepare("SELECT user_id, first_name FROM users WHERE email = ?");
        $stmt->execute([$email]);
        
        if ($stmt->rowCount() > 0) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Generate a secure token
            $token = bin2hex(random_bytes(32));
            
            // Delete any existing tokens for this email
            $delete = $conn->prepare("DELETE FROM password_resets WHERE email = ?");
            $delete->execute([$email]);
            
            // Insert new token - use MySQL's NOW() and DATE_ADD for consistency
            $insert = $conn->prepare("INSERT INTO password_resets (email, token, expires_at) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 1 HOUR))");
            $insert->execute([$email, $token]);
            
            // In production, you would send an email here
            // For now, we'll display the reset link
            $reset_link = "reset_password.php?token=" . $token;
            
            $success_msg[] = "Password reset link has been generated!";
            $success_msg[] = "Reset link (valid for 1 hour): <a href='$reset_link'>Click here to reset password</a>";
            
            // Uncomment below for production email sending:
            /*
            $to = $email;
            $subject = "Melody Master - Password Reset";
            $message = "Hi " . $user['first_name'] . ",\n\n";
            $message .= "You requested a password reset. Click the link below to reset your password:\n\n";
            $message .= "http://yoursite.com/auth/reset_password.php?token=" . $token . "\n\n";
            $message .= "This link expires in 1 hour.\n\n";
            $message .= "If you didn't request this, please ignore this email.\n\n";
            $message .= "Best regards,\nMelody Master Team";
            $headers = "From: noreply@melodymaster.com";
            
            mail($to, $subject, $message, $headers);
            $success_msg[] = "Password reset link has been sent to your email!";
            */
        } else {
            // Don't reveal if email exists or not for security
            $success_msg[] = "If an account with that email exists, a password reset link will be sent.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Melody Master - Forgot Password</title>

    <link rel="stylesheet" type="text/css" href="../assets/css/userstyles.css">
    <link rel="shortcut icon" href="../assets/images/favicon.png" type="image/svg+xml">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">
</head>
<body>

<div class="form-container">
    <form action="" method="post" class="login">
        <h3>Forgot Password</h3>
        <p style="text-align: center; margin-bottom: 20px; color: #666;">
            Enter your email address and we'll send you a link to reset your password.
        </p>
        
        <?php if (!empty($success_msg)): ?>
            <div class="success-box" style="background: #d4edda; border: 1px solid #c3e6cb; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
                <?php foreach ($success_msg as $msg): ?>
                    <p style="color: #155724; margin: 5px 0;"><?= $msg; ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($error_msg)): ?>
            <div class="error-box" style="background: #f8d7da; border: 1px solid #f5c6cb; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
                <?php foreach ($error_msg as $msg): ?>
                    <p style="color: #721c24; margin: 5px 0;"><?= htmlspecialchars($msg); ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        
        <div class="input-field">
            <p>Your Email <span>*</span></p>
            <input type="email" name="email" placeholder="Enter your registered email" maxlength="100" required class="box">
        </div>
        
        <input type="submit" value="Send Reset Link" class="btn">
        
        <p class="link" style="margin-top: 15px;">
            <a href="login.php"><i class="bx bx-arrow-back"></i> Back to Login</a>
        </p>
    </form>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
<script src="../assets/js/user.js"></script>

</body>
</html>
