<?php 
include '../config/connect.php';
session_start();
error_reporting(E_ALL & ~E_WARNING & ~E_NOTICE);
ini_set('display_errors', '1');

if (!isset($_SESSION['email']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'staff') {
    header('Location: ../auth/staff_login.php');
    exit();
}

$email = $_SESSION['email'];

$select_staff = $conn->prepare("SELECT * FROM `users` WHERE email = ? AND role = 'staff' LIMIT 1");
$select_staff->execute([$email]);
$fetch_staff = $select_staff->fetch(PDO::FETCH_ASSOC);

if (!$fetch_staff) {
    header('Location: ../auth/staff_login.php');  
    exit();
}

$staff_id = $fetch_staff['user_id'];
$prev_pass = $fetch_staff['password_hash'];
$prev_image = null;

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $name = filter_var($name, FILTER_SANITIZE_STRING);

    $email_input = $_POST['email'];
    $email_input = filter_var($email_input, FILTER_SANITIZE_EMAIL);

    // Update name fields
    if (!empty($name)) {
        $parts = explode(' ', $name, 2);
        $first = $parts[0] ?? '';
        $last = $parts[1] ?? '';
        $update_name = $conn->prepare("UPDATE `users` SET first_name = ?, last_name = ? WHERE user_id = ?");
        $update_name->execute([$first, $last, $staff_id]);
        $success_msg[] = 'Name Updated Successfully';
    }

    // Update email
    if (!empty($email_input)) {
        $select_email = $conn->prepare("SELECT * FROM `users` WHERE email = ? AND user_id != ?");
        $select_email->execute([$email_input, $staff_id]);

        if ($select_email->rowCount() > 0) {
            $warning_msg[] = 'Email Already Exist';
        } else {
            $update_email = $conn->prepare("UPDATE `users` SET email = ? WHERE user_id = ?");
            $update_email->execute([$email_input, $staff_id]);
            $success_msg[] = 'Email Updated Successfully';
        }
    }

    // Update password
    $old_pass = $_POST['old_pass'];
    $new_pass = $_POST['new_pass'];
    $cpass = $_POST['cpass'];

    if (!empty($old_pass)) {
        if (!password_verify($old_pass, $prev_pass)) {
            $warning_msg[] = 'Old Password Not Matched';
        } elseif ($new_pass != $cpass) {
            $warning_msg[] = 'Confirm Password Not Matched';
        } else {
            if (!empty($new_pass)) {
                $hashed_pass = password_hash($new_pass, PASSWORD_DEFAULT);
                $update_pass = $conn->prepare("UPDATE `users` SET password_hash = ? WHERE user_id = ?");
                $update_pass->execute([$hashed_pass, $staff_id]);
                $success_msg[] = 'Password Updated Successfully';
            } else {
                $warning_msg[] = 'Please Enter A New Password';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Melody Masters - Update Profile</title>
    <link rel="stylesheet" type="text/css" href="../assets/css/staffstyles.css">
    <link rel="shortcut icon" href="../assets/images/favicon.png" type="image/svg+xml">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">
</head>
<body>
    <div class="main-container">
        <?php include '../components/staff_header.php'; ?>

        <div class="update-profile">
            <div class="form-container">
                <div class="heading">
                    <h1>Update Profile Details</h1>
                    <img src="../assets/images/seperator-img.png">
                </div>
                <form action="" method="post" enctype="multipart/form-data" class="register">
                    <div class="img-box">
                        <img src="../assets/images/default-avatar.png" class="logo-img" width="100">
                    </div>
                    <div class="flex">
                        <div class="col">
                            <div class="input-field">
                                <p>Your Name<span>*</span></p>
                                <input type="text" name="name" placeholder="<?= $fetch_staff['first_name']; ?> <?= $fetch_staff['last_name']; ?>" class="box">
                            </div>
                            <div class="input-field">
                                <p>Your Email<span>*</span></p>
                                <input type="text" name="email" placeholder="<?= $fetch_staff['email']; ?>" class="box">
                            </div>
                            <div class="input-field">
                                <p>Profile Picture<span>*</span></p>
                                <input type="file" name="image" accept="image/*" class="box">
                            </div>
                        </div>
                        <div class="col">
                            <div class="input-field">
                                <p>Old Password<span>*</span></p>
                                <input type="password" name="old_pass" placeholder="Enter Your Old Password" class="box">
                            </div>
                            <div class="input-field">
                                <p>New Password<span>*</span></p>
                                <input type="password" name="new_pass" placeholder="Enter Your New Password" class="box">
                            </div>
                            <div class="input-field">
                                <p>Confirm Password<span>*</span></p>
                                <input type="password" name="cpass" placeholder="Confirm Your Password" class="box">
                            </div>
                        </div>
                    </div>
                    <input type="submit" name="submit" value="Update Profile" class="btn">
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
    <script src="../assets/js/staff.js"></script>
    <?php include('../components/alert.php'); ?>
</body>
</html>
