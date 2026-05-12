<?php 
include 'includes/admin_header.php'; 
include '../config/db.php'; 

// 1. Fetch Students for Table
$query = "SELECT * FROM users WHERE role = 'student' ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);

// 2. Data Analysis Queries for Charts
// Dept wise student count
$dept_query = "SELECT department, COUNT(*) as total FROM users WHERE role = 'student' GROUP BY department";
$dept_res = mysqli_query($conn, $dept_query);
$dept_labels = []; $dept_counts = [];
while($r = mysqli_fetch_assoc($dept_res)) {
    $dept_labels[] = $r['department'];
    $dept_counts[] = $r['total'];
}
?>

<style>
    :root {
        --primary-green: #1b3c33;
        --accent-orange: #d46a3c;
    }

    .animate-up { animation: fadeInUp 0.5s ease-out; }
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .section-card {
        border: none; border-radius: 1.25rem;
        background: #ffffff;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.05);
        margin-bottom: 2rem;
    }

    .btn-dl-green {
        background-color: var(--primary-green) !important;
        color: white !important;
        border-radius: 50px; padding: 10px 25px;
        font-weight: 600; border: none; transition: 0.3s;
    }
    .btn-dl-green:hover { background-color: #122822 !important; transform: translateY(-2px); }

    .avatar-sq {
        width: 42px; height: 42px;
        background: var(--primary-green);
        color: white; border-radius: 12px;
        display: flex; align-items: center; justify-content: center; font-weight: bold;
    }

    .pulse-dot {
        height: 8px; width: 8px; background: #28a745;
        border-radius: 50%; display: inline-block; margin-right: 8px;
        animation: pulse-green 2s infinite;
    }
    @keyframes pulse-green {
        0% { box-shadow: 0 0 0 0 rgba(40,167,69,0.4); }
        70% { box-shadow: 0 0 0 10px rgba(40,167,69,0); }
        100% { box-shadow: 0 0 0 0 rgba(40,167,69,0); }
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="container-fluid px-4 py-4 animate-up">
    
    <div class="mb-4">
        <h2 class="fw-bold" style="color: var(--primary-green);">Student Analytics & Registry</h2>
        <p class="text-muted small">Visual data analysis and student management portal.</p>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-8">
            <div class="card section-card p-4">
                <h6 class="fw-bold mb-3" style="color: var(--primary-green);">Students Distribution by Department</h6>
                <canvas id="studentDeptChart" height="100"></canvas>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card section-card p-4 text-center">
                <h6 class="fw-bold mb-3" style="color: var(--primary-green);">Total Strength</h6>
                <div class="py-4">
                    <h1 class="display-3 fw-bold" style="color: var(--accent-orange);"><?php echo mysqli_num_rows($result); ?></h1>
                    <p class="text-muted">Registered Students</p>
                </div>
                <div class="border-top pt-3 mt-2">
                    <small class="text-success fw-bold"><i class="bi bi-graph-up"></i> System Active</small>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-7">
            <div class="card section-card p-4 border-top border-4" style="border-top-color: var(--primary-green) !important;">
                <h5 class="fw-bold mb-4" style="color: var(--primary-green);"><i class="bi bi-person-plus me-2"></i>New Student Registration</h5>
                <form action="save_student_logic.php" method="POST" class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Username</label>
                        <input type="text" name="username" class="form-control rounded-3" placeholder="Login ID" required>
                    </div>
                    <div class="col-md-6">
                    <label class="form-label small fw-bold">Department</label>
                    <select name="department" class="form-select rounded-3" required>
                        <option value="" selected disabled>Select Department</option>
                        
                        <optgroup label="SCIENCE DEPARTMENTS">
                            <option value="Biochemistry">Biochemistry</option>
                            <option value="Chemistry">Chemistry</option>
                            <option value="Computer Applications">Computer Applications (BCA)</option>
                            <option value="Computer Science">Computer Science</option>
                            <option value="Mathematics">Mathematics</option>
                            <option value="Microbiology">Microbiology</option>
                            <option value="Physics">Physics</option>
                            <option value="Psychology">Psychology</option>
                            <option value="Statistics">Statistics</option>
                            <option value="Zoology">Zoology</option>
                        </optgroup>

                        <optgroup label="ARTS & COMMERCE DEPARTMENTS">
                            <option value="BBA (CA)">BBA (CA)</option>
                            <option value="B.Com. (Bank Management)">B.Com. (Bank Management)</option>
                            <option value="Commerce">Commerce</option>
                            <option value="Economics">Economics</option>
                            <option value="English">English</option>
                            <option value="History">History</option>
                            <option value="Social Work">Social Work</option>
                            <option value="Tamil">Tamil</option>
                        </optgroup>
                    </select>
                </div>
                    <div class="col-md-8">
                        <label class="form-label small fw-bold">Initial Password</label>
                        <input type="password" name="password" class="form-control rounded-3" required>
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" name="register_single" class="btn btn-dl-green w-100">Register</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card section-card p-4 border-top border-4" style="border-top-color: var(--accent-orange) !important;">
                <h5 class="fw-bold mb-4" style="color: var(--accent-orange);"><i class="bi bi-file-earmark-arrow-up me-2"></i>Bulk CSV Import</h5>
                <form action="bulk_upload_logic.php" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Select CSV File</label>
                        <input type="file" name="student_csv" class="form-control rounded-3" accept=".csv" required>
                    </div>
                    <button type="submit" name="import_bulk" class="btn w-100 text-white fw-bold py-2" style="background: var(--accent-orange); border-radius: 50px;">
                        Start Bulk Import
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="card section-card overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr class="text-muted small">
                            <th class="ps-4 py-3">STUDENT INFO</th>
                            <th>DEPARTMENT</th>
                            <th>STATUS</th>
                            <th class="text-center">ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php mysqli_data_seek($result, 0); // Reset pointer for table loop ?>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center py-2">
                                    <div class="avatar-sq me-3"><?php echo strtoupper(substr($row['username'], 0, 1)); ?></div>
                                    <div>
                                        <div class="fw-bold"><?php echo htmlspecialchars($row['username']); ?></div>
                                        <small class="text-muted">ID: #<?php echo $row['id']; ?></small>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge bg-light text-dark border px-3"><?php echo $row['department']; ?></span></td>
                            <td><span class="text-success small fw-bold d-flex align-items-center"><span class="pulse-dot"></span> Active</span></td>
                            <td class="text-center">
                                <a href="javascript:void(0)" 
                                onclick="confirmDelete(<?php echo $row['id']; ?>)" 
                                class="text-danger p-2 hover-scale">
                                    <i class="bi bi-trash fs-5"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
// Chart Logic
new Chart(document.getElementById('studentDeptChart'), {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($dept_labels); ?>,
        datasets: [{
            label: 'Students',
            data: <?php echo json_encode($dept_counts); ?>,
            backgroundColor: '#1b3c33',
            borderRadius: 10,
            barThickness: 30
        }]
    },
    options: {
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
    }
});
</script>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const urlParams = new URLSearchParams(window.location.search);
    const msg = urlParams.get('msg');

    if (msg === 'success') {
        Swal.fire({
            title: 'Success!',
            text: 'Student has been registered to the ERP.',
            icon: 'success',
            confirmButtonColor: '#1b3c33', // Namma Primary Green
            timer: 3000,
            timerProgressBar: true,
            showConfirmButton: false,
            borderRadius: '20px'
        });
    } else if (msg === 'exists') {
        Swal.fire({
            title: 'Duplicate ID!',
            text: 'This Roll No is already in our system.',
            icon: 'warning',
            confirmButtonColor: '#d46a3c', // Namma Accent Orange
            borderRadius: '20px'
        });
    }
});
</script>

<script>
// Delete Confirmation Function
function confirmDelete(studentId) {
    Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#1b3c33',
        confirmButtonText: 'Yes, delete it!',
        borderRadius: '20px'
    }).then((result) => {
        if (result.isConfirmed) {
            // Confirm aana delete script-ku anupuvom
            window.location.href = 'delete_student.php?id=' + studentId;       
        }
    })
}

// Success Messages handle panna
document.addEventListener("DOMContentLoaded", function() {
    const urlParams = new URLSearchParams(window.location.search);
    const msg = urlParams.get('msg');

    if (msg === 'success') {
        Swal.fire({ title: 'Success!', text: 'Registered Successfully.', icon: 'success', timer: 2000, showConfirmButton: false });
    } else if (msg === 'deleted') {
        Swal.fire({ title: 'Deleted!', text: 'Student record removed.', icon: 'info', timer: 2000, showConfirmButton: false });
    } else if (msg === 'exists') {
        Swal.fire({ title: 'Duplicate!', text: 'ID already exists.', icon: 'warning' });
    }
});


document.addEventListener("DOMContentLoaded", function() {
    const urlParams = new URLSearchParams(window.location.search);
    const msg = urlParams.get('msg');
    const count = urlParams.get('count'); // Success count-ah inga get pandrom

    if (msg === 'bulk_success') {
        Swal.fire({
            title: 'Bulk Import Done!',
            text: count + ' students have been registered successfully.',
            icon: 'success',
            confirmButtonColor: '#1b3c33',
            borderRadius: '20px'
        });
    } else if (msg === 'error') {
        Swal.fire({
            title: 'Error!',
            text: 'Please upload a valid CSV file.',
            icon: 'error',
            confirmButtonColor: '#d46a3c'
        });
    }
    // ... unga matha (success, exists, deleted) logic ingaye irukalaam
});
</script>


<?php include 'includes/admin_footer.php'; ?>