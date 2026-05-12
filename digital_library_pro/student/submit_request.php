<?php
include '../config/db.php';
session_start();

if (isset($_POST['book_title'])) {
    $u_id = $_SESSION['user_id'];
    $book_title = mysqli_real_escape_string($conn, $_POST['book_title']);
    $dept = mysqli_real_escape_string($conn, $_POST['department']);

    // Database-la request-ai insert pannuvom
    $query = "INSERT INTO resource_requests (student_id, book_title, department, status) 
              VALUES ('$u_id', '$book_title', '$dept', 'pending')";

    if (mysqli_query($conn, $query)) {
        // Success message-oda redirect (SweetAlert handle panna 'msg' parameter)
        header("Location: student_dashboard.php?request=success");
    } else {
        header("Location: studenet_dashboard.php?request=error");
    }
}
?>