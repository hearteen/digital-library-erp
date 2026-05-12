<?php
include '../config/db.php';

if(isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    
    // Student-ah delete pandrom
    $query = "DELETE FROM users WHERE id = '$id' AND role = 'student'";
    
    if(mysqli_query($conn, $query)) {
        // Delete aana appram message-oda redirect
        header("Location: manage-students.php?msg=deleted");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    header("Location: manage-students.php");
}
?>