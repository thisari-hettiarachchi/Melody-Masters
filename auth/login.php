<?php 
include '../config/connect.php';

session_start();

error_reporting(E_ALL & ~E_WARNING & ~E_NOTICE);
ini_set('display_errors', '1');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $pass = isset($_POST['pass']) ? trim($_POST['pass']) : '';
    $error_msg = [];

    if (empty($email) || empty($pass)) {
        $error_msg[] = "Please fill both email and password.";
    } else {
        $sql = "SELECT user_id, email, password_hash FROM users WHERE email = :email";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            // Check if password is hashed or plain text (for backward compatibility)
            if (password_verify($pass, $row['password_hash']) || $pass === $row['password_hash']) {
                session_regenerate_id(true);
                $_SESSION['user_email'] = $row['email'];
                $_SESSION['user_id'] = $row['user_id'];
                setcookie('user_email', $row['email'], time() + (86400 * 30), "/"); 
                setcookie('user_id', $row['user_id'], time() + (86400 * 30), "/"); 
                header("Location: ../home.php");
                exit();
            } else {
                $error_msg[] = "Invalid password. Please try again.";
            }
        } else {
            $error_msg[] = "Email not found. Please register.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Melody Master - User Login</title>

    <link rel="stylesheet" type="text/css" href="../assets/css/userstyles.css">
    <link rel="shortcut icon" href="../assets/images/favicon.png" type="image/svg+xml">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">
</head>
<body>


<div class="form-container">
    <form action="" method="post" enctype="multipart/form-data" class="login">
        <h3>Login to Melody Master</h3>
        <div class="input-field">
            <p>Your Email <span>*</span></p>
            <input type="email" name="email" placeholder="Enter your email" maxlength="50" required class="box">
        </div>
        <div class="input-field">
            <p>Your Password <span>*</span></p>
            <input type="password" name="pass" placeholder="Enter your password" maxlength="50" required class="box">
        </div>
        <p class="link"><a href="forgot_password.php">Forgot Password?</a></p>
        <p class="link">Don't have an account? <a href="register.php">Register Now</a></p>
        <input type="submit" name="submit" value="Login Now" class="btn">
    </form>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
<script src="../assets/js/user.js"></script>

<?php include('../components/alert.php'); ?>

</body>
</html>
