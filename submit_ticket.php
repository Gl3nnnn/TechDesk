<?php
try {
    session_start();
    include 'db.php';
    require_once 'csrf.php';

    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit;
    }

    $user_id = $_SESSION['user_id'];

    // Validate CSRF token for POST requests
    check_csrf_token();
} catch (Exception $e) {
    die("Error: Failed to initialize session or database connection. " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    $category = $_POST['category'] ?? '';
    $priority = $_POST['priority'] ?? '';
    if ($priority === '' || $priority === null) {
        try {
            $defaultPri = $pdo->query("SELECT name FROM priorities ORDER BY level LIMIT 1")->fetchColumn();
            if ($defaultPri) {
                $priority = $defaultPri;
            } else {
                $priority = 'medium';
            }
        } catch (Throwable $e) {
            $priority = 'medium';
        }
    }
    $department_id = $_POST['department_id'] ?? null;
    $assigned_to = $_POST['assigned_to'] ?? null;
    // Handle submitted_by_name - check for custom name first
    $submitted_by_name = $_POST['submitted_by_name'] ?? null;
    if (isset($_POST['submitted_by_name_custom']) && !empty($_POST['submitted_by_name_custom'])) {
        $submitted_by_name = $_POST['submitted_by_name_custom'];
    }

    try {
        // Generate ticket number: YYYY-MM-DD-NNN (sequential per day)
        // Use MAX on existing ticket_numbers for today to avoid relying on created_at and handle deletions
        // Desired format: YYYY-MMDD-NNN (e.g., 2025-1029-002)
        $prefix = date('Y-') . date('md') . '-';
        $nextSequence = 1;
        $maxStmt = $pdo->prepare("SELECT MAX(ticket_number) AS max_ticket FROM tickets WHERE ticket_number LIKE ?");
        $maxStmt->execute([$prefix . '%']);
        $maxRow = $maxStmt->fetch(PDO::FETCH_ASSOC);
        if (!empty($maxRow['max_ticket'])) {
            $last = $maxRow['max_ticket'];
            $lastSeq = (int)substr($last, -3);
            $nextSequence = $lastSeq + 1;
        }

        // Retry insert if a duplicate happens (e.g., under concurrency)
        $attempts = 0;
        $ticket_id = null;
        while ($attempts < 5) {
            $ticket_number = $prefix . str_pad($nextSequence, 3, '0', STR_PAD_LEFT);
            try {
                $stmt = $pdo->prepare("INSERT INTO tickets (ticket_number, title, description, category, priority, user_id, submitted_by_name, department_id, assigned_to, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $status = $assigned_to ? 'assigned' : 'open';
                $stmt->execute([$ticket_number, $title, $description, $category, $priority, $user_id, $submitted_by_name, $department_id, $assigned_to, $status]);
                $ticket_id = $pdo->lastInsertId();
                break; // success
            } catch (PDOException $e) {
                // 1062 = duplicate key, increment and retry
                if (strpos($e->getMessage(), '1062') !== false) {
                    $nextSequence++;
                    $attempts++;
                    continue;
                }
                throw $e;
            }
        }
        if ($ticket_id === null) {
            throw new RuntimeException('Failed to generate a unique ticket number after multiple attempts.');
        }

        // Notify assigned admin or all admins if not assigned
        if ($assigned_to) {
            $stmt_notif = $pdo->prepare("INSERT INTO notifications (user_id, type, ticket_id, message) VALUES (?, 'new_ticket', ?, ?)");
            $stmt_notif->execute([$assigned_to, $ticket_id, "New ticket assigned to you: #$ticket_number - $title"]);
        } else {
            $admins = $pdo->query("SELECT id FROM users WHERE role IN ('admin', 'top_admin')")->fetchAll(PDO::FETCH_COLUMN);
            foreach ($admins as $admin_id) {
                $stmt_notif = $pdo->prepare("INSERT INTO notifications (user_id, type, ticket_id, message) VALUES (?, 'new_ticket', ?, ?)");
                $stmt_notif->execute([$admin_id, $ticket_id, "New ticket submitted: #$ticket_number - $title"]);
            }
        }

        // Handle file upload
        if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/uploads/';

            // Check if upload directory exists, create if not
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $filename = basename($_FILES['attachment']['name']);
            $targetFilePath = $uploadDir . $filename;

            // Validate file size (max 40 MB)
            $maxFileSize = 40 * 1024 * 1024; // 40 MB
            if ($_FILES['attachment']['size'] > $maxFileSize) {
                die("Error: File size exceeds 40 MB limit.");
            }

            // Validate allowed file types
            $allowedTypes = ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx', 'xls', 'xlsx', 'txt'];
            $fileExt = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            if (!in_array($fileExt, $allowedTypes)) {
                die("Error: Invalid file type. Allowed types: " . implode(', ', $allowedTypes));
            }

            // Move uploaded file
            if (move_uploaded_file($_FILES['attachment']['tmp_name'], $targetFilePath)) {
                // Insert attachment record
                $stmt = $pdo->prepare("INSERT INTO attachments (ticket_id, filename, filepath, uploaded_by) VALUES (?, ?, ?, ?)");
                $stmt->execute([$ticket_id, $filename, 'uploads/' . $filename, $user_id]);
            } else {
                die("Error: Failed to move uploaded file.");
            }
        }

        // Check if request is AJAX
        if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
            echo json_encode(['success' => true, 'message' => 'Ticket submitted successfully.', 'ticket_id' => $ticket_id, 'ticket_number' => $ticket_number]);
            exit;
        } else {
            header("Location: view_tickets.php?id=$ticket_id");
            exit;
        }
    } catch (PDOException $e) {
        die("Database error: " . $e->getMessage());
    }
}

// Fetch categories, departments, and admins for form
$categories = $pdo->query("SELECT name FROM categories ORDER BY name")->fetchAll(PDO::FETCH_COLUMN);
$departments = $pdo->query("SELECT id, name FROM departments")->fetchAll();
$admins = $pdo->query("SELECT id, username FROM users WHERE role IN ('admin', 'top_admin') ORDER BY username")->fetchAll();
// Load priorities defined in Admin Settings
$priorities = $pdo->query("SELECT name FROM priorities ORDER BY level")->fetchAll(PDO::FETCH_COLUMN);
// Fetch all users for submitter selection
$all_users = $pdo->query("SELECT id, username FROM users WHERE status = 'active' ORDER BY username")->fetchAll();
$current_username = $_SESSION['username'] ?? '';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Submit Ticket</title>
    <link rel="icon" href="image/favicon.png" type="image/png"> 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body data-user-role="<?php echo $_SESSION['role']; ?>">
    <?php include 'navbar.php'; ?>
    <div class="container mt-5">
        <h2>Submit a New Ticket</h2>
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
            <div class="mb-3">
                <label for="title" class="form-label"><span style="margin-right: 6px;">📝</span>Title</label>
                <input type="text" name="title" id="title" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="submitted_by_name" class="form-label"><span style="margin-right: 6px;">👤</span>Submitter Name</label>
                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                    <select name="submitted_by_name" id="submitted_by_name" class="form-select">
                        <option value="">-- Select User --</option>
                        <option value="custom">-- Enter Custom Name --</option>
                        <?php foreach ($all_users as $user): ?>
                            <option value="<?php echo htmlspecialchars($user['username']); ?>" <?php echo ($user['username'] === $current_username) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($user['username']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <input type="text" name="submitted_by_name_custom" id="submitted_by_name_custom" class="form-control mt-2" placeholder="Or enter custom name" style="display: none;">
                    <script>
                        document.getElementById('submitted_by_name').addEventListener('change', function() {
                            var customInput = document.getElementById('submitted_by_name_custom');
                            if (this.value === 'custom') {
                                customInput.style.display = 'block';
                                customInput.required = true;
                            } else {
                                customInput.style.display = 'none';
                                customInput.required = false;
                                customInput.value = '';
                            }
                        });
                    </script>
                <?php else: ?>
                    <input type="text" name="submitted_by_name" id="submitted_by_name" class="form-control" placeholder="Enter submitter name (optional)" value="<?php echo htmlspecialchars($current_username); ?>">
                <?php endif; ?>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label"><span style="margin-right: 6px;">🗒️</span>Description</label>
                <textarea name="description" id="description" class="form-control" rows="5" required></textarea>
            </div>
            <div class="mb-3">
                <label for="category" class="form-label"><span style="margin-right: 6px;">📂</span>Category</label>
                <select name="category" id="category" class="form-select" required>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo htmlspecialchars($cat); ?>"><?php echo htmlspecialchars($cat); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="priority" class="form-label"><span style="margin-right: 6px;">⚡</span>Priority</label>
                <select name="priority" id="priority" class="form-select" required>
                    <?php if (!empty($priorities)): ?>
                        <?php foreach ($priorities as $pri): ?>
                            <option value="<?php echo htmlspecialchars($pri); ?>" <?php echo ($pri === 'medium') ? 'selected' : ''; ?>><?php echo htmlspecialchars(ucfirst($pri)); ?></option>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <option value="low">Low</option>
                        <option value="medium" selected>Medium</option>
                        <option value="high">High</option>
                    <?php endif; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="department_id" class="form-label"><span style="margin-right: 6px;">🏢</span>Department</label>
                <select name="department_id" id="department_id" class="form-select">
                    <option value="">Select Department</option>
                    <?php foreach ($departments as $dept): ?>
                        <option value="<?php echo $dept['id']; ?>"><?php echo htmlspecialchars($dept['name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="assigned_to" class="form-label"><span style="margin-right: 6px;">👤</span>Assign to (Optional)</label>
                <select name="assigned_to" id="assigned_to" class="form-select">
                    <option value="">Select Admin/Technician</option>
                    <?php foreach ($admins as $admin): ?>
                        <option value="<?php echo $admin['id']; ?>"><?php echo htmlspecialchars($admin['username']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="attachment" class="form-label"><span style="margin-right: 6px;">📎</span>Attachment</label>
                <input type="file" name="attachment" id="attachment" class="form-control" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,.xls,.xlsx,.txt">
            </div>
            <button type="submit" class="btn btn-primary"><span style="margin-right: 6px;">🚀</span>Submit Ticket</button>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>

</body>
</html>
