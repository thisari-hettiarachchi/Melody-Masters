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
$stmt = $conn->prepare("SELECT admin_id FROM admins WHERE email = ?");
$stmt->execute([$admin_email]);
$admin = $stmt->fetch(PDO::FETCH_ASSOC);

if ($admin) {
    $admin_id = $admin['user_id'];
} else {
    header('Location: ../auth/admin_login.php');
    exit();
}

// delete product
if (isset($_POST['delete'])) {
    $product_id = $_POST['product_id'];
    $product_id = filter_var($product_id, FILTER_SANITIZE_NUMBER_INT);

    $check_product = $conn->prepare('SELECT * FROM products WHERE product_id = ?');
    $check_product->execute([$product_id]);
    $product = $check_product->fetch(PDO::FETCH_ASSOC);

    if ($product) {
        if (!empty($product['image_url'])) {
            $image_path = "../uploaded_files/" . $product['image_url'];
            
            if (file_exists($image_path)) {
                unlink($image_path);
            }
        }

        $delete_product = $conn->prepare('DELETE FROM products WHERE product_id = ?');
        $delete_product->execute([$product_id]);

        $success_msg[] = 'Product deleted successfully.';
    } else {
        $error_msg[] = 'You are not authorized to delete this product.';
    }
}

?>

<!DOCTYPE html>
<html>
<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <title>Melody Masters - Products</title>

    <link rel="stylesheet" type="text/css" href="../assets/css/adminstyles.css">
    
    <link rel="shortcut icon" href="../images/favicon.png" type="image/svg+xml">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

    <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">

</head>

<body>

    <div class="main-container">
        <?php include '../components/admin_header.php'; ?>

        <section class="show-post">
            <div class="heading">
                <h1>Your Products</h1>
                <img src="../assets/images/seperator-img.png">
            </div>
            <div class="box-container">
                <?php 
                    // Filter by status if provided
                    $query = "SELECT * FROM products";
                    $params = [];
                    
                    if (isset($_GET['status']) && $_GET['status'] !== '') {
                        $status = filter_var($_GET['status'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
                        $query .= " WHERE status = ?";
                        $params[] = $status;
                    }
                    
                    $query .= " ORDER BY product_id DESC";
                    $select_products = $conn->prepare($query);
                    $select_products->execute($params);

                    if ($select_products->rowCount() > 0) {
                        while ($fetch_products = $select_products->fetch(PDO::FETCH_ASSOC)) {
                ?>
                <form action="" method="post" class="box">
                    <input type="hidden" name="product_id" value="<?= $fetch_products['product_id']; ?>">
                    <?php if ($fetch_products['image_url'] != '') { ?>
                        <img src="../uploaded_files/<?= $fetch_products['image_url']; ?>" class="image">
                    <?php } ?>
                    <div class="status" style="color: <?= $fetch_products['status'] == 'active' ? 'limegreen' : 'coral'; ?>">
                        <?= $fetch_products['status']; ?>
                    </div>
                    <div class="price">£<?= $fetch_products['price']; ?></div>
                    <div class="content">
                        <div class="title"><?= $fetch_products['product_name']; ?></div>
                        <div class="flex-btn">
                            <a href="edit_product.php?id=<?= $fetch_products['product_id']; ?>" class="btn">Edit</a>
                            <button type="submit" name="delete" class="btn" onclick="return confirm('Delete this product?');">Delete</button>
                            <a href="read_product.php?post_id=<?= $fetch_products['product_id']; ?>" class="btn">Read</a>
                        </div>
                    </div>
                </form>
                <?php 
                        }
                    } else {
                        echo '
                        <div class="empty">
                            <p>No products added yet! <br> <a href="add_product.php" class="btn" style="margin-top: 1.5rem">Add Products</a></p>
                        </div>';
                    }
                ?>
            </div>
        </section>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

    <script src="../assets/js/admin.js"></script>
    
    <?php include('../components/alert.php'); ?>

</body>

</html>
