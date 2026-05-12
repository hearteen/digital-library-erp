<?php
include '../config/db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $dob = mysqli_real_escape_string($conn, $_POST['dob']);
    $new_pass = $_POST['new_password'];
    $conf_pass = $_POST['confirm_password'];

    $update_query = "UPDATE users SET dob = '$dob' WHERE id = '$user_id'";
    
    if (mysqli_query($conn, $update_query)) {
        
        if (!empty($new_pass)) {
            if ($new_pass === $conf_pass) {
                $hashed_pass = password_hash($new_pass, PASSWORD_DEFAULT);
                $pass_query = "UPDATE users SET password = '$hashed_pass' WHERE id = '$user_id'";
                mysqli_query($conn, $pass_query);
                
                $_SESSION['success_msg'] = "Profile and Password updated successfully!";
            } else {
                $_SESSION['error_msg'] = "Passwords do not match!";
            }
        } else {
            $_SESSION['success_msg'] = "Date of Birth updated successfully!";
        }
    } else {
        $_SESSION['error_msg'] = "Database error: Failed to update.";
    }

    header("Location: student_dashboard.php");
    exit();
}
?>