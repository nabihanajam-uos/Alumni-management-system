<?php
require_once dirname(__DIR__) . '/includes/layout_header.php';
require_once dirname(dirname(__DIR__)) . '/includes/db.php';
require_once dirname(dirname(__DIR__)) . '/includes/auth.php';
require_role('alumni');

$alumni_id = $_SESSION['user_id'];

// Fetch events created by this alumni and count RSVPs
$stmt = $pdo->prepare("
    SELECT e.*, 
           (SELECT COUNT(*) FROM event_registrations er WHERE er.event_id = e.id) as rsvp_count 
    FROM events e 
    WHERE e.created_by = ? 
    ORDER BY e.event_date DESC
");
$stmt->execute([$alumni_id]);
$my_events = $stmt->fetchAll();

// Handle deleting an event
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $del = $pdo->prepare("DELETE FROM events WHERE id = ? AND created_by = ?");
    if($del->execute([$delete_id, $alumni_id])) {
        header("Location: manage_events.php?msg=deleted");
        exit;
    }
}

// Fetch RSVPs if viewing a specific event
$view_event = null;
$rsvps = [];
if (isset($_GET['view_rsvps'])) {
    $event_id = $_GET['view_rsvps'];
    
    // verify ownership
    $check = $pdo->prepare("SELECT title FROM events WHERE id = ? AND created_by = ?");
    $check->execute([$event_id, $alumni_id]);
    $view_event = $check->fetchColumn();
    
    if ($view_event) {
        $r_stmt = $pdo->prepare("
            SELECT u.name, u.email, er.registered_at 
            FROM event_registrations er 
            JOIN users u ON er.user_id = u.id 
            WHERE er.event_id = ?
            ORDER BY er.registered_at DESC
        ");
        $r_stmt->execute([$event_id]);
        $rsvps = $r_stmt->fetchAll();
    }
}
?>

<div class="container-fluid py-4 fade-in">
    <div class="row mb-4 align-items-center">
        <div class="col-md-8">
            <h2 class="fw-bold mb-1"><i class="bi bi-calendar-check text-primary me-2"></i>My Hosted Events</h2>
            <p class="text-muted">Manage events you created and view attendee registrations.</p>
        </div>
        <div class="col-md-4 text-end">
            <a href="/universal/dashboard/events.php" class="btn btn-primary shadow-sm rounded-pill px-4">
                <i class="bi bi-plus-lg me-2"></i>Host New Event
            </a>
        </div>
    </div>
    
    <?php if(isset($_GET['msg']) && $_GET['msg'] === 'deleted'): ?>
        <div class="alert alert-success"><i class="bi bi-check-circle-fill me-2"></i> Event successfully deleted.</div>
    <?php endif; ?>

    <?php if ($view_event): ?>
        <div class="card shadow-sm border-0 rounded-4 mb-4">
            <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">RSVPs for: <?php echo htmlspecialchars($view_event); ?></h5>
                <a href="manage_events.php" class="btn btn-sm btn-outline-secondary rounded-pill">Back to Events</a>
            </div>
            <div class="card-body p-4">
                <?php if (count($rsvps) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Attendee Name</th>
                                    <th>Email</th>
                                    <th>Registered On</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($rsvps as $r): ?>
                                    <tr>
                                        <td><i class="bi bi-person-circle text-muted me-2"></i><?php echo htmlspecialchars($r['name']); ?></td>
                                        <td><?php echo htmlspecialchars($r['email']); ?></td>
                                        <td><?php echo date('M d, Y h:i A', strtotime($r['registered_at'])); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-4 text-muted">No one has registered for this event yet.</div>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Event Title</th>
                            <th>Date & Time</th>
                            <th class="text-center">Total RSVPs</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($my_events) > 0): ?>
                            <?php foreach ($my_events as $event): ?>
                                <tr>
                                    <td class="ps-4 fw-medium"><?php echo htmlspecialchars($event['title']); ?></td>
                                    <td>
                                        <div class="text-muted small">
                                            <i class="bi bi-calendar-event me-1"></i><?php echo date('M d, Y', strtotime($event['event_date'])); ?><br>
                                            <i class="bi bi-clock me-1"></i><?php echo date('h:i A', strtotime($event['event_date'])); ?>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-info text-dark rounded-pill px-3 py-2 fs-6">
                                            <?php echo $event['rsvp_count']; ?>
                                        </span>
                                    </td>
                                    <td class="text-end pe-4">
                                        <a href="?view_rsvps=<?php echo $event['id']; ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3 m-1">
                                            <i class="bi bi-people"></i> View RSVPs
                                        </a>
                                        <a href="?delete_id=<?php echo $event['id']; ?>" class="btn btn-sm btn-outline-danger rounded-pill px-3 m-1" onclick="return confirm('Delete this event?');">
                                            <i class="bi bi-trash"></i> Delete
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted">
                                    <i class="bi bi-calendar-x fs-1 text-muted mb-3 d-block"></i>
                                    You haven't hosted any events.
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
