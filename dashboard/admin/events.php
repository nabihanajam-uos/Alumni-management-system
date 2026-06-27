<?php
require_once dirname(__DIR__) . '/includes/layout_header.php';
require_once dirname(dirname(__DIR__)) . '/includes/auth.php';
require_role('admin');

$success = '';
$error = '';

// Handle Deletion
if (isset($_GET['delete_id'])) {
    $stmt = $pdo->prepare("DELETE FROM events WHERE id = ?");
    if ($stmt->execute([$_GET['delete_id']])) {
        $success = "Event deleted successfully.";
    }
}

// Handle Creation
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'create') {
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    $event_date = $_POST['event_date'] ?? '';
    $location = $_POST['location'] ?? '';
    $user_id = $_SESSION['user_id'];

    if (empty($title) || empty($event_date) || empty($location)) {
        $error = "Please fill all required fields.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO events (title, description, event_date, location, created_by) VALUES (?, ?, ?, ?, ?)");
        if ($stmt->execute([$title, $description, $event_date, $location, $user_id])) {
            $success = "Event created successfully.";
        } else {
            $error = "Error creating event.";
        }
    }
}

// Fetch all events
$stmt = $pdo->query("SELECT e.*, u.name as organizer FROM events e JOIN users u ON e.created_by = u.id ORDER BY e.event_date DESC");
$events = $stmt->fetchAll();
?>

<div class="fade-in">
    <div class="row mb-4 align-items-center">
        <div class="col-md-8">
            <h2 class="fw-bold"><i class="bi bi-calendar-check text-primary me-2"></i>Event Management</h2>
            <p class="text-muted">Create, edit, and manage all university events.</p>
        </div>
        <div class="col-md-4 text-end">
            <button class="btn btn-primary shadow-sm rounded-pill px-4" data-bs-toggle="modal"
                data-bs-target="#createEventModal">
                <i class="bi bi-plus-lg me-1"></i> Create Event
            </button>
        </div>
    </div>

    <?php if ($success): ?>
        <div class="alert alert-success"><i class="bi bi-check-circle-fill me-2"></i><?php echo $success; ?></div>
        <?php
    endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-danger"><i class="bi bi-exclamation-triangle-fill me-2"></i><?php echo $error; ?></div>
        <?php
    endif; ?>

    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Event Title</th>
                            <th>Date & Time</th>
                            <th>Location</th>
                            <th>Organizer</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($events) > 0): ?>
                            <?php foreach ($events as $event): ?>
                                <tr>
                                    <td class="ps-4 fw-medium"><?php echo htmlspecialchars($event['title']); ?></td>
                                    <td><?php echo date('M d, Y h:i A', strtotime($event['event_date'])); ?></td>
                                    <td><?php echo htmlspecialchars($event['location']); ?></td>
                                    <td><?php echo htmlspecialchars($event['organizer']); ?></td>
                                    <td class="text-end pe-4">
                                        <a href="?delete_id=<?php echo $event['id']; ?>"
                                            class="btn btn-sm btn-outline-danger rounded-pill px-3 m-1"
                                            onclick="return confirm('Are you sure you want to delete this event?');">
                                            <i class="bi bi-trash"></i> Delete
                                        </a>
                                    </td>
                                </tr>
                                <?php
                            endforeach; ?>
                            <?php
                        else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">No events found.</td>
                            </tr>
                            <?php
                        endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal for Creating Event -->
<div class="modal fade" id="createEventModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold">Create New Event</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form method="POST" action="">
                    <input type="hidden" name="action" value="create">
                    <div class="mb-3">
                        <label class="form-label fw-medium text-muted d-block">Event Title <span
                                class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium text-muted d-block">Event Date & Time <span
                                class="text-danger">*</span></label>
                        <input type="datetime-local" class="form-control" name="event_date" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium text-muted d-block">Location <span
                                class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="location" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-medium text-muted d-block">Description</label>
                        <textarea class="form-control" name="description" rows="3"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 rounded-pill py-2 shadow-sm">Save Event</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include dirname(__DIR__) . '/includes/layout_footer.php'; ?>