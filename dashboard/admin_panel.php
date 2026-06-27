<?php
require_once 'includes/layout_header.php';

// Allow only admins
if ($role !== 'super_admin' && $role !== 'admin') {
    echo '<div class="alert alert-danger m-4">Access Denied. You do not have permission to view this page.</div>';
    require_once 'includes/layout_header.php';
    exit;
}

$successMsg = '';
$errorMsg = '';

// Handle Administrative Actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user_action'])) {
    $targetUserId = $_POST['target_user_id'];
    $action = $_POST['user_action'];

    if ($action === 'approve' || $action === 'reject') {
        $newStatus = ($action === 'approve') ? 'approved' : 'rejected';
        try {
            $stmt = $pdo->prepare("UPDATE users SET status = ? WHERE id = ?");
            $stmt->execute([$newStatus, $targetUserId]);
            $successMsg = "User successfully " . ($action === 'approve' ? 'approved' : 'rejected') . ".";
        } catch (Exception $e) {
            $errorMsg = "Action failed: " . $e->getMessage();
        }
    } elseif ($action === 'delete') {
        try {
            $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
            $stmt->execute([$targetUserId]);
            $successMsg = "User successfully deleted.";
        } catch (Exception $e) {
            $errorMsg = "Error deleting user: " . $e->getMessage();
        }
    } elseif ($action === 'edit') {
        $name = $_POST['edit_name'];
        $email = $_POST['edit_email'];
        $role = $_POST['edit_role'];
        $status = $_POST['edit_status'];
        try {
            $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ?, role = ?, status = ? WHERE id = ?");
            $stmt->execute([$name, $email, $role, $status, $targetUserId]);
            $successMsg = "User details updated successfully.";
        } catch (Exception $e) {
            $errorMsg = "Error updating user: " . $e->getMessage();
        }
    }
}

// Fetch Real Stats
$totalAlumni = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'alumni' AND status = 'approved'")->fetchColumn();
$activeStudents = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'student'")->fetchColumn();
$pendingApprovalsCount = $pdo->query("SELECT COUNT(*) FROM users WHERE status = 'pending'")->fetchColumn();
$totalJobs = $pdo->query("SELECT COUNT(*) FROM jobs")->fetchColumn();
$totalEvents = $pdo->query("SELECT COUNT(*) FROM events")->fetchColumn();

// Donation Stats
$totalDonations = $pdo->query("SELECT SUM(amount) FROM donations WHERE status = 'completed'")->fetchColumn() ?: 0.00;
?>

<div class="container-fluid py-4 fade-in">
    <?php if ($successMsg): ?>
        <div class="alert alert-success alert-dismissible fade show rounded-4 shadow-sm border-0 mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> <?php echo $successMsg; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row mb-4 align-items-center">
        <div class="col-md-8">
            <h2 class="fw-bold mb-1 text-dark">Admin Control Center</h2>
            <p class="text-muted">Manage the community, approve registrations, and monitor system growth.</p>
        </div>
        <div class="col-md-4 text-end">
            <button class="btn btn-primary rounded-pill px-4 shadow-sm"><i class="bi bi-download me-2"></i>Export System
                Audit</button>
        </div>
    </div>

    <!-- Stats Cards Row 1 -->
    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-sm-6">
            <div class="card shadow-sm border-0 h-100 bg-primary text-white bg-gradient">
                <div class="card-body p-4 d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-white-50 text-uppercase fw-bold mb-2 small">Total Alumni</h6>
                        <h2 class="mb-0 fw-bold"><?php echo number_format($totalAlumni); ?></h2>
                    </div>
                    <div class="bg-white bg-opacity-25 rounded-circle d-flex align-items-center justify-content-center"
                        style="width: 50px; height: 50px;">
                        <i class="bi bi-mortarboard fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="card shadow-sm border-0 h-100 bg-success text-white bg-gradient">
                <div class="card-body p-4 d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-white-50 text-uppercase fw-bold mb-2 small">Active Students</h6>
                        <h2 class="mb-0 fw-bold"><?php echo number_format($activeStudents); ?></h2>
                    </div>
                    <div class="bg-white bg-opacity-25 rounded-circle d-flex align-items-center justify-content-center"
                        style="width: 50px; height: 50px;">
                        <i class="bi bi-book fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="card shadow-sm border-0 h-100 bg-warning text-white bg-gradient">
                <div class="card-body p-4 d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-white-50 text-uppercase fw-bold mb-2 small">Pending Approvals</h6>
                        <h2 class="mb-0 fw-bold"><?php echo number_format($pendingApprovalsCount); ?></h2>
                    </div>
                    <div class="bg-white bg-opacity-25 rounded-circle d-flex align-items-center justify-content-center"
                        style="width: 50px; height: 50px;">
                        <i class="bi bi-person-plus fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="card shadow-sm border-0 h-100 bg-info text-white bg-gradient">
                <div class="card-body p-4 d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-white-50 text-uppercase fw-bold mb-2 small">Total Donations</h6>
                        <h2 class="mb-0 fw-bold">
                            $<?php echo ($totalDonations >= 1000) ? number_format($totalDonations / 1000, 1) . 'K' : number_format($totalDonations, 0); ?>
                        </h2>
                    </div>
                    <div class="bg-white bg-opacity-25 rounded-circle d-flex align-items-center justify-content-center"
                        style="width: 50px; height: 50px;">
                        <i class="bi bi-cash-coin fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards Row 2 (Added as requested) -->
    <div class="row g-4 mb-5">
        <div class="col-xl-4 col-md-6">
            <div class="card shadow-sm border-0 bg-white">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="flex-shrink-0 bg-purple bg-opacity-10 text-purple rounded-4 p-3 me-3">
                        <i class="bi bi-briefcase fs-3"></i>
                    </div>
                    <div>
                        <h6 class="text-muted text-uppercase fw-bold mb-1 small">Jobs Posted</h6>
                        <h3 class="mb-0 fw-bold text-dark"><?php echo number_format($totalJobs); ?></h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-md-6">
            <div class="card shadow-sm border-0 bg-white">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="flex-shrink-0 bg-danger bg-opacity-10 text-danger rounded-4 p-3 me-3">
                        <i class="bi bi-calendar-event fs-3"></i>
                    </div>
                    <div>
                        <h6 class="text-muted text-uppercase fw-bold mb-1 small">Total Events</h6>
                        <h3 class="mb-0 fw-bold text-dark"><?php echo number_format($totalEvents); ?></h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-md-12">
            <div class="card shadow-sm border-0 bg-white">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="flex-shrink-0 bg-success bg-opacity-10 text-success rounded-4 p-3 me-3">
                        <i class="bi bi-graph-up-arrow fs-3"></i>
                    </div>
                    <div>
                        <h6 class="text-muted text-uppercase fw-bold mb-1 small">Live Campaigns</h6>
                        <h3 class="mb-0 fw-bold text-dark">
                            <?php echo $pdo->query("SELECT COUNT(*) FROM fundraising_campaigns WHERE status = 'active'")->fetchColumn(); ?>
                        </h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Management Dashboard -->
    <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
        <div class="card-header bg-white border-bottom-0 pt-4 px-4">
            <ul class="nav nav-pills" id="adminTabs" role="tablist">
                <li class="nav-item me-2">
                    <button class="nav-link active rounded-pill fw-medium px-4" data-bs-toggle="pill"
                        data-bs-target="#alumni" type="button">Approved Alumni</button>
                </li>
                <li class="nav-item me-2">
                    <button class="nav-link rounded-pill fw-medium px-4 position-relative" data-bs-toggle="pill"
                        data-bs-target="#approvals" type="button">
                        Pending Approvals
                        <?php if ($pendingApprovalsCount > 0): ?>
                            <span
                                class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger border border-light"><?php echo $pendingApprovalsCount; ?></span>
                        <?php endif; ?>
                    </button>
                </li>
                <li class="nav-item me-2">
                    <button class="nav-link rounded-pill fw-medium px-4" data-bs-toggle="pill" data-bs-target="#reports"
                        type="button">Analytics</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link rounded-pill fw-medium px-4" data-bs-toggle="pill" data-bs-target="#event_applications"
                        type="button">Event Applications</button>
                </li>
            </ul>
        </div>
        <div class="card-body p-4">
            <div class="tab-content">

                <!-- Manage Alumni Tab -->
                <div class="tab-pane fade show active" id="alumni">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Alumni</th>
                                    <th>Batch / Dept</th>
                                    <th>Work / Company</th>
                                    <th>Registered</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $alumniList = $pdo->query("SELECT * FROM users WHERE role = 'alumni' AND status = 'approved' ORDER BY created_at DESC")->fetchAll();
                                foreach ($alumniList as $user):
                                    $u_avatar = "https://ui-avatars.com/api/?name=" . urlencode($user['name']) . "&background=random";
                                    ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="<?php echo $user['profile_photo'] ?: $u_avatar; ?>"
                                                    class="rounded-circle me-3" width="40" height="40"
                                                    style="object-fit: cover;">
                                                <div>
                                                    <div class="fw-bold"><?php echo htmlspecialchars($user['name']); ?>
                                                    </div>
                                                    <div class="small text-muted">
                                                        <?php echo htmlspecialchars($user['email']); ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="fw-medium text-dark">
                                                <?php echo htmlspecialchars($user['batch_year'] ?: 'N/A'); ?></div>
                                            <div class="small text-muted">
                                                <?php echo htmlspecialchars($user['department'] ?: 'N/A'); ?></div>
                                        </td>
                                        <td>
                                            <div class="fw-medium text-dark">
                                                <?php echo htmlspecialchars($user['designation'] ?: 'N/A'); ?></div>
                                            <div class="small text-muted">
                                                <?php echo htmlspecialchars($user['company'] ?: 'N/A'); ?></div>
                                        </td>
                                        <td><small
                                                class="text-muted"><?php echo date('M d, Y', strtotime($user['created_at'])); ?></small>
                                        </td>
                                        <td class="text-end">
                                            <button class="btn btn-sm btn-light text-primary border rounded-3" 
                                                    data-bs-toggle="modal" data-bs-target="#editUserModal"
                                                    data-id="<?php echo $user['id']; ?>"
                                                    data-name="<?php echo htmlspecialchars($user['name']); ?>"
                                                    data-email="<?php echo htmlspecialchars($user['email']); ?>"
                                                    data-role="<?php echo htmlspecialchars($user['role']); ?>"
                                                    data-status="<?php echo htmlspecialchars($user['status']); ?>">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            
                                            <form method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this user? This action cannot be undone.');">
                                                <input type="hidden" name="target_user_id" value="<?php echo $user['id']; ?>">
                                                <button type="submit" name="user_action" value="delete" class="btn btn-sm btn-light text-danger border rounded-3 ms-1">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (empty($alumniList)): ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">No approved alumni found.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Approvals Tab (Functional) -->
                <div class="tab-pane fade" id="approvals">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Applicant</th>
                                    <th>Role</th>
                                    <th>Graduation Year</th>
                                    <th>Applied Date</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $pendingList = $pdo->query("SELECT * FROM users WHERE status = 'pending' ORDER BY created_at DESC")->fetchAll();
                                foreach ($pendingList as $user):
                                    $u_avatar = "https://ui-avatars.com/api/?name=" . urlencode($user['name']) . "&background=0d6efd&color=fff";
                                    ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center me-3"
                                                    style="width: 40px; height: 40px;">
                                                    <i class="bi bi-person"></i>
                                                </div>
                                                <div>
                                                    <div class="fw-bold"><?php echo htmlspecialchars($user['name']); ?>
                                                    </div>
                                                    <div class="small text-muted">
                                                        <?php echo htmlspecialchars($user['email']); ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td><span
                                                class="badge bg-soft-primary text-primary border border-primary border-opacity-25 px-3 rounded-pill"><?php echo ucfirst($user['role']); ?></span>
                                        </td>
                                        <td><span
                                                class="fw-bold"><?php echo htmlspecialchars($user['batch_year'] ?: 'N/A'); ?></span>
                                        </td>
                                        <td><small
                                                class="text-muted"><?php echo date('M d, Y', strtotime($user['created_at'])); ?></small>
                                        </td>
                                        <td class="text-end">
                                            <form method="POST" class="d-inline">
                                                <input type="hidden" name="target_user_id"
                                                    value="<?php echo $user['id']; ?>">
                                                <button type="submit" name="user_action" value="approve"
                                                    class="btn btn-sm btn-success rounded-pill px-4 shadow-sm me-1">
                                                    <i class="bi bi-check-lg me-1"></i> Approve
                                                </button>
                                                <button type="submit" name="user_action" value="reject"
                                                    class="btn btn-sm btn-danger rounded-pill px-4 shadow-sm">
                                                    <i class="bi bi-x-lg me-1"></i> Reject
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (empty($pendingList)): ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-5 text-muted">🎉 Great! No pending approvals
                                            at the moment.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Event Applications Tab -->
                <div class="tab-pane fade" id="event_applications">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Applicant</th>
                                    <th>Event</th>
                                    <th>Special Requirements / Message</th>
                                    <th>Applied Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $eventApps = $pdo->query("SELECT er.*, u.name as user_name, u.email as user_email, u.profile_photo, e.title as event_title 
                                                          FROM event_registrations er 
                                                          JOIN users u ON er.user_id = u.id 
                                                          JOIN events e ON er.event_id = e.id 
                                                          ORDER BY er.registered_at DESC")->fetchAll();
                                foreach ($eventApps as $app):
                                    $u_avatar = "https://ui-avatars.com/api/?name=" . urlencode($app['user_name']) . "&background=random";
                                    ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="<?php echo $app['profile_photo'] ?: $u_avatar; ?>"
                                                    class="rounded-circle me-3" width="40" height="40"
                                                    style="object-fit: cover;">
                                                <div>
                                                    <div class="fw-bold"><?php echo htmlspecialchars($app['user_name']); ?></div>
                                                    <div class="small text-muted"><?php echo htmlspecialchars($app['user_email']); ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td><span class="fw-medium text-dark"><?php echo htmlspecialchars($app['event_title']); ?></span></td>
                                        <td>
                                            <p class="mb-0 text-muted small" style="max-width: 300px; white-space: normal;">
                                                <?php echo htmlspecialchars($app['special_requirements'] ?: 'No special requirements provided.'); ?>
                                            </p>
                                        </td>
                                        <td><small class="text-muted"><?php echo date('M d, Y', strtotime($app['registered_at'])); ?></small></td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (empty($eventApps)): ?>
                                    <tr>
                                        <td colspan="4" class="text-center py-5 text-muted">No event applications found.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Reports/Analytics Placeholder -->
                <div class="tab-pane fade" id="reports">
                    <div class="row g-4">
                        <div class="col-md-12 text-center py-5">
                            <i class="bi bi-bar-chart-line display-1 text-primary opacity-25 mb-4"></i>
                            <h4 class="fw-bold">Intelligent Insights Coming Soon</h4>
                            <p class="text-muted">We are building an advanced analytics engine to track community
                                engagement and fundraising trends.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-purple {
        background-color: #6f42c1;
    }

    .text-purple {
        color: #6f42c1;
    }

    .bg-soft-primary {
        background-color: rgba(13, 110, 253, 0.1);
    }

    .fade-in {
        animation: fadeIn 0.4s ease-in;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .card:hover {
        transform: translateY(-3px);
        transition: transform 0.3s ease;
    }
</style>

<!-- Edit User Modal -->
<div class="modal fade" id="editUserModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" class="modal-content border-0 shadow rounded-4">
            <div class="modal-header border-bottom-0 pb-0 p-4">
                <h5 class="modal-title fw-bold">Edit User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <input type="hidden" name="user_action" value="edit">
                <input type="hidden" name="target_user_id" id="edit_user_id">
                
                <div class="mb-3">
                    <label class="form-label fw-medium small">Full Name</label>
                    <input type="text" name="edit_name" id="edit_user_name" class="form-control rounded-3" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-medium small">Email Address</label>
                    <input type="email" name="edit_email" id="edit_user_email" class="form-control rounded-3" required>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-medium small">Role</label>
                        <select name="edit_role" id="edit_user_role" class="form-select rounded-3" required>
                            <option value="student">Student</option>
                            <option value="alumni">Alumni</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-medium small">Status</label>
                        <select name="edit_status" id="edit_user_status" class="form-select rounded-3" required>
                            <option value="pending">Pending</option>
                            <option value="approved">Approved</option>
                            <option value="rejected">Rejected</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-top-0 bg-light rounded-bottom-4 p-4">
                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var editModal = document.getElementById('editUserModal');
    if (editModal) {
        editModal.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget;
            document.getElementById('edit_user_id').value = button.getAttribute('data-id');
            document.getElementById('edit_user_name').value = button.getAttribute('data-name');
            document.getElementById('edit_user_email').value = button.getAttribute('data-email');
            document.getElementById('edit_user_role').value = button.getAttribute('data-role');
            document.getElementById('edit_user_status').value = button.getAttribute('data-status');
        });
    }
});
</script>

<?php require_once 'includes/layout_footer.php'; ?>