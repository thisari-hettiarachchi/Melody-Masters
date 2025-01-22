<?php 
    include '../components/connect.php';

    session_write_close();
session_start();

    
    // Check if the user is logged in by checking the session
    if (!isset($_SESSION['email'])) {
        echo "Please log in to add products.";
        exit();
    }

    // Retrieve the seller_id from session
    $seller_id = $_SESSION['seller_id'];

    if(isset($_POST['publish'])) {
        $id = unique_id();
        $name = $_POST['name'];
        $name = filter_var($name, FILTER_SANITIZE_STRING);

        $price = $_POST['price'];
        $price = filter_var($price, FILTER_SANITIZE_STRING);

        $description = $_POST['description'];
        $description = filter_var($description, FILTER_SANITIZE_STRING);

        $stock = $_POST['stock'];
        $stock = filter_var($stock, FILTER_SANITIZE_STRING);
        $status = 'active';

        $image = $_FILES['image']['name'];
        $image = filter_var($image, FILTER_SANITIZE_STRING);
        $image_size = $_FILES['image']['size'];
        $image_tmp_name = $_FILES['image']['tmp_name'];
        $image_folder = '../uploaded_files' . $image;

        // Check if image already exists for this seller
        $select_image = $conn->prepare("SELECT * FROM `product` WHERE image = ? AND seller_id = ?");
        $select_image->execute([$image, $seller_id]);

        if (isset($image)) {
            if ($select_image->rowCount() > 0) {
                $warning_msg[] = 'Image name already exists';
            } elseif ($image_size > 2000000) {
                $warning_msg[] = 'Image is too large';
            } else {
                move_uploaded_file($image_tmp_name, $image_folder);
            }
        } else {
            $image = ''; // No image uploaded
        }

        // If the image does not exist already and is valid, insert product
        if ($select_image->rowCount() == 0 AND $image != '') {
            $insert_product = $conn->prepare("INSERT INTO `product` (product_id, seller_id, name, price, image, stock, product_details, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $insert_product->execute([$id, $seller_id, $name, $price, $image, $stock, $description, $status]);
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
        <meta name="viewport" content="wdth=device-width, initial-scale=1">
        
        <title>StepUpShoes - Adin add products page</title>

        <link rel="stylesheet" type="text/css" href="../css/admin_style.css">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

        <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">
        
    </head>

    <body>

        <div class="main-container">
            <?php include '../components/admin_header.php'; ?>
            <section class="post-editor">
                <div class="heading">
                    <h1>Add Product</h1>
                    <img src="../images/seperator-img.png">
                </div>
                <div class="form-container">
                    <form action="" method="post" enctype="multipart/form-data" class="register">
                        <div class="input-field">
                            <p>Product Name <span>*</span></p>
                            <input type="text" name="name" maxlength="100" placeholder="Add product name" reguired class="box">
                        </div>
                        <div class="input-field">
                            <p>Product Price <span>*</span></p>
                            <input type="number" name="price" maxlength="100" placeholder="Add product price" reguired class="box">
                        </div>
                        <div class="input-field">
                            <p>Product Detail <span>*</span></p>
                            <textarea name="description" required maxlength="1000" placeholder="Add product detail" class="box"></textarea>
                        </div>
                        <div class="input-field">
                            <p>Product Stock <span>*</span></p>
                            <input type="number" name="stock" maxlength="10" min="0" max="999999999" placeholder="Add product stock" reguired class="box">
                        </div>
                        <div class="input-field">
                            <p>Product Image <span>*</span></p>
                            <input type="file" name="image" accept="image/*" reguired class="box">
                        </div>
                        <div class="flex-btn">
                            <input type="submit" name="publish" value="add product" class="btn">
                            <input type="submit" name="draft" value="save as draft" class="btn">
                        </div>
                    </form>
                </div>
            </section>
        </div>








        <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

        <script src="../js/admin_script.js"></script>

        <?php include('../components/alert.php'); ?>
    </body>
    
</html>