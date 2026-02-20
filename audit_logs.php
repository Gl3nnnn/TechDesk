<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

// Pagination setup
$per_page = isset($_GET['per_page']) ? (int)$_GET['per_page'] : 25;
if ($per_page < 5) $per_page = 5;
if ($per_page > 100) $per_page = 100;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;

$offset = ($page - 1) * $per_page;

// Count total logs
$count_sql = "SELECT COUNT(*) FROM audit_logs";
$total = (int)$pdo->query($count_sql)->fetchColumn();
$total_pages = (int)ceil($total / $per_page);
if ($total_pages < 1) $total_pages = 1;

// Fetch paginated logs
$sql = "
    SELECT a.*, u.username, t.title AS ticket_title
    FROM audit_logs a
    LEFT JOIN users u ON a.user_id = u.id
    LEFT JOIN tickets t ON a.ticket_id = t.id
    ORDER BY a.timestamp DESC
    LIMIT :limit OFFSET :offset
";
$stmt = $pdo->prepare($sql);
$stmt->bindValue(':limit', $per_page, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$logs = $stmt->fetchAll();

$user_role = $_SESSION['role'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Audit Logs - Helpdesk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" href="image/favicon.png" type="image/png"> 
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="styles.css">
</head>
<body data-user-role="<?php echo $user_role; ?>">
    <?php include 'navbar.php'; ?>
    <div class="container mt-5">
        <h2><span class="notification-icon type-system"></span> Audit Logs</h2>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Timestamp</th>
                        <th>User</th>
                        <th>Ticket</th>
                        <th>Action</th>
                        <th>Old Value</th>
                        <th>New Value</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($logs): ?>
                        <?php foreach ($logs as $log): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($log['timestamp']); ?></td>
                            <td><?php echo htmlspecialchars($log['username'] ?: 'System'); ?></td>
                            <td><?php echo htmlspecialchars($log['ticket_title'] ?: 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($log['action']); ?></td>
                            <td><?php echo htmlspecialchars($log['old_value'] ?: 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($log['new_value'] ?: 'N/A'); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="6" class="text-center text-muted">No logs found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php
            $start = $total > 0 ? $offset + 1 : 0;
            $end = min($offset + $per_page, $total);
        ?>

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 mt-3">
            <div class="text-muted small">
                Showing <?php echo number_format($start); ?>–<?php echo number_format($end); ?> of <?php echo number_format($total); ?>
            </div>

            <nav aria-label="Audit logs pagination">
                <ul class="pagination mb-0">
                    <?php
                        $qs = http_build_query(['per_page' => $per_page]);
                        $prev_disabled = $page <= 1 ? ' disabled' : '';
                        $next_disabled = $page >= $total_pages ? ' disabled' : '';
                    ?>
                    <li class="page-item<?php echo $prev_disabled; ?>"><a class="page-link" href="?<?php echo $qs; ?>&page=1">«</a></li>
                    <li class="page-item<?php echo $prev_disabled; ?>"><a class="page-link" href="?<?php echo $qs; ?>&page=<?php echo max(1, $page - 1); ?>">‹</a></li>

                    <?php
                        $window = 2;
                        $start_page = max(1, $page - $window);
                        $end_page = min($total_pages, $page + $window);
                        for ($p = $start_page; $p <= $end_page; $p++) {
                            $active = $p == $page ? ' active' : '';
                            echo '<li class="page-item' . $active . '"><a class="page-link" href="?' . $qs . '&page=' . $p . '">' . $p . '</a></li>';
                        }
                    ?>

                    <li class="page-item<?php echo $next_disabled; ?>"><a class="page-link" href="?<?php echo $qs; ?>&page=<?php echo min($total_pages, $page + 1); ?>">›</a></li>
                    <li class="page-item<?php echo $next_disabled; ?>"><a class="page-link" href="?<?php echo $qs; ?>&page=<?php echo $total_pages; ?>">»</a></li>
                </ul>
            </nav>

            <form method="get" class="d-flex align-items-center gap-2">
                <label class="text-muted small">Rows per page</label>
                <select name="per_page" class="form-select form-select-sm" onchange="this.form.submit()">
                    <?php foreach ([10, 25, 50, 100] as $opt): ?>
                        <option value="<?php echo $opt; ?>" <?php if ($per_page == $opt) echo 'selected'; ?>><?php echo $opt; ?></option>
                    <?php endforeach; ?>
                </select>
            </form>
        </div>
    </div>

    <script src="script.js"></script>
    <script src="chat.js"></script>

    <!-- Include Chat Widget -->
    <?php include 'chat_widget.php'; ?>
</body>
</html>
