<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_faq'])) {
        $question = trim($_POST['question']);
        $answer = trim($_POST['answer']);
        $category = trim($_POST['category']);
        if ($question && $answer) {
            $stmt = $pdo->prepare("INSERT INTO faq (question, answer, category, author_id) VALUES (?, ?, ?, ?)");
            $stmt->execute([$question, $answer, $category ?: null, $_SESSION['user_id']]);
            header("Location: admin_faq.php");
            exit;
        }
    } elseif (isset($_POST['edit_faq'])) {
        $id = $_POST['id'];
        $question = trim($_POST['question']);
        $answer = trim($_POST['answer']);
        $category = trim($_POST['category']);
        if ($question && $answer) {
            $stmt = $pdo->prepare("UPDATE faq SET question = ?, answer = ?, category = ? WHERE id = ?");
            $stmt->execute([$question, $answer, $category ?: null, $id]);
            header("Location: admin_faq.php");
            exit;
        }
    } elseif (isset($_POST['delete_faq'])) {
        $id = $_POST['id'];
        $stmt = $pdo->prepare("DELETE FROM faq WHERE id = ?");
        $stmt->execute([$id]);
        header("Location: admin_faq.php");
        exit;
    }
}

// Pagination setup
$per_page = isset($_GET['per_page']) ? (int)$_GET['per_page'] : 20;
if ($per_page < 5) $per_page = 5;
if ($per_page > 100) $per_page = 100;

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;

$offset = ($page - 1) * $per_page;

// Count total FAQs
$total = (int)$pdo->query("SELECT COUNT(*) FROM faq")->fetchColumn();
$total_pages = (int)ceil($total / $per_page);
if ($total_pages < 1) $total_pages = 1;

// Fetch paginated FAQs
$stmt = $pdo->prepare("
    SELECT f.*, u.username AS author 
    FROM faq f 
    LEFT JOIN users u ON f.author_id = u.id 
    ORDER BY f.created_at DESC 
    LIMIT :limit OFFSET :offset
");
$stmt->bindValue(':limit', $per_page, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$faqs = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage FAQ - Helpdesk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" href="image/favicon.png" type="image/png"> 
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="styles.css">
</head>
<body data-user-role="admin">
    <?php include 'navbar.php'; ?>
    <div class="container mt-5">
        <h2>Manage FAQ</h2>
        <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addFaqModal">Add New FAQ</button>

        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Question</th>
                        <th>Category</th>
                        <th>Author</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($faqs): ?>
                        <?php foreach ($faqs as $faq): ?>
                        <tr>
                            <td><?php echo $faq['id']; ?></td>
                            <td><?php echo htmlspecialchars($faq['question']); ?></td>
                            <td><?php echo htmlspecialchars($faq['category'] ?: 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($faq['author'] ?: 'N/A'); ?></td>
                            <td><?php echo $faq['created_at']; ?></td>
                            <td>
                                <button class="btn btn-sm btn-warning"
                                    data-bs-toggle="modal"
                                    data-bs-target="#editFaqModal"
                                    onclick="editFaq(
                                        <?php echo $faq['id']; ?>,
                                        '<?php echo addslashes($faq['question']); ?>',
                                        '<?php echo addslashes($faq['answer']); ?>',
                                        '<?php echo addslashes($faq['category']); ?>'
                                    )">
                                    Edit
                                </button>
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="id" value="<?php echo $faq['id']; ?>">
                                    <button type="submit" name="delete_faq" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this FAQ?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="6" class="text-center text-muted">No FAQs found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php
            $start = $total > 0 ? $offset + 1 : 0;
            $end = min($offset + $per_page, $total);
            $qs = http_build_query(['per_page' => $per_page]);
        ?>

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 mt-3">
            <div class="text-muted small">
                Showing <?php echo number_format($start); ?>–<?php echo number_format($end); ?> of <?php echo number_format($total); ?>
            </div>

            <nav aria-label="FAQ pagination">
                <ul class="pagination mb-0">
                    <?php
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
                    <?php foreach ([10, 20, 25, 50, 100] as $opt): ?>
                        <option value="<?php echo $opt; ?>" <?php if ($per_page == $opt) echo 'selected'; ?>><?php echo $opt; ?></option>
                    <?php endforeach; ?>
                </select>
            </form>
        </div>
    </div>

    <!-- Add FAQ Modal -->
    <div class="modal fade" id="addFaqModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New FAQ</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="question" class="form-label">Question</label>
                            <input type="text" class="form-control" id="question" name="question" required>
                        </div>
                        <div class="mb-3">
                            <label for="answer" class="form-label">Answer</label>
                            <textarea class="form-control" id="answer" name="answer" rows="4" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="category" class="form-label">Category</label>
                            <input type="text" class="form-control" id="category" name="category">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="add_faq" class="btn btn-primary">Add FAQ</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit FAQ Modal -->
    <div class="modal fade" id="editFaqModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit FAQ</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="id" id="editId">
                        <div class="mb-3">
                            <label for="editQuestion" class="form-label">Question</label>
                            <input type="text" class="form-control" id="editQuestion" name="question" required>
                        </div>
                        <div class="mb-3">
                            <label for="editAnswer" class="form-label">Answer</label>
                            <textarea class="form-control" id="editAnswer" name="answer" rows="4" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="editCategory" class="form-label">Category</label>
                            <input type="text" class="form-control" id="editCategory" name="category">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="edit_faq" class="btn btn-primary">Update FAQ</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="script.js"></script>
    <script src="chat.js"></script>
    <?php include 'chat_widget.php'; ?>

    <script>
        function editFaq(id, question, answer, category) {
            document.getElementById('editId').value = id;
            document.getElementById('editQuestion').value = question;
            document.getElementById('editAnswer').value = answer;
            document.getElementById('editCategory').value = category;
        }
    </script>
</body>
</html>
