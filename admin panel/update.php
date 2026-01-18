<?php 
include '../components/connect.php';
session_start();

error_reporting(E_ALL & ~E_WARNING & ~E_NOTICE);
ini_set('display_errors', '1');

// Check if logged in
if (!isset($_SESSION['email'])) {
    header('location: login.php');
    exit();
}

$email = $_SESSION['email'];

// Fetch admin profile
$select_admin = $conn->prepare("SELECT * FROM `admin` WHERE email = ? LIMIT 1");
$select_admin->execute([$email]);
$fetch_admin = $select_admin->fetch(PDO::FETCH_ASSOC);

if (!$fetch_admin) {
    header('location: login.php');  
    exit();
}

$admin_id = $fetch_admin['admin_id'];
$prev_pass = $fetch_admin['password'];
$prev_image = $fetch_admin['image'];

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $name = filter_var($name, FILTER_SANITIZE_STRING);

    $email_input = $_POST['email'];
    $email_input = filter_var($email_input, FILTER_SANITIZE_EMAIL);

    // Update name
    if (!empty($name)) {
        $update_name = $conn->prepare("UPDATE `admin` SET name = ? WHERE admin_id = ?");
        $update_name->execute([$name, $admin_id]);
        $success_msg[] = 'Username Updated Successfully';
    }

    // Update email
    if (!empty($email_input)) {
        $select_email = $conn->prepare("SELECT * FROM `admin` WHERE email = ? AND admin_id != ?");
        $select_email->execute([$email_input, $admin_id]);

        if ($select_email->rowCount() > 0) {
            $warning_msg[] = 'Email Already Exist';
        } else {
            $update_email = $conn->prepare("UPDATE `admin` SET email = ? WHERE admin_id = ?");
            $update_email->execute([$email_input, $admin_id]);
            $success_msg[] = 'Email Updated Successfully';
        }
    }

    // Update image
    $image = $_FILES['image']['name'];
    $image = filter_var($image, FILTER_SANITIZE_STRING);
    $image_size = $_FILES['image']['size'];
    $image_tmp_name = $_FILES['image']['tmp_name'];
    $image_folder = '../uploaded_files/' . $image;

    if ($image) {
        if ($image_size > 2000000) {
            $warning_msg[] = 'Image Size Is Too Large';
        } else {
            $update_image = $conn->prepare("UPDATE `admin` SET image = ? WHERE admin_id = ?");
            $update_image->execute([$image, $admin_id]);
            move_uploaded_file($image_tmp_name, $image_folder);

            if ($prev_image != '' && $prev_image != $image) {
                unlink('../uploaded_files/' . $prev_image);
            }
            $success_msg[] = 'Image Updated Successfully';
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
                $update_pass = $conn->prepare("UPDATE `admin` SET password = ? WHERE admin_id = ?");
                $update_pass->execute([$hashed_pass, $admin_id]);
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
    <title>StepUpShoes - Admin Profile Page</title>
    <link rel="stylesheet" type="text/css" href="../css/adminstyles.css">
    <link rel="shortcut icon" href="../images/favicon.png" type="image/svg+xml">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">
</head>
<body>
    <div class="main-container">
        <?php include '../components/admin_header.php'; ?>

        <div class="update-profile">
            <div class="form-container">
                <div class="heading">
                    <h1>Update Profile Details</h1>
                    <img src="../images/seperator-img.png">
                </div>
                <form action="" method="post" enctype="multipart/form-data" class="register">
                    <div class="img-box">
                        <img src="../uploaded_files/<?= $fetch_admin['image']; ?>" class="logo-img" width="100">
                    </div>
                    <div class="flex">
                        <div class="col">
                            <div class="input-field">
                                <p>Your Name<span>*</span></p>
                                <input type="text" name="name" placeholder="<?= $fetch_admin['name']; ?>" class="box">
                            </div>
                            <div class="input-field">
                                <p>Your Email<span>*</span></p>
                                <input type="text" name="email" placeholder="<?= $fetch_admin['email']; ?>" class="box">
                            </div>
                            <div class="input-field">
                                <p>Select Pic<span>*</span></p>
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
    <script src="../js/admin.js"></script>
    <?php include('../components/alert.php'); ?>
</body>
</html>
