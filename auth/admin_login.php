<?php 
include '../config/connect.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $pass = isset($_POST['pass']) ? trim($_POST['pass']) : '';
    $error_msg = [];
    $warning_msg = [];

    if (empty($email) || empty($pass)) {
        $error_msg[] = "Please fill both email and password.";
    } else {
        // Authenticate via admins table
        $sql = "SELECT admin_id, email, password_hash, first_name, last_name FROM admins WHERE email = :email";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if (password_verify($pass, $row['password_hash']) || $pass === $row['password_hash']) {
                session_regenerate_id(true); // Prevent session fixation
                $_SESSION['admin_email'] = $row['email'];
                $_SESSION['admin_id'] = $row['admin_id'];
                $_SESSION['admin_role'] = 'admin';
                setcookie('admin_email', $row['email'], time() + (86400 * 30), "/");
                setcookie('admin_id', $row['admin_id'], time() + (86400 * 30), "/");
                header("Location: ../admin/dashboard.php");
                exit();
            } else {
                $error_msg[] = "Invalid password. Please try again.";
            }
        } else {
            $warning_msg[] = "Admin account not found.";
        }
    }
}
?>


<!DOCTYPE html>
<html>

    <head>

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        
        <title>Melody Masters - Admin Login</title>

        <link rel="stylesheet" type="text/css" href="../assets/css/adminstyles.css">
        
        <link rel="shortcut icon" href="../assets/images/favicon.png" type="image/svg+xml">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
        
    </head>

    <body>

        <div class="form-container">
            <form action="" method="post" enctype="multipart/form-data" class="login">
                <h3>Login Now</h3>
                    <div class="input-field">
                        <p>Your Email <span>*</span></p>
                        <input type="email" name="email" placeholder="Enter your email" maxlength="50" required class="box">
                    </div>
                    <div class="input-field">
                        <p>Your Password <span>*</span></p>
                        <input type="password" name="pass" placeholder="Enter your password" maxlength="50" required class="box">
                    </div>
                        
                <p class="link">Don't have an account? <a href="admin_register.php">Register Admin</a></p>
                <input type="submit" name="submit" value="login now" class="btn">
            </form>
        </div>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

        <script src="../assets/js/admin.js"></script>

        <?php include('../components/alert.php'); ?>
        
    </body>
    
</html>