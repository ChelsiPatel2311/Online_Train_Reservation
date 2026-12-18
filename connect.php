<?php
require_once __DIR__ . "/config.php";

// Connect to XAMPP MySQL/MariaDB
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
