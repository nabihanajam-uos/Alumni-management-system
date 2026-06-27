<?php
require_once dirname(__DIR__) . '/includes/layout_header.php';
require_once dirname(dirname(__DIR__)) . '/includes/auth.php';
require_role('admin');

$success = '';

// Handle Deletion
if (isset($_GET['delete_id'])) {
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ? AND role NOT IN ('admin', 'super_admin')");
    if ($stmt->execute([$_GET['delete_id']])) {
        $success = "User deleted successfully.";
    }
}

// Handle Status Change
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'update_status') {
    $user_id = $_POST['user_id'];
    $status = $_POST['status'];
    $stmt = $pdo->prepare("UPDATE users SET status = ? WHERE id = ?");
    $stmt->execute([$status, $user_id]);
    $success = "User status updated.";
}

// Fetch all users
$stmt = $pdo->query("SELECT * FROM users ORDER BY created_at DESC");
$users = $stmt->fetchAll();
?>

<div class="fade-in">
    <div class="row mb-4">
        <div class="col-md-12">
            <h2 class="fw-bold"><i class="bi bi-people-fill text-primary me-2"></i>Manage All Users</h2>
            <p class="text-muted">View, approve, reject, or remove platform users.</p>
        </div>
    </div>

    <?php if ($success): ?>
        <div class="alert alert-success"><i class="bi bi-check-circle-fill me-2"></i><?php echo $success; ?></div>
        <?php
    endif; ?>

    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Reg. Date</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $u): ?>
                            <tr>
                                <td class="ps-4 fw-medium"><?php echo htmlspecialchars($u['name']); ?></td>
                                <td><?php echo htmlspecialchars($u['email']); ?></td>
                                <td><span
                                        class="badge bg-<?php echo $u['role'] == 'alumni' ? 'primary' : ($u['role'] == 'student' ? 'success' : 'dark'); ?>"><?php echo ucfirst($u['role']); ?></span>
                                </td>
                                <td>
                                    <?php
                                    $sbadge = 'warning';
                                    if ($u['status'] == 'approved')
                                        $sbadge = 'success';
                                    if ($u['status'] == 'rejected')
                                        $sbadge = 'danger';
                                    ?>
                                    <span
                                        class="badge bg-<?php echo $sbadge; ?>"><?php echo ucfirst($u['status']); ?></span>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($u['created_at'])); ?></td>
                                <td class="text-end pe-4">
                                    <?php if (!in_array($u['role'], ['admin', 'super_admin'])): ?>
                                        <form method="POST" action="" class="d-inline me-1">
                                            <input type="hidden" name="action" value="update_status">
                                            <input type="hidden" name="user_id" value="<?php echo $u['id']; ?>">
                                            <select name="status" class="form-select form-select-sm d-inline-block w-auto"
                                                onchange="this.form.submit()">
                                                <option value="pending" <?php echo $u['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                                <option value="approved" <?php echo $u['status'] == 'approved' ? 'selected' : ''; ?>>Approved</option>
                                                <option value="rejected" <?php echo $u['status'] == 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                                            </select>
                                        </form>
                                        <a href="?delete_id=<?php echo $u['id']; ?>" class="btn btn-sm btn-outline-danger"
                                            onclick="return confirm('Delete this user completely?');"><i
                                                class="bi bi-trash"></i></a>
                                        <?php
                                    else: ?>
                                        <span class="text-muted small">System Admin</span>
                                        <?php
                                    endif; ?>
                                </td>
                            </tr>
                            <?php
                        endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include dirname(__DIR__) . '/includes/layout_footer.php'; ?>