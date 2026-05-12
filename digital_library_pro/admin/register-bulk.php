<?php 
include 'includes/admin_header.php'; 
include '../config/db.php'; 
?>

<style>
    :root {
        --p-green: #1b3c33;
        --a-orange: #d46a3c;
    }

    .form-card {
        border: none;
        border-radius: 1.25rem;
        background: #fff;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.05);
        height: 100%;
    }

    .btn-dl-green {
        background: var(--p-green);
        color: white;
        border-radius: 50px;
        padding: 12px;
        border: none;
        font-weight: 600;
        transition: 0.3s;
    }

    .btn-dl-green:hover {
        background: #122822;
        transform: translateY(-2px);
    }

    .section-title {
        color: var(--p-green);
        font-weight: 700;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
    }

    .form-control, .form-select {
        border-radius: 10px;
        padding: 12px;
        border: 1px solid #e0e0e0;
    }

    .animate-up { animation: fadeInUp 0.5s ease; }
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<div class="container-fluid px-4 py-4 animate-up">
    <div class="mb-4">
        <h2 class="fw-bold" style="color: var(--p-green);">Student Registration Center</h2>
        <p class="text-muted small">Register students individually or import in bulk via CSV.</p>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card form-card p-4 border-top border-4 border-success">
                <h5 class="section-title">
                    <i class="bi bi-person-badge me-2"></i> Single Registration
                </h5>
                <form action="save_student_logic.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Username (Login ID)</label>
                        <input type="text" name="username" class="form-control" placeholder="Enter full name or ID" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Department</label>
                        <select name="department" class="form-select" required>
                            <option value="" selected disabled>Select Department</option>
                            <option value="Computer Science">Computer Science</option>
                            <option value="Mechanical">Mechanical</option>
                            <option value="Electronics">Electronics</option>
                            <option value="Civil">Civil</option>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-bold text-muted">Set Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Minimum 6 characters" required>
                    </div>
                    <button type="submit" name="register_single" class="btn btn-dl-green w-100 shadow-sm">
                        <i class="bi bi-check-circle me-2"></i> Confirm Registration
                    </button>
                </form>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card form-card p-4 border-top border-4 border-warning" style="border-top-color: var(--a-orange) !important;">
                <h5 class="section-title">
                    <i class="bi bi-file-earmark-spreadsheet me-2"></i> Bulk CSV Import
                </h5>
                <div class="text-center mb-4 p-4 bg-light rounded-4">
                    <i class="bi bi-cloud-arrow-up display-4 text-muted"></i>
                    <p class="small text-muted mt-3 mb-0">Prepare your CSV file with columns in this order:<br>
                    <span class="badge bg-white text-dark border mt-2 px-3 py-2">username | department | password</span></p>
                </div>
                
                <form action="bulk_upload_logic.php" method="POST" enctype="multipart/form-data">
                    <div class="mb-4">
                        <label class="form-label small fw-bold text-muted">Select CSV File</label>
                        <input type="file" name="student_csv" class="form-control" accept=".csv" required>
                    </div>
                    <button type="submit" name="import_bulk" class="btn btn-dl-green w-100 shadow-sm" style="background-color: var(--a-orange) !important;">
                        <i class="bi bi-upload me-2"></i> Start Bulk Processing
                    </button>
                </form>

                <div class="mt-4">
                    <a href="sample_students.csv" class="text-decoration-none small fw-bold" style="color: var(--a-orange);">
                        <i class="bi bi-download me-1"></i> Download Sample CSV
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/admin_footer.php'; ?>