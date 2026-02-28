<?php
if (!isset($conn)) {
    include __DIR__ . '/../config/connect.php';
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

error_reporting(E_ALL & ~E_WARNING & ~E_NOTICE);
ini_set('display_errors', '1');

if (!isset($success_msg)) $success_msg = [];
if (!isset($warning_msg)) $warning_msg = [];
if (!isset($error_msg)) $error_msg = [];

// Use global user_id if set
if (isset($GLOBALS['user_id']) && !empty($GLOBALS['user_id'])) {
    $user_id = $GLOBALS['user_id'];
} else {
    $user_id = '';
    // Check session first, then cookie
    if (isset($_SESSION['email'])) {
        $email = $_SESSION['email'];
        $stmt = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($user) {
            $user_id = $user['user_id'];
        }
    } elseif (isset($_COOKIE['email'])) {
        $email = filter_var($_COOKIE['email'], FILTER_SANITIZE_EMAIL);
        $stmt = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($user) {
            $user_id = $user['user_id'];
        }
    }
}

if (isset($_POST['add_to_cart'])) {

    if (!empty($user_id)) {
        $product_id = filter_var($_POST['product_id'], FILTER_SANITIZE_NUMBER_INT);
        $qty = filter_var($_POST['qty'], FILTER_SANITIZE_NUMBER_INT);
        // Check if product already exists in cart
        $verify_cart = $conn->prepare("SELECT * FROM cart WHERE user_id = ? AND product_id = ?");
        $verify_cart->execute([$user_id, $product_id]);
        // Max cart items
        $max_cart_items = $conn->prepare("SELECT * FROM cart WHERE user_id = ?");
        $max_cart_items->execute([$user_id]);
        if ($verify_cart->rowCount() > 0) {
            $_SESSION['warning_msg'][] = 'Product already exists in your cart';
            header('Location: ' . $_SERVER['REQUEST_URI']);
            exit();
        } elseif ($max_cart_items->rowCount() >= 20) {
            $_SESSION['warning_msg'][] = 'Cart is full!';
            header('Location: ' . $_SERVER['REQUEST_URI']);
            exit();
        } else {
            // Insert into cart
            $insert_cart = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)");
            $insert_cart->execute([$user_id, $product_id, $qty]);
            $_SESSION['success_msg'][] = 'Product added to cart successfully';
            header('Location: ' . $_SERVER['REQUEST_URI']);
            exit();
        }
    } else {
        $_SESSION['error_msg'][] = 'Please login to add items to your cart';
        header('Location: ' . $_SERVER['REQUEST_URI']);
        exit();
    }
}
?>
