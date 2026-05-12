<?php
include '../config/db.php';

if(isset($_POST['register_single'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $dept = mysqli_real_escape_string($conn, $_POST['department']);
    $pass = password_hash($_POST['password'], PASSWORD_BCRYPT);

    // 1. Check if student already exists
    $check_query = "SELECT * FROM users WHERE username = '$username'";
    $check_res = mysqli_query($conn, $check_query);

    if(mysqli_num_rows($check_res) > 0) {
        // Entry already exists - redirect with error
        header("Location: manage-students.php?msg=exists");
        exit();
    } else {
        // 2. If not exists, then Insert
        $query = "INSERT INTO users (username, department, password, role) 
                  VALUES ('$username', '$dept', '$pass', 'student')";

        if(mysqli_query($conn, $query)) {
            header("Location: manage-students.php?msg=success");
            exit();
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}
?>