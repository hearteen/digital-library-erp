<?php
include '../config/db.php';
session_start();

// Debugging-kaga errors-ai on pannuvom
ini_set('display_errors', 1);
error_reporting(E_ALL);

if (isset($_POST['upload_asset'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $author = mysqli_real_escape_string($conn, $_POST['author']);
    $department = mysqli_real_escape_string($conn, $_POST['department']);
    $category = $_POST['category']; 
    $source_url = mysqli_real_escape_string($conn, $_POST['source_url']);

    // --- ABSOLUTE PATH LOGIC ---
    // Indha logic unga project root folder-ai find panni, anga irundhu uploads folder-ku pogum
    $base_path = realpath(__DIR__ . '/..'); // Goes one step up from 'admin' or 'logic' folder to root
    $cover_dir = $base_path . "/uploads/covers/";
    $doc_dir = $base_path . "/uploads/documents/";

    // Folder iruka-nu check panni, illai-na create pannum
    if (!is_dir($cover_dir)) { mkdir($cover_dir, 0777, true); }
    if (!is_dir($doc_dir)) { mkdir($doc_dir, 0777, true); }

    $new_cover_name = "";
    $new_file_name = "";

    // 1. Cover Photo Upload
    if (!empty($_FILES['cover_image']['name'])) {
        $cover_name = $_FILES['cover_image']['name'];
        $cover_tmp = $_FILES['cover_image']['tmp_name'];
        $cover_ext = pathinfo($cover_name, PATHINFO_EXTENSION);
        $new_cover_name = "cover_" . time() . "." . $cover_ext;
        
        $cover_target = $cover_dir . $new_cover_name;
        
        if (!move_uploaded_file($cover_tmp, $cover_target)) {
            die("Error: Cover image move aagala. Target: " . $cover_target);
        }
    }

    // 2. PDF File Upload
    if ($category == 'Local PDF' && !empty($_FILES['file_path']['name'])) {
        $file_name = $_FILES['file_path']['name'];
        $file_tmp = $_FILES['file_path']['tmp_name'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        if ($file_ext !== 'pdf') {
            die("Error: PDF mattum dhaan allow pannuvom.");
        }

        $new_file_name = "doc_" . time() . "." . $file_ext;
        $doc_target = $doc_dir . $new_file_name;

        // Move the file
        if (!move_uploaded_file($file_tmp, $doc_target)) {
            // Indha error vandha, check your PHP.ini upload_max_filesize
            die("Error: PDF move aagala. Target Path: " . $doc_target . " | Temp Path: " . $file_tmp);
        }
    }

    // 3. Database Insert
    // Note: DB-la short path mattum save panna podhum (Ex: doc_123.pdf)
    $sql = "INSERT INTO books (title, author, department, category, file_path, cover_path, source_url, view_count, download_count) 
            VALUES ('$title', '$author', '$department', '$category', '$new_file_name', '$new_cover_name', '$source_url', 0, 0)";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Asset Uploaded Successfully!'); window.location.href='manage-books.php';</script>";
    } else {
        echo "Database Error: " . mysqli_error($conn);
    }
}
?>