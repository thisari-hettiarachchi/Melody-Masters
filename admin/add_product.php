<?php 
include '../config/connect.php';

session_start();
error_reporting(E_ALL & ~E_WARNING & ~E_NOTICE);
ini_set('display_errors', '1');

if (!isset($_SESSION['admin_email']) || !isset($_SESSION['admin_role']) || $_SESSION['admin_role'] !== 'admin') {
    header('Location: ../auth/admin_login.php');
    exit();
}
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

$categories = [];
$category_lookup = [];
$category_query = $conn->prepare("SELECT category_id, category_name, parent_category_id FROM categories ORDER BY category_id ASC");
$category_query->execute();
$categories = $category_query->fetchAll(PDO::FETCH_ASSOC);
foreach ($categories as $cat_row) {
    $category_lookup[$cat_row['category_id']] = $cat_row['category_name'];
}

if (isset($_POST['publish'])) {
    $id = unique_id();

    $name = htmlspecialchars($_POST['name'], ENT_QUOTES, 'UTF-8');
    $price = htmlspecialchars($_POST['price'], ENT_QUOTES, 'UTF-8');
    $stock = htmlspecialchars($_POST['stock'], ENT_QUOTES, 'UTF-8');
    $category = filter_var($_POST['category'], FILTER_VALIDATE_INT);
    $brand = htmlspecialchars($_POST['brand'], ENT_QUOTES, 'UTF-8');
    $product_type = isset($_POST['product_type']) ? $_POST['product_type'] : '';
    $product_type = in_array($product_type, ['physical', 'digital'], true) ? $product_type : 'physical';

    $details = htmlspecialchars($_POST['details'], ENT_QUOTES, 'UTF-8');
    $specifications = htmlspecialchars($_POST['specifications'], ENT_QUOTES, 'UTF-8');
    $status = 'active';

    $image = $_FILES['image']['name'];
    $image_tmp_name = $_FILES['image']['tmp_name'];
    $image_folder = '../uploaded_files/' . $image;

    $select_image = $conn->prepare("SELECT * FROM `products` WHERE image_url = ?");
    $select_image->execute([$image]);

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

    if (!$category) {
        $warning_msg[] = 'Please select a valid product category';
    } elseif ($select_image->rowCount() == 0 && !empty($image)) {
        $insert_product = $conn->prepare(
            "INSERT INTO `products` (product_name, price, image_url, stock_quantity, category_id, brand, description, specifications, product_type, status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $insert_product->execute([$name, $price, $image, $stock, $category, $brand, $details, $specifications, $product_type, $status]);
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

    <title>Melody Masters - Add Product</title>

    <link rel="stylesheet" type="text/css" href="../assets/css/adminstyles.css">
    
    <link rel="shortcut icon" href="../assets/images/favicon.png" type="image/svg+xml">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

    <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">

    <style>
        .form-container .register {
            width: 100%;
            max-width: 58rem;
            box-sizing: border-box;
        }

        .add-product .form-container {
            padding: 1.5rem 1rem;
        }

        @media (max-width: 900px) {
            .form-container .register {
                max-width: 95vw;
                padding: 2rem 1.5rem;
            }

            .form-box {
                gap: 1.5rem;
            }
        }

        @media (max-width: 640px) {
            .form-container .register {
                max-width: 100%;
                padding: 1.5rem 1rem;
            }

            .form-box {
                flex-direction: column;
                gap: 0;
            }

            .form-box .input-field {
                width: 100%;
            }

            .flex-btn {
                flex-direction: column;
                gap: 0.75rem;
            }

            .flex-btn .btn,
            .flex-btn input[type="submit"] {
                width: 100%;
                text-align: center;
            }

            .heading h1 {
                font-size: 1.8rem;
            }
        }

        @media (max-width: 400px) {
            .add-product .form-container {
                padding: 1rem 0.5rem;
            }

            .form-container .register {
                padding: 1rem 0.75rem;
            }

            .form-container form .box {
                font-size: 1rem;
                padding: 0.9rem;
            }
        }
    </style>

</head>

<body>

    <div class="main-container">
        <?php include '../components/admin_header.php'; ?>

        <section class="add-product">
            <div class="heading">
                <h1>Add Product</h1>
                <img src="../assets/images/seperator-img.png">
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
                            <select name="category" required class="box">
                                <option value="">Select product category</option>
                                <?php foreach ($categories as $cat_row): ?>
                                    <?php
                                        $parent_name = '';
                                        if (!empty($cat_row['parent_category_id']) && isset($category_lookup[$cat_row['parent_category_id']])) {
                                            $parent_name = $category_lookup[$cat_row['parent_category_id']] . ' > ';
                                        }
                                        $selected = (isset($_POST['category']) && (int)$_POST['category'] === (int)$cat_row['category_id']) ? 'selected' : '';
                                    ?>
                                    <option value="<?= (int)$cat_row['category_id']; ?>" <?= $selected; ?>>
                                        <?= htmlspecialchars($parent_name . $cat_row['category_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="input-field">
                            <p>Product Brand <span>*</span></p>
                            <input type="text" name="brand" maxlength="100" placeholder="Add product brand" required class="box">
                        </div>
                    </div>
                    <div class="form-box">
                        <div class="input-field">
                            <p>Product Type <span>*</span></p>
                            <select name="product_type" required class="box">
                                <option value="">Select Product Type</option>
                                <option value="physical">Physical</option>
                                <option value="digital">Digital</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-box">
                        <div class="input-field">
                            <p>Product Details <span>*</span></p>
                            <textarea name="details" maxlength="1000" placeholder="Enter product details" required class="box"></textarea>
                        </div>
                        <div class="input-field">
                            <p>Specifications <span>*</span></p>
                            <textarea name="specifications" maxlength="1000" placeholder="Enter product specifications" required class="box"></textarea>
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

    <script src="../assets/js/admin.js"></script>
    
    <?php include('../components/alert.php'); ?>

</body>

</html>
