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

    // delete message 
    if (isset($_POST['delete_msg'])) {
        $delete_id = $_POST['delete_id'];
        $verify_delete = $conn->prepare("DELETE FROM `message` WHERE message_id = ?");
        $verify_delete->execute([$delete_id]);

        if ($verify_delete->rowCount() > 0) {
            $delete_msg = $conn->prepare("DELETE FROM `message` WHERE message_id = ?");
            $delete_msg->execute([$delete_id]);

            $success_msg[] = 'Message Deleted Successfully';
        }else{
            $warning_msg[] = 'Message Already Deleted';
        }
    }


?>

<!DOCTYPE html>
<html>

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        
        <title>Melody Masters - Messages</title>

        <link rel="stylesheet" type="text/css" href="../assets/css/adminstyles.css">
        
        <link rel="shortcut icon" href="../assets/images/favicon.png" type="image/svg+xml">
        
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
        
        <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">
    </head>

    <body>

        <div class="main-container">
            <?php include '../components/admin_header.php'; ?>
            <section class="message-container">
                <div class="heading">
                    <h1>Unread Messages</h1>
                    <img src="../assets/images/seperator-img.png">
                </div>
                <div class="box-container">
                    <?php
                        $select_message = $conn->prepare("SELECT * FROM `message`");
                        $select_message->execute();

                        if ($select_message->rowCount() > 0) {
                            while ($fetch_message = $select_message->fetch(PDO::FETCH_ASSOC)) {
                    ?>
                    <div class="box">
                        <h3 class="name"><?= htmlspecialchars($fetch_message['name']); ?></h3>
                        <h4><?= htmlspecialchars($fetch_message['subject']); ?></h4>
                        <p><?= nl2br(htmlspecialchars($fetch_message['message'])); ?></p>
                        <form action="" method="post">
                            <input type="hidden" name="delete_id" value="<?= $fetch_message['message_id']; ?>">
                            <input type="submit" name="delete_msg" value="Delete Message" class="btn" onClick="return confirm('Delete this message?');">
                        </form>
                    </div>
                    <?php 
                            }
                        } else {
                            echo '
                                <div class="empty">
                                    <p>No unread messages yet!</p>
                                </div>
                            ';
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
