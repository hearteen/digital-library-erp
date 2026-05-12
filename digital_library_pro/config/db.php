<?php
$servername = "localhost";
$username = "root";   // Default XAMPP username
$password = "";       // Default XAMPP password is empty
$dbname = "digital_library_pro";

// Connection create pandrom
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Connection check pandrom
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Global settings (Optional but good)
date_default_timezone_set('Asia/Kolkata');
?>