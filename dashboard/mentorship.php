<?php
require_once 'includes/layout_header.php';

// Handle Mentorship Request Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['request_mentorship'])) {
    $mentor_id = $_POST['mentor_id'];
    $student_id = $_SESSION['user_id'];
    $message = $_POST['message'];

    $stmt = $pdo->prepare("INSERT INTO mentorships (mentor_id, mentee_id, message) VALUES (?, ?, ?)");
    $stmt->execute([$mentor_id, $student_id, $message]);
    $success_msg = "Mentorship request sent successfully!";
}

// Handle Mentorship Status Update (Alumni)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $request_id = $_POST['request_id'];
    $new_status = $_POST['status']; // 'accepted' or 'rejected'

    $stmt = $pdo->prepare("UPDATE mentorships SET status = ? WHERE id = ? AND mentor_id = ?");
    $stmt->execute([$new_status, $request_id, $_SESSION['user_id']]);
    $success_msg = "Mentorship request " . ($new_status === 'accepted' ? 'approved' : 'declined') . " successfully!";
}

// Fetch available mentors (Alumni who have a complete profile - simplified for now)
$stmt = $pdo->query("SELECT id, name, email, company, designation FROM users WHERE role = 'alumni' AND status = 'approved' LIMIT 10");
$mentors = $stmt->fetchAll();

// Fetch my mentorship requests (if student)
$my_requests = [];
if ($_SESSION['role'] === 'student') {
    $stmt = $pdo->prepare("SELECT mr.*, u.name as mentor_name FROM mentorships mr JOIN users u ON mr.mentor_id = u.id WHERE mr.mentee_id = ? ORDER BY mr.created_at DESC");
    $stmt->execute([$_SESSION['user_id']]);
    $my_requests = $stmt->fetchAll();
}

// Fetch requests for me (if alumni)
$requests_for_me = [];
if ($_SESSION['role'] === 'alumni') {
    $stmt = $pdo->prepare("SELECT mr.*, u.name as student_name FROM mentorships mr JOIN users u ON mr.mentee_id = u.id WHERE mr.mentor_id = ? ORDER BY mr.created_at DESC");
    $stmt->execute([$_SESSION['user_id']]);
    $requests_for_me = $stmt->fetchAll();
}
?>

<div class="container-fluid py-4 fade-in">
    <div class="row mb-4 align-items-center">
        <div class="col-md-8">
            <h2 class="fw-bold mb-1">Mentorship Hub</h2>
            <p class="text-muted">Connect with experienced alumni for career guidance and professional growth.</p>
        </div>
    </div>

    <?php if (isset($success_msg)): ?>
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> <?php echo $success_msg; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- Mentors List -->
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-white border-bottom-0 pt-4 px-4">
                    <h5 class="fw-bold mb-0">Discover Mentors</h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-4">
                        <?php foreach ($mentors as $mentor): ?>
                            <div class="col-md-6">
                                <div class="card h-100 border shadow-none rounded-4 hover-shadow transition-all">
                                    <div class="card-body p-4">
                                        <div class="d-flex align-items-center mb-3">
                                            <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($mentor['name']); ?>&background=random"
                                                class="rounded-circle me-3" width="50" height="50">
                                            <div>
                                                <h6 class="fw-bold mb-0"><?php echo htmlspecialchars($mentor['name']); ?>
                                                </h6>
                                                <small
                                                    class="text-muted"><?php echo htmlspecialchars($mentor['designation'] ?? 'Alumni'); ?>
                                                    at
                                                    <?php echo htmlspecialchars($mentor['company'] ?? 'Various Companies'); ?></small>
                                            </div>
                                        </div>
                                        <p class="small text-muted mb-4">Willing to share insights on industry trends,
                                            career paths, and technical skills.</p>
                                        <button class="btn btn-outline-primary btn-sm rounded-pill px-4 w-100"
                                            data-bs-toggle="modal"
                                            data-bs-target="#requestModal<?php echo $mentor['id']; ?>">
                                            Request Mentorship
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Individual Request Modal -->
                            <div class="modal fade" id="requestModal<?php echo $mentor['id']; ?>" tabindex="-1">
                                <div class="modal-dialog modal-dialog-centered">
                                    <form method="POST" class="modal-content border-0 shadow rounded-4">
                                        <div class="modal-header border-bottom-0 pb-0">
                                            <h5 class="modal-title fw-bold text-dark">Request Mentorship</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body p-4">
                                            <p class="text-muted small mb-4">Sending request to
                                                <strong><?php echo htmlspecialchars($mentor['name']); ?></strong>? Briefly
                                                explain what you'd like to learn.
                                            </p>
                                            <input type="hidden" name="mentor_id" value="<?php echo $mentor['id']; ?>">
                                            <div class="mb-3">
                                                <label class="form-label fw-medium small">Your Message</label>
                                                <textarea class="form-control rounded-3" name="message" rows="4"
                                                    placeholder="e.g., I'm interested in web development and would love to hear about your experience at <?php echo htmlspecialchars($mentor['company'] ?? 'your company'); ?>."
                                                    required></textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-top-0 bg-light rounded-bottom-4">
                                            <button type="button" class="btn btn-light rounded-pill px-4"
                                                data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" name="request_mentorship"
                                                class="btn btn-primary rounded-pill px-4 shadow-sm">Send Request</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar Widgets -->
        <div class="col-lg-4">
            <!-- My Status Widget -->
            <div class="card shadow-sm border-0 rounded-4 mb-4">
                <div class="card-header bg-white border-bottom-0 pt-4 px-4">
                    <h5 class="fw-bold mb-0">My Mentorships</h5>
                </div>
                <div class="card-body p-4">
                    <?php if ($_SESSION['role'] === 'student'): ?>
                        <?php if (empty($my_requests)): ?>
                            <div class="text-center py-3">
                                <i class="bi bi-chat-heart fs-1 text-light mb-2 d-block"></i>
                                <p class="text-muted small">You haven't sent any mentorship requests yet.</p>
                            </div>
                        <?php else: ?>
                            <div class="list-group list-group-flush">
                                <?php foreach ($my_requests as $req): ?>
                                    <div class="list-group-item px-0 border-0 mb-3">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <span class="fw-bold small"><?php echo htmlspecialchars($req['mentor_name']); ?></span>
                                            <?php
                                            $status_class = 'bg-warning';
                                            if ($req['status'] === 'accepted')
                                                $status_class = 'bg-success';
                                            if ($req['status'] === 'rejected')
                                                $status_class = 'bg-danger';
                                            ?>
                                            <span
                                                class="badge <?php echo $status_class; ?> bg-opacity-10 text-<?php echo str_replace('bg-', '', $status_class); ?> rounded-pill px-2 py-1 small"><?php echo ucfirst($req['status']); ?></span>
                                        </div>
                                        <p class="text-muted small mb-0 text-truncate">
                                            <?php echo htmlspecialchars($req['message']); ?>
                                        </p>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    <?php elseif ($_SESSION['role'] === 'alumni'): ?>
                        <?php if (empty($requests_for_me)): ?>
                            <div class="text-center py-3">
                                <i class="bi bi-person-plus fs-1 text-light mb-2 d-block"></i>
                                <p class="text-muted small">No students have requested mentorship from you yet.</p>
                            </div>
                        <?php else: ?>
                            <div class="list-group list-group-flush">
                                <?php foreach ($requests_for_me as $req): ?>
                                    <div class="list-group-item px-0 border-0 mb-3">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <span class="fw-bold small"><?php echo htmlspecialchars($req['student_name']); ?></span>
                                            <span
                                                class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-2 py-1 small"><?php echo ucfirst($req['status']); ?></span>
                                        </div>
                                        <p class="text-muted small mb-1"><?php echo htmlspecialchars($req['message']); ?>
                                        </p>
                                        <?php if ($req['status'] === 'pending'): ?>
                                            <div class="d-flex gap-2">
                                                <form method="POST" style="display:inline;">
                                                    <input type="hidden" name="update_status" value="1">
                                                    <input type="hidden" name="request_id" value="<?php echo $req['id']; ?>">
                                                    <input type="hidden" name="status" value="accepted">
                                                    <button type="submit"
                                                        class="btn btn-sm btn-success rounded-pill px-3 py-1 fw-medium">Approve</button>
                                                </form>
                                                <form method="POST" style="display:inline;">
                                                    <input type="hidden" name="update_status" value="1">
                                                    <input type="hidden" name="request_id" value="<?php echo $req['id']; ?>">
                                                    <input type="hidden" name="status" value="rejected">
                                                    <button type="submit"
                                                        class="btn btn-sm btn-light border text-danger rounded-pill px-3 py-1 fw-medium">Decline</button>
                                                </form>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Tips Widget -->
            <div class="card shadow-sm border-0 rounded-4 bg-primary text-white overflow-hidden">
                <div class="card-body p-4 position-relative">
                    <i class="bi bi-lightbulb position-absolute top-0 end-0 m-4 fs-1 opacity-25"></i>
                    <h5 class="fw-bold mb-3">Mentorship Tip</h5>
                    <p class="small mb-0">When requesting a mentor, be specific about what skills or industry insights
                        you're looking for. Professionalism is key!</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .hover-shadow:hover {
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1) !important;
        transform: translateY(-5px);
    }

    .transition-all {
        transition: all 0.3s ease;
    }
</style>

<?php require_once 'includes/layout_footer.php'; ?>