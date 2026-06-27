<?php
require_once 'includes/layout_header.php';

$userId = $_SESSION['user_id'];
$successMsg = '';
$errorMsg = '';

// Handle POST actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'post_job') {
            $title = $_POST['title'];
            $comp = $_POST['company'];
            $loc = $_POST['location'];
            $desc = $_POST['description'];
            $req = $_POST['requirements'];
            $type = $_POST['job_type'];
            $model = $_POST['work_model'];
            $salary = $_POST['salary'];

            try {
                $stmt = $pdo->prepare("INSERT INTO jobs (title, company, location, description, requirements, posted_by, job_type, work_model, salary) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$title, $comp, $loc, $desc, $req, $userId, $type, $model, $salary]);
                $successMsg = "Job posted successfully!";
            } catch (Exception $e) {
                $errorMsg = "Error posting job: " . $e->getMessage();
            }
        } elseif ($_POST['action'] === 'apply_job') {
            $jobId = $_POST['job_id'];
            try {
                $stmt = $pdo->prepare("INSERT INTO job_applications (job_id, student_id) VALUES (?, ?)");
                $stmt->execute([$jobId, $userId]);
                $successMsg = "Job application submitted successfully!";
            } catch (Exception $e) {
                $errorMsg = "You've already applied or an error occurred.";
            }
        }
    }
}

// Search and Filter logic
$search = $_GET['search'] ?? '';
$where = "WHERE 1=1";
$params = [];

if ($search) {
    $where .= " AND (title LIKE ? OR company LIKE ? OR description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

// Fetch jobs
$stmt = $pdo->prepare("SELECT j.*, u.name as poster_name FROM jobs j JOIN users u ON j.posted_by = u.id $where ORDER BY j.created_at DESC");
$stmt->execute($params);
$jobs = $stmt->fetchAll();

// Get applications for current user
$stmt = $pdo->prepare("SELECT job_id FROM job_applications WHERE student_id = ?");
$stmt->execute([$userId]);
$userApps = $stmt->fetchAll(PDO::FETCH_COLUMN);

// Mock data if empty
if (empty($jobs) && !$search) {
    $jobs = [
        [
            'id' => 0,
            'title' => 'Senior React Developer',
            'company' => 'Tech Innovations Inc.',
            'location' => 'Remote',
            'job_type' => 'Full-Time',
            'work_model' => 'Remote',
            'salary' => '$120k - $150k',
            'description' => 'We are looking for an experienced React developer to lead our frontend team in building our next-generation enterprise suite.'
        ]
    ];
}
?>

<div class="container-fluid py-4 fade-in">
    <?php if ($successMsg): ?>
        <div class="alert alert-success alert-dismissible fade show rounded-4 shadow-sm mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> <?php echo $successMsg; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if ($errorMsg): ?>
        <div class="alert alert-danger alert-dismissible fade show rounded-4 shadow-sm mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> <?php echo $errorMsg; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Header -->
    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <h2 class="fw-bold mb-1">Job Opportunities</h2>
            <p class="text-muted">Explore careers, internships, and networking opportunities posted by alumni.</p>
        </div>
        <div class="col-md-6 text-md-end">
            <button class="btn btn-primary shadow-sm rounded-pill px-4" data-bs-toggle="modal"
                data-bs-target="#postJobModal">
                <i class="bi bi-briefcase me-2"></i>Post a Job
            </button>
        </div>
    </div>

    <!-- Search Bar -->
    <div class="row mb-4">
        <div class="col-lg-6 mx-auto">
            <form method="GET" class="input-group shadow-sm rounded-pill overflow-hidden">
                <input type="text" name="search" class="form-control border-0 px-4"
                    placeholder="Search jobs, companies, or keywords..."
                    value="<?php echo htmlspecialchars($search); ?>">
                <button class="btn btn-primary px-4" type="submit"><i class="bi bi-search"></i></button>
            </form>
        </div>
    </div>

    <!-- Job Feed & Filters -->
    <div class="row g-4">
        <!-- Sidebar Filters (Visual Only for now) -->
        <div class="col-xl-3 col-lg-4 d-none d-lg-block">
            <div class="card shadow-sm border-0 position-sticky" style="top: 20px;">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3 text-uppercase text-muted">Quick Filters</h6>
                    <div class="list-group list-group-flush">
                        <a href="?"
                            class="list-group-item list-group-item-action border-0 px-0 <?php echo !$search ? 'active text-primary fw-bold' : ''; ?>">All
                            Jobs</a>
                        <a href="#" class="list-group-item list-group-item-action border-0 px-0">Full-Time</a>
                        <a href="#" class="list-group-item list-group-item-action border-0 px-0">Internships</a>
                        <a href="#" class="list-group-item list-group-item-action border-0 px-0">Remote Only</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Job Listings -->
        <div class="col-xl-9 col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="text-muted">Showing <strong><?php echo count($jobs); ?></strong> jobs</span>
                <select class="form-select w-auto border-0 bg-light rounded-pill px-3 shadow-sm">
                    <option>Sort by: Newest</option>
                    <option>Sort by: Most Relevant</option>
                </select>
            </div>

            <div class="row g-4">
                <?php foreach ($jobs as $job): ?>
                    <div class="col-md-6">
                        <div class="card shadow-sm border-0 h-100 job-card rounded-4">
                            <div class="card-body p-4">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-2 d-flex align-items-center justify-content-center"
                                        style="width: 45px; height: 45px;">
                                        <i class="bi bi-briefcase fs-5"></i>
                                    </div>
                                    <span
                                        class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2"><?php echo htmlspecialchars($job['job_type']); ?></span>
                                </div>
                                <h5 class="fw-bold mb-1"><?php echo htmlspecialchars($job['title']); ?></h5>
                                <p class="text-primary fw-medium small mb-3">
                                    <?php echo htmlspecialchars($job['company']); ?></p>

                                <div class="d-flex flex-wrap gap-2 mb-3">
                                    <span class="text-muted small"><i class="bi bi-geo-alt me-1"></i>
                                        <?php echo htmlspecialchars($job['location']); ?></span>
                                    <span class="text-muted small"><i class="bi bi-cash me-1"></i>
                                        <?php echo htmlspecialchars($job['salary']); ?></span>
                                    <span class="text-muted small"><i class="bi bi-laptop me-1"></i>
                                        <?php echo htmlspecialchars($job['work_model']); ?></span>
                                </div>

                                <p class="text-muted small mb-4">
                                    <?php echo substr(htmlspecialchars($job['description']), 0, 120); ?>...</p>
                            </div>
                            <div class="card-footer bg-white border-top-0 px-4 pb-4">
                                <?php if (in_array($job['id'], $userApps)): ?>
                                    <button class="btn btn-success w-100 rounded-pill disabled"><i
                                            class="bi bi-check2-all me-1"></i> Applied</button>
                                <?php else: ?>
                                    <form method="POST">
                                        <input type="hidden" name="action" value="apply_job">
                                        <input type="hidden" name="job_id" value="<?php echo $job['id']; ?>">
                                        <button type="submit" class="btn btn-outline-primary w-100 rounded-pill">Apply
                                            Now</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if (empty($jobs)): ?>
                <div class="text-center py-5">
                    <i class="bi bi-search text-muted display-1 mb-4"></i>
                    <h4 class="text-muted">No jobs found matching your criteria.</h4>
                    <a href="jobs.php" class="btn btn-primary rounded-pill mt-3">Clear Search</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Post Job Modal -->
<div class="modal fade" id="postJobModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header border-bottom-0 p-4 pb-0">
                <h5 class="modal-title fw-bold">Post a Job Opportunity</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <input type="hidden" name="action" value="post_job">
                <div class="modal-body p-4">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-medium small">Job Title</label>
                            <input type="text" name="title" class="form-control rounded-3"
                                placeholder="e.g. Senior Software Engineer" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium small">Company Name</label>
                            <input type="text" name="company" class="form-control rounded-3" placeholder="e.g. Google"
                                required>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-medium small">Location</label>
                            <input type="text" name="location" class="form-control rounded-3"
                                placeholder="e.g. San Jose, CA" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-medium small">Salary Range</label>
                            <input type="text" name="salary" class="form-control rounded-3"
                                placeholder="e.g. $100k - $130k">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-medium small">Job Type</label>
                            <select name="job_type" class="form-select rounded-3">
                                <option>Full-Time</option>
                                <option>Part-Time</option>
                                <option>Contract</option>
                                <option>Internship</option>
                            </select>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label class="form-label fw-medium small">Work Model</label>
                            <select name="work_model" class="form-select rounded-3">
                                <option>On-Site</option>
                                <option>Remote</option>
                                <option>Hybrid</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium small">Job Description</label>
                        <textarea name="description" class="form-control rounded-3" rows="4" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium small">Requirements (Optional)</label>
                        <textarea name="requirements" class="form-control rounded-3" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top-0 bg-light rounded-bottom-4 p-4">
                    <button type="button" class="btn btn-light rounded-pill px-4"
                        data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm">Post Job
                        Opportunity</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php require_once 'includes/layout_footer.php'; ?>

<style>
    .job-card {
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .job-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 .5rem 1rem rgba(0, 0, 0, .15) !important;
    }
</style>

<?php require_once 'includes/layout_footer.php'; ?>