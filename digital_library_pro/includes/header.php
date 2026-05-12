<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digital Library Pro | Integrated Knowledge Hub</title>
    <link rel="icon" type="image/png" href="assets/img/logo.png">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/animations.css">

    <style>
        /* Header Specific Styles */
        .navbar {
            background-color: var(--primary-green) !important;
            transition: all 0.3s ease;
        }
        .navbar-logo {
            height: 45px; /* Adjust height based on your preference */
            width: auto;
            margin-right: 12px;
            /* --- LOGO BORDER-RADIUS ADDED HERE --- */
            border-radius: 8px; /* Slightly rounded corners */
            /* You can try '50%' for a circular logo if the image itself is square */
        }
        .navbar-brand {
            font-size: 1.5rem;
            letter-spacing: 1px;
        }

        /* Nav Link Micro-interactions */
        .nav-link {
            color: var(--background-cream) !important;
            margin: 0 10px;
            position: relative;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 0;
            left: 0;
            background-color: var(--accent-orange);
            transition: width 0.3s ease;
        }

        .nav-link:hover::after {
            width: 100%;
        }

        /* Responsive adjustments */
        @media (max-width: 991px) {
            .navbar-collapse {
                background-color: var(--primary-green);
                padding: 20px;
                border-radius: 0 0 20px 20px;
                margin-top: 10px;
            }
        }
    </style>
</head>
<body>
<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digital Library Pro | ERP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            <img src="assets/img/logo.png" alt="DL Logo" class="navbar-logo">
            <span style="color: var(--accent-orange);">Digital</span>&nbsp;<span style="color: white;">LIB</span>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php#resources">Resources</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php#about">About</a></li>
                
                <?php if(isset($_SESSION['role'])): ?>
                    <li class="nav-item">
                        <a class="nav-link fw-bold" href="<?php echo $_SESSION['role']; ?>/dashboard.php" style="color: var(--accent-orange);">Dashboard</a>
                    </li>
                    <li class="nav-item ms-lg-3">
                        <a class="btn btn-outline-danger rounded-pill px-4" href="logout.php">Logout</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item ms-lg-3">
                        <a class="btn btn-accent rounded-pill px-5 py-2 fw-bold pulse-btn" href="login.php">Login</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>  