<?php 
// Header-la session_start() and assets link aagi irukkum
include 'includes/header.php'; 
?>

<div class="container-fluid login-wrapper" style="background-color: var(--background-cream); min-height: 100vh;">
    <div class="row min-vh-100 align-items-center justify-content-center p-3">
        
        <div class="col-12 col-sm-10 col-md-7 col-lg-4 col-xl-4 animate-up">
            
            <div class="card border-0 shadow-lg p-4 p-md-5" style="border-radius: 40px; background: #ffffff;">
                
                <div class="text-center mb-5">
                    <div class="erp-icon-box mx-auto mb-3">
                        🌱
                    </div>
                    <h2 class="fw-bold h4" style="color: var(--primary-green); letter-spacing: -0.5px;">ERP PORTAL</h2>
                    <p class="text-muted small">Digital Library Access</p>
                </div>

                <?php if(isset($_GET['error'])): ?>
                    <div class="alert alert-danger rounded-4 py-2 small border-0 text-center mb-4">
                        ⚠️ Roll NO or Password incorrect.
                    </div>
                <?php endif; ?>

                <form action="auth_logic.php" method="POST">
                    
                    <div class="form-group mb-3">
                        <label class="form-label small fw-bold ms-2 mb-1">ROLL NO</label>
                        <div class="input-container">
                            <input type="text" name="username" 
                                   class="form-control custom-input" 
                                   placeholder="Enter your ID" required>
                        </div>
                    </div>

                    <div class="form-group mb-4">
                        <label class="form-label small fw-bold ms-2 mb-1">Password</label>
                        <div class="input-container">
                            <input type="password" name="password" 
                                   class="form-control custom-input" 
                                   placeholder="••••••••" required>
                        </div>
                    </div>

                    <div class="d-grid mb-4">
    <button type="submit" class="btn btn-accent py-2 py-md-3 rounded-pill fw-bold shadow pulse-btn">
        Login
    </button>
</div>

                    <div class="text-center">
                        <a href="index.php" class="text-decoration-none text-muted small hover-accent transition-all">
                            <span class="opacity-75">Not your portal?</span> <strong>Go Home</strong>
                        </a>
                    </div>
                </form>
            </div>

          <!--  <div class="text-center mt-4">
                <p class="text-muted" style="font-size: 0.75rem; opacity: 0.6;">
                    © 2026 Digital Library ERP System. All Rights Reserved.
                </p>
            </div> -->
            
        </div>
    </div>
</div>

<style>
/* Centering & Mobile Responsiveness Fixes */
.login-wrapper {
    display: flex;
    flex-direction: column;
}

.erp-icon-box {
    width: 65px;
    height: 65px;
    background: var(--primary-green);
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.8rem;
    box-shadow: 0 10px 25px rgba(27, 60, 51, 0.15);
}

.custom-input {
    background-color: var(--light-sage) !important;
    border: 2px solid transparent !important;
    border-radius: 18px !important;
    padding: 14px 20px !important;
    font-size: 0.95rem;
    transition: all 0.3s ease;
}

.custom-input:focus {
    background-color: #fff !important;
    border-color: var(--accent-orange) !important;
    box-shadow: 0 10px 20px rgba(212, 106, 60, 0.1) !important;
    outline: none;
}

.transition-all {
    transition: all 0.3s ease;
}

.hover-accent:hover {
    color: var(--accent-orange) !important;
}

/* For smooth mobile view height */
.min-vh-100 {
    min-height: 100vh !important;
}

@media (max-width: 576px) {
    .card {
        padding: 30px 20px !important;
        border-radius: 30px !important;
    }
}

/* Responsive Improvements */
@media (max-width: 576px) {
    .card {
        padding: 25px 20px !important; /* Mobile-la padding koraichutaen */
        border-radius: 30px !important;
    }
    
    .erp-icon-box {
        width: 55px; /* Icon box-ah konjam chinna panniyaachu */
        height: 55px;
        font-size: 1.5rem;
    }

    h2.h4 {
        font-size: 1.1rem !important; /* Title mobile-ku etha maari */
    }

    .btn-accent {
        padding-top: 12px !important; /* Button height-ah koraichutaen */
        padding-bottom: 12px !important;
        font-size: 0.9rem !important; /* Button text size compact-ah maathiyaachu */
    }

    .custom-input {
        padding: 10px 15px !important; /* Input field-um ippo compact-ah irukkum */
        font-size: 0.85rem !important;
    }
}
</style>

<?php include 'includes/footer.php'; ?>