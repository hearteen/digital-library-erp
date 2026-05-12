<?php
include '../config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $author = mysqli_real_escape_string($conn, $_POST['author']);
    $isbn = mysqli_real_escape_string($conn, $_POST['isbn']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $quantity = $_POST['quantity'];

    $sql = "INSERT INTO books (title, author, isbn, category, quantity) 
            VALUES ('$title', '$author', '$isbn', '$category', '$quantity')";

    if (mysqli_query($conn, $sql)) {
        header("Location: manage-books.php?success=1");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>