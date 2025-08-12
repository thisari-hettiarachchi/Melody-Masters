<?php 
    include '../components/connect.php';

    session_start();

    error_reporting(E_ALL & ~E_WARNING & ~E_NOTICE);
    ini_set('display_errors', '1');

    if (!isset($_SESSION['email'])) {
        echo "Please log in to add products.";
        exit();
    }

    $email = $_SESSION['email'];
    $stmt = $conn->prepare("SELECT seller_id FROM sellers WHERE email = ?");
    $stmt->execute([$email]);
    $seller = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($seller) {
        $seller_id = $seller['seller_id'];
    } else {
        echo "Seller not found.";
        exit();
    }

    if (isset($_POST['publish'])) {
        $id = unique_id();

        $name = htmlspecialchars($_POST['name'], ENT_QUOTES, 'UTF-8');
        $price = htmlspecialchars($_POST['price'], ENT_QUOTES, 'UTF-8');
        $stock = htmlspecialchars($_POST['stock'], ENT_QUOTES, 'UTF-8');
        $category = htmlspecialchars($_POST['category'], ENT_QUOTES, 'UTF-8');
        $brand = htmlspecialchars($_POST['brand'], ENT_QUOTES, 'UTF-8');
        $status = 'Active';

        $image = $_FILES['image']['name'];
        $image_tmp_name = $_FILES['image']['tmp_name'];
        $image_folder = '../uploaded_files/' . $image;

        $select_image = $conn->prepare("SELECT * FROM `product` WHERE image = ? AND seller_id = ?");
        $select_image->execute([$image, $seller_id]);

        if (!empty($image)) {
            if ($select_image->rowCount() > 0) {
                $warning_msg[] = 'Image name already exists';
            } elseif ($_FILES['image']['size'] > 2000000) {
                $warning_msg[] = 'Image is too large';
            } else {
                move_uploaded_file($image_tmp_name, $image_folder);
            }
        } else {
            $image = ''; 
        }

        if ($select_image->rowCount() == 0 && !empty($image)) {
            $insert_product = $conn->prepare(
                "INSERT INTO `product` (product_id, seller_id, name, price, image, stock, category, brand, status) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
            );
            $insert_product->execute([$id, $seller_id, $name, $price, $image, $stock, $category, $brand, $status]);
            $success_msg[] = 'Product inserted successfully';
        } else {
            $warning_msg[] = 'Please rename your image or resolve other issues';
        }
    }
?>

<!DOCTYPE html>
<html>
    <head>

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>StepUpShoes - Admin Dashboard Page</title>

        <link rel="stylesheet" type="text/css" href="../css/adminstyles.css">
        
        <link rel="shortcut icon" href="../images/favicon.png" type="image/svg+xml">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

        <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">

    </head>
    
    <body>

        <div class="main-container">
            <?php include '../components/admin_header.php'; ?>

            <section class="add-product">
                <div class="heading">
                    <h1>Add Product</h1>
                    <img src="../images/seperator-img.png">
                </div>
                <div class="form-container">
                    <form action="" method="post" enctype="multipart/form-data" class="register">
                        <div class="input-field">
                            <p>Product Name <span>*</span></p>
                            <input type="text" name="name" maxlength="100" placeholder="Add product name" required class="box">
                        </div>
                        <div class="form-box">
                            <div class="input-field">
                                <p>Product Price <span>*</span></p>
                                <input type="number" name="price" maxlength="100" placeholder="Add product price" required class="box">
                            </div>
                            <div class="input-field">
                                <p>Product Stock <span>*</span></p>
                                <input type="number" name="stock" maxlength="10" min="0" max="999999999" placeholder="Add product stock" required class="box">
                            </div>
                        </div>
                        <div class="form-box">
                            <div class="input-field">
                                <p>Product Category <span>*</span></p>
                                <input type="text" name="category" maxlength="100" placeholder="Add product category" required class="box">
                            </div>
                            <div class="input-field">
                                <p>Product Brand <span>*</span></p>
                                <input type="text" name="brand" maxlength="100" placeholder="Add product brand" required class="box">
                            </div>
                        </div>
                        <div class="form-box">
                            <div class="input-field">
                                <p>Available Sizes <span>*</span></p>
                                <input type="text" name="sizes" maxlength="100" placeholder="Add available sizes" required class="box">
                            </div>
                            <div class="input-field">
                                <p>Available Colors <span>*</span></p>
                                <input type="text" name="colors" maxlength="100" placeholder="Add available colors" required class="box">
                            </div>
                        </div>

                        <div class="input-field">
                            <p>Product Image <span>*</span></p>
                            <input type="file" name="image" accept="image/*" required class="box">
                        </div>

                        <div class="flex-btn">
                            <input type="submit" name="publish" value="Add Product" class="btn">
                            <input type="submit" name="draft" value="Save as Draft" class="btn">
                        </div>
                    </form>
                </div>
            </section>

        </div>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

        <script src="../js/admin.js"></script>
        
        <?php include('../components/alert.php'); ?>
    
    </body>
    
</html>
