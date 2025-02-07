<?php 
    include 'components/connect.php';

    $user_id = null;

    if (isset($_COOKIE['email'])) {
        $email = $_COOKIE['email'];

        $query = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
        $query->execute([$email]);

        if ($query->rowCount() > 0) {
            $fetch_user = $query->fetch(PDO::FETCH_ASSOC);
            $user_id = $fetch_user['user_id'];
        }
    }
    
    if (isset($_POST['send_message'])) {
        if (!empty($user_id)) {
            $message_id = uniqid();
            $name = htmlspecialchars($_POST['name']);
            $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
            $subject = htmlspecialchars($_POST['subject']);
            $message = htmlspecialchars($_POST['message']);

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $warning_msg[] = 'Invalid email address';
            } else {
                $verify_message = $conn->prepare("SELECT * FROM `message` WHERE user_id = ? AND subject = ?");
                $verify_message->execute([$user_id, $subject]);

                if ($verify_message->rowCount() > 0) {
                    $warning_msg[] = 'Message with this subject already exists';
                } else {
                    $insert_message = $conn->prepare("INSERT INTO `message` (message_id, user_id, name, email, subject, message) VALUES(?, ?, ?, ?, ?, ?)");
                    try {  
                        $insert_message->execute([$message_id, $user_id, $name, $email, $subject, $message]);

                        if ($insert_message->rowCount() > 0) {
                            $success_msg[] = "Message Sent Successfully";
                        } else {
                            $warning_msg[] = "Failed to Send Message"; 
                        }
                    } catch (PDOException $e) {
                        $warning_msg[] = "Database Error: " . $e->getMessage(); 
                    }
                }
            }
        } else {
            $warning_msg[] = 'Please Login First';
        }
    }
?>


<!DOCTYPE html>
<html>
    <head>

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>StepUpShoes - Contact Us Page</title>

        <link rel="stylesheet" type="text/css" href="css/userstyles.css">
        <link rel="stylesheet" type="text/css" href="css/update.css">

        <link rel="shortcut icon" href="images/favicon.png" type="image/svg+xml">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

        <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">

    </head>
    
    <body>

        <?php include('components/user_header.php'); ?>

        <div class="banner">
            <div class="detail">
                <h1>Contact Us</h1>
                <p>At StepUp Shoes, we're passionate about delivering the perfect blend of comfort, style, and quality in every pair.<br>
                Our carefully crafted footware is deisgned to support your active lifestyle, offering durability without compromising on style.
                </p>
                <span><a href="home.php">Home <i class="bx bx-right-arrow-alt"></i></a>Contact Us</span>
            </div>
        </div>

        <div class="contact">
            <div class="contact-us">
                <div class="heading">
                    <h1>Speak with Us</h1>
                    <img src="images/seperator-img.png">
                </div>
                <div class="contact-container">
                    <div class="box">
                        <div class="icon">
                            <div class="icon-box">
                                <i class='bx bxs-location-plus'></i>
                            </div>
                        </div>
                        <div class="detail">
                            <h4>Store Address</h4>
                            <span>10/A, Liberty Plaza, Kollupitiya</span>
                        </div>
                    </div>
                    <div class="box">
                        <div class="icon">
                            <div class="icon-box">
                                <i class='bx bxs-phone-call'></i>
                            </div>
                        </div>
                        <div class="detail">
                            <h4>Call Us</h4>
                            <span>01202548369</span>
                        </div>
                    </div>
                    <div class="box">
                        <div class="icon">
                            <div class="icon-box">
                                <i class='bx bxs-envelope'></i>
                            </div>
                        </div>
                        <div class="detail">
                            <h4>Mail Us</h4>
                            <span>stepupshoes@gmail.com</span>
                        </div>
                    </div>
                    <div class="box">
                        <div class="icon">
                            <div class="icon-box">
                                <i class='bx bx-globe'></i>
                            </div>
                        </div>
                        <div class="detail">
                            <h4>Website</h4>
                            <span>www.stepupshoes.com</span>
                        </div>
                    </div>
                </div>

                <!-- Google Map Section -->
                <div class="map-container">
                    <iframe id="map" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.8217956261387!2d79.84873377417217!3d6.911899593087591!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae25942865f1bfb%3A0x141db277b60011d8!2sLiberty%20Plaza!5e0!3m2!1sen!2slk!4v1723101241191!5m2!1sen!2slk" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>

            <div class="contact-message">
                <div class="heading">
                    <h1>Get in Touch</h1>
                    <img src="images/seperator-img.png">
                </div>
                <div class="contact-form-container">
                    <form action="" method="post" class="register">
                        <div class="input-field">
                            <label>Name<sup>*</sup></label>
                            <input type="text" class="box" name="name" required placeholder="Enter your name">
                        </div>
                        <div class="input-field">
                            <label>Email<sup>*</sup></label>
                            <input type="text" class="box" name="email" required placeholder="Enter your email">
                        </div>
                        <div class="input-field">
                            <label>Subject<sup>*</sup></label>
                            <input type="text" class="box" name="subject" required placeholder="Enter your reason">
                        </div>
                        <div class="input-field">
                            <label>Message<sup>*</sup></label>
                            <textarea class="box" name="message" cols="30" rows="4" required placeholder="Enter message"></textarea>
                        </div>
                        <button type="submit" name="send_message" class="btn">Send Message</button>
                    </form>
                </div>
            </div>
        </div>


            

        
        <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

        <script src="js/adminscript.js"></script>
        <script src="js/user-script.js"></script>
        
        <?php include('components/footer.php'); ?>
        <?php include('components/alert.php'); ?>
    
    </body>
    
</html>



