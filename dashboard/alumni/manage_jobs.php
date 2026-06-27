<?php
require_once dirname(__DIR__) . '/includes/layout_header.php';
require_once dirname(dirname(__DIR__)) . '/includes/auth.php';
require_role('alumni');

$success = '';
$error = '';
$user_id = $_SESSION['user_id'];

// Handle Deletion
if (isset($_GET['delete_id'])) {
    $stmt = $pdo->prepare("DELETE FROM jobs WHERE id = ? AND posted_by = ?");
    if ($stmt->execute([$_GET['delete_id'], $user_id])) {
        $success = "Job posting deleted successfully.";
    }
}

// Handle Creation
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'create') {
    $title = $_POST['title'] ?? '';
    $company = $_POST['company'] ?? '';
    $location = $_POST['location'] ?? '';
    $description = $_POST['description'] ?? '';
    $requirements = $_POST['requirements'] ?? '';

    if (empty($title) || empty($company) || empty($location)) {
        $error = "Title, Company, and Location are required.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO jobs (title, description, company, location, requirements, posted_by) VALUES (?, ?, ?, ?, ?, ?)");
        if ($stmt->execute([$title, $description, $company, $location, $requirements, $user_id])) {
            $success = "Job posted successfully.";
        } else {
            $error = "Error posting job.";
        }
    }
}

// Handle Application Status Update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'update_status') {
    $application_id = $_POST['application_id'];
    $status = $_POST['status'];
    // Verify ownership
    $stmt = $pdo->prepare("SELECT j.posted_by FROM job_applications ja JOIN jobs j ON ja.job_id = j.id WHERE ja.id = ?");
    $stmt->execute([$application_id]);
    $job_owner = $stmt->fetchColumn();

    if ($job_owner == $user_id) {
        $stmt = $pdo->prepare("UPDATE job_applications SET status = ? WHERE id = ?");
        $stmt->execute([$status, $application_id]);
        $success = "Application status updated.";
    }
}

// Fetch all jobs posted by this alumni
$stmt = $pdo->prepare("SELECT * FROM jobs WHERE posted_by = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$jobs = $stmt->fetchAll();
?>

<div class="fade-in">
    <div class="row mb-4 align-items-center">
        <div class="col-md-8">
            <h2 class="fw-bold"><i class="bi bi-briefcase-fill text-primary me-2"></i>My Job Postings</h2>
            <p class="text-muted">Manage the opportunities you've shared with the university network.</p>
        </div>
        <div class="col-md-4 text-end">
            <button class="btn btn-primary shadow-sm rounded-pill px-4" data-bs-toggle="modal"
                data-bs-target="#createJobModal">
                <i class="bi bi-plus-lg me-1"></i> Post a Job
            </button>
        </div>
    </div>

    <?php if ($success): ?>
        <div class="alert alert-success dismissible"><i class="bi bi-check-circle-fill me-2"></i><?php echo $success; ?>
        </div>
        <?php
    endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-danger"><i class="bi bi-exclamation-triangle-fill me-2"></i><?php echo $error; ?></div>
        <?php
    endif; ?>

    <div class="row g-4">
        <?php if (count($jobs) > 0): ?>
            <div class="col-12">
                <div class="accordion shadow-sm rounded-4" id="jobsAccordion">
                    <?php foreach ($jobs as $index => $job): ?>
                        <div class="accordion-item border-0 border-bottom mb-2 rounded-3 overflow-hidden">
                            <h2 class="accordion-header" id="heading<?php echo $job['id']; ?>">
                                <button
                                    class="accordion-button <?php echo $index === 0 ? '' : 'collapsed'; ?> fw-bold d-flex justify-content-between text-dark"
                                    style="background-color: #f8f9fa;" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapse<?php echo $job['id']; ?>">
                                    <span class="text-primary me-3"><?php echo htmlspecialchars($job['title']); ?></span>
                                    <small class="text-muted fw-normal me-auto"><i
                                            class="bi bi-building me-1"></i><?php echo htmlspecialchars($job['company']); ?></small>
                                </button>
                            </h2>
                            <div id="collapse<?php echo $job['id']; ?>"
                                class="accordion-collapse collapse <?php echo $index === 0 ? 'show' : ''; ?>"
                                data-bs-parent="#jobsAccordion">
                                <div class="accordion-body p-4 border-top">
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <div>
                                            <p class="mb-1"><i
                                                    class="bi bi-geo-alt text-danger me-2"></i><?php echo htmlspecialchars($job['location']); ?>
                                            </p>
                                            <p class="mb-0 text-muted small"><i class="bi bi-clock me-2"></i>Posted on:
                                                <?php echo date('M d, Y', strtotime($job['created_at'])); ?></p>
                                        </div>
                                        <a href="?delete_id=<?php echo $job['id']; ?>"
                                            class="btn btn-sm btn-outline-danger px-3 rounded-pill"
                                            onclick="return confirm('Delete this job?');">
                                            <i class="bi bi-trash"></i> Delete
                                        </a>
                                    </div>
                                    <hr>

                                    <h5 class="fw-bold fs-6">Description</h5>
                                    <p class="text-muted small"><?php echo nl2br(htmlspecialchars($job['description'])); ?></p>

                                    <h5 class="fw-bold fs-6 mt-4">Requirements</h5>
                                    <p class="text-muted small mb-4">
                                        <?php echo nl2br(htmlspecialchars($job['requirements'])); ?></p>

                                    <!-- Applications Section -->
                                    <div class="bg-light p-3 rounded-3 mt-4 border border-1 border-light">
                                        <h6 class="fw-bold text-dark mb-3"><i
                                                class="bi bi-person-lines-fill me-2 text-primary"></i>Applications Received</h6>
                                        <?php
                                        // Fetch applications for this job
                                        $app_stmt = $pdo->prepare("SELECT ja.*, u.name as applicant_name, u.email as applicant_email FROM job_applications ja JOIN users u ON ja.student_id = u.id WHERE ja.job_id = ? ORDER BY ja.applied_at DESC");
                                        $app_stmt->execute([$job['id']]);
                                        $applications = $app_stmt->fetchAll();

                                        if (count($applications) > 0): ?>
                                            <div class="table-responsive">
                                                <table class="table table-sm align-middle bg-white mb-0">
                                                    <thead>
                                                        <tr>
                                                            <th>Applicant</th>
                                                            <th>Email</th>
                                                            <th>Applied At</th>
                                                            <th>Status</th>
                                                            <th class="text-end">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php foreach ($applications as $app): ?>
                                                            <tr>
                                                                <td class="fw-medium">
                                                                    <?php echo htmlspecialchars($app['applicant_name']); ?></td>
                                                                <td><a href="mailto:<?php echo htmlspecialchars($app['applicant_email']); ?>"
                                                                        class="text-decoration-none"><?php echo htmlspecialchars($app['applicant_email']); ?></a>
                                                                </td>
                                                                <td><?php echo date('M d, Y', strtotime($app['applied_at'])); ?></td>
                                                                <td>
                                                                    <?php
                                                                    $badge_class = 'secondary';
                                                                    if ($app['status'] == 'accepted')
                                                                        $badge_class = 'success';
                                                                    if ($app['status'] == 'rejected')
                                                                        $badge_class = 'danger';
                                                                    if ($app['status'] == 'reviewed')
                                                                        $badge_class = 'primary';
                                                                    ?>
                                                                    <span
                                                                        class="badge bg-<?php echo $badge_class; ?>"><?php echo ucfirst($app['status']); ?></span>
                                                                </td>
                                                                <td class="text-end">
                                                                    <form method="POST" action="" class="d-inline">
                                                                        <input type="hidden" name="action" value="update_status">
                                                                        <input type="hidden" name="application_id"
                                                                            value="<?php echo $app['id']; ?>">
                                                                        <select name="status"
                                                                            class="form-select form-select-sm d-inline-block w-auto"
                                                                            onchange="this.form.submit()">
                                                                            <option value="applied" <?php echo $app['status'] == 'applied' ? 'selected' : ''; ?>>Applied</option>
                                                                            <option value="reviewed" <?php echo $app['status'] == 'reviewed' ? 'selected' : ''; ?>>
                                                                                Reviewed</option>
                                                                            <option value="accepted" <?php echo $app['status'] == 'accepted' ? 'selected' : ''; ?>>
                                                                                Accepted</option>
                                                                            <option value="rejected" <?php echo $app['status'] == 'rejected' ? 'selected' : ''; ?>>
                                                                                Rejected</option>
                                                                        </select>
                                                                    </form>
                                                                </td>
                                                            </tr>
                                                            <?php if (!empty($app['cover_letter'])): ?>
                                                                <tr>
                                                                    <td colspan="5" class="pt-0 border-top-0">
                                                                        <div class="small text-muted bg-light p-2 rounded">
                                                                            <strong>Cover Letter:</strong><br>
                                                                            <?php echo nl2br(htmlspecialchars($app['cover_letter'])); ?>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                                <?php
                                                            endif; ?>
                                                            <?php
                                                        endforeach; ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <?php
                                        else: ?>
                                            <p class="text-muted small mb-0">No applications received yet.</p>
                                            <?php
                                        endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php
                    endforeach; ?>
                </div>
            </div>
            <?php
        else: ?>
            <div class="col-12 text-center py-5 bg-white rounded-4 shadow-sm border border-light mt-4">
                <i class="bi bi-folder-x text-muted" style="font-size: 4rem;"></i>
                <h4 class="mt-3 fw-bold text-dark">No job postings yet</h4>
                <p class="text-muted">Post your first job opportunity to help students start their career.</p>
                <button class="btn btn-primary shadow-sm rounded-pill mt-3 px-4" data-bs-toggle="modal"
                    data-bs-target="#createJobModal">Post a Job Now</button>
            </div>
            <?php
        endif; ?>
    </div>
</div>

<!-- Modal for Creating Job -->
<div class="modal fade" id="createJobModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold">Create Job Posting</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form method="POST" action="">
                    <input type="hidden" name="action" value="create">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label fw-medium text-muted">Job Title <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="title" required
                                placeholder="e.g. Junior Web Developer">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium text-muted">Company Name <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="company" required
                                placeholder="e.g. Acme Corp">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium text-muted">Location <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="location" required
                                placeholder="e.g. New York, NY (or Remote)">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-medium text-muted">Job Description</label>
                            <textarea class="form-control" name="description" rows="4"
                                placeholder="Describe the role, responsibilities..."></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-medium text-muted">Requirements</label>
                            <textarea class="form-control" name="requirements" rows="3"
                                placeholder="Skills, education, experience..."></textarea>
                        </div>
                    </div>
                    <div class="mt-4 text-end">
                        <button type="button" class="btn btn-light rounded-pill px-4 me-2 border"
                            data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-5 shadow-sm">Post Job</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include dirname(__DIR__) . '/includes/layout_footer.php'; ?>