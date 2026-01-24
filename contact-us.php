<?php

    include 'config/connect.php';

    $user_id = null;
    $user_email = '';

    if (isset($_COOKIE['email'])) {
        $user_email = $_COOKIE['email'];

        $query = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
        $query->execute([$user_email]);

        if ($query->rowCount() > 0) {
            $fetch_user = $query->fetch(PDO::FETCH_ASSOC);
            $user_id = $fetch_user['user_id'];
        }
    }

    if (isset($_POST['send_message'])) {
        if (!empty($user_id)) {
            $name = htmlspecialchars($_POST['name']);
            $email = $user_email; 
            $subject = htmlspecialchars($_POST['subject']);
            $message = htmlspecialchars($_POST['message']);

            // Corrected table name to 'messages'
            $insert_message = $conn->prepare("INSERT INTO `messages` (user_id, name, email, subject, message) VALUES(?, ?, ?, ?, ?)");

            try {   
                $insert_message->execute([$user_id, $name, $email, $subject, $message]);

                if ($insert_message->rowCount() > 0) {
                    $_SESSION['success_msg'] = "Message Sent Successfully"; 
                } else {
                    $_SESSION['warning_msg'] = "Failed to Send Message"; 
                }
            } catch (PDOException $e) {
                $_SESSION['warning_msg'] = "Database Error: " . $e->getMessage(); 
            }

            header("Location: " . $_SERVER['PHP_SELF']); 
            exit;
        } else {
            $_SESSION['warning_msg'] = 'Please Login First';
            header("Location: " . $_SERVER['PHP_SELF']);
            exit;
        }
    }
?>

<!DOCTYPE html>
<html>
    <head>

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Melody Master - Contact Us</title>

        <link rel="stylesheet" type="text/css" href="assets/css/userstyles.css">

        <link rel="shortcut icon" href="assets/images/favicon.png" type="image/svg+xml">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

        <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">

    </head>

    <body>

        <?php include('components/user_header.php'); ?>

        <div class="banner">
            <div class="detail">
                <h1>Contact Us</h1>
                <p>
                    At Melody Master, we’re here to support your musical journey.<br>
                    Whether you have questions about our instruments, need assistance with your order,<br>
                    or want expert advice on gear, our team is ready to help you create the music you love.<br>
                    Reach out and let’s make your melody unforgettable.
                </p>
                <span><a href="home.php">Home <i class="bx bx-right-arrow-alt"></i></a>Contact Us</span>
            </div>
        </div>

        <div class="contact">
            <div class="contact-us">
                <div class="heading">
                    <h1>Speak with Us</h1>
                    <img src="assets/images/seperator-img.png">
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
                            <span>10/A, Liberty Plaza, Kollupitiya, Colombo</span>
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
                            <span>0120 254 8369</span>
                        </div>
                    </div>
                    <div class="box">
                        <div class="icon">
                            <div class="icon-box">
                                <i class='bx bxs-envelope'></i>
                            </div>
                        </div>
                        <div class="detail">
                            <h4>Email</h4>
                            <span>support@melodymaster.com</span>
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
                            <span>www.melodymaster.com</span>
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
                    <img src="assets/images/seperator-img.png">
                </div>
                <div class="contact-form-container">
                    <form action="" method="post" class="register">
                        <div class="input-field">
                            <label>Name<sup>*</sup></label>
                            <input type="text" class="box" name="name" required placeholder="Enter your name">
                        </div>
                        <div class="input-field">
                            <label>Email<sup>*</sup></label>
                            <input type="text" class="box" name="email"  placeholder="Enter your email" value="<?= htmlspecialchars($user_email); ?>" readonly>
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
        <script src="assets/js/user.js"></script>
        <script src="assets/js/adminscript.js"></script>
        <script src="assets/js/user-script.js"></script>

        <?php include('components/footer.php'); ?>
        <?php include('components/alert.php'); ?>

    </body>
</html>
