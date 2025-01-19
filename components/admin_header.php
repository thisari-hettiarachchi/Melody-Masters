<?php 
    include_once '../components/connect.php';

    session_start();

    $fetch_profile = null;

    if (isset($_SESSION['seller_id'])) {
        $seller_id = $_SESSION['seller_id']; 

        $select_profile = $conn->prepare("SELECT * FROM `sellers` WHERE seller_id = ?");
        $select_profile->execute([$seller_id]);

        if ($select_profile->rowCount() > 0) {
            $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);
        }
    }
?>

<header>
    <div class="logo">
        <img src="../images/logo.png" width="200">
    </div>
    <div class="right">
        <div class="bx bxs-user" id="user-btn"></div>
        <div class="toggle-btn"><i class="bx bx-menu"></i></div>
    </div>
    <div class="profile-detail">
        <?php 
            $select_profile = $conn->prepare("SELECT * FROM `sellers` WHERE seller_id = ?");
            $select_profile->execute([$seller_id]);
        
            if ($select_profile->rowCount() > 0) {
                $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);
        ?>
            <div class="profile">
                <img src="../uploaded_files/<?= $fetch_profile['image']; ?>" class="logo-img" width="100">
                <p><?= $fetch_profile['name']; ?></p>
                <div class="flex-btn">
                    <a href="profile.php" class="btn">Profile</a>
                    <a href="../components/admin_logout.php" onclick="return confirm('Logout from this website?');" class="btn">Logout</a>
                </div>
            </div>
        <?php } else { ?>
            <p>Profile not found.</p>
        <?php } ?>
    </div>
</header>

<div class="sidebar-container">
    <div class="sidebar">
        <?php if ($fetch_profile): ?>
            <div class="profile">
                <img src="../uploaded_files/<?= $fetch_profile['image']; ?>" class="logo-img" width="100">
                <p><?= $fetch_profile['name']; ?></p>
            </div>
        <?php else: ?>
            <p>Profile not found.</p>
        <?php endif; ?>
        <h5>Menu</h5>
        <div class="navbar">
            <ul>
                <li><a href="dashboard.php"><i class="bx bxs-home-smile"></i>Dashboard</a></li>
                <li><a href="add_product.php"><i class="bx bxs-shopping-bags"></i>Add Products</a></li>
                <li><a href="view_product.php"><i class="bx bxs-food-menu"></i>View Products</a></li>
                <li><a href="user_account.php"><i class="bx bxs-user-detail"></i>Accounts</a></li>
                <li><a href="../components/admin_logout.php" onclick="return confirm('Logout from this website?');"><i class="bx bx-log-out"></i>Logout</a></li>
            </ul>
        </div>
        <h5>Find Us</h5>
        <div class="social-links">
            <i class="bx bxl-facebook"></i>
            <i class="bx bxl-instagram-alt"></i>
            <i class="bx bxl-linkedin"></i>
            <i class="bx bxl-twitter"></i>
        </div>
    </div>
</div>
