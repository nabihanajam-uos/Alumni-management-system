<?php
require_once dirname(__DIR__) . '/includes/layout_header.php';
require_once dirname(dirname(__DIR__)) . '/includes/db.php';
require_once dirname(dirname(__DIR__)) . '/includes/auth.php';
require_role('student');

$student_id = $_SESSION['user_id'];

// Fetch applications
$stmt = $pdo->prepare("
    SELECT ja.*, j.title, j.company, j.location 
    FROM job_applications ja 
    JOIN jobs j ON ja.job_id = j.id 
    WHERE ja.student_id = ? 
    ORDER BY ja.applied_at DESC
");
$stmt->execute([$student_id]);
$applications = $stmt->fetchAll();
?>

<div class="container-fluid py-4 fade-in">
    <div class="row mb-4 align-items-center">
        <div class="col-md-8">
            <h2 class="fw-bold mb-1"><i class="bi bi-briefcase text-primary me-2"></i>My Applications</h2>
            <p class="text-muted">Track the status of your submitted job applications.</p>
        </div>
        <div class="col-md-4 text-end">
            <a href="/universal/dashboard/jobs.php" class="btn btn-primary shadow-sm rounded-pill px-4">
                <i class="bi bi-search me-2"></i>Find More Jobs
            </a>
        </div>
    </div>

    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Job Title</th>
                            <th>Company</th>
                            <th>Location</th>
                            <th>Applied At</th>
                            <th class="text-center pe-4">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($applications) > 0): ?>
                            <?php foreach ($applications as $app): ?>
                                <tr>
                                    <td class="ps-4 fw-medium"><?php echo htmlspecialchars($app['title']); ?></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-building text-muted me-2"></i>
                                            <?php echo htmlspecialchars($app['company']); ?>
                                        </div>
                                    </td>
                                    <td><i class="bi bi-geo-alt text-muted me-1"></i><?php echo htmlspecialchars($app['location']); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($app['applied_at'])); ?></td>
                                    <td class="text-center pe-4">
                                        <?php if($app['status'] === 'applied'): ?>
                                            <span class="badge bg-secondary rounded-pill px-3 py-2">Applied</span>
                                        <?php elseif($app['status'] === 'reviewed'): ?>
                                            <span class="badge bg-info text-dark rounded-pill px-3 py-2">Reviewed</span>
                                        <?php elseif($app['status'] === 'accepted'): ?>
                                            <span class="badge bg-success rounded-pill px-3 py-2">Accepted</span>
                                        <?php elseif($app['status'] === 'rejected'): ?>
                                            <span class="badge bg-danger rounded-pill px-3 py-2">Rejected</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <i class="bi bi-folder2-open fs-1 text-muted mb-3 d-block"></i>
                                    You haven't applied to any jobs yet.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once dirname(__DIR__) . '/includes/layout_footer.php'; ?>
