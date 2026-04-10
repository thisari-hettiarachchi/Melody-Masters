<?php 
    include_once 'config/connect.php';
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $fetch_profile = null;
    $user_id = '';

    if (isset($_SESSION['email'])) {
        $email = $_SESSION['email']; 

        $select_profile = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $select_profile->execute([$email]);

        if ($select_profile->rowCount() > 0) {
            $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);
            $user_id = $fetch_profile['user_id'];
        }
    }
?>

<header>
    <section class="flex">
        <a href="home.php" class="logo">
            <img src="assets/images/logonew.png" width="130px">
        </a>

        <?php $page = basename($_SERVER['PHP_SELF']); ?>
        <nav class="navbar">
            <a href="home.php" class="<?= $page == 'home.php' ? 'active' : '' ?>">Home</a>
            <a href="about-us.php" class="<?= $page == 'about-us.php' ? 'active' : '' ?>">About Us</a>
            <a href="shop.php" class="<?= $page == 'shop.php' ? 'active' : '' ?>">Shop</a>
            <a href="order.php" class="<?= $page == 'order.php' ? 'active' : '' ?>">Order</a>
            <a href="contact-us.php" class="<?= $page == 'contact-us.php' ? 'active' : '' ?>">Contact Us</a>
        </nav>
        
        <form action="search_product.php" method="post" class="search-form">
            <input type="text" name="search-product" placeholder="Search product..." required maxlength="100">
            <button type="submit" class="bx bx-search-alt-2" id="search_product_btn"></button>
        </form>

        <div class="icons">
            <div class="bx bx-list-plus" id="menu-btn"></div>
            <div class="bx bx-search-alt-2" id="search-btn"></div>

            <?php
                $count_wishlist_item = $conn->prepare("SELECT * FROM wishlist WHERE user_id = ?");
                $count_wishlist_item->execute([$user_id]);
                $total_wishlist_items = $count_wishlist_item->rowCount();
            ?>
            <script>
            document.addEventListener("DOMContentLoaded", function () {
                var menuBtn = document.getElementById("menu-btn");
                var navbar = document.querySelector(".navbar");
                if (menuBtn && navbar) {
                    menuBtn.addEventListener("click", function () {
                        navbar.classList.toggle("active");
                    });
                }
            });
            </script>
            <?php
            ?>
            <a href="wishlist.php">
                <i class="bx bx-heart"></i>
                <sup><?= $total_wishlist_items; ?></sup>
            </a>

            <?php
                $count_cart_item = $conn->prepare("SELECT * FROM cart WHERE user_id = ?");
                $count_cart_item->execute([$user_id]);
                $total_cart_items = $count_cart_item->rowCount();
            ?>
            <a href="cart.php">
                <i class="bx bx-cart"></i>
                <sup><?= $total_cart_items; ?></sup>
            </a>

            <div class="bx bxs-user" id="user-btn" style="cursor: pointer;"></div>
        </div>

        <div class="profile-detail" id="profile-detail">
            <?php if ($fetch_profile) { ?>
                <img src="assets/images/default-avatar.png" class="logo-img" width="100">

                <p>
                    <?= htmlspecialchars($fetch_profile['first_name'] . ' ' . $fetch_profile['last_name']); ?>
                </p>

                <div class="flex-btn">
                    <a href="profile.php" class="btn">View Profile</a>
                    <a href="auth/logout.php"
                       onclick="return confirm('Logout from this website?');"
                       class="btn">
                        Logout
                    </a>
                </div>
            <?php } else { ?>
                <h3 style="margin-bottom: 1rem;">Please Login or Register</h3>
                <div class="flex-btn">
                    <a href="./auth/login.php" class="btn">Login</a>
                    <a href="./auth/register.php" class="btn">Register</a>
                </div>
            <?php } ?>
        </div>

    </section>
</header>
