<?php 
include_once '../config/connect.php';

session_start();

$fetch_profile = null;

if (isset($_SESSION['admin_email'])) {
    $admin_email = $_SESSION['admin_email'];
    // Fetch admin profile from admins table
    $select_profile = $conn->prepare("SELECT admin_id, first_name, last_name, email FROM admins WHERE email = ?");
    $select_profile->execute([$admin_email]);
    if ($select_profile->rowCount() > 0) {
        $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);
    }
}
?>

<header>
    <div class="logo">
        <img src="../assets/images/logonew.png" width="120">
    </div>
    <div class="right">
        <div class="bx bxs-user" id="user-btn" style="cursor: pointer;"></div>
        <div class="toggle-btn"><i class="bx bx-menu"></i></div>
    </div>
        <script>
        document.addEventListener("DOMContentLoaded", function () {
            var toggleBtn = document.querySelector(".toggle-btn");
            var navbar = document.querySelector(".navbar");
            if (toggleBtn && navbar) {
                toggleBtn.addEventListener("click", function () {
                    navbar.classList.toggle("active");
                });
            }
        });
        </script>

    <div class="profile-detail">
        <?php if ($fetch_profile) { ?>
            <img src="../assets/images/default-avatar.png" class="logo-img" width="100">
            <p><?= htmlspecialchars(($fetch_profile['first_name'] ?? '') . ' ' . ($fetch_profile['last_name'] ?? '')); ?></p>
            <div class="flex-btn">
                <a href="profile.php" class="btn">Profile</a>
                <a href="../auth/logout.php" onclick="return confirm('Logout from this website?');" class="btn">Logout</a>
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
                <img src="../assets/images/default-avatar.png" class="logo-img" width="100">
                <p><?= htmlspecialchars(($fetch_profile['first_name'] ?? '') . ' ' . ($fetch_profile['last_name'] ?? '')); ?></p>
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
                <li><a href="../auth/logout.php" onclick="return confirm('Logout from this website?');"><i class="bx bx-log-out"></i>Logout</a></li>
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
