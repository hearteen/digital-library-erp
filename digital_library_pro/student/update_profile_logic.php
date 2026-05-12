<?php
include '../config/db.php';
session_start();

if (isset($_POST['complete_profile'])) {
    $user_id = $_SESSION['user_id'];
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $dob = $_POST['dob'];

    // Update query
    $sql = "UPDATE users SET 
            full_name = '$full_name', 
            dob = '$dob', 
            is_first_login = 0 
            WHERE id = '$user_id'";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Profile Updated! Welcome to Digital Library.'); window.location.href='student_dashboard.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>