<?php 
include 'includes/admin_header.php'; 
include '../config/db.php'; 

// Table columns kku etha maari query
$query = "SELECT * FROM books ORDER BY uploaded_at DESC";
$result = mysqli_query($conn, $query);
?>
<head>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<style>
    :root {
        --primary-green: #1b3c33;
        --accent-orange: #d46a3c;
    }

    .inventory-card {
        border: none;
        border-radius: 20px;
        background: #ffffff;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    }

    /* Squircle Cover Image */
    .book-cover-sq {
        width: 45px;
        height: 60px;
        object-fit: cover;
        border-radius: 10px; /* Squircle style */
        background: #f0f0f0;
        border: 1px solid #eee;
    }

    .form-label { font-size: 0.75rem; font-weight: 700; color: var(--primary-green); text-transform: uppercase; margin-bottom: 8px; }
    
    .btn-dl-save {
        background: var(--primary-green);
        color: white;
        border-radius: 50px;
        padding: 12px 25px;
        font-weight: 600;
        border: none;
        transition: 0.3s;
    }
    
    .btn-dl-save:hover {
        background: #122822;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(27, 60, 51, 0.2);
    }

    .custom-input {
        border-radius: 12px;
        padding: 10px 15px;
        border: 1px solid #e0e0e0;
        background: #fcfcfc;
    }

    .custom-input:focus {
        border-color: var(--accent-orange);
        box-shadow: none;
        background: #fff;
    }

    .status-pill {
        font-size: 0.7rem;
        padding: 5px 12px;
        border-radius: 50px;
        font-weight: 600;
    }

    .animate-up {
    animation: fadeInUp 0.6s ease-out;
}

@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

/* Dropdown list styling improve panna */
optgroup {
    font-size: 0.75rem;
    color: var(--accent-orange);
    font-weight: 800;
    background: #f8f9fa;
}

option {
    color: var(--primary-green);
    font-weight: 500;
    padding: 10px;
}
</style>

<div class="container-fluid px-4 py-4 animate-up">
    <div class="mb-4 d-flex justify-content-between align-items-end">
        <div>
            <h2 class="fw-bold mb-0" style="color: var(--primary-green);">Digital Inventory</h2>
            <p class="text-muted small mb-0">Manage your library assets, PDFs, and external links.</p>
        </div>
        <span class="badge bg-light text-dark border rounded-pill px-3 py-2">
            Total Assets: <?php echo mysqli_num_rows($result); ?>
        </span>
    </div>

    <?php
// Department wise total views fetch pandra query
$analytics_query = "SELECT department, SUM(view_count) as total_read FROM books GROUP BY department ORDER BY total_read DESC LIMIT 5";
$analytics_result = mysqli_query($conn, $analytics_query);

$labels = [];
$data = [];

while($row_chart = mysqli_fetch_assoc($analytics_result)) {
    $labels[] = $row_chart['department'];
    $data[] = $row_chart['total_read'];
}
?>

<div class="row mb-5 animate-up" style="animation-delay: 0.2s;">
    <div class="col-lg-8 mx-auto">
        <div class="card inventory-card p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h5 class="fw-bold mb-0" style="color: var(--primary-green);">Engagement Analytics</h5>
                    <p class="text-muted small mb-0">Most read departments based on total asset views</p>
                </div>
                <i class="bi bi-graph-up-arrow fs-3" style="color: var(--accent-orange);"></i>
            </div>
            
            <div style="height: 300px;">
                <canvas id="deptChart"></canvas>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const ctx = document.getElementById('deptChart').getContext('2d');
    
    // Gradient effect for Bars
    const greenGradient = ctx.createLinearGradient(0, 0, 0, 400);
    greenGradient.addColorStop(0, '#1b3c33');
    greenGradient.addColorStop(1, '#2d6354');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($labels); ?>,
            datasets: [{
                label: 'Total Reads',
                data: <?php echo json_encode($data); ?>,
                backgroundColor: greenGradient,
                borderColor: '#1b3c33',
                borderWidth: 1,
                borderRadius: 10, // Modern Squircle bars
                hoverBackgroundColor: '#d46a3c' // Hover panna Orange-ah maarum
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { display: false },
                    ticks: { color: '#888' }
                },
                x: {
                    grid: { display: false },
                    ticks: { color: '#1b3c33', font: { weight: 'bold' } }
                }
            }
        }
    });
});
</script>

    <div class="card inventory-card p-4 mb-5 border-top border-4" style="border-top-color: var(--accent-orange) !important;">
        <form action="save_book_logic.php" method="POST" enctype="multipart/form-data">
            <div class="row g-4">
                <div class="col-md-4">
                    <label class="form-label">Asset Title</label>
                    <input type="text" name="title" class="form-control custom-input" placeholder="e.g. Advanced Java Programming" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Author Name</label>
                    <input type="text" name="author" class="form-control custom-input" placeholder="e.g. Herbert Schildt">
                </div>
                <div class="col-md-3">
    <label class="form-label">Department</label>
    <select name="department" class="form-select custom-input" required>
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
                <div class="col-md-2">
                    <label class="form-label">Category</label>
                    <select name="category" id="resType" class="form-select custom-input" onchange="toggleFields()">
                        <option value="Local PDF">Local PDF</option>
                        <option value="National Link">National Link</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Cover Photo</label>
                    <input type="file" name="cover_image" class="form-control custom-input" accept="image/*" required>
                </div>
                
                <div class="col-md-5">
                    <div id="pdfBox">
                        <label class="form-label">Upload PDF Document</label>
                        <input type="file" name="file_path" class="form-control custom-input" accept=".pdf">
                    </div>
                    <div id="urlBox" style="display:none;">
                        <label class="form-label">Source URL (NPTEL/External)</label>
                        <input type="url" name="source_url" class="form-control custom-input" placeholder="https://...">
                    </div>
                </div>

                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" name="upload_asset" class="btn btn-dl-save w-100">
                        <i class="bi bi-cloud-arrow-up-fill me-2"></i> Save to Inventory
                    </button>
                </div>
            </div>
        </form>
    </div>

    <div class="card inventory-card overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr class="small text-muted">
                            <th class="ps-4 py-3">BOOK / ASSET</th>
                            <th>DEPARTMENT</th>
                            <th>TYPE</th>
                            <th class="text-center">ENGAGEMENT</th>
                            <th class="text-center">ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center py-2">
                                    <img src="../uploads/covers/<?php echo $row['cover_path']; ?>" 
                                         class="book-cover-sq me-3" 
                                         onerror="this.src='https://placehold.co/100x140?text=No+Cover'">
                                    <div>
                                        <div class="fw-bold text-dark mb-0"><?php echo htmlspecialchars($row['title']); ?></div>
                                        <small class="text-muted">By <?php echo htmlspecialchars($row['author']); ?></small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="small fw-medium text-secondary"><?php echo $row['department']; ?></span>
                            </td>
                            <td>
                                <?php if($row['category'] == 'Local PDF'): ?>
                                    <span class="status-pill bg-danger-subtle text-danger">PDF DOCUMENT</span>
                                <?php else: ?>
                                    <span class="status-pill bg-primary-subtle text-primary">EXTERNAL LINK</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-3">
                                    <small class="text-muted"><i class="bi bi-eye-fill me-1"></i><?php echo $row['view_count']; ?></small>
<!--<small class="text-muted"><i class="bi bi-download me-1"></i><?php echo $row['download_count']; ?></small> -->
                                </div>
                            </td>
                            <td class="text-center">
                                <a href="delete_book.php?id=<?php echo $row['book_id']; ?>" 
                                   class="btn btn-sm btn-outline-danger rounded-circle p-2"
                                   onclick="return confirm('Remove this asset?')">
                                    <i class="bi bi-trash"></i>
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
function toggleFields() {
    var type = document.getElementById("resType").value;
    document.getElementById("pdfBox").style.display = (type === "Local PDF") ? "block" : "none";
    document.getElementById("urlBox").style.display = (type === "National Link") ? "block" : "none";
}
</script>

<?php include 'includes/admin_footer.php'; ?>