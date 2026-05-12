<nav class="navbar navbar-expand-lg py-3 sticky-top" style="background: #ffffff; border-bottom: 1px solid #eee;">
    <div class="container-fluid px-4">
        <a class="navbar-brand d-flex align-items-center" href="student_dashboard.php">
            <div style="background: var(--primary-green); width: 40px; height: 40px; border-radius: 12px;" class="d-flex align-items-center justify-content-center me-2 shadow-sm">
                <i class="bi bi-book-half text-white fs-5"></i>
            </div>
            <span class="fw-bold fs-4 tracking-tight" style="color: var(--primary-green);">DL<span style="color: var(--accent-orange);">ERP</span></span>
        </a>

        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#studentNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="studentNav">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0 fw-semibold text-uppercase small" style="letter-spacing: 1px;">
                <li class="nav-item px-3"><a class="nav-link text-dark" href="student_dashboard.php">Home</a></li>
                <li class="nav-item px-3"><a class="nav-link text-muted" href="my_library.php">My Library</a></li>
                <li class="nav-item px-3"><a class="nav-link text-muted" href="departments.php">Departments</a></li>
            </ul>

            <div class="dropdown">
                <div class="d-flex align-items-center cursor-pointer" id="profileDrop" data-bs-toggle="dropdown" style="cursor: pointer;">
                    <div class="text-end me-3 d-none d-sm-block">
                        <div class="fw-bold small mb-0" style="color: var(--primary-green);">
                            <?php echo $_SESSION['username']; ?>
                        </div>
                        <div class="text-muted extra-small" style="font-size: 0.7rem;">Student Account</div>
                    </div>
                    <div class="avatar-sq-header shadow-sm d-flex align-items-center justify-content-center text-white fw-bold" 
                         style="width: 42px; height: 42px; background: var(--primary-green); border-radius: 12px;">
                        <?php echo strtoupper(substr($_SESSION['username'], 0, 1)); ?>
                    </div>
                </div>
                <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg p-2 mt-3 rounded-4" aria-labelledby="profileDrop">
                    <li><a class="dropdown-item rounded-3 py-2 small" href="profile.php"><i class="bi bi-person me-2"></i> My Profile</a></li>
                    <li><a class="dropdown-item rounded-3 py-2 small text-danger" href="../logout.php"><i class="bi bi-box-arrow-right me-2"></i> Logout</a></li>
                </ul>
            </div>
        </div>
    </div>
</nav>

<style>
    .avatar-sq-header { transition: 0.3s; }
    .avatar-sq-header:hover { transform: scale(1.05); background: var(--accent-orange) !important; }
    .nav-link:hover { color: var(--accent-orange) !important; }
    .extra-small { font-size: 0.75rem; }
</style>