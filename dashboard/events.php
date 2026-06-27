<?php
require_once 'includes/layout_header.php';

$userId = $_SESSION['user_id'];
$successMsg = '';
$errorMsg = '';

// Handle POST actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'host_event') {
            $title = $_POST['title'];
            $desc = $_POST['description'];
            $date = $_POST['date'];
            $loc = $_POST['location'];

            try {
                $stmt = $pdo->prepare("INSERT INTO events (title, description, event_date, location, created_by) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$title, $desc, $date, $loc, $userId]);
                $successMsg = "Event hosted successfully!";
            } catch (Exception $e) {
                $errorMsg = "Error hosting event: " . $e->getMessage();
            }
        } elseif ($_POST['action'] === 'register_event') {
            $eventId = $_POST['event_id'];
            $specialReq = $_POST['special_requirements'] ?? null;
            try {
                $stmt = $pdo->prepare("INSERT INTO event_registrations (event_id, user_id, special_requirements) VALUES (?, ?, ?)");
                $stmt->execute([$eventId, $userId, $specialReq]);
                $successMsg = "Successfully registered for the event!";
            } catch (Exception $e) {
                $errorMsg = "You are already registered or an error occurred.";
            }
        }
    }
}

// Fetch events
$stmt = $pdo->query("SELECT e.*, u.name as organizer FROM events e JOIN users u ON e.created_by = u.id ORDER BY e.event_date DESC");
$allEvents = $stmt->fetchAll();

// Get registrations for the current user
$stmt = $pdo->prepare("SELECT event_id FROM event_registrations WHERE user_id = ?");
$stmt->execute([$userId]);
$userRegistrations = $stmt->fetchAll(PDO::FETCH_COLUMN);

// Fetch Current User Data for Registration Form
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$userId]);
$currentUser = $stmt->fetch();

// Separate featured vs upcoming
$featuredEvent = !empty($allEvents) ? $allEvents[0] : null;
$upcomingEvents = count($allEvents) > 1 ? array_slice($allEvents, 1) : [];

// If no real data, use mock for display (only if database is empty)
if (empty($allEvents)) {
    $featuredEvent = [
        'id' => 0,
        'title' => 'Annual Alumni Tech Summit 2024',
        'description' => 'Join hundreds of alumni for inspiring keynote talks, panel discussions, and unmatched networking.',
        'event_date' => '2024-12-15 09:00:00',
        'location' => 'Kensington Grand Hotel, San Francisco',
        'organizer' => 'Admin'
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
        <div class="col-md-8">
            <h2 class="fw-bold mb-1">Events & Gatherings</h2>
            <p class="text-muted">Register for upcoming webinars, reunions, and professional networking events.</p>
        </div>
        <div class="col-md-4 text-end">
            <button class="btn btn-primary shadow-sm rounded-pill px-4" data-bs-toggle="modal"
                data-bs-target="#hostEventModal"><i class="bi bi-calendar-plus me-2"></i>Host an Event</button>
        </div>
    </div>

    <!-- Featured Event -->
    <?php if ($featuredEvent): ?>
        <div class="card shadow border-0 rounded-4 overflow-hidden mb-5">
            <div class="row g-0">
                <div class="col-md-5 bg-primary bg-gradient position-relative" style="min-height: 300px;">
                    <div class="position-absolute top-0 start-0 w-100 h-100 p-4 d-flex flex-column justify-content-between text-white"
                        style="background: rgba(13, 110, 253, 0.8);">
                        <div>
                            <span class="badge bg-white text-primary rounded-pill px-3 py-2 fw-medium mb-3">Featured
                                Event</span>
                            <h3 class="fw-bold text-white mb-2"><?php echo htmlspecialchars($featuredEvent['title']); ?>
                            </h3>
                            <p class="text-white-50">
                                <?php echo substr(htmlspecialchars($featuredEvent['description']), 0, 150); ?>...</p>
                        </div>
                        <div>
                            <div class="d-flex align-items-center mb-2">
                                <i class="bi bi-calendar-event fs-5 me-2"></i>
                                <span
                                    class="fw-medium"><?php echo date('M d, Y • h:i A', strtotime($featuredEvent['event_date'])); ?></span>
                            </div>
                            <div class="d-flex align-items-center">
                                <i class="bi bi-geo-alt fs-5 me-2"></i>
                                <span class="fw-medium"><?php echo htmlspecialchars($featuredEvent['location']); ?></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-7">
                    <div class="card-body p-5">
                        <h5 class="fw-bold mb-3">About the Event</h5>
                        <p class="text-muted mb-4"><?php echo htmlspecialchars($featuredEvent['description']); ?></p>

                        <div class="row g-3 mb-4">
                            <div class="col-sm-6">
                                <div class="d-flex align-items-center">
                                    <div class="bg-light rounded-circle p-2 me-3"><i
                                            class="bi bi-people text-primary fs-5"></i></div>
                                    <div>
                                        <h6 class="fw-bold mb-0">Join In</h6>
                                        <small class="text-muted">organized by
                                            <?php echo htmlspecialchars($featuredEvent['organizer']); ?></small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <?php if (in_array($featuredEvent['id'], $userRegistrations)): ?>
                            <button class="btn btn-success px-4 rounded-pill shadow-sm disabled"><i
                                    class="bi bi-check2-circle me-1"></i> Already Applied</button>
                        <?php else: ?>
                            <button type="button" class="btn btn-primary px-4 rounded-pill shadow-sm" data-bs-toggle="modal" data-bs-target="#registerEventModal" data-event-id="<?php echo $featuredEvent['id']; ?>" data-event-title="<?php echo htmlspecialchars($featuredEvent['title']); ?>">
                                <i class="bi bi-check2-circle me-1"></i> Apply Now
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Upcoming Events Grid -->
    <?php if (!empty($upcomingEvents)): ?>
        <h5 class="fw-bold mb-4">Upcoming Events</h5>
        <div class="row g-4">
            <?php foreach ($upcomingEvents as $event): ?>
                <div class="col-md-4">
                    <div class="card shadow-sm border-0 h-100 rounded-4 overflow-hidden event-card">
                        <div class="bg-light border-bottom p-4 text-center position-relative">
                            <i class="bi bi-calendar3 text-primary" style="font-size: 3rem;"></i>
                        </div>
                        <div class="card-body p-4 d-flex flex-column">
                            <div class="text-primary small fw-bold text-uppercase mb-2">
                                <?php echo date('M d, Y', strtotime($event['event_date'])); ?>
                            </div>
                            <h5 class="fw-bold mb-2"><?php echo htmlspecialchars($event['title']); ?></h5>
                            <p class="text-muted small mb-4 flex-grow-1">
                                <?php echo substr(htmlspecialchars($event['description']), 0, 100); ?>...</p>

                            <?php if (in_array($event['id'], $userRegistrations)): ?>
                                <button class="btn btn-success w-100 rounded-pill disabled">Applied</button>
                            <?php else: ?>
                                <button type="button" class="btn btn-outline-primary w-100 rounded-pill" data-bs-toggle="modal" data-bs-target="#registerEventModal" data-event-id="<?php echo $event['id']; ?>" data-event-title="<?php echo htmlspecialchars($event['title']); ?>">
                                    Apply Now
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<!-- Host Event Modal -->
<div class="modal fade" id="hostEventModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header border-bottom-0 pb-0 p-4">
                <h5 class="modal-title fw-bold">Host a New Event</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <input type="hidden" name="action" value="host_event">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-medium small">Event Title</label>
                        <input type="text" name="title" class="form-control rounded-3"
                            placeholder="e.g. 2024 Alumni Networking Dinner" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium small">Description</label>
                        <textarea name="description" class="form-control rounded-3" rows="3"
                            placeholder="What is this event about?" required></textarea>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-medium small">Event Date & Time</label>
                            <input type="datetime-local" name="date" class="form-control rounded-3" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium small">Location</label>
                            <input type="text" name="location" class="form-control rounded-3"
                                placeholder="e.g. Main Hall / Zoom Link" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top-0 bg-light rounded-bottom-4 p-4">
                    <button type="button" class="btn btn-light rounded-pill px-4"
                        data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm">Post Event</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Register Event Modal -->
<div class="modal fade" id="registerEventModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header border-bottom-0 pb-0 p-4">
                <h5 class="modal-title fw-bold">Event Application Form</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <input type="hidden" name="action" value="register_event">
                <input type="hidden" name="event_id" id="modalEventId" value="">
                <div class="modal-body p-4">
                    <div class="alert alert-info rounded-3 small">
                        Applying for: <strong id="modalEventTitle"></strong>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-medium small">Full Name</label>
                        <input type="text" class="form-control bg-light" value="<?php echo htmlspecialchars($currentUser['name'] ?? ''); ?>" readonly>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-medium small">Email Address</label>
                            <input type="email" class="form-control bg-light" value="<?php echo htmlspecialchars($currentUser['email'] ?? ''); ?>" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium small">Phone Number</label>
                            <input type="text" class="form-control bg-light" value="<?php echo htmlspecialchars($currentUser['phone'] ?? 'N/A'); ?>" readonly>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium small">Special Requirements (Optional)</label>
                        <textarea name="special_requirements" class="form-control rounded-3" rows="2" placeholder="Any dietary preferences or special needs?"></textarea>
                        <small class="text-muted">This information will be shared with the event organizers.</small>
                    </div>
                    
                    <div class="form-check mt-3">
                        <input class="form-check-input" type="checkbox" id="termsCheck" required>
                        <label class="form-check-label small text-muted" for="termsCheck">
                            I confirm my details and wish to submit this application.
                        </label>
                    </div>
                </div>
                <div class="modal-footer border-top-0 bg-light rounded-bottom-4 p-4">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm">Submit Application</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var registerModal = document.getElementById('registerEventModal');
    if (registerModal) {
        registerModal.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget;
            var eventId = button.getAttribute('data-event-id');
            var eventTitle = button.getAttribute('data-event-title');
            
            var modalEventId = registerModal.querySelector('#modalEventId');
            var modalEventTitle = registerModal.querySelector('#modalEventTitle');
            
            modalEventId.value = eventId;
            modalEventTitle.textContent = eventTitle;
        });
    }
});
</script>

<style>
    .event-card {
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .event-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 .5rem 1rem rgba(0, 0, 0, .15) !important;
    }
</style>

<?php require_once 'includes/layout_footer.php'; ?>