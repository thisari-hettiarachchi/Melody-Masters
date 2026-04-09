
<?php
    // Use environment variables for DB credentials
    $db_host = getenv('MELODY_DB_HOST') ?: 'localhost';
    $db_name = getenv('MELODY_DB_NAME') ?: 'melody_master';
    $db_user = getenv('MELODY_DB_USER') ?: 'root';
    $db_pass = getenv('MELODY_DB_PASS') ?: '';
    $dsn = "mysql:host=$db_host;dbname=$db_name";

    try {
        $conn = new PDO($dsn, $db_user, $db_pass);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
        die("Connection failed: " . $e->getMessage());
    }

    if (!function_exists('unique_id')) {
        function unique_id() {
            $chars = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
            $charLength = strlen($chars);
            $randomString = '';
            for ($i = 0; $i < 20; $i++) {
                $randomString .= $chars[mt_rand(0, $charLength - 1)];
            }
            return $randomString;
        }
    }
?>
