<?php 
    include 'components/connect.php';

    if ($_SERVER['REQUEST_METHOD'] == "POST") {
        $user_id = unique_id();
        $name = $_POST['name'];
        $email = $_POST['email'];
        $pass = $_POST['pass'];
        $cpass = $_POST['cpass'];
        $image = $_FILES['image']['name'];
        $image_tmp_name = $_FILES['image']['tmp_name'];
        $image_folder = 'uploaded_files/' . $image;

        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $existing_user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($existing_user) {
            $warning_msg[] = "Email is already registered.";
        } else {
            if ($pass !== $cpass) {
                $warning_msg[] = "Passwords do not match.";
            } else {
                $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
                $image_extension = pathinfo($image, PATHINFO_EXTENSION);
        
                if (!in_array(strtolower($image_extension), $allowed_extensions)) {
                    $error_msg[] = "Invalid image type.";
                } elseif (!move_uploaded_file($image_tmp_name, $image_folder)) {
                    $error_msg[] = "Failed to upload the image.";
                } else {
                    $stmt = $conn->prepare("INSERT INTO users (user_id, name, email, password, image) VALUES (?, ?, ?, ?, ?)");
                    $stmt->execute([$user_id, $name, $email, $pass, $image]);
                    $success_msg[] = "Successfully registered! Please login.";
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

        <title>StepUpShoes - User Register Page</title>

        <link rel="stylesheet" type="text/css" href="css/userstyles.css">
        
        <link rel="shortcut icon" href="images/favicon.png" type="image/svg+xml">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

        <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">

    </head>
    
    <body>

        <?php include('components/user_header.php'); ?>

        <div class="banner">
            <div class="detail">
                <h1>Register</h1>
                <p></p>
                <span>Home<a href="home.php"></a><i class="bx bxs-right-arrow-alt"></i>Register</span>
            </div>
        </div>

        <div class="form-container">
            <form action="" method="post" enctype="multipart/form-data" class="register">
                <h3>Register Now</h3>
                <div class="flex">
                    <div class="col">
                        <div class="input-field">
                            <p>Your Name <span>*</span></p>
                            <input type="text" name="name" placeholder="Enter your name" maxlength="50" required class="box">
                        </div>
                        <div class="input-field">
                            <p>Your Email <span>*</span></p>
                            <input type="email" name="email" placeholder="Enter your email" maxlength="50" required class="box">
                        </div>
                    </div>
                    <div class="col">
                        <div class="input-field">
                            <p>Your Password <span>*</span></p>
                            <input type="password" name="pass" placeholder="Enter your password" maxlength="50" required class="box">
                        </div>
                        <div class="input-field">
                            <p>Your Password <span>*</span></p>
                            <input type="password" name="cpass" placeholder="Confirm your password" maxlength="50" required class="box">
                        </div>
                    </div>
                </div>
                <div class="input-field">
                    <p>Your Profile <span>*</span></p>
                    <input type="file" name="image" accept="image/*" required class="box">
                </div>
                    <p class="link">Already have an account? <a href="login.php">Login</a></p>
                    <input type="submit" name="submit" value="register now" class="btn">
            </form>
        </div>

                
        <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

        <script src="js/scripts.js"></script>
        <script src="js/adminscript.js"></script>
        
        <?php include('components/alert.php'); ?>
    
    </body>
    
</html>