<?php
require_once dirname(__DIR__) . '/includes/layout_header.php';
require_once dirname(dirname(__DIR__)) . '/includes/auth.php';
require_role('student');

// Fetch user data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

// Fetch latest job postings
$stmt = $pdo->query("SELECT j.*, u.name as posted_by_name FROM jobs j JOIN users u ON j.posted_by = u.id ORDER BY j.created_at DESC LIMIT 3");
$latest_jobs = $stmt->fetchAll();
?>

<div class="fade-in">
    <div class="row mb-5">
        <div class="col-12">
            <div class="card bg-success text-white shadow-sm border-0 rounded-4 overflow-hidden">
                <div class="row g-0">
                    <div class="col-md-8 p-5">
                        <h2 class="fw-bold mb-3">Welcome, <?php echo htmlspecialchars($user['name']); ?>!</h2>
                        <p class="lead mb-4 opacity-75">Kickstart your career by connecting with successful alumni,
                            finding mentorship, and exploring job opportunities exclusively for students.</p>
                        <a href="/universal/profile.php"
                            class="btn btn-light rounded-pill px-4 fw-bold text-success shadow-sm">Complete Profile</a>
                    </div>
                    <div
                        class="col-md-4 d-none d-md-flex align-items-center justify-content-center bg-white bg-opacity-10">
                        <i class="bi bi-book-half" style="font-size: 8rem; opacity: 0.2"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Quick Actions -->
        <div class="col-md-4">
            <h4 class="fw-bold mb-4">Explore</h4>
            <div class="d-grid gap-3">
                <a href="/universal/dashboard/jobs.php"
                    class="btn btn-outline-success btn-lg text-start p-3 rounded-3 shadow-sm custom-hover bg-white text-dark border-0">
                    <i class="bi bi-briefcase text-success fs-4 me-3 align-middle"></i> Find Job Opportunities
                </a>
                <a href="/universal/dashboard/directory.php"
                    class="btn btn-outline-primary btn-lg text-start p-3 rounded-3 shadow-sm custom-hover bg-white text-dark border-0">
                    <i class="bi bi-search text-primary fs-4 me-3 align-middle"></i> Search Alumni
                </a>
                <a href="/universal/dashboard/events.php"
                    class="btn btn-outline-info btn-lg text-start p-3 rounded-3 shadow-sm custom-hover bg-white text-dark border-0">
                    <i class="bi bi-calendar2-star text-info fs-4 me-3 align-middle"></i> Campus Events
                </a>
                <a href="/universal/dashboard/student/applications.php"
                    class="btn btn-outline-warning btn-lg text-start p-3 rounded-3 shadow-sm custom-hover bg-white text-dark border-0">
                    <i class="bi bi-ui-checks text-warning fs-4 me-3 align-middle"></i> Track Applications
                </a>
            </div>
        </div>

        <!-- Latest Jobs Widget -->
        <div class="col-md-8">
            <h4 class="fw-bold mb-4">Latest Job Openings</h4>
            <div class="row g-3">
                <?php if (count($latest_jobs) > 0): ?>
                    <?php foreach ($latest_jobs as $job): ?>
                        <div class="col-12">
                            <div class="card border-0 shadow-sm custom-hover h-100">
                                <div class="card-body p-4 d-flex justify-content-between align-items-center">
                                    <div>
                                        <h5 class="card-title fw-bold text-primary mb-1">
                                            <?php echo htmlspecialchars($job['title']); ?></h5>
                                        <p class="text-muted mb-2">
                                            <i class="bi bi-building me-1"></i><?php echo htmlspecialchars($job['company']); ?>
                                            &bull;
                                            <i class="bi bi-geo-alt me-1"></i><?php echo htmlspecialchars($job['location']); ?>
                                        </p>
                                        <small class="text-secondary">Posted by:
                                            <?php echo htmlspecialchars($job['posted_by_name']); ?></small>
                                    </div>
                                    <div class="text-end">
                                        <a href="/universal/dashboard/jobs.php"
                                            class="btn btn-primary rounded-pill px-4 shadow-sm">View</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php
                    endforeach; ?>
                    <?php
                else: ?>
                    <div class="col-12 text-center py-5 bg-white rounded-3 shadow-sm">
                        <i class="bi bi-briefcase fs-1 text-muted mb-3 d-block"></i>
                        <p class="text-muted mb-0">No job openings posted recently.</p>
                    </div>
                    <?php
                endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include dirname(__DIR__) . '/includes/layout_footer.php'; ?>