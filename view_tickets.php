<?php
session_start();
include 'db.php';
include 'ticket_tracker.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$ticket_id = $_GET['id'] ?? null;
$ticket = null;
$messages = [];

if ($ticket_id) {
    // Show ticket details with chat, including department name and creator name
    $stmt = $pdo->prepare("SELECT t.id, t.ticket_number, t.title, t.description, t.category, t.priority, t.status, t.created_at, t.closed_at, t.archived, t.consumed_time, t.user_id, t.assigned_to, t.department_id, t.submitted_by_name, d.name AS department_name, u.username AS creator_name FROM tickets t LEFT JOIN departments d ON t.department_id = d.id LEFT JOIN users u ON t.user_id = u.id WHERE t.id = ? AND t.user_id = ?");
    $stmt->execute([$ticket_id, $user_id]);
    $ticket = $stmt->fetch();
    if (!$ticket) {
        // Try to find by ticket_number if id not found
        $stmt = $pdo->prepare("SELECT t.id, t.ticket_number, t.title, t.description, t.category, t.priority, t.status, t.created_at, t.closed_at, t.archived, t.consumed_time, t.user_id, t.assigned_to, t.department_id, t.submitted_by_name, d.name AS department_name, u.username AS creator_name FROM tickets t LEFT JOIN departments d ON t.department_id = d.id LEFT JOIN users u ON t.user_id = u.id WHERE t.ticket_number = ? AND t.user_id = ?");
        $stmt->execute([$ticket_id, $user_id]);
        $ticket = $stmt->fetch();
    }
    if (!$ticket) {
        header("Location: view_tickets.php");
        exit;
    }

    // Get messages
    $stmt = $pdo->prepare("SELECT m.*, u.username, u.profile_picture FROM messages m JOIN users u ON m.user_id = u.id WHERE ticket_id = ? ORDER BY timestamp ASC");
    $stmt->execute([$ticket_id]);
    $messages = $stmt->fetchAll();



    // Get attachments
    $stmt = $pdo->prepare("SELECT * FROM attachments WHERE ticket_id = ? ORDER BY uploaded_at ASC");
    $stmt->execute([$ticket_id]);
    $attachments = $stmt->fetchAll();

    // Handle new message
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['message'])) {
        $message = trim($_POST['message']);
        if ($message) {
            $stmt = $pdo->prepare("INSERT INTO messages (ticket_id, user_id, message) VALUES (?, ?, ?)");
            $stmt->execute([$ticket_id, $user_id, $message]);

            // Notify assigned admin or all admins if not assigned
            $assigned_admin_id = $ticket['assigned_to'];
            if ($assigned_admin_id && $assigned_admin_id != $user_id) {
                $stmt_notif = $pdo->prepare("INSERT INTO notifications (user_id, type, ticket_id, message) VALUES (?, 'new_message', ?, ?)");
                $stmt_notif->execute([$assigned_admin_id, $ticket_id, "New message on ticket #" . $ticket['ticket_number']]);
            } elseif (!$assigned_admin_id) {
                // Notify all admins if no assigned admin
                $admins = $pdo->query("SELECT id FROM users WHERE role IN ('admin', 'top_admin')")->fetchAll(PDO::FETCH_COLUMN);
                foreach ($admins as $admin_id) {
                    if ($admin_id != $user_id) {
                        $stmt_notif = $pdo->prepare("INSERT INTO notifications (user_id, type, ticket_id, message) VALUES (?, 'new_message', ?, ?)");
                        $stmt_notif->execute([$admin_id, $ticket_id, "New message on ticket #" . $ticket['ticket_number']]);
                    }
                }
            }

            if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
                // AJAX request
                header('Content-Type: application/json');
                echo json_encode(['success' => true]);
                exit;
            } else {
                header("Location: view_tickets.php?id=$ticket_id");
                exit;
            }
        }
    }
} else {
    // Filter parameters
    $status_filter = $_GET['status'] ?? '';
    $priority_filter = $_GET['priority'] ?? '';
    $department_filter = $_GET['department'] ?? '';

    // Pagination parameters
    $per_page = isset($_GET['per_page']) ? (int)$_GET['per_page'] : 20;
    if ($per_page < 5) { $per_page = 5; }
    if ($per_page > 100) { $per_page = 100; }
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    if ($page < 1) { $page = 1; }

    $from_join = " FROM tickets t LEFT JOIN departments d ON t.department_id = d.id";
    $where = " WHERE t.user_id = ? AND t.archived = 0";
    $params = [$user_id];

    if ($status_filter) { $where .= " AND t.status = ?"; $params[] = $status_filter; }
    if ($priority_filter) { $where .= " AND t.priority = ?"; $params[] = $priority_filter; }
    if ($department_filter) { $where .= " AND t.department_id = ?"; $params[] = $department_filter; }
    
    // Count total for pagination
    $count_sql = "SELECT COUNT(*) AS total" . $from_join . $where;
    $count_stmt = $pdo->prepare($count_sql);
    $count_stmt->execute($params);
    $total = (int)($count_stmt->fetchColumn() ?: 0);
    
    // Apply ordering and pagination
    $offset = ($page - 1) * $per_page;
    $select_sql = "SELECT t.id, t.ticket_number, t.title, t.description, t.category, t.priority, t.status, t.created_at, t.closed_at, t.archived, t.consumed_time, t.submitted_by_name, d.name AS department_name" . $from_join . $where;
    $select_sql .= " ORDER BY t.created_at DESC LIMIT " . (int)$per_page . " OFFSET " . (int)$offset;
    
    $stmt = $pdo->prepare($select_sql);
    $stmt->execute($params);
    $tickets = $stmt->fetchAll();

    // Export to CSV
    if (isset($_GET['export'])) {
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="my_tickets.csv"');
        $output = fopen('php://output', 'w');
    fputcsv($output, ['Ticket Number', 'Title', 'Description', 'Category', 'Priority', 'Status', 'Department', 'Created At', 'Closed At', 'Consumed Time']);
    foreach ($tickets as $ticket) {
        fputcsv($output, [
            $ticket['ticket_number'],
            $ticket['title'],
            $ticket['description'],
            $ticket['category'],
            $ticket['priority'],
            $ticket['status'],
            $ticket['department_name'],
            $ticket['created_at'],
            $ticket['closed_at'],
            $ticket['consumed_time'] ?: 'N/A'
        ]);
    }
        fclose($output);
        exit;
    }
}

$departments = $pdo->query("SELECT id, name FROM departments ORDER BY name")->fetchAll();
// Load priorities and map to levels for styling
$priority_rows = $pdo->query("SELECT name, level FROM priorities ORDER BY level")->fetchAll(PDO::FETCH_ASSOC);
$priorityLevels = [];
foreach ($priority_rows as $p) {
    $priorityLevels[strtolower($p['name'])] = (int)$p['level'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Tickets - Helpdesk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" href="image/favicon.png" type="image/png">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="ticket_tracker.css">
</head>
<?php $user_role = isset($_SESSION['role']) ? $_SESSION['role'] : 'guest'; ?>
<body data-user-role="<?php echo $user_role; ?>">
    <?php include 'navbar.php'; ?>
    <div class="container mt-5">
        <?php if ($ticket): ?>
            <h2>Ticket #<?php echo htmlspecialchars($ticket['ticket_number'] ?? 'N/A'); ?> - <?php echo htmlspecialchars($ticket['title'] ?? 'N/A'); ?></h2>
            <p><strong>Description:</strong> <?php echo htmlspecialchars($ticket['description'] ?? 'N/A'); ?></p>
            <?php 
            $detailStatus = trim($ticket['status'] ?? '');
            $statusBg = '';
            switch ($detailStatus) {
                case 'open': $statusBg = 'bg-success'; break;
                case 'assigned': $statusBg = 'bg-primary'; break;
                case 'closed': $statusBg = 'bg-danger'; break;
                default: $statusBg = ''; break;
            }
            ?>
            <p><strong>Status:</strong> <span class="badge <?php echo $statusBg; ?> status-<?php echo $detailStatus; ?>"><?php echo ucfirst($detailStatus ?: 'N/A'); ?></span></p>
            <?php 
            $detailPriority = trim($ticket['priority'] ?? '');
            $detailKey = strtolower($detailPriority);
            $detailClass = strtolower(preg_replace('/[^a-z0-9]+/i', '-', $detailPriority)) ?: 'na';
            $detailBg = '';
            switch ($detailKey) {
                case 'low': $detailBg = 'bg-success'; break;
                case 'medium': $detailBg = 'bg-warning'; break;
                case 'high': $detailBg = 'bg-danger'; break;
                default: $detailBg = ''; break;
            }
            ?>
            <p><strong>Priority:</strong> <span class="badge <?php echo $detailBg; ?> priority-<?php echo $detailClass; ?>"><?php echo $detailPriority ? ucfirst($detailPriority) : 'N/A'; ?></span></p>
            <p><strong>Department:</strong> <?php echo htmlspecialchars($ticket['department_name'] ?? 'N/A'); ?></p>
            <p><strong>Submitter:</strong> <span class="user-icon"></span> <?php echo htmlspecialchars($ticket['submitted_by_name'] ?? $ticket['creator_name'] ?? 'N/A'); ?></p>
            <p><strong>Created By:</strong> <span class="user-icon"></span> <?php echo htmlspecialchars($ticket['creator_name'] ?? 'N/A'); ?></p>
            <p><strong>Created At:</strong> <?php echo $ticket['created_at'] ?? 'N/A'; ?></p>
            <p><strong>Consumed Time:</strong> <?php
                if (!empty($ticket['closed_at']) && !empty($ticket['created_at'])) {
                    $diff = strtotime($ticket['closed_at']) - strtotime($ticket['created_at']);
                    $hours = floor($diff / 3600);
                    $minutes = floor(($diff % 3600) / 60);
                    echo htmlspecialchars($hours . 'h ' . $minutes . 'm');
                } else {
                    echo 'Not set';
                }
            ?></p>
            <a href="view_tickets.php" class="btn btn-secondary mb-3">Back to My Tickets</a>

            <?php
            $progress_data = get_ticket_progress_data($pdo, $ticket_id);
            echo render_progress_tracker($progress_data);
            ?>

            <?php if (!empty($attachments)): ?>
            <h3>Attachments</h3>
            <ul class="list-group mb-3">
                <?php foreach ($attachments as $attachment): ?>
                <li class="list-group-item">
                    <?php
                    $ext = strtolower(pathinfo($attachment['filename'], PATHINFO_EXTENSION));
                    $image_extensions = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'];
                    $pdf_extensions = ['pdf'];
                    if (in_array($ext, $image_extensions)):
                    ?>
                        <a href="<?php echo htmlspecialchars($attachment['filepath'] ?? ''); ?>" class="attachment-preview" data-type="image" data-filename="<?php echo htmlspecialchars($attachment['filename'] ?? ''); ?>" style="display: inline-block; max-width: 150px; max-height: 150px; margin-right: 10px;">
                            <img src="<?php echo htmlspecialchars($attachment['filepath'] ?? ''); ?>" alt="<?php echo htmlspecialchars($attachment['filename'] ?? ''); ?>" style="max-width: 150px; max-height: 150px; object-fit: contain; border: 1px solid #ccc; padding: 2px; border-radius: 4px;">
                        </a>
                        <a href="<?php echo htmlspecialchars($attachment['filepath'] ?? ''); ?>" download class="btn btn-sm btn-outline-primary align-middle">Download</a>
                        <br>
                        <small><?php echo htmlspecialchars($attachment['filename'] ?? ''); ?></small>
                    <?php elseif (in_array($ext, $pdf_extensions)): ?>
                        <a href="<?php echo htmlspecialchars($attachment['filepath'] ?? ''); ?>" class="attachment-preview" data-type="pdf" data-filename="<?php echo htmlspecialchars($attachment['filename'] ?? ''); ?>" style="display: inline-block; margin-right: 10px;">
                            <div style="width: 150px; height: 150px; border: 1px solid #ccc; padding: 2px; border-radius: 4px; display: flex; align-items: center; justify-content: center; background-color: #f8f9fa;">
                                <span>PDF</span>
                            </div>
                        </a>
                        <a href="<?php echo htmlspecialchars($attachment['filepath'] ?? ''); ?>" download class="btn btn-sm btn-outline-primary align-middle">Download</a>
                        <br>
                        <small><?php echo htmlspecialchars($attachment['filename'] ?? ''); ?></small>
                    <?php else: ?>
                        <a href="<?php echo htmlspecialchars($attachment['filepath'] ?? ''); ?>" target="_blank" download><?php echo htmlspecialchars($attachment['filename'] ?? ''); ?></a>
                    <?php endif; ?>
                </li>
                <?php endforeach; ?>
            </ul>
            <?php else: ?>
            <p>No attachments found.</p>
            <?php endif; ?>

            <h3>Messages</h3>
            <div class="chat-box mb-3" id="chat-box" style="max-height: 400px; overflow-y: auto; border: 1px solid #ccc; padding: 10px;">
                <?php if (empty($messages)): ?>
                    <p>No messages yet.</p>
                <?php else: ?>
                    <?php foreach ($messages as $msg): ?>
                        <div class="message mb-2 d-flex align-items-start" data-message-id="<?php echo $msg['id']; ?>">
                            <div class="me-2">
                                <?php if (!empty($msg['profile_picture'])): ?>
                                    <img src="uploads/<?php echo htmlspecialchars($msg['profile_picture'] ?? ''); ?>" alt="Profile" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">
                                <?php else: ?>
                                    <div style="width: 40px; height: 40px; border-radius: 50%; background-color: #ccc; display: flex; align-items: center; justify-content: center; font-weight: bold; color: #fff;">
                                        <?php echo strtoupper(substr($msg['username'] ?? '', 0, 1)); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="flex-grow-1">
                                <strong><?php echo htmlspecialchars($msg['username'] ?? 'N/A'); ?>:</strong> <?php echo htmlspecialchars($msg['message'] ?? 'N/A'); ?>
                                <small class="text-muted"> (<?php echo $msg['timestamp'] ?? 'N/A'; ?>)</small>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            <form method="POST" id="message-form">
                <div class="mb-3">
                    <textarea name="message" id="message-textarea" class="form-control" rows="3" placeholder="Type your message..." required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Send Message</button>
            </form>
        <?php else: ?>
            <h2><span class="notification-icon type-new_ticket"></span> My Tickets</h2>
            <form method="GET" class="row g-3 mb-3">
                <div class="col-md-2">
                    <select name="status" class="form-select">
                        <option value="">All Statuses</option>
                        <option value="open" <?php if ($status_filter == 'open') echo 'selected'; ?>>Open</option>
                        <option value="assigned" <?php if ($status_filter == 'assigned') echo 'selected'; ?>>Assigned</option>
                        <option value="closed" <?php if ($status_filter == 'closed') echo 'selected'; ?>>Closed</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="priority" class="form-select">
                        <option value="">All Priorities</option>
                        <?php foreach ($priority_rows as $pri): ?>
                            <option value="<?php echo htmlspecialchars($pri['name']); ?>" <?php if ($priority_filter == $pri['name']) echo 'selected'; ?>><?php echo htmlspecialchars($pri['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="department" class="form-select">
                        <option value="">All Departments</option>
                        <?php foreach ($departments as $dept): ?>
                            <option value="<?php echo $dept['id']; ?>" <?php if ($department_filter == $dept['id']) echo 'selected'; ?>><?php echo htmlspecialchars($dept['name'] ?? 'N/A'); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100"><span class="filter-icon"></span> Filter</button>
                </div>
                <div class="col-md-4">
                    <a href="?export=1&status=<?php echo urlencode($status_filter); ?>&priority=<?php echo urlencode($priority_filter); ?>&department=<?php echo urlencode($department_filter); ?>" class="btn btn-success"><span class="export-icon"></span> Export to CSV</a>
                </div>
            </form>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Ticket Number</th>
                            <th>Title</th>
                            <th>Submitter</th>
                            <th>Status</th>
                            <th>Priority</th>
                            <th>Department</th>
                            <th>Created At</th>
                            <th>Closed At</th>
                            <th>Consumed Time</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tickets as $ticket): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($ticket['ticket_number'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($ticket['title'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($ticket['submitted_by_name'] ?? 'N/A'); ?></td>
                            <td>
                                <?php
                                $status_class = '';
                                switch ($ticket['status'] ?? '') {
                                    case 'open': $status_class = 'bg-success'; break;
                                    case 'assigned': $status_class = 'bg-primary'; break;
                                    case 'closed': $status_class = 'bg-danger'; break;
                                }
                                ?>
                                <span class="badge <?php echo $status_class; ?> status-<?php echo $ticket['status'] ?? ''; ?>"><?php echo ucfirst($ticket['status'] ?? ''); ?></span>
                            </td>
                            <td>
                                <?php
                                $ptext = trim($ticket['priority'] ?? '');
                                $pkey = strtolower($ptext);
                                $pclass = strtolower(preg_replace('/[^a-z0-9]+/i', '-', $ptext)) ?: 'na';
                                switch ($pkey) {
                                    case 'low': $priority_class = 'bg-success'; break;
                                    case 'medium': $priority_class = 'bg-warning'; break;
                                    case 'high': $priority_class = 'bg-danger'; break;
                                    default: $priority_class = ''; break; // use custom .priority- classes for others
                                }
                                ?>
                                <span class="badge <?php echo $priority_class; ?> priority-<?php echo $pclass; ?>"><?php echo $ptext ? ucfirst($ptext) : 'N/A'; ?></span>
                            </td>
                            <td><?php echo htmlspecialchars($ticket['department_name'] ?? 'N/A'); ?></td>
                            <td><?php echo $ticket['created_at'] ?? 'N/A'; ?></td>
                            <td><?php echo $ticket['closed_at'] ?? 'N/A'; ?></td>
                            <td>
                                <?php
                                if (!empty($ticket['closed_at']) && !empty($ticket['created_at'])) {
                                    $diff = strtotime($ticket['closed_at']) - strtotime($ticket['created_at']);
                                    $hours = floor($diff / 3600);
                                    $minutes = floor(($diff % 3600) / 60);
                                    echo htmlspecialchars($hours . 'h ' . $minutes . 'm');
                                } else {
                                    echo 'N/A';
                                }
                                ?>
                            </td>
                            <td><a href="?id=<?php echo $ticket['id']; ?>" class="btn btn-sm btn-info"><span class="view-chat-icon"></span> View Chat</a></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php if (!$ticket_id): // Only show pagination for ticket list view ?>
            <?php
                $total_pages = (int)ceil($total / $per_page);
                if ($total_pages < 1) { $total_pages = 1; }
                $current_page = $page;
                $start = ($total === 0) ? 0 : ($offset + 1);
                $end = min($offset + $per_page, $total);
                $qs = http_build_query([
                    'status' => $status_filter,
                    'priority' => $priority_filter,
                    'department' => $department_filter,
                    'per_page' => $per_page
                ]);
            ?>
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 mt-3">
                <div class="text-muted small">
                    Showing <?php echo number_format($start); ?>–<?php echo number_format($end); ?> of <?php echo number_format($total); ?>
                </div>
                <nav aria-label="Tickets pagination">
                    <ul class="pagination mb-0">
                        <?php
                            $prev_disabled = $current_page <= 1 ? ' disabled' : '';
                            $next_disabled = $current_page >= $total_pages ? ' disabled' : '';
                            $prev_link = '?'. $qs . '&page=' . max(1, $current_page - 1);
                            $next_link = '?'. $qs . '&page=' . min($total_pages, $current_page + 1);
                        ?>
                        <li class="page-item<?php echo $prev_disabled; ?>"><a class="page-link" href="?<?php echo $qs; ?>&page=1">«</a></li>
                        <li class="page-item<?php echo $prev_disabled; ?>"><a class="page-link" href="<?php echo $prev_link; ?>">‹</a></li>
                        <?php
                            $window = 2;
                            $start_page = max(1, $current_page - $window);
                            $end_page = min($total_pages, $current_page + $window);
                            for ($p = $start_page; $p <= $end_page; $p++) {
                                $active = $p == $current_page ? ' active' : '';
                                echo '<li class="page-item'. $active .'"><a class="page-link" href="?'. $qs .'&page='. $p .'">'. $p .'</a></li>';
                            }
                        ?>
                        <li class="page-item<?php echo $next_disabled; ?>"><a class="page-link" href="<?php echo $next_link; ?>">›</a></li>
                        <li class="page-item<?php echo $next_disabled; ?>"><a class="page-link" href="?<?php echo $qs; ?>&page=<?php echo $total_pages; ?>">»</a></li>
                    </ul>
                </nav>
                <form method="get" class="d-flex align-items-center gap-2">
                    <input type="hidden" name="status" value="<?php echo htmlspecialchars($status_filter); ?>">
                    <input type="hidden" name="priority" value="<?php echo htmlspecialchars($priority_filter); ?>">
                    <input type="hidden" name="department" value="<?php echo htmlspecialchars($department_filter); ?>">
                    <input type="hidden" name="page" value="1">
                    <label class="text-muted small">Rows per page</label>
                    <select name="per_page" class="form-select form-select-sm" onchange="this.form.submit()">
                        <?php foreach ([10,20,25,50,100] as $opt): ?>
                            <option value="<?php echo $opt; ?>" <?php if ($per_page == $opt) echo 'selected'; ?>><?php echo $opt; ?></option>
                        <?php endforeach; ?>
                    </select>
                </form>
            </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
    <script src="script.js"></script>
    <script>
        // Initialize tooltips for tracker
        document.addEventListener('DOMContentLoaded', function() {
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            const tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });

        // Real-time messages functionality for user view
        document.addEventListener('DOMContentLoaded', function() {
            const chatBox = document.getElementById('chat-box');
            const messageForm = document.getElementById('message-form');
            const messageTextarea = document.getElementById('message-textarea');
            const ticketId = <?php echo json_encode($ticket_id); ?>;
            let lastMessageId = null;

            // Get the last message ID from existing messages
            const existingMessages = chatBox.querySelectorAll('.message[data-message-id]');
            if (existingMessages.length > 0) {
                lastMessageId = existingMessages[existingMessages.length - 1].getAttribute('data-message-id');
            }

            // Function to fetch new messages
            function fetchNewMessages() {
                fetch(`get_messages.php?ticket_id=${ticketId}`)
                    .then(response => response.json())
                    .then(messages => {
                        if (messages.length > 0) {
                            const newMessages = messages.filter(msg => !lastMessageId || msg.id > lastMessageId);
                            newMessages.forEach(msg => {
                                appendMessage(msg);
                                lastMessageId = msg.id;
                            });
                        }
                    })
                    .catch(error => console.error('Error fetching messages:', error));
            }

            // Function to append a message to the chat box
            function appendMessage(msg) {
                const messageDiv = document.createElement('div');
                messageDiv.className = 'message mb-2 d-flex align-items-start';
                messageDiv.setAttribute('data-message-id', msg.id);

                const avatarDiv = document.createElement('div');
                avatarDiv.className = 'me-2';
                if (msg.profile_picture) {
                    avatarDiv.innerHTML = `<img src="uploads/${msg.profile_picture}" alt="Profile" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">`;
                } else {
                    avatarDiv.innerHTML = `<div style="width: 40px; height: 40px; border-radius: 50%; background-color: #ccc; display: flex; align-items: center; justify-content: center; font-weight: bold; color: #fff;">${msg.username.charAt(0).toUpperCase()}</div>`;
                }

                const contentDiv = document.createElement('div');
                contentDiv.className = 'flex-grow-1';
                contentDiv.innerHTML = `<strong>${msg.username}:</strong> ${msg.message} <small class="text-muted">(${msg.timestamp})</small>`;

                messageDiv.appendChild(avatarDiv);
                messageDiv.appendChild(contentDiv);
                chatBox.appendChild(messageDiv);

                // Scroll to bottom
                chatBox.scrollTop = chatBox.scrollHeight;
            }

            // Handle message form submission via AJAX
            messageForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const formData = new FormData(messageForm);
                formData.append('ticket_id', ticketId); // Add ticket_id if needed

                fetch(window.location.href, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => {
                    if (response.ok) {
                        return response.json();
                    } else {
                        throw new Error('Server error: ' + response.status);
                    }
                })
                .then(data => {
                    if (data.success) {
                        messageTextarea.value = '';
                        // Fetch messages immediately after sending
                        fetchNewMessages();
                        // Show success toast
                        showToast('Success', 'Message sent successfully.', 'success');
                        // Refresh CSRF token
                        fetch(window.location.href, { method: 'GET' })
                            .then(response => response.text())
                            .then(html => {
                                const parser = new DOMParser();
                                const doc = parser.parseFromString(html, 'text/html');
                                const newToken = doc.querySelector('input[name="csrf_token"]');
                                if (newToken) {
                                    messageForm.querySelector('input[name="csrf_token"]').value = newToken.value;
                                }
                            })
                            .catch(() => {
                                // If token refresh fails, reload the page
                                window.location.reload();
                            });
                    } else {
                        showToast('Error', 'Failed to send message.', 'danger');
                    }
                })
                .catch(error => {
                    console.error('Error sending message:', error);
                    showToast('Error', 'Failed to send message.', 'danger');
                });
            });

            // Poll for new messages every 5 seconds
            setInterval(fetchNewMessages, 5000);

            // Initial fetch to ensure up-to-date
            setTimeout(fetchNewMessages, 1000);
        });

    </script>

    <!-- Modal for image preview -->
    <div class="modal fade" id="imagePreviewModal" tabindex="-1" aria-labelledby="imagePreviewModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="imagePreviewModalLabel">Image Preview</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body text-center">
            <div id="previewContent" style="max-height: 70vh; overflow: auto;">
              <!-- Content will be dynamically loaded here -->
            </div>
          </div>
          <div class="modal-footer">
            <a id="downloadImageBtn" href="#" download class="btn btn-primary">Download</a>
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          </div>
        </div>
      </div>
    </div>

    <script>
      document.addEventListener('DOMContentLoaded', function () {
        var imagePreviewModal = new bootstrap.Modal(document.getElementById('imagePreviewModal'));
        var previewContent = document.getElementById('previewContent');
        var downloadImageBtn = document.getElementById('downloadImageBtn');

        document.querySelectorAll('.attachment-preview').forEach(function (link) {
          link.addEventListener('click', function (e) {
            e.preventDefault();
            var fileUrl = this.getAttribute('href');
            var filename = this.getAttribute('data-filename');
            var type = this.getAttribute('data-type');

            previewContent.innerHTML = ''; // Clear previous content

            if (type === 'image') {
              var img = document.createElement('img');
              img.src = fileUrl;
              img.alt = 'Preview';
              img.style.maxWidth = '100%';
              img.style.maxHeight = '70vh';
              img.style.objectFit = 'contain';
              previewContent.appendChild(img);
            } else if (type === 'pdf') {
              var iframe = document.createElement('iframe');
              iframe.src = fileUrl;
              iframe.style.width = '100%';
              iframe.style.height = '70vh';
              iframe.style.border = 'none';
              previewContent.appendChild(iframe);
            }

            downloadImageBtn.href = fileUrl;
            downloadImageBtn.setAttribute('download', filename);
            imagePreviewModal.show();
          });
        });
      });
    </script>
</body>
</html>
