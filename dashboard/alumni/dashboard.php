<?php
require_once dirname(__DIR__) . '/includes/layout_header.php';
require_once dirname(dirname(__DIR__)) . '/includes/auth.php';
require_role('alumni');

// Fetch user data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

// Fetch upcoming events
$stmt = $pdo->query("SELECT * FROM events ORDER BY event_date ASC LIMIT 3");
$upcoming_events = $stmt->fetchAll();
?>

<div class="fade-in">
    <div class="row mb-5">
        <div class="col-12">
            <div class="card bg-primary text-white shadow-sm border-0 rounded-4 overflow-hidden">
                <div class="row g-0">
                    <div class="col-md-8 p-5">
                        <h2 class="fw-bold mb-3">Welcome, <?php echo htmlspecialchars($user['name']); ?>!</h2>
                        <p class="lead mb-4 opacity-75">Thank you for being a part of our alumni network. Connect with
                            your peers, share opportunities, and give back to the community.</p>
                        <a href="/universal/profile.php"
                            class="btn btn-light rounded-pill px-4 fw-bold text-primary shadow-sm">Update Profile</a>
                    </div>
                    <div
                        class="col-md-4 d-none d-md-flex align-items-center justify-content-center bg-white bg-opacity-10">
                        <i class="bi bi-mortarboard-fill" style="font-size: 8rem; opacity: 0.2"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Quick Actions -->
        <div class="col-md-4">
            <h4 class="fw-bold mb-4">Quick Links</h4>
            <div class="d-grid gap-3">
                <a href="/universal/directory.php"
                    class="btn btn-outline-primary btn-lg text-start p-3 rounded-3 shadow-sm custom-hover bg-white text-dark border-0">
                    <i class="bi bi-search text-primary fs-4 me-3 align-middle"></i> Search Directory
                </a>
                <a href="/universal/jobs.php"
                    class="btn btn-outline-success btn-lg text-start p-3 rounded-3 shadow-sm custom-hover bg-white text-dark border-0">
                    <i class="bi bi-briefcase text-success fs-4 me-3 align-middle"></i> Post a Job
                </a>
                <a href="/universal/dashboard/events.php"
                    class="btn btn-outline-info btn-lg text-start p-3 rounded-3 shadow-sm custom-hover bg-white text-dark border-0">
                    <i class="bi bi-calendar2-star text-info fs-4 me-3 align-middle"></i> View Events
                </a>
                <a href="/universal/dashboard/alumni/manage_events.php"
                    class="btn btn-outline-warning btn-lg text-start p-3 rounded-3 shadow-sm custom-hover bg-white text-dark border-0">
                    <i class="bi bi-calendar-check-fill text-warning fs-4 me-3 align-middle"></i> Manage Hosted Events
                </a>
            </div>
        </div>

        <!-- Upcoming Events widget -->
        <div class="col-md-8">
            <h4 class="fw-bold mb-4">Upcoming Events</h4>
            <div class="row g-3">
                <?php if (count($upcoming_events) > 0): ?>
                    <?php foreach ($upcoming_events as $event): ?>
                        <div class="col-md-6">
                            <div class="card h-100 border-0 shadow-sm custom-hover">
                                <div class="card-body p-4">
                                    <h5 class="card-title fw-bold text-truncate">
                                        <?php echo htmlspecialchars($event['title']); ?></h5>
                                    <div class="text-muted small mb-3">
                                        <i
                                            class="bi bi-calendar-event me-2"></i><?php echo date('F j, Y, g:i a', strtotime($event['event_date'])); ?><br>
                                        <i class="bi bi-geo-alt me-2"></i><?php echo htmlspecialchars($event['location']); ?>
                                    </div>
                                    <p class="card-text text-muted"
                                        style="display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                                        <?php echo htmlspecialchars($event['description']); ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <?php
                    endforeach; ?>
                    <?php
                else: ?>
                    <div class="col-12 text-center py-5 bg-white rounded-3 shadow-sm">
                        <i class="bi bi-calendar-x fs-1 text-muted mb-3 d-block"></i>
                        <p class="text-muted mb-0">No upcoming events scheduled at the moment.</p>
                    </div>
                    <?php
                endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include dirname(__DIR__) . '/includes/layout_footer.php'; ?>