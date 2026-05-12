<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}
$current_page = basename($_SERVER['PHP_SELF']);

include '../config/db.php'; 
$notif_res = mysqli_query($conn, "SELECT COUNT(*) as req_count FROM resource_requests WHERE status = 'pending'");
$req_count = mysqli_fetch_assoc($notif_res)['req_count'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Portal | Digital Library</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #F9F7F2; overflow-x: hidden; }
        
        #sidebar-wrapper {
            width: 260px;
            transition: all 0.3s ease-in-out;
            background-color: #1B3C33;
            min-height: 100vh;
            /* 🟢 FIXED: Modal (1050) mela vara sidebar-ah kammi panniyachu */
            z-index: 1000; 
        }

        @media (min-width: 769px) {
            #menu-toggle { display: none !important; }
        }

        @media (max-width: 768px) {
            #sidebar-wrapper { position: fixed; left: -260px; }
            #sidebar-wrapper.show-mobile { left: 0 !important; }
        }

        .nav-link-custom {
            padding: 15px 25px;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            display: flex;
            align-items: center;
            transition: 0.2s;
        }
        .nav-link-custom:hover, .nav-link-custom.active {
            color: #fff;
            background: rgba(255,255,255,0.1);
            border-left: 4px solid #D46A3C;
        }
        
        /* 🟢 HEADER FIX: Modal overlay blocking thadukka */
        .navbar { z-index: 1001; }
    </style>
</head>
<body>

<div class="d-flex" id="wrapper">
    <div id="sidebar-wrapper" class="shadow-lg">
        <div class="p-4 text-center border-bottom border-secondary">
            <h4 class="text-white fw-bold mb-0">DL <span style="color: #D46A3C;">ERP</span></h4>
        </div>
        
        <div class="mt-3">
            <a href="dashboard.php" class="nav-link-custom <?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>">
                <i class="bi bi-grid-fill me-3"></i> Dashboard
            </a>
            <a href="manage-books.php" class="nav-link-custom <?php echo ($current_page == 'manage-books.php') ? 'active' : ''; ?>">
                <i class="bi bi-book me-3"></i> Inventory
            </a>
            <a href="manage-students.php" class="nav-link-custom <?php echo ($current_page == 'manage-students.php') ? 'active' : ''; ?>">
                <i class="bi bi-people me-3"></i> Students
            </a>
            <a href="manage-requests.php" class="nav-link-custom <?php echo ($current_page == 'manage-requests.php') ? 'active' : ''; ?>">
                <i class="bi bi-chat-right-text me-3"></i> 
                Resource Requests
                <?php if($req_count > 0): ?>
                    <span class="badge rounded-pill bg-danger ms-2" style="font-size: 0.6rem; padding: 4px 8px;">
                        <?php echo $req_count; ?>
                    </span>
                <?php endif; ?>
            </a>
          <!--  <a href="register-bulk.php" class="nav-link-custom <?php echo ($current_page == 'register-bulk.php') ? 'active' : ''; ?>">
            <i class="bi bi-person-plus-fill me-3"></i> Student Registration
            </a> -->
            <a href="../logout.php" class="nav-link-custom text-danger mt-5">
                <i class="bi bi-box-arrow-left me-3"></i> Logout
            </a>
        </div>
    </div>

    <div class="w-100" id="page-content">
        <nav class="navbar navbar-expand-lg bg-white border-bottom px-4 py-3 sticky-top">
            <div class="container-fluid p-0">
                <button class="btn btn-outline-dark border-0 rounded-circle" id="menu-toggle">
                    <i class="bi bi-list fs-3"></i>
                </button>
                <div class="ms-auto d-flex align-items-center">
                    <span class="me-3 fw-semibold d-none d-sm-block">Admin</span>
                    <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 40px; height: 40px;">A</div>
                </div>
            </div>
        </nav>
