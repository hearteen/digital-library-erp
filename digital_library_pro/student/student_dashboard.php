<?php 
include '../config/db.php';
session_start();

// Student login check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: ../index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$query = "SELECT * FROM users WHERE id = '$user_id'";
$user_data = mysqli_fetch_assoc(mysqli_query($conn, $query));

// Check for first login status
$show_onboarding = ($user_data['is_first_login'] == 1) ? true : false;

$u_id = $_SESSION['user_id'];

// 2. Query-la 'id' nu maathirukaen (Unga table structure padi)
$last_query = "SELECT b.* FROM books b 
               JOIN users u ON b.book_id = u.last_book_id 
               WHERE u.id = '$u_id'";

$last_res = mysqli_query($conn, $last_query);

if (!$last_res) {
    // Error check panna
    die("Query Error: " . mysqli_error($conn));
}

$last_book = mysqli_fetch_assoc($last_res);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | DL ERP</title>
    <link rel="icon" type="image/png" href="../assets/img/logo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
</head>
<body>

<nav class="navbar sticky-top shadow-sm">
    <div class="container-fluid">
        <a class="navbar-brand d-flex align-items-center" href="#">
            <div class="logo-sq me-2">
                <i class="bi bi-book-half text-white fs-5"></i>
            </div>
            <span class="fw-bold fs-4 tracking-tighter">DL<span style="color: var(--accent-orange);">ERP</span></span>
        </a>

        <div class="d-flex align-items-center">
            <div class="text-end me-3 d-none d-md-block">
                <small class="text-muted d-block" style="font-size: 0.7rem;">Student Portal</small>
                <span class="fw-bold"><?php echo $user_data['username']; ?></span>
            </div>
            <div class="dropdown">
                <a href="#" class="profile-sq shadow-sm text-decoration-none" data-bs-toggle="dropdown">
                    <?php echo strtoupper(substr($user_data['username'], 0, 1)); ?>
                </a>
                <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg mt-3 rounded-4 p-2">
                    <li>
    <a class="dropdown-item rounded-3 py-2 small" href="#" data-bs-toggle="modal" data-bs-target="#profileEditModal">
        <i class="bi bi-person me-2"></i> My Profile
    </a>
</li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item rounded-3 py-2 small text-danger" href="../logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                </ul>
            </div>
        </div>
    </div>
</nav>

<div class="container mt-5">
    
    <?php if (!$show_onboarding): ?>
     <div class="welcome-card shadow-sm d-flex align-items-center p-4 mb-5">
        <div class="icon-box me-3 shadow-sm">
            <i class="bi bi-lightning-charge-fill"></i>
        </div>
        <div>
            <h4 class="mb-0">Hello, <?php echo $user_data['full_name'] ?: $user_data['username']; ?>!</h4>
            <p class="text-muted mb-0 small">Your personalized learning journey starts here.</p>
        </div>
    </div>

<div class="container mt-4">

    <?php if($last_book): ?>
<div class="continue-reading-section mb-5 animate-up">
    <h5 class="fw-bold mb-3 fs-5 fs-md-4" style="color: var(--primary-green);">Continue Reading</h5>
    
    <div class="card border-0 shadow-sm p-2 p-md-3" style="border-radius: 15px; background: linear-gradient(135deg, #1b3c33, #2d5a4d); color: white;">
        <div class="d-flex align-items-center">
            <img src="../uploads/covers/<?php echo $last_book['cover_path']; ?>" 
                 style="width: 50px; height: 70px; object-fit: cover; border-radius: 8px;" 
                 class="me-2 me-md-3 shadow">
            
            <div class="flex-grow-1">
                <h6 class="mb-0 fw-bold fs-6"><?php echo htmlspecialchars($last_book['title']); ?></h6>
                <p class="mb-2 opacity-75" style="font-size: 0.75rem;">By <?php echo htmlspecialchars($last_book['author']); ?></p>
                
                <a href="view_book.php?id=<?php echo $last_book['book_id']; ?>" 
                   class="btn btn-sm btn-light rounded-pill px-2 px-md-4 fw-bold" 
                   style="color: var(--primary-green); font-size: 0.7rem;">
                    <i class="bi bi-play-fill"></i> Resume
                </a>
            </div>
            
            <div class="d-none d-md-block opacity-25">
                <i class="bi bi-book fs-1"></i>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>
    <section class="mb-5">
    <h5 class="fw-bold mb-3 fs-5 fs-md-4" style="color: #1b3c33;">
        <i class="bi bi-globe2 me-2"></i>Global Learning Networks
    </h5>
    
    <div class="d-flex overflow-auto pb-3" style="gap: 15px; scrollbar-width: thin;">
        
        <a href="https://ndl.iitkgp.ac.in/" target="_blank" class="text-decoration-none">
            <div class="card h-100 border-success border-opacity-25 shadow-sm text-center p-3 bg-white bg-opacity-75" 
                 style="min-width: 160px; border-radius: 15px; transition: 0.3s;"
                 onmouseover="this.style.transform='translateY(-8px)'; this.style.borderColor='#d46a3c'; this.style.boxShadow='0 10px 20px rgba(0,0,0,0.1)';" 
                 onmouseout="this.style.transform='translateY(0)'; this.style.borderColor='rgba(25, 135, 84, 0.25)'; this.style.boxShadow='none';">
                <div class="mb-2 fs-1" style="color: #d46a3c;"><i class="bi bi-bank2"></i></div>
                <h6 class="fw-bold mb-1" style="color: #1b3c33; font-size: 0.9rem;">NDL India</h6>
                <p class="text-muted mb-0" style="font-size: 0.75rem;">National Digital Library</p>
            </div>
        </a>

        <a href="https://nptel.ac.in/" target="_blank" class="text-decoration-none">
            <div class="card h-100 border-success border-opacity-25 shadow-sm text-center p-3 bg-white bg-opacity-75" 
                 style="min-width: 160px; border-radius: 15px; transition: 0.3s;"
                 onmouseover="this.style.transform='translateY(-8px)'; this.style.borderColor='#d46a3c'; this.style.boxShadow='0 10px 20px rgba(0,0,0,0.1)';" 
                 onmouseout="this.style.transform='translateY(0)'; this.style.borderColor='rgba(25, 135, 84, 0.25)'; this.style.boxShadow='none';">
                <div class="mb-2 fs-1" style="color: #d46a3c;"><i class="bi bi-play-circle-fill"></i></div>
                <h6 class="fw-bold mb-1" style="color: #1b3c33; font-size: 0.9rem;">NPTEL</h6>
                <p class="text-muted mb-0" style="font-size: 0.75rem;">Online Courses</p>
            </div>
        </a>

        <a href="https://shodhganga.inflibnet.ac.in/" target="_blank" class="text-decoration-none">
            <div class="card h-100 border-success border-opacity-25 shadow-sm text-center p-3 bg-white bg-opacity-75" 
                 style="min-width: 160px; border-radius: 15px; transition: 0.3s;"
                 onmouseover="this.style.transform='translateY(-8px)'; this.style.borderColor='#d46a3c'; this.style.boxShadow='0 10px 20px rgba(0,0,0,0.1)';" 
                 onmouseout="this.style.transform='translateY(0)'; this.style.borderColor='rgba(25, 135, 84, 0.25)'; this.style.boxShadow='none';">
                <div class="mb-2 fs-1" style="color: #d46a3c;"><i class="bi bi-mortarboard-fill"></i></div>
                <h6 class="fw-bold mb-1" style="color: #1b3c33; font-size: 0.9rem;">Shodhganga</h6>
                <p class="text-muted mb-0" style="font-size: 0.75rem;">Research & Thesis</p>
            </div>
        </a>

        <a href="https://egyankosh.ac.in/" target="_blank" class="text-decoration-none">
            <div class="card h-100 border-success border-opacity-25 shadow-sm text-center p-3 bg-white bg-opacity-75" 
                 style="min-width: 160px; border-radius: 15px; transition: 0.3s;"
                 onmouseover="this.style.transform='translateY(-8px)'; this.style.borderColor='#d46a3c'; this.style.boxShadow='0 10px 20px rgba(0,0,0,0.1)';" 
                 onmouseout="this.style.transform='translateY(0)'; this.style.borderColor='rgba(25, 135, 84, 0.25)'; this.style.boxShadow='none';">
                <div class="mb-2 fs-1" style="color: #d46a3c;"><i class="bi bi-book-half"></i></div>
                <h6 class="fw-bold mb-1" style="color: #1b3c33; font-size: 0.9rem;">e-GyanKosh</h6>
                <p class="text-muted mb-0" style="font-size: 0.75rem;">Digital Repository</p>
            </div>
        </a>

    </div>
</section>
    <h4 class="fw-bold mb-3">Explore Library</h4>
    <div class="row">   
        </div>
</div>

    
    <?php endif; ?>

    <div class="row mb-5 justify-content-center">
    <div class="col-md-10 col-lg-8">
        <div class="search-container shadow-sm d-flex align-items-center p-2 mb-4 bg-white" style="border-radius: 50px; border: 1px solid #eee;">
            <i class="bi bi-search ms-3 text-muted"></i>
            <input type="text" id="assetSearch" class="form-control border-0 shadow-none bg-transparent" placeholder="Search books, authors, or topics...">
        </div>

        <ul class="nav nav-pills justify-content-center mb-3 gap-2" id="pills-tab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="btn btn-sm btn-outline-success active rounded-pill px-3" data-bs-toggle="pill" data-bs-target="#all-dept" data-filter="all">All Departments</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="btn btn-sm btn-outline-primary rounded-pill px-3" data-bs-toggle="pill" data-bs-target="#science-dept">Science</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="btn btn-sm btn-outline-info rounded-pill px-3" data-bs-toggle="pill" data-bs-target="#arts-dept">Arts & Commerce</button>
            </li>
        </ul>

        <div class="tab-content text-center" id="pills-tabContent">
            <div class="tab-pane fade" id="science-dept">
                <div class="d-flex flex-wrap justify-content-center gap-2">
                    <button class="btn btn-xs btn-light border rounded-pill btn-filter" data-filter="Biochemistry">Biochemistry</button>
                    <button class="btn btn-xs btn-light border rounded-pill btn-filter" data-filter="Chemistry">Chemistry</button>
                    <button class="btn btn-xs btn-light border rounded-pill btn-filter" data-filter="Computer Applications">BCA</button>
                    <button class="btn btn-xs btn-light border rounded-pill btn-filter" data-filter="Computer Science">CS</button>
                    <button class="btn btn-xs btn-light border rounded-pill btn-filter" data-filter="Mathematics">Maths</button>
                    <button class="btn btn-xs btn-light border rounded-pill btn-filter" data-filter="Microbiology">Microbiology</button>
                    <button class="btn btn-xs btn-light border rounded-pill btn-filter" data-filter="Physics">Physics</button>
                    <button class="btn btn-xs btn-light border rounded-pill btn-filter" data-filter="Psychology">Psychology</button>
                    <button class="btn btn-xs btn-light border rounded-pill btn-filter" data-filter="Statistics">Statistics</button>
                    <button class="btn btn-xs btn-light border rounded-pill btn-filter" data-filter="Zoology">Zoology</button>
                </div>
            </div>

            <div class="tab-pane fade" id="arts-dept">
                <div class="d-flex flex-wrap justify-content-center gap-2">
                    <button class="btn btn-xs btn-light border rounded-pill btn-filter" data-filter="BBA (CA)">BBA (CA)</button>
                    <button class="btn btn-xs btn-light border rounded-pill btn-filter" data-filter="B.Com. (Bank Management)">B.Com (BM)</button>
                    <button class="btn btn-xs btn-light border rounded-pill btn-filter" data-filter="Commerce">Commerce</button>
                    <button class="btn btn-xs btn-light border rounded-pill btn-filter" data-filter="Economics">Economics</button>
                    <button class="btn btn-xs btn-light border rounded-pill btn-filter" data-filter="English">English</button>
                    <button class="btn btn-xs btn-light border rounded-pill btn-filter" data-filter="History">History</button>
                    <button class="btn btn-xs btn-light border rounded-pill btn-filter" data-filter="Social Work">Social Work</button>
                    <button class="btn btn-xs btn-light border rounded-pill btn-filter" data-filter="Tamil">Tamil</button>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Small adjustments for very small buttons */
    .btn-xs {
        padding: 0.25rem 0.6rem;
        font-size: 0.75rem;
        transition: 0.3s;
    }
    .btn-filter.active-filter {
        background-color: #d46a3c !important;
        color: white !important;
        border-color: #d46a3c !important;
    }
</style>

    <h5 class="fw-bold mb-4"><i class="bi bi-grid-fill me-2 text-warning"></i>Library Explorer</h5>

    <div class="row g-3 g-md-4" id="assetGrid">
        <?php
        $books_query = "SELECT * FROM books ORDER BY uploaded_at DESC";
        $books_result = mysqli_query($conn, $books_query);

        if (mysqli_num_rows($books_result) > 0) {
            while ($book = mysqli_fetch_assoc($books_result)) {
                ?>
                <div class="col-6 col-md-4 col-lg-3 asset-item" 
                     data-dept="<?php echo $book['department']; ?>" 
                     data-title="<?php echo strtolower($book['title'] . ' ' . $book['author']); ?>">
                    
                    <div class="asset-card shadow-sm">
                        <div class="cover-wrapper">
                            <img src="../uploads/covers/<?php echo $book['cover_path']; ?>" 
                                 class="book-cover" 
                                 onerror="this.src='https://placehold.co/115x160?text=No+Cover'">
                            <span class="dept-badge"><?php echo $book['department']; ?></span>
                        </div>
                        <div class="card-body-custom">
                            <h6 class="book-title" title="<?php echo $book['title']; ?>">
                                <?php echo $book['title']; ?>
                            </h6>
                            <p class="book-author text-truncate"><?php echo $book['author']; ?></p>
                            <a href="view_book.php?id=<?php echo $book['book_id']; ?>" class="btn-read">
                                Read Now <i class="bi bi-arrow-right-short"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <?php
            }
        } else {
            echo "<div class='text-center py-5 w-100'><p class='text-muted'>No books found in the library.</p></div>";
        }
        ?>
    </div>
</div>

<?php if ($show_onboarding): ?>
<div class="modal fade show" id="onboardingModal" data-bs-backdrop="static" style="display: block; background: rgba(27, 60, 51, 0.8); backdrop-filter: blur(8px); z-index: 2000;">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 p-4" style="border-radius: 40px;">
            <div class="modal-body text-center">
                <div class="mb-4">
                    <span class="p-4 rounded-circle d-inline-block" style="background: #fff3ed;">
                        <i class="bi bi-stars fs-1" style="color: var(--accent-orange);"></i>
                    </span>
                </div>
                <h3 class="fw-bold mb-2" style="color: var(--primary-green);">Let's get started!</h3>
                <p class="text-muted mb-4 small">Just a few more details to personalize your account.</p>
                <form action="update_profile_logic.php" method="POST" class="text-start">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted uppercase">Full Name</label>
                        <input type="text" name="full_name" class="form-control rounded-4 p-3 shadow-sm" placeholder="Ex: John Joseph" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-bold text-muted uppercase">Date of Birth</label>
                        <input type="date" name="dob" class="form-control rounded-4 p-3 shadow-sm" required>
                    </div>
                    <button type="submit" name="complete_profile" class="btn w-100 shadow-lg py-3 fw-bold" style="background: var(--primary-green); color: white; border-radius: 15px;">
                        Confirm & Enter Dashboard
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
const searchInput = document.getElementById('assetSearch');
const filterButtons = document.querySelectorAll('.btn-filter');
const assetCards = document.querySelectorAll('.asset-item');

function applyFilters() {
    const searchTerm = searchInput.value.toLowerCase();
    const activeBtn = document.querySelector('.btn-filter.active');
    const activeDept = activeBtn ? activeBtn.getAttribute('data-filter') : 'all';
    
    let visibleCount = 0;
    const assetGrid = document.getElementById('assetGrid');

    assetCards.forEach(card => {
        const title = card.getAttribute('data-title');
        const dept = card.getAttribute('data-dept');
        const matchesSearch = title.includes(searchTerm);
        const matchesDept = (activeDept === 'all' || dept === activeDept);

        if (matchesSearch && matchesDept) {
            card.style.display = "block";
            card.style.animation = "fadeIn 0.4s ease";
            visibleCount++;
        } else {
            card.style.display = "none";
        }
    });

    // --- Communication Logic Starts ---
    // If no results, show "Request" state
    const existingMsg = document.getElementById('no-results-msg');
    if (existingMsg) existingMsg.remove();

    if (visibleCount === 0) {
        const noResultsHTML = `
            <div id="no-results-msg" class="text-center py-5 w-100 animate-up">
                <div class="mb-3"><i class="bi bi-search-heart fs-1 text-muted opacity-50"></i></div>
                <h5 class="fw-bold mb-4">Oh no! I can’t find the book…</h5>
                <p class="fw-bold mb-4">"${searchTerm}" book is not available in our library right now.
Shall I send a request to the admin?</p>
                <button class="btn btn-sm px-4 rounded-pill shadow-sm" 
                        style="background: var(--primary-green); color: white;"
                        onclick="openRequestModal('${searchTerm}')">
                    <i class="bi bi-plus-lg me-1"></i> Request this Book
                </button>
            </div>
        `;
        assetGrid.insertAdjacentHTML('beforeend', noResultsHTML);
    }
}

// Function to open modal and pre-fill title
function openRequestModal(term) {
    document.getElementById('req_title').value = term;
    new bootstrap.Modal(document.getElementById('requestBookModal')).show();
}

searchInput.addEventListener('keyup', applyFilters);
filterButtons.forEach(btn => {
    btn.addEventListener('click', function() {
        filterButtons.forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        applyFilters();
    });
});
</script>

<div class="modal fade" id="profileEditModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 animate-up">
            
            <div class="modal-header border-0 pb-0 px-4 pt-4">
                <h5 class="fw-bold" style="color: var(--primary-green);">
                    <i class="bi bi-shield-lock me-2 text-warning"></i>Account Settings
                </h5>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body px-4 pb-4">
                <p class="text-muted small mb-4">Update your password and personal details to keep your account secure.</p>
                
                <form action="update_profile.php" method="POST" id="profileForm">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Date of Birth</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0"><i class="bi bi-calendar-event"></i></span>
                            <input type="date" name="dob" class="form-control bg-light border-0 shadow-none px-3" 
                                   value="<?php echo $user_data['dob']; ?>" required>
                        </div>
                    </div>

                    <hr class="my-4 opacity-25">

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">New Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0"><i class="bi bi-key"></i></span>
                            <input type="password" id="new_password" name="new_password" class="form-control bg-light border-0 shadow-none px-3" 
                                   placeholder="Leave blank to keep current">
                        </div>
                    </div>

                    <div class="mb-2">
                        <label class="form-label small fw-bold text-secondary">Confirm New Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0"><i class="bi bi-check2-circle"></i></span>
                            <input type="password" id="confirm_password" name="confirm_password" class="form-control bg-light border-0 shadow-none px-3" 
                                   placeholder="Confirm your new password">
                        </div>
                        <div id="passwordHelp" class="form-text small mt-2 d-none"></div>
                    </div>

                    <div class="d-grid gap-2 mt-4">
                        <button type="submit" id="updateBtn" class="btn fw-bold py-2 rounded-3 shadow-sm text-white" 
                                style="background: var(--primary-green); transition: 0.3s;"
                                onmouseover="this.style.background='var(--accent-orange)'"
                                onmouseout="this.style.background='var(--primary-green)'">
                            Update Profile
                        </button>
                        <button type="button" class="btn btn-light fw-bold py-2 rounded-3" data-bs-dismiss="modal">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    const newPass = document.getElementById('new_password');
    const confPass = document.getElementById('confirm_password');
    const helpText = document.getElementById('passwordHelp');
    const updateBtn = document.getElementById('updateBtn');

    function validatePasswords() {
        const val1 = newPass.value;
        const val2 = confPass.value;

        // If both fields are empty, allow update (only DOB might change)
        if (val1 === "" && val2 === "") {
            helpText.classList.add('d-none');
            updateBtn.disabled = false;
            updateBtn.style.opacity = "1";
            return;
        }

        helpText.classList.remove('d-none');

        if (val1 === val2) {
            helpText.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i> Passwords match!';
            helpText.className = "form-text small mt-2 text-success";
            updateBtn.disabled = false;
            updateBtn.style.opacity = "1";
        } else {
            helpText.innerHTML = '<i class="bi bi-exclamation-circle-fill me-1"></i> Passwords do not match!';
            helpText.className = "form-text small mt-2 text-danger";
            updateBtn.disabled = true;
            updateBtn.style.opacity = "0.5";
        }
    }

    newPass.addEventListener('input', validatePasswords);
    confPass.addEventListener('input', validatePasswords);
    

    // URL check panni success popup kaatuvom
const urlParams = new URLSearchParams(window.location.search);

if (urlParams.get('request') === 'success') {
    Swal.fire({
        title: 'Request Submitted!',
        text: 'Your request has been sent to the admin. We will notify you as soon as the book arrives!',
        icon: 'success',
        iconColor: '#d46a3c', // Namma Accent Orange
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        background: '#ffffff',
        color: '#1b3c33', // Namma Primary Green
        borderRadius: '30px',
        showClass: {
            popup: 'animate__animated animate__fadeInUp' // Smooth entry
        },
        hideClass: {
            popup: 'animate__animated animate__fadeOutDown' // Smooth exit
        }
    });

    // Clean URL: Popup vandha apram URL-la irukkura '?request=success'-ah remove panniduvom
    window.history.replaceState({}, document.title, window.location.pathname);
}
</script>

<style>
    .animate-up { animation: slideUp 0.4s ease-out; }
    @keyframes slideUp { from { transform: translateY(30px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
    .modal-content input:focus { border: 1px solid var(--accent-orange) !important; }
</style>

<div class="modal fade" id="requestBookModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 px-4 pt-4">
                <h5 class="fw-bold" style="color: var(--primary-green);">Request a New Resource</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body px-4 pb-4">
                <p class="text-muted small mb-4">Can't find what you're looking for? Let us know, and we'll try to add it to the library.</p>
                <form action="submit_request.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Book Title / Topic</label>
                        <input type="text" name="book_title" id="req_title" class="form-control rounded-3 bg-light border-0" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Department</label>
                        <select name="department" class="form-select rounded-3 bg-light border-0">
                            <option value="<?php echo $user_data['department']; ?>">Select Department</option>
                            <option value="General">General</option>
                            <option value="Biochemistry">Biochemistry</option>
                            <option value="Chemistry">Chemistry</option>
                            <option value="Computer Applications">BCA</option>
                            <option value="Computer Science">CS</option>
                            <option value="Mathematics">Maths</option>
                            <option value="Microbiology">Microbiology</option>
                            <option value="Physics">Physics</option>
                            <option value="Psychology">Psychology</option>
                            <option value="Statistics">Statistics</option>
                            <option value="Zoology">Zoology</option>
                        </select>
                    </div>
                    <button type="submit" class="btn w-100 fw-bold py-2 mt-2 text-white shadow-sm" style="background: var(--accent-orange); border-radius: 12px;">
                        Submit Request
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>