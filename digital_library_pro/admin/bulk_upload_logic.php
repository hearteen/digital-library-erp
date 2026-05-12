<?php
include '../config/db.php';
session_start();

if (isset($_POST['import_bulk'])) {
    $filename = $_FILES['student_csv']['tmp_name'];

    if ($_FILES['student_csv']['size'] > 0) {
        $file = fopen($filename, "r");
        
        $success_count = 0;
        $row_count = 0;

        while (($column = fgetcsv($file, 10000, ",")) !== FALSE) {
            $row_count++;
            
            // CSV-la Header (Username, Password, Dept) irundha skip panna
            if($row_count == 1) continue; 

            // Basic Column Mapping
            $username = mysqli_real_escape_string($conn, $column[0]);
            
            // Password Hashing - Auth logic-oda match aaga BCRYPT use pandrom
            $raw_password = $column[1]; 
            $password = password_hash($raw_password, PASSWORD_BCRYPT); 
            
            $department = mysqli_real_escape_string($conn, $column[2]);
            $role = 'student';

            // Duplicate Check
            $check = mysqli_query($conn, "SELECT id FROM users WHERE username = '$username'");
            
            if(mysqli_num_rows($check) == 0) {
                $sql = "INSERT INTO users (username, password, department, role) 
                        VALUES ('$username', '$password', '$department', '$role')";
                
                if(mysqli_query($conn, $sql)) {
                    $success_count++;
                }
            }
        }
        
        fclose($file);
        
        // Success message-oda analytics page-ku redirect
        header("Location: manage-students.php?msg=bulk_success&count=$success_count");
        exit();

    } else {
        header("Location: manage-students.php?msg=error");
        exit();
    }
}
?>