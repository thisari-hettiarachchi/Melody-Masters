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

    if (isset($_POST['add_to_cart'])) {
        if (!empty($user_id)) { 
            $id = unique_id(); 
            $product_id = $_POST['product_id'];

            $qty = $_POST['qty'];
            $qty = filter_var($qty, FILTER_SANITIZE_NUMBER_INT); 

            $verify_cart = $conn->prepare("SELECT * FROM `cart` WHERE user_id = ? AND product_id = ?");
            $verify_cart->execute([$user_id, $product_id]);

            $max_cart_items = $conn->prepare("SELECT * FROM `cart` WHERE user_id = ?");
            $max_cart_items->execute([$user_id]);

            if ($verify_cart->rowCount() > 0) {
                $warning_msg[] = 'Product already exists in your cart';
            } else if ($max_cart_items->rowCount() > 20) {
                $warning_msg[] = 'Cart is full!';
            } else {
                $select_price = $conn->prepare("SELECT * FROM `product` WHERE product_id = ? LIMIT 1");
                $select_price->execute([$product_id]);
                $fetch_price = $select_price->fetch(PDO::FETCH_ASSOC);

                $insert_cart = $conn->prepare("INSERT INTO `cart` (cart_id, user_id, product_id, price, qty) VALUES (?, ?, ?, ?, ?)");
                $insert_cart->execute([$id, $user_id, $product_id, $fetch_price['price'], $qty]);

                $success_msg[] = 'Product added to cart successfully';
            } 
        } else {
            $warning_msg[] = 'Please login to add items to your cart';
        }
    }
?>
