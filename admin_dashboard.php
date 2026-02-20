<?php
session_start();
include 'db.php';
include 'ticket_tracker.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

// Search and filter parameters
$status_filter = $_GET['status'] ?? '';
$priority_filter = $_GET['priority'] ?? '';
$agent_filter = $_GET['agent'] ?? '';
$department_filter = $_GET['department'] ?? '';
$date_from = $_GET['date_from'] ?? '';
$date_to = $_GET['date_to'] ?? '';

// Pagination parameters
$per_page = isset($_GET['per_page']) ? (int)$_GET['per_page'] : 20;
if ($per_page < 5) { $per_page = 5; }
if ($per_page > 100) { $per_page = 100; }
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) { $page = 1; }

$from_join = " FROM tickets t
          JOIN users u ON t.user_id = u.id
          LEFT JOIN users a ON t.assigned_to = a.id
          LEFT JOIN departments d ON t.department_id = d.id";

$where = " WHERE t.archived = 0";

$params = [];

$params = [];

if ($status_filter) { $where .= " AND t.status = ?"; $params[] = $status_filter; }
if ($priority_filter) { $where .= " AND t.priority = ?"; $params[] = $priority_filter; }
if ($agent_filter) { $where .= " AND t.assigned_to = ?"; $params[] = $agent_filter; }
if ($department_filter) { $where .= " AND t.department_id = ?"; $params[] = $department_filter; }
if ($date_from) { $where .= " AND t.created_at >= ?"; $params[] = $date_from; }
if ($date_to) { $where .= " AND t.created_at <= ?"; $params[] = $date_to; }

// Count total for pagination (shares same FROM and WHERE)
$count_sql = "SELECT COUNT(*) AS total" . $from_join . $where;
$count_stmt = $pdo->prepare($count_sql);
$count_stmt->execute($params);
$total = (int)($count_stmt->fetchColumn() ?: 0);

// Apply ordering and pagination
$offset = ($page - 1) * $per_page;
$select_sql = "SELECT t.id, t.ticket_number, t.title, t.description, t.category, t.priority, t.status, t.created_at, t.closed_at, t.archived, t.consumed_time, u.username, a.username AS agent_name, d.name AS department_name" . $from_join . $where;
$select_sql .= " ORDER BY t.created_at DESC LIMIT " . (int)$per_page . " OFFSET " . (int)$offset;

$stmt = $pdo->prepare($select_sql);
$stmt->execute($params);
$tickets = $stmt->fetchAll();

// Export to CSV
if (isset($_GET['export'])) {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="admin_tickets.csv"');
    $output = fopen('php://output', 'w');
    fputcsv($output, ['Ticket Number', 'Title', 'Description', 'Category', 'Priority', 'Status', 'Department', 'User', 'Assigned To', 'Created At', 'Closed At', 'Consumed Time']);
    foreach ($tickets as $ticket) {
        fputcsv($output, [
            $ticket['ticket_number'] ?? 'N/A',
            $ticket['title'] ?? 'N/A',
            $ticket['description'] ?? 'N/A',
            $ticket['category'] ?? 'N/A',
            $ticket['priority'] ?? 'N/A',
            $ticket['status'] ?? 'N/A',
            $ticket['department_name'] ?? 'N/A',
            $ticket['username'] ?? 'N/A',
            $ticket['agent_name'] ?: 'Unassigned',
            $ticket['created_at'] ?? 'N/A',
            $ticket['closed_at'] ?? 'N/A',
            $ticket['consumed_time'] ?? 'N/A'
        ]);
    }
    fclose($output);
    exit;
}

$admins = $pdo->query("SELECT id, username FROM users WHERE role = 'admin'")->fetchAll();
// Load priorities for filter dropdown
$priority_rows = $pdo->query("SELECT name, level FROM priorities ORDER BY level")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Helpdesk</title>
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
        <h2>Admin Dashboard</h2>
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
                <select name="agent" class="form-select">
                    <option value="">All Agents</option>
                    <?php foreach ($admins as $admin): ?>
                    <option value="<?php echo $admin['id']; ?>" <?php if ($agent_filter == $admin['id']) echo 'selected'; ?>><?php echo htmlspecialchars($admin['username']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <select name="department" class="form-select">
                    <option value="">All Departments</option>
                    <?php 
                    $departments = $pdo->query("SELECT id, name FROM departments ORDER BY name")->fetchAll();
                    foreach ($departments as $dept): ?>
                    <option value="<?php echo $dept['id']; ?>" <?php if ($department_filter == $dept['id']) echo 'selected'; ?>><?php echo htmlspecialchars($dept['name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <input type="date" name="date_from" class="form-control" value="<?php echo htmlspecialchars($date_from); ?>" placeholder="From Date">
            </div>
            <div class="col-md-2">
                <input type="date" name="date_to" class="form-control" value="<?php echo htmlspecialchars($date_to); ?>" placeholder="To Date">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100 filter-btn">Filter</button>
            </div>
        </form>
        <div class="mb-3">
            <a href="?export=1&status=<?php echo urlencode($status_filter); ?>&priority=<?php echo urlencode($priority_filter); ?>&agent=<?php echo urlencode($agent_filter); ?>&department=<?php echo urlencode($department_filter); ?>&date_from=<?php echo urlencode($date_from); ?>&date_to=<?php echo urlencode($date_to); ?>" class="btn btn-success export-btn">Export to CSV</a>
        </div>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th class="id">Ticket Number</th>
                        <th class="title">Title</th>
                        <th class="user">User</th>
                        <th class="status">Status</th>
                        <th class="priority">Priority</th>
                        <th class="department">Department</th>
                        <th class="assigned">Assigned To</th>
                        <th class="created">Created At</th>
                        <th class="closed">Closed At</th>
                        <th class="consumed">Consumed Time</th>
                        <th class="actions">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tickets as $ticket): ?>
                        <tr>
                        <td><?php echo htmlspecialchars($ticket['ticket_number'] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars($ticket['title'] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars($ticket['username'] ?? 'N/A'); ?></td>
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
                                default: $priority_class = ''; break;
                            }
                            ?>
                            <span class="badge <?php echo $priority_class; ?> priority-<?php echo $pclass; ?>"><?php echo $ptext ? ucfirst($ptext) : 'N/A'; ?></span>
                        </td>
                        <td><?php echo htmlspecialchars($ticket['department_name'] ?? 'N/A'); ?></td>
                        <td><?php echo $ticket['agent_name'] ? htmlspecialchars($ticket['agent_name']) : 'Unassigned'; ?></td>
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
                        <td><a href="update_ticket.php?id=<?php echo $ticket['id'] ?? ''; ?>" class="btn btn-sm btn-primary update-btn">Update</a></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php
            // Render pagination controls
            $total_pages = (int)ceil($total / $per_page);
            if ($total_pages < 1) { $total_pages = 1; }
            $current_page = $page;
            $start = ($total === 0) ? 0 : ($offset + 1);
            $end = min($offset + $per_page, $total);

            // Preserve filters in pagination links
            $qs = http_build_query([
                'status' => $status_filter,
                'priority' => $priority_filter,
                'agent' => $agent_filter,
                'department' => $department_filter,
                'date_from' => $date_from,
                'date_to' => $date_to,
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
                        $window = 2; // pages around current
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
                <input type="hidden" name="agent" value="<?php echo htmlspecialchars($agent_filter); ?>">
                <input type="hidden" name="department" value="<?php echo htmlspecialchars($department_filter); ?>">
                <input type="hidden" name="date_from" value="<?php echo htmlspecialchars($date_from); ?>">
                <input type="hidden" name="date_to" value="<?php echo htmlspecialchars($date_to); ?>">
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
