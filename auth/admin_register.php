<?php 
include '../config/connect.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username   = filter_var($_POST['username'] ?? '', FILTER_SANITIZE_STRING);
    $first_name = filter_var($_POST['first_name'] ?? '', FILTER_SANITIZE_STRING);
    $last_name  = filter_var($_POST['last_name'] ?? '', FILTER_SANITIZE_STRING);
    $email      = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
    $pass       = $_POST['pass'] ?? '';
    $cpass      = $_POST['cpass'] ?? '';

    $error_msg = [];
    $warning_msg = [];
    $success_msg = [];

    if (!$username || !$first_name || !$last_name || !$email || !$pass || !$cpass) {
        $warning_msg[] = 'Please fill all required fields.';
    } else {
        $stmt = $conn->prepare('SELECT 1 FROM users WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->rowCount() > 0) {
            $warning_msg[] = 'Email is already registered.';
        } elseif ($pass !== $cpass) {
            $warning_msg[] = 'Passwords do not match.';
        } else {
            $hashed = password_hash($pass, PASSWORD_DEFAULT);
            $ins = $conn->prepare('INSERT INTO users (username, first_name, last_name, email, password_hash, role) VALUES (?, ?, ?, ?, ?, \"admin\")');
            $ins->execute([$username, $first_name, $last_name, $email, $hashed]);
            $success_msg[] = 'Admin registered successfully. You can log in now.';
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Melody Master - Admin Register</title>
    <link rel="stylesheet" type="text/css" href="../assets/css/adminstyles.css">
    <link rel="shortcut icon" href="../assets/images/favicon.png" type="image/svg+xml">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
</head>
<body>
    <div class="form-container">
        <form action="" method="post" class="register">
            <h3>Register Admin</h3>
            <div class="flex">
                <div class="col">
                    <div class="input-field">
                        <p>Username <span>*</span></p>
                        <input type="text" name="username" placeholder="Enter username" maxlength="50" required class="box">
                    </div>
                    <div class="input-field">
                        <p>First Name <span>*</span></p>
                        <input type="text" name="first_name" placeholder="Enter first name" maxlength="50" required class="box">
                    </div>
                    <div class="input-field">
                        <p>Last Name <span>*</span></p>
                        <input type="text" name="last_name" placeholder="Enter last name" maxlength="50" required class="box">
                    </div>
                </div>
                <div class="col">
                    <div class="input-field">
                        <p>Email <span>*</span></p>
                        <input type="email" name="email" placeholder="Enter email" maxlength="100" required class="box">
                    </div>
                    <div class="input-field">
                        <p>Password <span>*</span></p>
                        <input type="password" name="pass" placeholder="Enter password" maxlength="50" required class="box">
                    </div>
                    <div class="input-field">
                        <p>Confirm Password <span>*</span></p>
                        <input type="password" name="cpass" placeholder="Confirm password" maxlength="50" required class="box">
                    </div>
                </div>
            </div>
            <p class="link">Already have an account? <a href="admin_login.php">Login</a></p>
            <input type="submit" name="submit" value="Register Admin" class="btn">
        </form>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
    <?php include('../components/alert.php'); ?>
</body>
</html>