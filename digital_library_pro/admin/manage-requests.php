<?php 
include 'includes/admin_header.php'; 
include '../config/db.php'; 

// Status Update Logic
if (isset($_GET['complete_id'])) {
    $id = $_GET['complete_id'];
    mysqli_query($conn, "UPDATE resource_requests SET status = 'completed' WHERE id = '$id'");
    echo "<script>window.location='manage-requests.php?msg=updated';</script>";
}

// Delete Logic
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    mysqli_query($conn, "DELETE FROM resource_requests WHERE id = '$id'");
    echo "<script>window.location='manage-requests.php?msg=deleted';</script>";
}

// Fetch Requests with Student Name
$query = "SELECT rr.*, u.username, u.full_name 
          FROM resource_requests rr 
          JOIN users u ON rr.student_id = u.id 
          ORDER BY rr.requested_at DESC";
$requests = mysqli_query($conn, $query);
?>

<div class="container-fluid px-4 py-4">
    <div class="row mb-4 animate-up">
        <div class="col-md-6">
            <h2 class="fw-bold" style="color: var(--primary-green);">Resource Requests</h2>
            <p class="text-muted small">Manage books or resources requested by students.</p>
        </div>
    </div>

    <div class="card border-0 shadow-sm p-4 rounded-4 animate-up" style="animation-delay: 0.2s;">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="bg-light">
                    <tr class="small text-muted">
                        <th class="ps-3 py-3">STUDENT</th>
                        <th class="py-3">REQUESTED RESOURCE</th>
                        <th class="py-3">DEPARTMENT</th>
                        <th class="py-3">DATE</th>
                        <th class="py-3 text-center">STATUS</th>
                        <th class="py-3 text-end pe-3">ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($requests) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($requests)): ?>
                        <tr>
                            <td class="ps-3">
                                <div class="fw-bold text-dark"><?php echo htmlspecialchars($row['full_name'] ?: $row['username']); ?></div>
                                <span class="text-muted small">@<?php echo $row['username']; ?></span>
                            </td>
                            <td>
                                <div class="p-2 px-3 rounded-3 bg-light d-inline-block border">
                                    <i class="bi bi-journal-text me-2 text-warning"></i>
                                    <strong><?php echo htmlspecialchars($row['book_title']); ?></strong>
                                </div>
                            </td>
                            <td><span class="badge bg-soft-green text-dark px-3"><?php echo $row['department']; ?></span></td>
                            <td class="text-muted small"><?php echo date('d M, Y', strtotime($row['requested_at'])); ?></td>
                            <td class="text-center">
                                <?php if($row['status'] == 'pending'): ?>
                                    <span class="badge rounded-pill bg-warning-subtle text-warning px-3 py-2">Pending</span>
                                <?php else: ?>
                                    <span class="badge rounded-pill bg-success-subtle text-success px-3 py-2">Completed</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end pe-3">
                                <?php if($row['status'] == 'pending'): ?>
                                    <a href="?complete_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-success rounded-pill px-3 shadow-sm me-1">
                                        <i class="bi bi-check-lg"></i>
                                    </a>
                                <?php endif; ?>
                                <button onclick="confirmDelete(<?php echo $row['id']; ?>)" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="6" class="text-center py-5 text-muted">No requests found yet.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
// Confirm Delete with SweetAlert
function confirmDelete(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: "Do you want to Delete the request ?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#1b3c33',
        confirmButtonText: 'Yes, Delete!'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = `manage-requests.php?delete_id=${id}`;
        }
    })
}

// Success Alerts
const urlParams = new URLSearchParams(window.location.search);
if (urlParams.get('msg') === 'updated') {
    Swal.fire('Completed!', 'Request status has been updated.', 'success');
}
if (urlParams.get('msg') === 'deleted') {
    Swal.fire('Deleted!', 'Request has been removed.', 'success');
}
</script>

<?php include 'includes/admin_footer.php'; ?>