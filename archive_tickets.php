<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['role'];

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

$from_join = " FROM tickets t LEFT JOIN users u ON t.user_id = u.id LEFT JOIN departments d ON t.department_id = d.id";
$where = " WHERE t.archived = 1";
$params = [];

if ($user_role == 'user') { $where .= " AND t.user_id = ?"; $params[] = $user_id; }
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
$select_sql = "SELECT t.id, t.ticket_number, t.title, t.status, t.priority, t.department_id, t.created_at, t.closed_at, t.consumed_time, u.username, d.name AS department_name" . $from_join . $where;
$select_sql .= " ORDER BY t.closed_at DESC LIMIT " . (int)$per_page . " OFFSET " . (int)$offset;

$stmt = $pdo->prepare($select_sql);
$stmt->execute($params);
$tickets = $stmt->fetchAll();

// Export to CSV
if (isset($_GET['export'])) {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="archived_tickets.csv"');
    $output = fopen('php://output', 'w');
    $headers = ['Ticket Number', 'Title', 'Status', 'Priority', 'Department', 'Created At', 'Closed At', 'Consumed Time'];
    if ($user_role == 'admin') {
        array_splice($headers, 2, 0, ['User']);
    }
    fputcsv($output, $headers);
    foreach ($tickets as $ticket) {
        $row = [
            $ticket['ticket_number'] ?? '',
            $ticket['title'] ?? '',
            $ticket['status'] ?? '',
            $ticket['priority'] ?? '',
            $ticket['department_name'] ?? 'N/A',
            $ticket['created_at'] ?? '',
            $ticket['closed_at'] ?? '',
            $ticket['consumed_time'] ?? 'N/A'
        ];
        if ($user_role == 'admin') {
            array_splice($row, 2, 0, [$ticket['username'] ?? 'N/A']);
        }
        fputcsv($output, $row);
    }
    fclose($output);
    exit;
}

$departments = $pdo->query("SELECT id, name FROM departments ORDER BY name")->fetchAll();
// Load priorities and map levels for styling and filters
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
    <title>Archived Tickets - Helpdesk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" href="image/favicon.png" type="image/png"> 
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="styles.css">
</head>
<body data-user-role="<?php echo $user_role; ?>">
    <?php include 'navbar.php'; ?>
    <div class="container mt-5">
        <h2><span class="notification-icon type-system"></span> Archived Tickets</h2>
        <form method="GET" class="row g-3 mb-3">
            <div class="col-md-2">
                <select name="status" class="form-select">
                    <option value="">All Statuses</option>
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
                        <option value="<?php echo $dept['id']; ?>" <?php if ($department_filter == $dept['id']) echo 'selected'; ?>><?php echo htmlspecialchars($dept['name'] ?? ''); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Filter</button>
            </div>
        </form>
        <div class="mb-3">
            <a href="?export=1&status=<?php echo urlencode($status_filter); ?>&priority=<?php echo urlencode($priority_filter); ?>&department=<?php echo urlencode($department_filter); ?>" class="btn btn-success">Export to CSV</a>
        </div>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Ticket Number</th>
                        <th>Title</th>
                        <?php if ($user_role == 'admin'): ?>
                            <th>User</th>
                        <?php endif; ?>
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
                        <td><?php echo htmlspecialchars($ticket['ticket_number'] ?? ''); ?></td>
                        <td><?php echo htmlspecialchars($ticket['title'] ?? ''); ?></td>
                        <?php if ($user_role == 'admin'): ?>
                            <td><?php echo htmlspecialchars($ticket['username'] ?? 'N/A'); ?></td>
                        <?php endif; ?>
                        <td><?php echo ucfirst($ticket['status'] ?? ''); ?></td>
                        <td>
                            <?php
                            $ptext = trim($ticket['priority'] ?? '');
                            $pkey = strtolower($ptext);
                            $pclass = strtolower(preg_replace('/[^a-z0-9]+/i', '-', $ptext)) ?: 'na';
                            switch ($pkey) {
                                case 'low': $priority_class = 'bg-success'; break;
                                case 'medium': $priority_class = 'bg-warning'; break;
                                case 'high': $priority_class = 'bg-danger'; break;
                                default: $priority_class = ''; break;
                            }
                            ?>
                            <span class="badge <?php echo $priority_class; ?> priority-<?php echo $pclass; ?>"><?php echo $ptext ? ucfirst($ptext) : 'N/A'; ?></span>
                        </td>
                        <td><?php echo htmlspecialchars($ticket['department_name'] ?? 'N/A'); ?></td>
                        <td><?php echo $ticket['created_at'] ?? ''; ?></td>
                        <td><?php echo $ticket['closed_at'] ?? ''; ?></td>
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
                        <td><?php if ($user_role == 'admin'): ?><a href="update_ticket.php?id=<?php echo $ticket['id'] ?? ''; ?>" class="btn btn-sm btn-info">View</a><?php else: ?><a href="view_tickets.php?id=<?php echo $ticket['id'] ?? ''; ?>" class="btn btn-sm btn-info">View</a><?php endif; ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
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
            <nav aria-label="Archived tickets pagination">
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
    </div>
    <script src="script.js"></script>
    <script src="chat.js"></script>

    <!-- Include Chat Widget -->
    <?php include 'chat_widget.php'; ?>
</body>
</html>
