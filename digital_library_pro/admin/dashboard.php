<?php 
include 'includes/admin_header.php'; 
include '../config/db.php';          

// 1. Total Digital Assets
$total_res = mysqli_query($conn, "SELECT COUNT(book_id) as total FROM books");
$total_books = mysqli_fetch_assoc($total_res)['total'] ?? 0;

// 2. Total Views
$views_res = mysqli_query($conn, "SELECT SUM(view_count) as total FROM books");
$total_views = mysqli_fetch_assoc($views_res)['total'] ?? 0;

// 3. Total Downloads
$dl_res = mysqli_query($conn, "SELECT SUM(download_count) as total FROM books");
$total_downloads = mysqli_fetch_assoc($dl_res)['total'] ?? 0;

// 4. Recent Uploads Logic
$recent_query = "SELECT * FROM books ORDER BY uploaded_at DESC LIMIT 5";
$recent_res = mysqli_query($conn, $recent_query);

// 5. New Resource Requests (Pending)
$req_query = "SELECT COUNT(id) as total FROM resource_requests WHERE status = 'pending'";
$req_res = mysqli_query($conn, $req_query);
$pending_requests = mysqli_fetch_assoc($req_res)['total'] ?? 0;
?>

<style>
    :root {
        --primary-green: #1b3c33;
        --accent-orange: #d46a3c;
    }

    .stat-card {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);      
        border: none;
        border-radius: 20px;
        background: #ffffff;
    }
    .stat-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.08) !important;
    }
    .icon-box {
        width: 55px; height: 55px;
        display: flex; align-items: center; justify-content: center;
        border-radius: 15px; font-size: 1.4rem;
    }
    .bg-soft-green { background: rgba(27, 60, 51, 0.1); color: var(--primary-green); }
    .bg-soft-orange { background: rgba(212, 106, 60, 0.1); color: var(--accent-orange); }
    .bg-soft-blue { background: rgba(13, 110, 253, 0.1); color: #0d6efd; }
    
    .animate-up { animation: fadeInUp 0.6s ease-out forwards; opacity: 0; }
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<div class="container-fluid px-4 py-4">
    <div class="row mb-4 animate-up">
        <div class="col-md-8">
            <h2 class="fw-bold" style="color: var(--primary-green);">Dashboard Overview</h2>
            <p class="text-muted small">Tracking Digital Library Usage & Assets.</p>
        </div>
        <div class="col-md-4 text-md-end pt-2">
            <span class="badge bg-white shadow-sm text-dark p-2 px-3 rounded-pill border">
                <i class="bi bi-clock-history me-2" style="color: var(--accent-orange);"></i> 
                Last Updated: <?php echo date('h:i A'); ?>
            </span>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-12 col-md-3 animate-up" style="animation-delay: 0.1s;">
            <div class="card stat-card shadow-sm p-4 h-100">
                <div class="d-flex align-items-center">
                    <div class="icon-box bg-soft-green"><i class="bi bi-folder2-open"></i></div>
                    <div class="ms-4">
                        <h3 class="fw-bold mb-0 text-dark counter" data-target="<?php echo $total_books; ?>">0</h3>
                        <p class="text-muted small mb-0 fw-medium">Digital Resources</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-3 animate-up" style="animation-delay: 0.2s;">
            <div class="card stat-card shadow-sm p-4 h-100">
                <div class="d-flex align-items-center">
                    <div class="icon-box bg-soft-orange"><i class="bi bi-eye"></i></div>
                    <div class="ms-4">
                        <h3 class="fw-bold mb-0 text-dark counter" data-target="<?php echo $total_views; ?>">0</h3>
                        <p class="text-muted small mb-0 fw-medium">Total Views</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-3 animate-up" style="animation-delay: 0.3s;">
            <div class="card stat-card shadow-sm p-4 h-100">
                <div class="d-flex align-items-center">
                    <div class="icon-box bg-soft-blue"><i class="bi bi-cloud-arrow-down"></i></div>
                    <div class="ms-4">
                        <h3 class="fw-bold mb-0 text-dark counter" data-target="<?php echo $total_downloads; ?>">0</h3>
                        <p class="text-muted small mb-0 fw-medium">Total Downloads</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-3 animate-up" style="animation-delay: 0.4s;">
            <div class="card stat-card shadow-sm p-4 h-100 border-start border-warning border-4">
                <div class="d-flex align-items-center">
                    <div class="icon-box" style="background: rgba(255, 193, 7, 0.1); color: #ffc107;">
                        <i class="bi bi-chat-left-dots"></i>
                    </div>
                    <div class="ms-3">
                        <h3 class="fw-bold mb-0 text-dark counter" data-target="<?php echo $pending_requests; ?>">0</h3>
                        <p class="text-muted small mb-0 fw-medium">New Requests</p>
                    </div>
                </div>
                <?php if($pending_requests > 0): ?>
                    <a href="manage-requests.php" class="stretched-link"></a>
                <?php endif; ?>
            </div>
        </div>

    </div>

    <div class="row g-4">
        <div class="col-12 animate-up" style="animation-delay: 0.4s;">
            <div class="card border-0 shadow-sm p-4 rounded-4">
                <div class="d-flex justify-content-between align-items-center mb-4 px-2">
                    <h5 class="fw-bold mb-0" style="color: var(--primary-green);">Recently Added Resources</h5>
                    <a href="manage-books.php" class="btn btn-sm px-4 text-white rounded-pill shadow-sm" style="background-color: var(--accent-orange);">View All</a>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="bg-light">
                            <tr class="small text-muted">
                                <th class="ps-3 py-3">TITLE</th>
                                <th class="py-3">TYPE</th>
                                <th class="py-3">DEPARTMENT</th>
                                <th class="py-3 text-center">VIEWS</th>
                                <th class="py-3">UPLOADED DATE</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(mysqli_num_rows($recent_res) > 0): ?>
                                <?php while($row = mysqli_fetch_assoc($recent_res)): ?>
                                <tr>
                                    <td class="ps-3 py-3">
                                        <div class="fw-bold text-dark"><?php echo htmlspecialchars($row['title']); ?></div>
                                        <span class="text-muted" style="font-size: 11px;">ID: #<?php echo $row['book_id']; ?></span>
                                    </td>
                                    <td>
                                        <?php if($row['category'] == 'Local PDF'): ?>
                                            <span class="badge bg-danger-subtle text-danger rounded-pill px-3 py-2">
                                                <i class="bi bi-file-earmark-pdf me-1"></i> PDF
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-info-subtle text-info rounded-pill px-3 py-2">
                                                <i class="bi bi-link-45deg me-1"></i> External
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td><span class="text-secondary small"><?php echo $row['department']; ?></span></td>
                                    <td class="text-center fw-bold text-primary"><?php echo number_format($row['view_count']); ?></td>
                                    <td class="text-muted small">
                                        <?php echo date('d M, Y', strtotime($row['uploaded_at'])); ?>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="5" class="text-center py-5 text-muted">No resources found.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", () => {
    const counters = document.querySelectorAll('.counter');
    counters.forEach(counter => {
        const updateCount = () => {
            const target = +counter.getAttribute('data-target');
            const count = +counter.innerText;
            const speed = target > 500 ? 50 : 20; // Fast for large numbers
            const inc = target / speed;

            if (count < target) {
                counter.innerText = Math.ceil(count + (inc > 0 ? inc : 1));
                setTimeout(updateCount, 25);
            } else {
                counter.innerText = target;
            }
        };
        updateCount();
    });
});
</script>

<?php include 'includes/admin_footer.php'; ?>