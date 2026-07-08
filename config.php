<?php
if ($_SERVER['SERVER_NAME'] == 'localhost') {
    $conn = new mysqli("localhost", "root", "", "registration_db");
} else {
    $conn = new mysqli(
        "YOUR_HOST_HERE",
        "YOUR_DB_USERNAME",
        "YOUR_DB_PASSWORD",
        "YOUR_DB_NAME"
    );
}
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
