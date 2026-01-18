<?php
    include 'components/connect.php';

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $user_id = null;
    $email = '';

    /* Get logged-in user (PROJECT STANDARD: SESSION, not COOKIE) */
    if (isset($_SESSION['email'])) {
        $email = $_SESSION['email'];

        $query = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
        $query->execute([$email]);

        if ($query->rowCount() > 0) {
            $fetch_user = $query->fetch(PDO::FETCH_ASSOC);
            $user_id = $fetch_user['user_id'];
        }
    }

    $success_msg = [];
    $warning_msg = [];

    /* Handle subscription */
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['email']) && !isset($_POST['unsubscribe'])) {
        $email = trim($_POST['email']);

        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {

            $check_subscription = $conn->prepare("SELECT * FROM newsletter WHERE email = ?");
            $check_subscription->execute([$email]);

            if ($check_subscription->rowCount() > 0) {
                $update_subscription = $conn->prepare(
                    "UPDATE newsletter SET status = 'subscribed' WHERE email = ?"
                );
                $update_subscription->execute([$email]);
            } else {
                $insert_subscription = $conn->prepare(
                    "INSERT INTO newsletter (user_id, email, status) VALUES (?, ?, 'subscribed')"
                );
                $insert_subscription->execute([$user_id, $email]);
            }

            $success_msg[] = "Thank you for subscribing!";

        } else {
            $warning_msg[] = "Invalid email address.";
        }
    }

    /* Handle unsubscription */
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['unsubscribe']) && isset($_POST['email'])) {
        $unsubscribe_email = trim($_POST['email']);

        $update_newsletter = $conn->prepare(
            "UPDATE newsletter SET status = 'unsubscribed' WHERE email = ?"
        );
        $update_newsletter->execute([$unsubscribe_email]);

        $success_msg[] = "You have been unsubscribed.";
    }

    /* Check subscription status */
    $is_subscribed = false;
    if (!empty($email)) {
        $query = $conn->prepare(
            "SELECT * FROM newsletter WHERE email = ? AND status = 'subscribed'"
        );
        $query->execute([$email]);
        $is_subscribed = $query->rowCount() > 0;
    }
?>

<div class="newsletter">
    <div class="content">
        <span>Get Latest StepUp Update</span>
        <h1>Subscribe Our Newsletter</h1>
        <p>
            Subscribe to receive the latest updates, exclusive offers, and exciting news delivered straight to your inbox.<br>
            Be the first to know about new products, special promotions, and much more. Don't miss out. <br>
            Subscribe Today and Join Our Community
        </p>

        <?php if (!empty($warning_msg)): ?>
            <p class="warning"><?= implode('<br>', $warning_msg); ?></p>
        <?php endif; ?>

        <?php if ($is_subscribed): ?>
            <p class="success">
                <?= !empty($success_msg) ? implode('<br>', $success_msg) : 'You are already subscribed!'; ?>
            </p>

            <a href="#" class="btn" style="line-height: 3">
                <i class='bx bxs-bell-ring'></i> Already Subscribed
            </a>

            <form method="POST" action="">
                <input type="hidden" name="email" value="<?= htmlspecialchars($email); ?>">
                <button type="submit" name="unsubscribe" class="btn">Unsubscribe</button>
            </form>
        <?php else: ?>
            <form method="POST" action="">
                <div class="input-field">
                    <input
                        type="email"
                        name="email"
                        placeholder="Enter your E-mail"
                        value="<?= htmlspecialchars($email); ?>"
                        required
                    >
                    <button class="btn" type="submit">
                        <i class='bx bxs-bell bx-tada'></i> Subscribe
                    </button>
                </div>
            </form>
        <?php endif; ?>

        <p>No ads, No trials, No commitment</p>

        <div class="box-container">
            <div class="box">
                <div class="box-counter">
                    <p class="counter">5000</p><i class="bx bx-plus"></i>
                </div>
                <h3>Branded products</h3>
                <p>Top-quality products from trusted brands</p>
            </div>
            <div class="box">
                <div class="box-counter">
                    <p class="counter">10000</p><i class="bx bx-plus"></i>
                </div>
                <h3>Trusted sellers</h3>
                <p>Shop with confidence with reputable sellers</p>
            </div>
        </div>
    </div>
</div>


<footer>
        
    <div class="floating-circles">
        <div class="circle"></div>
        <div class="circle"></div>
        <div class="circle"></div>
        <div class="circle"></div>
        <div class="circle"></div>
        <div class="circle"></div>
    </div>

    <div class="content">
        <div class="box">
            <img src="images/logonew.png" alt="Logo">
        </div>
        <div class="box">
            <h3>My Account</h3>
            <a href=""><i class="bx bx-chevron-right"></i>My Account</a>
            <a href=""><i class="bx bx-chevron-right"></i>Order History</a>
            <a href=""><i class="bx bx-chevron-right"></i>Wishlist</a>
            <a href=""><i class="bx bx-chevron-right"></i>Newsletter</a>
        </div>
        <div class="box">
            <h3>Information</h3>
            <a href=""><i class="bx bx-chevron-right"></i>About Us</a>
            <a href=""><i class="bx bx-chevron-right"></i>Delivery Information</a>
            <a href=""><i class="bx bx-chevron-right"></i>Privacy Policy</a>
            <a href=""><i class="bx bx-chevron-right"></i>Terms & Conditions</a>
        </div>
        <div class="box">
            <h3>Extras</h3>
            <a href=""><i class="bx bx-chevron-right"></i>Brands</a>
            <a href=""><i class="bx bx-chevron-right"></i>Gift Certification</a>
            <a href=""><i class="bx bx-chevron-right"></i>Affiliate</a>
            <a href=""><i class="bx bx-chevron-right"></i>Specials</a>
        </div>
        <div class="box">
            <h3>Contact Us</h3>
            <p><i class="bx bxs-phone"></i>0756984236</p>
            <p><i class="bx bxs-envelope"></i>stepup@gmail.com</p>
            <p><i class="bx bxs-location-plus"></i>Colombo, Sri Lanka</p>
            <div class="icons">
                <i class="bx bxl-facebook"></i>
                <i class="bx bxl-twitter"></i>
                <i class="bx bxl-instagram"></i>
                <i class="bx bxl-linkedin"></i>
            </div>
        </div>
    </div>

    <div class="extra">
        <div class="payment">
            <h3>We Accept</h3>
            <img src="images/pay.png" alt="Payment Methods">
        </div>
        <div class="app">
            <h3>Download Our App</h3>
            <img src="images/app.png" alt="App Download">
        </div>
    </div>

    <div class="bottom">
        <p>&copy; 2025 StepUp Shoes | All Rights Reserved</p>
        <a href="admin panel/login.php">Become A Seller</a>
    </div>

</footer>