<?php
    include 'components/connect.php';

    session_start();

    error_reporting(E_ALL & ~E_WARNING & ~E_NOTICE);
    ini_set('display_errors', '1');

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
            $id = unique_id(); 
            $product_id = $_POST['product_id'];

            $verify_wishlist = $conn->prepare("SELECT * FROM `wishlist` WHERE user_id = ? AND product_id = ?");
            $verify_wishlist->execute([$user_id, $product_id]);

            $cart_num = $conn->prepare("SELECT * FROM `cart` WHERE user_id = ? AND product_id = ?");
            $cart_num->execute([$user_id, $product_id]);

            if ($verify_wishlist->rowCount() > 0) {
                $warning_msg[] = 'Product already exists in your wishlist';
            } else {
                $select_price = $conn->prepare("SELECT price FROM `product` WHERE product_id = ? LIMIT 1");
                $select_price->execute([$product_id]);
                $fetch_price = $select_price->fetch(PDO::FETCH_ASSOC);

                if ($fetch_price) {
                    $insert_wishlist = $conn->prepare("INSERT INTO `wishlist` (id, user_id, product_id, price) VALUES (?, ?, ?, ?)");
                    $insert_wishlist->execute([$id, $user_id, $product_id, $fetch_price['price']]);

                    $success_msg[] = 'Product added to wishlist successfully';
                } else {
                    $warning_msg[] = 'Product not found!';
                }
            }
        } else {
            $warning_msg[] = 'Please login to add items to your wishlist';
        }
    }
?>
