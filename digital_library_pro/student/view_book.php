<?php 
include '../config/db.php';
session_start();

// Security Check
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

// Get User ID from Session
$user_id = $_SESSION['user_id'];

// Get Book ID
if (!isset($_GET['id'])) {
    die("Book ID not specified.");
}

$book_id = mysqli_real_escape_string($conn, $_GET['id']);

// --- LOGIC START: Update View Count & Continue Reading ---
// 1. View count increment
mysqli_query($conn, "UPDATE books SET view_count = view_count + 1 WHERE book_id = '$book_id'");

// 2. Set this book as the 'last viewed' for this user
// $u_id-ku badhula $user_id nu mathunga
mysqli_query($conn, "UPDATE users SET last_book_id = '$book_id' WHERE id = '$user_id'");
// --- LOGIC END ---

$query = "SELECT * FROM books WHERE book_id = '$book_id'";
$result = mysqli_query($conn, $query);
$book = mysqli_fetch_assoc($result);

if (!$book) {
    die("Book not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($book['title']); ?> | Reader</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        :root {
            --primary-green: #1b3c33;
            --accent-orange: #d46a3c;
            --reader-bg: #132a24;
        }

        body, html {
            height: 100%;
            margin: 0;
            background-color: var(--reader-bg);
            overflow: hidden; 
        }

        .reader-header {
            background: rgba(27, 60, 51, 0.95);
            backdrop-filter: blur(10px);
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            color: white;
            z-index: 1000;
        }

        .back-btn {
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 600;
            transition: 0.3s;
        }

        .back-btn:hover { color: var(--accent-orange); }

        .book-info {
            max-width: 50%;
            text-align: center;
        }

        .book-info h1 {
            font-size: 1rem;
            margin: 0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .pdf-container {
            height: calc(100vh - 60px);
            width: 100%;
            background: #2c2c2c;
        }

        .no-select {
            -webkit-touch-callout: none;
            -webkit-user-select: none;
            user-select: none;
        }
    </style>
</head>
<body class="no-select" oncontextmenu="return false;">

    <header class="reader-header">
        <a href="student_dashboard.php" class="back-btn">
            <i class="bi bi-arrow-left-short fs-3"></i>
            <span class="d-none d-md-inline">Back to Dashboard</span>
        </a>

        <div class="book-info">
            <h1><?php echo htmlspecialchars($book['title']); ?></h1>
            <small class="text-white-50 d-none d-md-block" style="font-size: 0.7rem;">
                By <?php echo htmlspecialchars($book['author']); ?> • <?php echo $book['department']; ?>
            </small>
        </div>

        <div class="reader-actions">
            <button class="btn btn-sm btn-outline-light rounded-pill px-3" onclick="toggleFullScreen()">
                <i class="bi bi-arrows-fullscreen me-1"></i> Full Screen
            </button>
        </div>
    </header>

    <div class="pdf-container">
    <?php 
    $fileName = $book['file_path']; 
    $fullPath = "../uploads/documents/" . $fileName;
    ?>

    <?php if (!empty($fileName)): ?>
        <embed src="<?php echo $fullPath; ?>#toolbar=0&navpanes=0&scrollbar=0" type="application/pdf" width="100%" height="100%" />
    <?php else: ?>
        <div class="text-center text-white pt-5">
            <i class="bi bi-exclamation-triangle fs-1"></i>
            <p>PDF file not found in the storage.</p>
        </div>
    <?php endif; ?>
    </div>

    <script>
        function toggleFullScreen() {
            if (!document.fullscreenElement) {
                document.documentElement.requestFullscreen();
            } else {
                if (document.exitFullscreen) {
                    document.exitFullscreen();
                }
            }
        }
    </script>
</body>
</html>