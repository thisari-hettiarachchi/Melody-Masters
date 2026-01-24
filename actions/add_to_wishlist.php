<?php
    include __DIR__ . '/../config/connect.php';

    session_start();

    error_reporting(E_ALL & ~E_WARNING & ~E_NOTICE);
    ini_set('display_errors', '1');

    $user_id = '';
    $success_msg = [];
    $warning_msg = [];
    $error_msg = [];

    if (isset($_SESSION['email'])) {
        $email = $_SESSION['email']; 
        $stmt = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            $user_id = $user['user_id']; 
        } else {
            $user_id = ''; 
        }
    } else {
        $user_id = ''; 
    }

    if (isset($_POST['add_to_wishlist'])) {
        if (!empty($user_id)) { 
            $product_id = filter_var($_POST['product_id'], FILTER_SANITIZE_NUMBER_INT);

            if (empty($product_id)) {
                $error_msg[] = 'Invalid product ID';
            } else {
                $verify_wishlist = $conn->prepare("SELECT * FROM `wishlist` WHERE user_id = ? AND product_id = ?");
                $verify_wishlist->execute([$user_id, $product_id]);

                if ($verify_wishlist->rowCount() > 0) {
                    $warning_msg[] = 'Product already exists in your wishlist';
                } else {
                    // Ensure product exists
                    $select_product = $conn->prepare("SELECT product_id FROM `products` WHERE product_id = ? LIMIT 1");
                    $select_product->execute([$product_id]);
                    $product_exists = $select_product->fetch(PDO::FETCH_ASSOC);

                    if ($product_exists) {
                        $insert_wishlist = $conn->prepare("INSERT INTO `wishlist` (user_id, product_id) VALUES (?, ?)");
                        $insert_wishlist->execute([$user_id, $product_id]);
                        $success_msg[] = 'Product added to wishlist successfully';
                    } else {
                        $warning_msg[] = 'Product not found!';
                    }
                }
            }
        } else {
            $warning_msg[] = 'Please login to add items to your wishlist';
        }
    }
?>
