<?php
require_once dirname(dirname(__DIR__)) . '/includes/auth.php';
require_role('admin');
require_once dirname(dirname(__DIR__)) . '/includes/db.php';

// Handle user approval/rejection
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && isset($_POST['user_id'])) {
    $action = $_POST['action'] === 'approve' ? 'approved' : 'rejected';
    $user_id = $_POST['user_id'];
    $stmt = $pdo->prepare("UPDATE users SET status = ? WHERE id = ?");
    $stmt->execute([$action, $user_id]);
    header("Location: /universal/dashboard/admin/dashboard.php?msg=User+updated");
    exit();
}

require_once dirname(__DIR__) . '/includes/layout_header.php';

// Fetch statistics
$stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'alumni'");
$total_alumni = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'student'");
$total_students = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM events");
$total_events = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM jobs");
$total_jobs = $stmt->fetchColumn();

// Fetch pending users
$stmt = $pdo->query("SELECT * FROM users WHERE status = 'pending' AND role != 'super_admin' ORDER BY created_at DESC LIMIT 5");
$pending_users = $stmt->fetchAll();
?>

<div class="fade-in">
    <div class="row mb-4 align-items-center">
        <div class="col-md-8">
            <h2 class="fw-bold"><i class="bi bi-speedometer2 text-primary me-2"></i>Admin Dashboard</h2>
            <p class="text-muted">Welcome back, monitor your system metrics and manage users here.</p>
        </div>
        <div class="col-md-4 text-end">
            <a href="/universal/dashboard/admin/manage_users.php" class="btn btn-outline-primary">Manage All Users</a>
        </div>
    </div>

    <!-- Stats Row -->
    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="card stat-card bg-primary h-100 shadow">
                <div class="card-body d-flex justify-content-between align-items-center p-4">
                    <div>
                        <h6 class="text-white-50 text-uppercase fw-bold mb-2">Total Alumni</h6>
                        <h2 class="mb-0 fw-bold"><?php echo $total_alumni; ?></h2>
                    </div>
                    <div class="icon"><i class="bi bi-mortarboard"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card bg-success h-100 shadow">
                <div class="card-body d-flex justify-content-between align-items-center p-4">
                    <div>
                        <h6 class="text-white-50 text-uppercase fw-bold mb-2">Total Students</h6>
                        <h2 class="mb-0 fw-bold"><?php echo $total_students; ?></h2>
                    </div>
                    <div class="icon"><i class="bi bi-book"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card bg-warning h-100 shadow">
                <div class="card-body d-flex justify-content-between align-items-center p-4">
                    <div>
                        <h6 class="text-white-50 text-uppercase fw-bold mb-2">Total Events</h6>
                        <h2 class="mb-0 fw-bold text-white"><?php echo $total_events; ?></h2>
                    </div>
                    <div class="icon text-white"><i class="bi bi-calendar-event"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card bg-info h-100 shadow">
                <div class="card-body d-flex justify-content-between align-items-center p-4">
                    <div>
                        <h6 class="text-white-50 text-uppercase fw-bold mb-2">Active Jobs</h6>
                        <h2 class="mb-0 fw-bold text-white"><?php echo $total_jobs; ?></h2>
                    </div>
                    <div class="icon text-white"><i class="bi bi-briefcase"></i></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pending Approvals -->
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
            <h5 class="fw-bold mb-0">Pending User Approvals</h5>
        </div>
        <div class="card-body p-4">
            <?php if (count($pending_users) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Applied At</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pending_users as $u): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-secondary bg-opacity-10 text-secondary rounded-circle d-flex align-items-center justify-content-center me-3"
                                                style="width: 40px; height: 40px;">
                                                <i class="bi bi-person"></i>
                                            </div>
                                            <div class="fw-medium"><?php echo htmlspecialchars($u['name']); ?></div>
                                        </div>
                                    </td>
                                    <td><?php echo htmlspecialchars($u['email']); ?></td>
                                    <td><span
                                            class="badge bg-<?php echo $u['role'] == 'alumni' ? 'primary' : 'success'; ?>"><?php echo ucfirst($u['role']); ?></span>
                                    </td>
                                    <td><?php echo date('M d, Y', strtotime($u['created_at'])); ?></td>
                                    <td class="text-end">
                                        <form method="POST" action="" class="d-inline">
                                            <input type="hidden" name="user_id" value="<?php echo $u['id']; ?>">
                                            <button type="submit" name="action" value="approve"
                                                class="btn btn-sm btn-success rounded-pill px-3 shadow-sm"><i
                                                    class="bi bi-check-lg"></i> Approve</button>
                                            <button type="submit" name="action" value="reject"
                                                class="btn btn-sm btn-danger rounded-pill px-3 shadow-sm"><i
                                                    class="bi bi-x-lg"></i> Reject</button>
                                        </form>
                                    </td>
                                </tr>
                                <?php
                            endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php
            else: ?>
                <div class="text-center py-4">
                    <i class="bi bi-check-circle text-success fs-1 mb-3 d-block"></i>
                    <p class="text-muted mb-0">All pending users have been processed. Great job!</p>
                </div>
                <?php
            endif; ?>
        </div>
    </div>
</div>

<?php include dirname(__DIR__) . '/includes/layout_footer.php'; ?>