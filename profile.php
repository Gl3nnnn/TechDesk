<?php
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
$errors = [];
$success = '';

// Fetch current user data
$stmt = $pdo->prepare("SELECT username, email, profile_picture FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Fetch account statistics
$stats = $pdo->prepare("
    SELECT
        COUNT(*) as total_tickets,
        COUNT(CASE WHEN status = 'closed' THEN 1 END) as resolved_tickets,
        AVG(CASE WHEN status = 'closed' AND closed_at IS NOT NULL THEN TIMESTAMPDIFF(HOUR, created_at, closed_at) END) as avg_resolution_hours
    FROM tickets
    WHERE user_id = ?
");
$stats->execute([$user_id]);
$user_stats = $stats->fetch();

// For admin users, also show assigned tickets
if ($_SESSION['role'] == 'admin') {
    $agent_stats = $pdo->prepare("
        SELECT COUNT(*) as resolved_as_agent
        FROM tickets
        WHERE assigned_to = ? AND status = 'closed'
    ");
    $agent_stats->execute([$user_id]);
    $agent_data = $agent_stats->fetch();
    $user_stats['resolved_as_agent'] = $agent_data['resolved_as_agent'];
}

if ($_SESSION['role'] == 'admin') {
    $agent_stats = $pdo->prepare("
        SELECT COUNT(*) as assigned_tickets
        FROM tickets
        WHERE assigned_to = ?
    ");
    $agent_stats->execute([$user_id]);
    $agent_data = $agent_stats->fetch();
    $user_stats['assigned_tickets'] = $agent_data['assigned_tickets'];

    // Compute average resolution time for admins based on assigned tickets
    $avg_stmt = $pdo->prepare("SELECT AVG(TIMESTAMPDIFF(HOUR, created_at, closed_at)) AS avg_hours FROM tickets WHERE assigned_to = ? AND status = 'closed' AND closed_at IS NOT NULL");
    $avg_stmt->execute([$user_id]);
    $avg_hours = $avg_stmt->fetchColumn();
    if ($avg_hours !== false && $avg_hours !== null) {
        $user_stats['avg_resolution_hours'] = $avg_hours;
    }
}

// Fetch comprehensive recent activity
$recent_activities = [];

// Get user's own ticket activities
$user_tickets = $pdo->prepare("
    SELECT 
        'ticket_created' as activity_type,
        id as reference_id,
        title as description,
        created_at as activity_date,
        status
    FROM tickets
    WHERE user_id = ?
    ORDER BY created_at DESC
    LIMIT 10
");
$user_tickets->execute([$user_id]);
$ticket_activities = $user_tickets->fetchAll();

// Get notifications (recent activities)
$notifications = $pdo->prepare("
    SELECT 
        'notification' as activity_type,
        id as reference_id,
        type,
        message as description,
        created_at as activity_date,
        'info' as status
    FROM notifications
    WHERE user_id = ?
    ORDER BY created_at DESC
    LIMIT 10
");
$notifications->execute([$user_id]);
$notification_activities = $notifications->fetchAll();

// For admin users, get additional activities
if ($_SESSION['role'] == 'admin') {
    // Get tickets assigned to this admin
    $assigned_tickets = $pdo->prepare("
        SELECT 
            'ticket_assigned' as activity_type,
            id as reference_id,
            title as description,
            updated_at as activity_date,
            status
        FROM tickets
        WHERE assigned_to = ?
        ORDER BY updated_at DESC
        LIMIT 10
    ");
    $assigned_tickets->execute([$user_id]);
    $assigned_activities = $assigned_tickets->fetchAll();
    
    // Get tickets resolved by this admin
    $resolved_tickets = $pdo->prepare("
        SELECT 
            'ticket_resolved' as activity_type,
            id as reference_id,
            title as description,
            closed_at as activity_date,
            'closed' as status
        FROM tickets
        WHERE assigned_to = ? AND status = 'closed' AND closed_at IS NOT NULL
        ORDER BY closed_at DESC
        LIMIT 10
    ");
    $resolved_tickets->execute([$user_id]);
    $resolved_activities = $resolved_tickets->fetchAll();
    
    // Merge all activities
    $recent_activities = array_merge($ticket_activities, $notification_activities, $assigned_activities, $resolved_activities);
} else {
    // For regular users, merge tickets and notifications
    $recent_activities = array_merge($ticket_activities, $notification_activities);
}

// Sort all activities by date (most recent first)
usort($recent_activities, function($a, $b) {
    return strtotime($b['activity_date']) - strtotime($a['activity_date']);
});

// Limit to 15 most recent activities
$recent_activities = array_slice($recent_activities, 0, 15);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'change_password') {
        // Handle password change
        $current_password = $_POST['current_password'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];

        // Verify current password
        $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        $stored_password = $stmt->fetchColumn();

        if (!password_verify($current_password, $stored_password)) {
            $errors[] = "Current password is incorrect.";
        } elseif (strlen($new_password) < 8) {
            $errors[] = "New password must be at least 8 characters long.";
        } elseif ($new_password !== $confirm_password) {
            $errors[] = "New passwords do not match.";
        } else {
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
            $stmt->execute([$hashed_password, $user_id]);
            $success = "Password changed successfully.";
        }
    } else {
        // Handle profile update
        $username = trim($_POST['username']);
        $email = trim($_POST['email']);

        if (empty($username)) {
            $errors[] = "Username is required.";
        }
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Valid email is required.";
        }

        // Handle profile picture upload
        $profile_picture = $user['profile_picture'];
        if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['profile_picture'];
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
            $max_size = 2 * 1024 * 1024; // 2MB

            if (!in_array($file['type'], $allowed_types)) {
                $errors[] = "Only JPEG, PNG, and GIF images are allowed.";
            } elseif ($file['size'] > $max_size) {
                $errors[] = "File size must be less than 2MB.";
            } else {
                $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
                $filename = 'profile_' . $user_id . '_' . time() . '.' . $extension;
                $upload_path = 'uploads/' . $filename;

                if (move_uploaded_file($file['tmp_name'], $upload_path)) {
                    // Delete old profile picture if exists
                    if ($user['profile_picture'] && file_exists('uploads/' . $user['profile_picture'])) {
                        unlink('uploads/' . $user['profile_picture']);
                    }
                    $profile_picture = $filename;
                } else {
                    $errors[] = "Failed to upload profile picture.";
                }
            }
        }

        if (empty($errors)) {
            $stmt = $pdo->prepare("UPDATE users SET username = ?, email = ?, profile_picture = ? WHERE id = ?");
            $stmt->execute([$username, $email, $profile_picture, $user_id]);
            $success = "Profile updated successfully.";
            // Refresh user data
            $stmt = $pdo->prepare("SELECT username, email, profile_picture FROM users WHERE id = ?");
            $stmt->execute([$user_id]);
            $user = $stmt->fetch();
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Profile - Helpdesk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <style>
        .activity-item {
            display: flex;
            align-items: flex-start;
            padding: 1rem;
            margin-bottom: 0.75rem;
            background: #f8f9fa;
            border-radius: 10px;
            border-left: 4px solid #dee2e6;
            transition: all 0.3s ease;
        }
        
        .activity-item:hover {
            background: #e9ecef;
            transform: translateX(5px);
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        
        .activity-icon {
            margin-right: 1rem;
            flex-shrink: 0;
        }
        
        .activity-icon-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            font-size: 1.2rem;
            color: white;
        }
        
        .activity-content {
            flex: 1;
            min-width: 0;
        }
        
        .activity-title {
            display: block;
            font-weight: 600;
            color: #495057;
            margin-bottom: 0.25rem;
        }
        
        .activity-description {
            display: block;
            color: #6c757d;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }
        
        .activity-meta {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            flex-wrap: wrap;
        }
        
        .activity-date {
            font-size: 0.8rem;
            color: #6c757d;
            display: flex;
            align-items: center;
        }
        
        .status-open { background-color: #17a2b8 !important; }
        .status-in-progress { background-color: #ffc107 !important; color: #000 !important; }
        .status-closed { background-color: #28a745 !important; }
        .status-cancelled { background-color: #dc3545 !important; }
        
        .recent-activity-list {
            max-height: 400px;
            overflow-y: auto;
            padding-right: 0.5rem;
        }
        
        .recent-activity-list::-webkit-scrollbar {
            width: 4px;
        }
        
        .recent-activity-list::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 2px;
        }
        
        .recent-activity-list::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 2px;
        }
        
        .recent-activity-list::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }
        
        @media (max-width: 768px) {
            .activity-item {
                padding: 0.75rem;
            }
            
            .activity-icon-badge {
                width: 35px;
                height: 35px;
                font-size: 1rem;
            }
            
            .activity-meta {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }
        }
    </style>
</head>
<body data-user-role="<?php echo htmlspecialchars($_SESSION['role']); ?>">
    <?php include 'navbar.php'; ?>
    <div class="profile-container">
        <div class="profile-header">
            <h2><span class="notification-icon type-user_profile"></span> Profile</h2>
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo htmlspecialchars($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
        </div>

        <!-- Account Statistics - Full Width -->
        <div class="profile-section stats-section">
            <h3><span class="notification-icon type-system"></span> Account Statistics</h3>
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">📊</div>
                    <div class="stat-value"><?php echo $user_stats['total_tickets']; ?></div>
                    <div class="stat-label">Total Tickets</div>
                </div>
                <?php if ($_SESSION['role'] == 'admin'): ?>
                <div class="stat-card">
                    <div class="stat-icon">✅</div>
                    <div class="stat-value"><?php echo $user_stats['resolved_as_agent']; ?></div>
                    <div class="stat-label">Resolved as Agent</div>
                </div>
                <?php else: ?>
                <div class="stat-card">
                    <div class="stat-icon">✅</div>
                    <div class="stat-value"><?php echo $user_stats['resolved_tickets']; ?></div>
                    <div class="stat-label">Resolved Tickets</div>
                </div>
                <?php endif; ?>
                <?php if ($_SESSION['role'] == 'admin' && isset($user_stats['assigned_tickets'])): ?>
                <div class="stat-card">
                    <div class="stat-icon">📋</div>
                    <div class="stat-value"><?php echo $user_stats['assigned_tickets']; ?></div>
                    <div class="stat-label">Assigned Tickets</div>
                </div>
                <?php endif; ?>
                <div class="stat-card">
                    <div class="stat-icon">⏱️</div>
                    <div class="stat-value"><?php echo $user_stats['avg_resolution_hours'] ? number_format($user_stats['avg_resolution_hours'], 1) . 'h' : 'N/A'; ?></div>
                    <div class="stat-label">Avg Resolution Time</div>
                </div>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="profile-content-grid">
            <!-- Left Column -->
            <div class="profile-left-column">
                <!-- Profile Information -->
                <div class="profile-section">
                    <h3><span class="notification-icon type-user_profile"></span> Profile Information</h3>
                    <div class="mb-3">
                        <p><strong>Username:</strong> <?php echo htmlspecialchars($user['username']); ?></p>
                        <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
                        <?php if (!empty($user['profile_picture'])): ?>
                            <div>
                                <img src="uploads/<?php echo htmlspecialchars($user['profile_picture']); ?>" alt="Profile Picture" class="profile-picture-preview">
                            </div>
                        <?php endif; ?>
                    </div>
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#updateProfileModal">
                        <span class="form-icon type-update"></span> Update Profile
                    </button>
                </div>
            </div>

            <!-- Right Column -->
            <div class="profile-right-column">
                <!-- Recent Activity -->
                <div class="profile-section">
                    <h3><span class="notification-icon type-new_ticket"></span> Recent Activity</h3>
                    <?php if (empty($recent_activities)): ?>
                        <p class="text-muted">No recent activity to display.</p>
                    <?php else: ?>
                        <div class="recent-activity-list">
                            <?php foreach ($recent_activities as $activity): ?>
                                <div class="activity-item">
                                    <div class="activity-icon">
                                        <?php
                                        $icon = '';
                                        $color = '';
                                        switch($activity['activity_type']) {
                                            case 'ticket_created':
                                                $icon = '📝';
                                                $color = 'primary';
                                                break;
                                            case 'ticket_assigned':
                                                $icon = '👤';
                                                $color = 'info';
                                                break;
                                            case 'ticket_resolved':
                                                $icon = '✅';
                                                $color = 'success';
                                                break;
                                            case 'notification':
                                                $icon = '🔔';
                                                $color = 'warning';
                                                break;
                                            default:
                                                $icon = '📋';
                                                $color = 'secondary';
                                        }
                                        ?>
                                        <span class="activity-icon-badge bg-<?php echo $color; ?>"><?php echo $icon; ?></span>
                                    </div>
                                    <div class="activity-content">
                                        <div class="activity-info">
                                            <?php if ($activity['activity_type'] == 'ticket_created'): ?>
                                                <span class="activity-title">Created ticket #<?php echo $activity['reference_id']; ?></span>
                                                <span class="activity-description"><?php echo htmlspecialchars(substr($activity['description'], 0, 60)); ?><?php echo strlen($activity['description']) > 60 ? '...' : ''; ?></span>
                                            <?php elseif ($activity['activity_type'] == 'ticket_assigned'): ?>
                                                <span class="activity-title">Assigned ticket #<?php echo $activity['reference_id']; ?></span>
                                                <span class="activity-description"><?php echo htmlspecialchars(substr($activity['description'], 0, 60)); ?><?php echo strlen($activity['description']) > 60 ? '...' : ''; ?></span>
                                            <?php elseif ($activity['activity_type'] == 'ticket_resolved'): ?>
                                                <span class="activity-title">Resolved ticket #<?php echo $activity['reference_id']; ?></span>
                                                <span class="activity-description"><?php echo htmlspecialchars(substr($activity['description'], 0, 60)); ?><?php echo strlen($activity['description']) > 60 ? '...' : ''; ?></span>
                                            <?php elseif ($activity['activity_type'] == 'notification'): ?>
                                                <span class="activity-title">System Notification</span>
                                                <span class="activity-description"><?php echo htmlspecialchars(substr($activity['description'], 0, 60)); ?><?php echo strlen($activity['description']) > 60 ? '...' : ''; ?></span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="activity-meta">
                                            <?php if (isset($activity['status']) && $activity['activity_type'] != 'notification'): ?>
                                                <span class="badge status-<?php echo $activity['status']; ?>"><?php echo ucfirst($activity['status']); ?></span>
                                            <?php endif; ?>
                                            <span class="activity-date">
                                                <i class="fas fa-clock me-1"></i>
                                                <?php 
                                                $date = new DateTime($activity['activity_date']);
                                                $now = new DateTime();
                                                $diff = $now->diff($date);
                                                
                                                if ($diff->days > 0) {
                                                    echo $date->format('M j, Y');
                                                } elseif ($diff->h > 0) {
                                                    echo $diff->h . 'h ago';
                                                } elseif ($diff->i > 0) {
                                                    echo $diff->i . 'm ago';
                                                } else {
                                                    echo 'Just now';
                                                }
                                                ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Password Change -->
                <div class="profile-section">
                    <h3><span class="notification-icon type-system"></span> Change Password</h3>
                    <p>Update your password to keep your account secure.</p>
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#changePasswordModal">
                        <span class="form-icon type-update"></span> Change Password
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Update Profile Modal -->
    <div class="modal fade" id="updateProfileModal" tabindex="-1" aria-labelledby="updateProfileModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="updateProfileModalLabel">Update Profile</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" novalidate enctype="multipart/form-data">
                    <div class="modal-body">
                        <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
                        <div class="mb-3">
                            <label for="modal_username" class="form-label"><span class="form-icon type-username"></span>Username</label>
                            <input type="text" class="form-control" id="modal_username" name="username" required value="<?php echo htmlspecialchars($user['username']); ?>">
                        </div>
                        <div class="mb-3">
                            <label for="modal_email" class="form-label"><span class="form-icon type-email"></span>Email</label>
                            <input type="email" class="form-control" id="modal_email" name="email" required value="<?php echo htmlspecialchars($user['email']); ?>">
                        </div>
                        <div class="mb-3">
                            <label for="modal_profile_picture" class="form-label"><span class="form-icon type-profile-picture"></span>Profile Picture</label>
                            <?php if (!empty($user['profile_picture'])): ?>
                                <div class="mb-2">
                                    <img src="uploads/<?php echo htmlspecialchars($user['profile_picture']); ?>" alt="Current Profile Picture" class="profile-picture-preview">
                                </div>
                            <?php endif; ?>
                            <input type="file" class="form-control" id="modal_profile_picture" name="profile_picture" accept="image/*">
                            <small class="form-text text-muted">Leave empty to keep current picture. Max 2MB, JPEG/PNG/GIF only.</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary"><span class="form-icon type-update"></span>Update Profile</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Change Password Modal -->
    <div class="modal fade" id="changePasswordModal" tabindex="-1" aria-labelledby="changePasswordModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="changePasswordModalLabel">Change Password</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" novalidate>
                    <div class="modal-body">
                        <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
                        <input type="hidden" name="action" value="change_password">
                        <div class="mb-3">
                            <label for="modal_current_password" class="form-label"><span class="form-icon type-update"></span>Current Password</label>
                            <input type="password" class="form-control" id="modal_current_password" name="current_password" required>
                        </div>
                        <div class="mb-3">
                            <label for="modal_new_password" class="form-label"><span class="form-icon type-update"></span>New Password</label>
                            <input type="password" class="form-control" id="modal_new_password" name="new_password" required minlength="8">
                        </div>
                        <div class="mb-3">
                            <label for="modal_confirm_password" class="form-label"><span class="form-icon type-update"></span>Confirm New Password</label>
                            <input type="password" class="form-control" id="modal_confirm_password" name="confirm_password" required minlength="8">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary"><span class="form-icon type-update"></span>Change Password</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
    <script src="chat.js"></script>

    <!-- Include Chat Widget -->
    <?php include 'chat_widget.php'; ?>
</body>
</html>
