<?php 
include '../config/connect.php';
session_start();
error_reporting(E_ALL & ~E_WARNING & ~E_NOTICE);
ini_set('display_errors', '1');

if (!isset($_SESSION['admin_email']) || !isset($_SESSION['admin_role']) || $_SESSION['admin_role'] !== 'admin') {
    header('Location: ../auth/admin_login.php');
    exit();
}
$admin_email = $_SESSION['admin_email'];
$admin_stmt = $conn->prepare("SELECT admin_id FROM admins WHERE email = ?");
$admin_stmt->execute([$admin_email]);
$admin = $admin_stmt->fetch(PDO::FETCH_ASSOC);

if (!$admin) {
    header('Location: ../auth/admin_login.php');
    exit();
}

// Fetch all registered users (no image column in users table)
$user_stmt = $conn->prepare('SELECT user_id, username, first_name, last_name, email, role FROM users ORDER BY user_id DESC');
$user_stmt->execute();
$users = $user_stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Melody Masters - User Accounts</title>
    <link rel="stylesheet" type="text/css" href="../assets/css/adminstyles.css">
    <link rel="shortcut icon" href="../assets/images/favicon.png" type="image/svg+xml">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">
</head>
<body>
    <div class="main-container">
        <?php include '../components/admin_header.php'; ?>

        <section class="accounts">
            <div class="heading">
                <h1>Registered Users</h1>
                <img src="../assets/images/seperator-img.png" alt="separator">
            </div>

            <div class="box-container">
                <?php if (!empty($users)):
                    foreach ($users as $user):
                        $full_name = trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? ''));
                        $avatar = '../assets/images/default-avatar.png';
                        
                ?>
                    <div class="box">
                        <div class="user-card">
                            <div class="avatar">
                                <img src="<?= htmlspecialchars($avatar); ?>" alt="User avatar" class="logo-img" width="100">
                            </div>
                            <div class="details">
                                <h3><?= htmlspecialchars($full_name ?: 'Name not set'); ?></h3>
                                <p><strong>Username:</strong> <?= htmlspecialchars($user['username'] ?? ''); ?></p>
                                <p><strong>Email:</strong> <?= htmlspecialchars($user['email'] ?? ''); ?></p>
                                <p><strong>Role:</strong> <?= htmlspecialchars($user['role'] ?? ''); ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; else: ?>
                    <div class="empty"><p>No users have registered yet.</p></div>
                <?php endif; ?>
            </div>
        </section>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
    <script src="../assets/js/admin.js"></script>
    <?php include('../components/alert.php'); ?>
</body>
</html>
