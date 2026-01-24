<?php
include '../config/connect.php';
session_start();

error_reporting(E_ALL & ~E_WARNING & ~E_NOTICE);
ini_set('display_errors', '1');

if (!isset($_SESSION['email'])) {
    header("Location: ../auth/staff_login.php");
    exit();
}

$email = $_SESSION['email'];
$stmt = $conn->prepare("SELECT * FROM users WHERE email = ? AND role = 'staff'");
$stmt->execute([$email]);
$staff = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$staff) {
    header("Location: ../auth/staff_login.php");
    exit();
}

$staff_id = $staff['user_id'];

// Handle profile update
if (isset($_POST['submit'])) {
    $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
    $first_name = filter_var($_POST['first_name'], FILTER_SANITIZE_STRING);
    $last_name = filter_var($_POST['last_name'], FILTER_SANITIZE_STRING);
    $phone = filter_var($_POST['phone'], FILTER_SANITIZE_STRING);
    $address_line1 = filter_var($_POST['address_line1'], FILTER_SANITIZE_STRING);
    $address_line2 = filter_var($_POST['address_line2'], FILTER_SANITIZE_STRING);
    $city = filter_var($_POST['city'], FILTER_SANITIZE_STRING);
    $postal_code = filter_var($_POST['postal_code'], FILTER_SANITIZE_STRING);
    $country = filter_var($_POST['country'], FILTER_SANITIZE_STRING);

    $old_pass = filter_var($_POST['old_pass'], FILTER_SANITIZE_STRING);
    $new_pass = filter_var($_POST['new_pass'], FILTER_SANITIZE_STRING);
    $cpass = filter_var($_POST['cpass'], FILTER_SANITIZE_STRING);

    // Update basic info
    $update_profile = $conn->prepare("UPDATE users SET username = ?, first_name = ?, last_name = ?, 
                                       phone = ?, address_line1 = ?, address_line2 = ?, city = ?, 
                                       postal_code = ?, country = ? WHERE user_id = ?");
    $update_profile->execute([$username, $first_name, $last_name, $phone, $address_line1, 
                               $address_line2, $city, $postal_code, $country, $staff_id]);
    
    $success_msg[] = "Profile updated successfully!";

    // Update password if provided
    if (!empty($old_pass) && !empty($new_pass) && !empty($cpass)) {
        if ($old_pass === $staff['password_hash']) {
            if ($new_pass === $cpass) {
                $hashed_pass = password_hash($new_pass, PASSWORD_DEFAULT);
                $update_pass = $conn->prepare("UPDATE users SET password_hash = ? WHERE user_id = ?");
                $update_pass->execute([$hashed_pass, $staff_id]);
                $success_msg[] = "Password updated successfully!";
            } else {
                $warning_msg[] = "New passwords do not match!";
            }
        } else {
            $warning_msg[] = "Old password is incorrect!";
        }
    }
    
    // Refresh staff data
    $stmt->execute([$email]);
    $staff = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Melody Master - Staff Profile</title>

    <link rel="stylesheet" type="text/css" href="../assets/css/adminstyles.css">
    <link rel="shortcut icon" href="../assets/images/favicon.png" type="image/svg+xml">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">
</head>

<body>
    <div class="main-container">
        <?php include '../components/staff_header.php'; ?>

        <section class="account-form">
            <div class="heading">
                <h1>Staff Profile</h1>
                <img src="../assets/images/seperator-img.png">
            </div>

            <form action="" method="post" enctype="multipart/form-data">
                <div class="flex">
                    <div class="col">
                        <div class="input-field">
                            <p>Username <span>*</span></p>
                            <input type="text" name="username" value="<?= htmlspecialchars($staff['username']); ?>" 
                                   placeholder="Username" maxlength="50" required class="box">
                        </div>
                        <div class="input-field">
                            <p>First Name <span>*</span></p>
                            <input type="text" name="first_name" value="<?= htmlspecialchars($staff['first_name']); ?>" 
                                   placeholder="First Name" maxlength="50" required class="box">
                        </div>
                        <div class="input-field">
                            <p>Last Name <span>*</span></p>
                            <input type="text" name="last_name" value="<?= htmlspecialchars($staff['last_name']); ?>" 
                                   placeholder="Last Name" maxlength="50" required class="box">
                        </div>
                        <div class="input-field">
                            <p>Email <span>*</span></p>
                            <input type="email" value="<?= htmlspecialchars($staff['email']); ?>" 
                                   disabled class="box" style="background: #f0f0f0;">
                        </div>
                        <div class="input-field">
                            <p>Phone</p>
                            <input type="text" name="phone" value="<?= htmlspecialchars($staff['phone'] ?? ''); ?>" 
                                   placeholder="Phone Number" maxlength="20" class="box">
                        </div>
                    </div>
                    <div class="col">
                        <div class="input-field">
                            <p>Address Line 1</p>
                            <input type="text" name="address_line1" value="<?= htmlspecialchars($staff['address_line1'] ?? ''); ?>" 
                                   placeholder="Address Line 1" maxlength="100" class="box">
                        </div>
                        <div class="input-field">
                            <p>Address Line 2</p>
                            <input type="text" name="address_line2" value="<?= htmlspecialchars($staff['address_line2'] ?? ''); ?>" 
                                   placeholder="Address Line 2" maxlength="100" class="box">
                        </div>
                        <div class="input-field">
                            <p>City</p>
                            <input type="text" name="city" value="<?= htmlspecialchars($staff['city'] ?? ''); ?>" 
                                   placeholder="City" maxlength="50" class="box">
                        </div>
                        <div class="input-field">
                            <p>Postal Code</p>
                            <input type="text" name="postal_code" value="<?= htmlspecialchars($staff['postal_code'] ?? ''); ?>" 
                                   placeholder="Postal Code" maxlength="20" class="box">
                        </div>
                        <div class="input-field">
                            <p>Country</p>
                            <input type="text" name="country" value="<?= htmlspecialchars($staff['country'] ?? 'United Kingdom'); ?>" 
                                   placeholder="Country" maxlength="50" class="box">
                        </div>
                    </div>
                </div>

                <h3>Update Password</h3>
                <div class="flex">
                    <div class="col">
                        <div class="input-field">
                            <p>Old Password</p>
                            <input type="password" name="old_pass" placeholder="Enter old password" 
                                   maxlength="50" class="box">
                        </div>
                    </div>
                    <div class="col">
                        <div class="input-field">
                            <p>New Password</p>
                            <input type="password" name="new_pass" placeholder="Enter new password" 
                                   maxlength="50" class="box">
                        </div>
                        <div class="input-field">
                            <p>Confirm Password</p>
                            <input type="password" name="cpass" placeholder="Confirm new password" 
                                   maxlength="50" class="box">
                        </div>
                    </div>
                </div>

                <input type="submit" name="submit" value="Update Profile" class="btn">
            </form>
        </section>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
    <script src="../assets/js/admin.js"></script>

    <?php include('../components/alert.php'); ?>
</body>
</html>
