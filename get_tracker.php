<?php
session_start();
include 'db.php';
include 'ticket_tracker.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(403);
    echo 'Access denied.';
    exit;
}

$ticket_id = $_GET['ticket_id'] ?? null;
if (!$ticket_id) {
    echo 'Invalid ticket ID.';
    exit;
}

// Check if user can view this ticket (own ticket or admin)
$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['role'] ?? 'user';

if ($user_role != 'admin') {
    $stmt = $pdo->prepare("SELECT id FROM tickets WHERE id = ? AND user_id = ?");
    $stmt->execute([$ticket_id, $user_id]);
    if (!$stmt->fetch()) {
        echo 'Access denied.';
        exit;
    }
}

$progress_data = get_ticket_progress_data($pdo, $ticket_id);
echo render_progress_tracker($progress_data);
?>
