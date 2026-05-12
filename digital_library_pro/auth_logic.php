<?php
session_start();
include 'config/db.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Username-ah mattum escape pannunga
    $user_input = mysqli_real_escape_string($conn, $_POST['username']);
    $pass_input = $_POST['password']; // Password-ah escape panna koodadhu

    // 1. First, user-ah username vachu mattum fetch pannunga
    $query = "SELECT * FROM users WHERE username = '$user_input' LIMIT 1";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) === 1) {
        $user_data = mysqli_fetch_assoc($result);
        
        // 2. Ippo hashed password-ah verify pannunga
        if (password_verify($pass_input, $user_data['password'])) {
            
            // Success! Store info in session
            $_SESSION['user_id'] = $user_data['id'];
            $_SESSION['username'] = $user_data['username'];
            $_SESSION['role'] = $user_data['role']; 
            $_SESSION['dept'] = $user_data['department'];

            // Role-based redirection
            if ($user_data['role'] === 'admin') {
                header("Location: admin/dashboard.php");
            } else {
                header("Location: student/student_dashboard.php");
            }
            exit();
        } else {
            // Password thappu
            header("Location: index.php?error=invalid");
            exit();
        }
    } else {
        // User-ey illai
        header("Location: login.php?error=invalid");
        exit();
    }
}
?>