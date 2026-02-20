<?php
include 'db.php';

// Backfill ticket_number for existing tickets
$stmt = $pdo->query("SELECT id, created_at FROM tickets WHERE ticket_number IS NULL ORDER BY created_at ASC");

$tickets = $stmt->fetchAll(PDO::FETCH_ASSOC);

$daily_counts = [];

foreach ($tickets as $ticket) {
    $date = date('Y-m-d', strtotime($ticket['created_at']));
    if (!isset($daily_counts[$date])) {
        $daily_counts[$date] = 0;
    }
    $daily_counts[$date]++;
    $ticket_number = date('Y-m-d-', strtotime($ticket['created_at'])) . str_pad($daily_counts[$date], 3, '0', STR_PAD_LEFT);

    // Update ticket_number
    $update_stmt = $pdo->prepare("UPDATE tickets SET ticket_number = ? WHERE id = ?");
    $update_stmt->execute([$ticket_number, $ticket['id']]);

    // If status is closed, calculate consumed_time
    $status_stmt = $pdo->prepare("SELECT status, closed_at FROM tickets WHERE id = ?");
    $status_stmt->execute([$ticket['id']]);
    $status_data = $status_stmt->fetch(PDO::FETCH_ASSOC);

    if ($status_data['status'] == 'closed' && $status_data['closed_at']) {
        $created_at = strtotime($ticket['created_at']);
        $closed_at = strtotime($status_data['closed_at']);
        $consumed_hours = round(($closed_at - $created_at) / 3600, 2);
        $update_consumed = $pdo->prepare("UPDATE tickets SET consumed_time = ? WHERE id = ?");
        $update_consumed->execute([$consumed_hours, $ticket['id']]);
    }
}

echo "Backfill completed for " . count($tickets) . " tickets.\n";

// After backfill, add constraints and index
try {
    $pdo->exec("ALTER TABLE tickets MODIFY COLUMN ticket_number VARCHAR(20) UNIQUE NOT NULL");
    // Check if index exists before creating
    $index_check = $pdo->query("SHOW INDEX FROM tickets WHERE Key_name = 'idx_ticket_number'");
    if ($index_check->rowCount() == 0) {
        $pdo->exec("CREATE INDEX idx_ticket_number ON tickets(ticket_number)");
    }
    echo "Constraints and index added successfully.\n";
} catch (Exception $e) {
    echo "Error adding constraints/index: " . $e->getMessage() . "\n";
}
?>
