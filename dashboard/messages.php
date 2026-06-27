<?php
require_once dirname(__DIR__) . '/includes/db.php';
require_once dirname(__DIR__) . '/includes/auth.php';
require_login();

$user_id = $_SESSION['user_id'];

// Handle message sending
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_message'])) {
    $receiver = (int) $_POST['receiver_id'];
    $msg = trim($_POST['message']);
    if (!empty($msg) && !empty($receiver)) {
        $stmt = $pdo->prepare("INSERT INTO messages (sender_id, receiver_id, message) VALUES (?, ?, ?)");
        $stmt->execute([$user_id, $receiver, $msg]);
        header("Location: messages.php?to=" . $receiver);
        exit;
    }
}

require_once 'includes/layout_header.php';

$active_chat = isset($_GET['to']) ? (int) $_GET['to'] : null;

// Fetch conversations
$stmt = $pdo->prepare("
    SELECT u.id, u.name, MAX(m.sent_at) as last_msg_time,
           (SELECT message FROM messages WHERE (sender_id = u.id AND receiver_id = ?) OR (sender_id = ? AND receiver_id = u.id) ORDER BY sent_at DESC LIMIT 1) as last_message
    FROM users u
    JOIN messages m ON (m.sender_id = u.id AND m.receiver_id = ?) OR (m.sender_id = ? AND m.receiver_id = u.id)
    WHERE u.id != ?
    GROUP BY u.id, u.name
    ORDER BY last_msg_time DESC
");
$stmt->execute([$user_id, $user_id, $user_id, $user_id, $user_id]);
$conversations = $stmt->fetchAll();

$active_user = null;
$chat_history = [];
if ($active_chat) {
    $stmt = $pdo->prepare("SELECT name FROM users WHERE id = ?");
    $stmt->execute([$active_chat]);
    $active_user = $stmt->fetch();
    
    if ($active_user) {
        $stmt = $pdo->prepare("
            SELECT * FROM messages 
            WHERE (sender_id = ? AND receiver_id = ?) 
               OR (sender_id = ? AND receiver_id = ?) 
            ORDER BY sent_at ASC
        ");
        $stmt->execute([$user_id, $active_chat, $active_chat, $user_id]);
        $chat_history = $stmt->fetchAll();
    } else {
        $active_chat = null;
    }
}

// Fetch all approved users for the New Message modal
$stmt = $pdo->prepare("SELECT id, name, role FROM users WHERE id != ? AND status = 'approved' ORDER BY name ASC");
$stmt->execute([$user_id]);
$all_users = $stmt->fetchAll();
?>

<div class="container-fluid py-4 h-100 d-flex flex-column">
    <div class="row align-items-center mb-4">
        <div class="col-md-8">
            <h2 class="fw-bold mb-1">Messages</h2>
            <p class="text-muted">Chat with alumni, students, and faculty members.</p>
        </div>
        <div class="col-md-4 text-end">
            <button class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#newMessageModal"><i
                    class="bi bi-pencil-square me-2"></i>New Message</button>
        </div>
    </div>

    <!-- Messaging Interface -->
    <div class="card shadow-sm border-0 flex-grow-1 overflow-hidden" style="min-height: 600px;">
        <div class="row g-0 h-100">
            <!-- Inbox Sidebar -->
            <div class="col-md-4 border-end bg-light h-100 d-flex flex-column">
                <div class="p-3 border-bottom bg-white d-flex justify-content-between align-items-center">
                    <ul class="nav nav-pills nav-fill flex-grow-1" id="messageTabs" role="tablist">
                        <li class="nav-item me-1" role="presentation">
                            <button class="nav-link active py-2 fw-medium" data-bs-toggle="pill" data-bs-target="#inbox"
                                type="button" role="tab">Inbox</button>
                        </li>
                        <li class="nav-item position-relative ms-1" role="presentation">
                            <button class="nav-link py-2 fw-medium w-100" data-bs-toggle="pill"
                                data-bs-target="#notifications" type="button" role="tab">
                                Notifications
                                <span
                                    class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle">
                                    <span class="visually-hidden">New alerts</span>
                                </span>
                            </button>
                        </li>
                    </ul>
                </div>

                <div class="p-3 border-bottom bg-white">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i
                                class="bi bi-search text-muted"></i></span>
                        <input type="text" class="form-control bg-light border-start-0"
                            placeholder="Search conversations...">
                    </div>
                </div>

                <div class="tab-content flex-grow-1 overflow-y-auto" id="messageTabsContent">
                    <!-- Inbox Tab -->
                    <div class="tab-pane fade show active h-100" id="inbox" role="tabpanel">
                        <div class="list-group list-group-flush">
                            <?php if (count($conversations) > 0): ?>
                                <?php foreach ($conversations as $conv): 
                                    $is_active = ($active_chat == $conv['id']);
                                    $avatar = "https://ui-avatars.com/api/?name=" . urlencode($conv['name']) . "&background=random";
                                ?>
                                <a href="?to=<?php echo $conv['id']; ?>"
                                    class="list-group-item list-group-item-action p-3 <?php echo $is_active ? 'bg-primary bg-opacity-10 border-start border-4 border-primary' : ''; ?>">
                                    <div class="d-flex align-items-center">
                                        <div class="position-relative me-3">
                                            <img src="<?php echo $avatar; ?>" class="rounded-circle" width="45" height="45">
                                        </div>
                                        <div class="flex-grow-1 min-width-0">
                                            <div class="d-flex justify-content-between align-items-center mb-1">
                                                <h6 class="mb-0 fw-bold text-truncate"><?php echo htmlspecialchars($conv['name']); ?></h6>
                                                <small class="text-muted"><?php echo date('M d', strtotime($conv['last_msg_time'])); ?></small>
                                            </div>
                                            <p class="mb-0 text-muted small text-truncate"><?php echo htmlspecialchars($conv['last_message']); ?></p>
                                        </div>
                                    </div>
                                </a>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="p-4 text-center text-muted">
                                    <i class="bi bi-chat-square text-muted fs-1 mb-2 d-block"></i>
                                    <p>No conversations yet.</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Notifications Tab -->
                    <div class="tab-pane fade h-100" id="notifications" role="tabpanel">
                        <div class="list-group list-group-flush">
                            <div class="list-group-item p-3 bg-primary bg-opacity-10">
                                <div class="d-flex">
                                    <div class="text-primary me-3 mt-1"><i class="bi bi-person-check fs-5"></i></div>
                                    <div>
                                        <h6 class="mb-1 text-dark fw-bold">Connection Request Accepted</h6>
                                        <p class="mb-1 small text-muted">Aman Gupta has accepted your connection
                                            request.</p>
                                        <small class="text-primary fw-medium">2 hours ago</small>
                                    </div>
                                </div>
                            </div>
                            <div class="list-group-item p-3">
                                <div class="d-flex">
                                    <div class="text-success me-3 mt-1"><i class="bi bi-calendar-check fs-5"></i></div>
                                    <div>
                                        <h6 class="mb-1 text-dark fw-medium">Event Reminder</h6>
                                        <p class="mb-1 small text-muted">The 'Navigating Remote Work' webinar starts in
                                            1 hour.</p>
                                        <small class="text-muted">Today, 9:00 AM</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Chat Area -->
            <div class="col-md-8 h-100 d-flex flex-column bg-white position-relative">
                <?php if ($active_chat && $active_user): 
                    $active_avatar = "https://ui-avatars.com/api/?name=" . urlencode($active_user['name']) . "&background=random";
                ?>
                    <!-- Chat Header -->
                    <div class="p-3 border-bottom d-flex justify-content-between align-items-center bg-white shadow-sm z-1">
                        <div class="d-flex align-items-center">
                            <img src="<?php echo $active_avatar; ?>"
                                class="rounded-circle me-3" width="40" height="40">
                            <div>
                                <h6 class="mb-0 fw-bold"><?php echo htmlspecialchars($active_user['name']); ?></h6>
                            </div>
                        </div>
                    </div>

                    <!-- Chat History -->
                    <div class="flex-grow-1 p-4 overflow-y-auto" style="background-color: #f8f9fa;" id="chatContainer">
                        <?php if (count($chat_history) > 0): ?>
                            <?php foreach ($chat_history as $msg): 
                                $is_mine = ($msg['sender_id'] == $user_id);
                            ?>
                                <?php if (!$is_mine): ?>
                                <!-- Received Message -->
                                <div class="d-flex mb-4">
                                    <img src="<?php echo $active_avatar; ?>" class="rounded-circle me-3 align-self-end mb-1" width="30" height="30">
                                    <div style="max-width: 75%;">
                                        <div class="bg-white p-3 rounded-4 shadow-sm border mb-1" style="border-bottom-left-radius: 4px !important;">
                                            <?php echo nl2br(htmlspecialchars($msg['message'])); ?>
                                        </div>
                                        <small class="text-muted"><?php echo date('M d, h:i A', strtotime($msg['sent_at'])); ?></small>
                                    </div>
                                </div>
                                <?php else: ?>
                                <!-- Sent Message -->
                                <div class="d-flex mb-4 flex-row-reverse">
                                    <div style="max-width: 75%;" class="text-end">
                                        <div class="bg-primary text-white p-3 rounded-4 shadow-sm mb-1 text-start" style="border-bottom-right-radius: 4px !important;">
                                            <?php echo nl2br(htmlspecialchars($msg['message'])); ?>
                                        </div>
                                        <div class="text-end text-muted small">
                                            <?php echo date('M d, h:i A', strtotime($msg['sent_at'])); ?> <i class="bi bi-check2 text-primary ms-1"></i>
                                        </div>
                                    </div>
                                </div>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="text-center text-muted py-5">
                                Say hi to <?php echo htmlspecialchars($active_user['name']); ?>!
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Chat Input area -->
                    <div class="p-3 bg-white border-top z-1">
                        <form method="POST" action="messages.php?to=<?php echo $active_chat; ?>" class="input-group">
                            <input type="hidden" name="receiver_id" value="<?php echo $active_chat; ?>">
                            <input type="text" name="message" class="form-control" placeholder="Type your message..." required autocomplete="off" autofocus>
                            <button class="btn btn-primary px-4 shadow-sm" type="submit" name="send_message"><i class="bi bi-send text-white"></i></button>
                        </form>
                    </div>
                <?php else: ?>
                    <!-- Empty State -->
                    <div class="d-flex flex-column justify-content-center align-items-center h-100 text-center bg-light">
                        <div class="bg-white p-4 rounded-circle shadow-sm mb-3">
                            <i class="bi bi-chat-dots fs-1 text-primary"></i>
                        </div>
                        <h5 class="fw-bold">Your Messages</h5>
                        <p class="text-muted">Select a conversation from the sidebar or start a new one.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- New Message Modal -->
<div class="modal fade" id="newMessageModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form method="POST" action="messages.php">
                <div class="modal-header border-bottom-0">
                    <h5 class="modal-title fw-bold">New Message</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-medium text-muted small mb-1">TO:</label>
                        <select name="receiver_id" class="form-select" required>
                            <option value="">Select a user...</option>
                            <?php foreach ($all_users as $u): ?>
                                <option value="<?php echo $u['id']; ?>"><?php echo htmlspecialchars($u['name'] . ' (' . ucfirst($u['role']) . ')'); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium text-muted small mb-1">MESSAGE:</label>
                        <textarea name="message" class="form-control" rows="5" placeholder="Write your message here..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="send_message" class="btn btn-primary px-4"><i class="bi bi-send me-2"></i>Send</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Auto-scroll chat to bottom
    document.addEventListener("DOMContentLoaded", function() {
        var chatContainer = document.getElementById("chatContainer");
        if (chatContainer) {
            chatContainer.scrollTop = chatContainer.scrollHeight;
        }
    });
</script>

<?php require_once 'includes/layout_footer.php'; ?>