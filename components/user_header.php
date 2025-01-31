
<?php 
    include 'components/connect.php';

    session_start();

    $fetch_profile = null;

    if (isset($_SESSION['email'])) {
        $email = $_SESSION['email']; 

        $select_profile = $conn->prepare("SELECT * FROM `users` WHERE email = ?");
        $select_profile->execute([$email]);

        if ($select_profile->rowCount() > 0) {
            $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);
        }
    }
?>

<header>
    <section class="flex">
        <a href="home.php" class="logo">
            <img src="images/logonew.png" width="130px">
        </a>
        <nav class="navbar">
            <a href="home.php">Home</a>
            <a href="about-us.php">About Us</a>
            <a href="shop.php">Shop</a>
            <a href="order.php">Order</a>
            <a href="contact-us.php">Contact Us</a>
        </nav>
        <form action="" method="post" class="search-form">
            <input type="text" name="search-product" placeholder="Search product..." required maxlength="100">
            <button type="submit" class="bx bx-search-alt-2" id="search_product_btn"></button>
        </form>
        <div class="icons">
            <div class="bx bx-list-plus" id="menu-btn"></div>
            <div class="bx bx-search-alt-2" id="search-btn"></div>
            <a href="wishlist.php"><i class="bx bx-heart"></i><sup>0</sup></a>
            <a href="cart.php"><i class="bx bx-cart"></i><sup>0</sup></a>
            <div class="bx bxs-user" id="user-btn" style="cursor: pointer;"></div>
        </div>

        <div class="profile-detail" id="profile-detail">
            <?php 
            if ($fetch_profile) { 
                $user_id = $fetch_profile['user_id']; 
            ?>
                <img src="../uploaded_files/<?php echo htmlspecialchars($fetch_profile['image']); ?>" class="logo-img" width="100">
                <h3 style="margin-bottom: 1rem;"><?php echo htmlspecialchars($fetch_profile['name']); ?></h3>
                <div class="flex-btn">
                    <a href="profile.php?user_id=<?php echo $user_id; ?>" class="btn">View Profile</a>
                    <a href="components/user_logout.php" onclick="return confirm('Logout from this website');" class="btn">Logout</a>
                </div>
            <?php } else { ?>
                <h3 style="margin-bottom: 1rem;">Please Login or Register</h3>
                <div class="flex-btn">
                    <a href="login.php" class="btn">Login</a>
                    <a href="register.php" class="btn">Register</a>
                </div>
            <?php } ?>
        </div>

        </div>

    </section>
</header>

