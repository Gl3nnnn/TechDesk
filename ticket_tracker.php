<?php
/**
 * Ticket Progress Tracker Functions
 * Provides visual progress tracking for tickets
 */

/**
 * Get ticket progress data
 */
function get_ticket_progress_data($pdo, $ticket_id) {
    // Fetch ticket data
    $stmt = $pdo->prepare("SELECT created_at, status, assigned_to, closed_at FROM tickets WHERE id = ?");
    $stmt->execute([$ticket_id]);
    $ticket = $stmt->fetch();

    if (!$ticket) {
        return [];
    }

    $stages = [
        [
            'label' => 'Ticket Created',
            'icon' => '📝',
            'timestamp' => $ticket['created_at'],
            'status' => 'completed',
            'tooltip' => 'Ticket was submitted'
        ],
        [
            'label' => 'Assigned to Technician',
            'icon' => '👤',
            'timestamp' => null,
            'status' => 'pending',
            'tooltip' => 'Waiting for assignment'
        ],
        [
            'label' => 'Work In Progress',
            'icon' => '⚙️',
            'timestamp' => null,
            'status' => 'pending',
            'tooltip' => 'Technician is working on the ticket'
        ],
        [
            'label' => 'Resolved',
            'icon' => '✅',
            'timestamp' => null,
            'status' => 'pending',
            'tooltip' => 'Issue has been resolved'
        ],
        [
            'label' => 'Closed',
            'icon' => '🔒',
            'timestamp' => null,
            'status' => 'pending',
            'tooltip' => 'Ticket is closed'
        ]
    ];

    // Get assignment timestamp from audit logs
    $stmt_log = $pdo->prepare("SELECT timestamp FROM audit_logs WHERE ticket_id = ? AND action = 'Assignment Change' ORDER BY timestamp ASC LIMIT 1");
    $stmt_log->execute([$ticket_id]);
    $assignment_log = $stmt_log->fetch();
    if ($assignment_log && $ticket['assigned_to']) {
        $stages[1]['timestamp'] = $assignment_log['timestamp'];
        $stages[1]['status'] = 'completed';
        $stages[1]['tooltip'] = 'Assigned to technician';
    }

    // Determine current status
    $current_status = $ticket['status'];

    if ($current_status == 'assigned') {
        $stages[2]['status'] = 'current';
        $stages[2]['timestamp'] = $stages[1]['timestamp'] ?? $ticket['created_at']; // Approximate
    } elseif ($current_status == 'closed') {
        $stages[2]['status'] = 'completed';
        $stages[3]['status'] = 'completed';
        $stages[3]['timestamp'] = $ticket['closed_at'];
        $stages[4]['status'] = 'completed';
        $stages[4]['timestamp'] = $ticket['closed_at'];
    }

    // Mark previous stages as completed if later stages are done
    for ($i = 1; $i < count($stages); $i++) {
        if ($stages[$i]['status'] == 'completed' || $stages[$i]['status'] == 'current') {
            for ($j = 0; $j < $i; $j++) {
                if ($stages[$j]['status'] == 'pending') {
                    $stages[$j]['status'] = 'completed';
                }
            }
        }
    }

    return $stages;
}

/**
 * Render progress tracker HTML
 */
function render_progress_tracker($stages) {
    if (empty($stages)) {
        return '<p>No progress data available.</p>';
    }

    $html = '<div class="ticket-progress-tracker">';
    $html .= '<h4>Ticket Progress</h4>';
    $html .= '<div class="progress-timeline">';

    foreach ($stages as $index => $stage) {
        $class = 'stage ' . $stage['status'];
        $html .= '<div class="' . $class . '" data-bs-toggle="tooltip" data-bs-placement="top" title="' . htmlspecialchars($stage['tooltip']) . '">';
        $html .= '<div class="stage-icon">' . $stage['icon'] . '</div>';
        $html .= '<div class="stage-content">';
        $html .= '<div class="stage-label">' . htmlspecialchars($stage['label']) . '</div>';
        if ($stage['timestamp']) {
            $html .= '<div class="stage-timestamp">' . date('M j, Y g:i A', strtotime($stage['timestamp'])) . '</div>';
        } else {
            $html .= '<div class="stage-timestamp">Pending</div>';
        }
        $html .= '</div>';
        $html .= '</div>';

        if ($index < count($stages) - 1) {
            $line_class = ($stage['status'] == 'completed') ? 'completed' : 'pending';
            $html .= '<div class="progress-line ' . $line_class . '"></div>';
        }
    }

    $html .= '</div>';
    $html .= '</div>';

    return $html;
}
?>
