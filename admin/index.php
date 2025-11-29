<?php
/**
 * Admin Dashboard - Lawrence Jackson Lawn Service
 * 
 * This page displays the admin dashboard with today's schedule, pending requests,
 * quick statistics, recent activity, and business metrics.
 * 
 * Only accessible by admin users.
 */

// Define security constant
define('LJ_LAWN_SERVICE', true);

// Include required files
require_once __DIR__ . '/../includes/headers.php';
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';

// Initialize secure session
init_session();

// Require admin role
require_admin();

// Get current admin user data
$admin_user = get_current_user_data();

// Fetch dashboard statistics
$today_stats = fetch_one(
    "SELECT COUNT(*) as total, 
            SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed, 
            SUM(CASE WHEN status IN ('pending', 'confirmed') THEN 1 ELSE 0 END) as upcoming 
     FROM appointments 
     WHERE appointment_date = CURDATE()",
    []
);

$pending_requests = fetch_one(
    "SELECT COUNT(*) as total FROM appointments WHERE status = 'pending'",
    []
);

$total_clients = fetch_one(
    "SELECT COUNT(*) as total FROM users WHERE role = 'client' AND status = 'active'",
    []
);

$monthly_revenue = fetch_one(
    "SELECT SUM(actual_cost) as revenue 
     FROM appointments 
     WHERE status = 'completed' 
     AND MONTH(completed_at) = MONTH(CURDATE()) 
     AND YEAR(completed_at) = YEAR(CURDATE())",
    []
);

// Fetch today's schedule
$today_schedule = fetch_all(
    "SELECT a.*, u.first_name, u.last_name, u.phone, s.name as service_name, p.address, p.city 
     FROM appointments a 
     JOIN users u ON a.user_id = u.id 
     JOIN services s ON a.service_id = s.id 
     JOIN properties p ON a.property_id = p.id 
     WHERE a.appointment_date = CURDATE() 
     ORDER BY a.appointment_time ASC",
    []
);

// Fetch recent activity
$recent_activity = fetch_all(
    "SELECT al.*, u.first_name, u.last_name 
     FROM audit_log al 
     LEFT JOIN users u ON al.user_id = u.id 
     WHERE al.event_type IN ('appointment_booked', 'appointment_cancelled', 'appointment_completed', 'registration', 'payment_received') 
     ORDER BY al.created_at DESC 
     LIMIT 10",
    []
);

// Calculate pending actions
$pending_appointments_count = $pending_requests['total'] ?? 0;
$unpaid_invoices_count = 0; // Placeholder for future feature
$unread_messages_count = 0; // Placeholder for future feature
$total_pending_actions = $pending_appointments_count + $unpaid_invoices_count + $unread_messages_count;

// Format currency
function format_currency($amount) {
    return '$' . number_format($amount ?? 0, 2);
}

// Format time relative to now
function time_ago($datetime) {
    $time = strtotime($datetime);
    $now = time();
    $diff = $now - $time;
    
    if ($diff < 60) return 'Just now';
    if ($diff < 3600) return floor($diff / 60) . ' min ago';
    if ($diff < 86400) return floor($diff / 3600) . ' hours ago';
    return date('M j, Y', $time);
}

// Get status badge class
function get_status_badge_class($status) {
    switch ($status) {
        case 'pending': return 'status-pending';
        case 'confirmed': return 'status-confirmed';
        case 'in_progress': return 'status-in-progress';
        case 'completed': return 'status-completed';
        case 'cancelled': return 'status-cancelled';
        default: return 'status-unknown';
    }
}

function activity_label($type) {
    switch ($type) {
        case 'appointment_booked': return 'Appointment booked';
        case 'appointment_cancelled': return 'Appointment cancelled';
        case 'appointment_completed': return 'Appointment completed';
        case 'registration': return 'New registration';
        case 'payment_received': return 'Payment received';
        default: return ucfirst(str_replace('_', ' ', $type));
    }
}

function activity_details($activity) {
    $details_raw = $activity['details'] ?? '';
    $data = json_decode($details_raw, true);
    $type = $activity['event_type'] ?? '';

    // If not JSON, return as-is
    if (!is_array($data)) {
        return htmlspecialchars($details_raw ?: 'No details provided');
    }

    $parts = [];
    switch ($type) {
        case 'appointment_booked':
            if (!empty($data['appointment_date'])) {
                $parts[] = 'Scheduled for ' . date('M j, Y', strtotime($data['appointment_date']));
            }
            if (!empty($data['service_id'])) {
                $parts[] = 'Service #' . (int)$data['service_id'];
            }
            if (!empty($data['appointment_id'])) {
                $parts[] = 'Appointment #' . (int)$data['appointment_id'];
            }
            break;
        case 'appointment_cancelled':
            if (!empty($data['reason'])) {
                $parts[] = 'Reason: ' . htmlspecialchars($data['reason']);
            } else {
                $parts[] = 'Cancelled.';
            }
            if (!empty($data['appointment_id'])) {
                $parts[] = 'Appointment #' . (int)$data['appointment_id'];
            }
            break;
        case 'appointment_completed':
            $parts[] = 'Marked as completed';
            if (!empty($data['appointment_id'])) {
                $parts[] = 'Appointment #' . (int)$data['appointment_id'];
            }
            if (isset($data['actual_cost'])) {
                $parts[] = 'Actual: $' . number_format((float)$data['actual_cost'], 2);
            }
            break;
        case 'payment_received':
            if (isset($data['amount'])) {
                $parts[] = 'Amount: $' . number_format((float)$data['amount'], 2);
            }
            if (!empty($data['appointment_id'])) {
                $parts[] = 'Appointment #' . (int)$data['appointment_id'];
            }
            break;
        default:
            // Fallback: print key/value pairs
            foreach ($data as $key => $value) {
                if ($value === '' || $value === null) continue;
                $label = ucfirst(str_replace('_', ' ', $key));
                $parts[] = $label . ': ' . htmlspecialchars(is_scalar($value) ? (string)$value : json_encode($value));
            }
            break;
    }

    if (empty($parts)) {
        return 'No details provided';
    }

    return implode(' · ', $parts);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - LJ Lawn Service</title>
    <link rel="stylesheet" href="/assets/css/main.css">
    <link rel="stylesheet" href="/assets/css/admin-panel.css">
</head>
<body>
    <?php include __DIR__ . '/../includes/partials/admin-header.php'; ?>
    
    <div class="admin-page">
        <header class="admin-page-header">
            <h1>Admin Dashboard</h1>
            <div class="admin-page-actions">
                <a href="/admin/appointments.php" class="btn btn-primary">View All Appointments</a>
                <a href="/admin/clients.php" class="btn btn-secondary">Manage Clients</a>
            </div>
        </header>
            
            <?php include __DIR__ . '/../includes/partials/flash-messages.php'; ?>
            
            <!-- Statistics Grid -->
            <div class="admin-stats-grid">
                <div class="admin-stat-card">
                    <div class="stat-icon">
                        <svg width="32" height="32" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                            <rect x="4" y="5" width="16" height="15" rx="2" fill="none" stroke="currentColor" stroke-width="1.6"/>
                            <path d="M4 9h16M9 3v4m6-4v4" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                            <circle cx="9" cy="13" r="1.1" fill="currentColor"/>
                            <path d="M11 17h5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <div class="stat-value"><?php echo $today_stats['total'] ?? 0; ?></div>
                        <div class="stat-label">Today's Appointments</div>
                        <div class="stat-trend positive"><?php echo ($today_stats['completed'] ?? 0); ?> completed</div>
                    </div>
                </div>
                
                <div class="admin-stat-card">
                    <div class="stat-icon">
                        <svg width="32" height="32" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                            <circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="1.6"/>
                            <path d="M12 7v5l3 2" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <div class="stat-value"><?php echo $pending_requests['total'] ?? 0; ?></div>
                        <div class="stat-label">Pending Requests</div>
                        <div class="stat-trend">Awaiting confirmation</div>
                    </div>
                </div>
                
                <div class="admin-stat-card">
                    <div class="stat-icon">
                        <svg width="32" height="32" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                            <path d="M8 11c1.657 0 3-1.79 3-4S9.657 3 8 3 5 4.79 5 7s1.343 4 3 4Z" fill="none" stroke="currentColor" stroke-width="1.6"/>
                            <path d="M16 11c1.657 0 3-1.79 3-4s-1.343-4-3-4-3 1.79-3 4 1.343 4 3 4Z" fill="none" stroke="currentColor" stroke-width="1.6"/>
                            <path d="M3 20c0-2.761 2.686-5 6-5s6 2.239 6 5" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                            <path d="M14 15.2c.587-.133 1.205-.2 1.84-.2 3.314 0 6 2.239 6 5" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <div class="stat-value"><?php echo $total_clients['total'] ?? 0; ?></div>
                        <div class="stat-label">Total Clients</div>
                        <div class="stat-trend">Active customers</div>
                    </div>
                </div>
                
                <div class="admin-stat-card">
                    <div class="stat-icon">
                        <svg width="32" height="32" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                            <path d="M6 7.5c0-1.38 1.79-2.5 4-2.5h4c2.21 0 4 1.12 4 2.5S16.21 10 14 10H10c-2.21 0-4 1.12-4 2.5S7.79 15 10 15h4c2.21 0 4-1.12 4-2.5M12 5v14" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <div class="stat-value"><?php echo format_currency($monthly_revenue['revenue']); ?></div>
                        <div class="stat-label">Monthly Revenue</div>
                        <div class="stat-trend">This month</div>
                    </div>
                </div>
            </div>
            
            <div class="admin-dashboard-grid">
                <!-- Today's Schedule -->
                <div class="schedule-timeline admin-section">
                    <div class="section-header">
                        <h2>Today's Schedule</h2>
                        <a href="/admin/appointments.php" class="btn-link">View All</a>
                    </div>
                    
                    <?php if (empty($today_schedule)): ?>
                        <div class="empty-state">
                            <p>No appointments scheduled for today.</p>
                            <a href="/admin/appointments.php" class="btn btn-primary">Schedule Appointment</a>
                        </div>
                    <?php else: ?>
                        <div class="timeline-items">
                            <?php foreach ($today_schedule as $appointment): ?>
                                <div class="timeline-item">
                                    <div class="time"><?php echo date('g:i A', strtotime($appointment['appointment_time'])); ?></div>
                                    <div class="appointment-card <?php echo get_status_badge_class($appointment['status']); ?>">
                                        <div class="appointment-header">
                                            <h4><?php echo htmlspecialchars($appointment['first_name'] . ' ' . $appointment['last_name']); ?></h4>
                                            <span class="status-badge <?php echo get_status_badge_class($appointment['status']); ?>">
                                                <?php echo ucfirst($appointment['status']); ?>
                                            </span>
                                        </div>
                                        <div class="appointment-details">
                                            <p><strong>Service:</strong> <?php echo htmlspecialchars($appointment['service_name']); ?></p>
                                            <p><strong>Address:</strong> <?php echo htmlspecialchars($appointment['address'] . ', ' . $appointment['city']); ?></p>
                                            <p><strong>Phone:</strong> <a href="tel:<?php echo htmlspecialchars($appointment['phone']); ?>"><?php echo htmlspecialchars($appointment['phone']); ?></a></p>
                                        </div>
                                        <div class="appointment-actions">
                                            <button onclick="openAppointmentModal(<?php echo $appointment['id']; ?>)" class="btn btn-sm btn-secondary">View Details</button>
                                            <?php if ($appointment['status'] === 'pending'): ?>
                                                <form method="POST" action="/admin/appointments.php" style="display: inline;">
                                                    <input type="hidden" name="action" value="update_status">
                                                    <input type="hidden" name="appointment_id" value="<?php echo $appointment['id']; ?>">
                                                    <input type="hidden" name="new_status" value="confirmed">
                                                    <input type="hidden" name="csrf_token" value="<?php echo get_csrf_token(); ?>">
                                                    <button type="submit" class="btn btn-sm btn-primary">Confirm</button>
                                                </form>
                                            <?php elseif ($appointment['status'] === 'confirmed'): ?>
                                                <form method="POST" action="/admin/appointments.php" style="display: inline;">
                                                    <input type="hidden" name="action" value="update_status">
                                                    <input type="hidden" name="appointment_id" value="<?php echo $appointment['id']; ?>">
                                                    <input type="hidden" name="new_status" value="completed">
                                                    <input type="hidden" name="csrf_token" value="<?php echo get_csrf_token(); ?>">
                                                    <button type="submit" class="btn btn-sm btn-success">Mark Complete</button>
                                                </form>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Pending Actions -->
            <div class="pending-actions admin-section">
                    <div class="section-header">
                        <h2>Pending Actions</h2>
                        <span class="badge"><?php echo $total_pending_actions; ?></span>
                    </div>
                    
                    <?php if ($total_pending_actions === 0): ?>
                        <div class="empty-state">
                            <p>No pending actions. All caught up!</p>
                        </div>
                    <?php else: ?>
                        <div class="pending-items">
                            <?php if ($pending_appointments_count > 0): ?>
                                <div class="pending-item">
                                    <div class="pending-icon">📅</div>
                                    <div class="pending-content">
                                        <h4><?php echo $pending_appointments_count; ?> Pending Appointment<?php echo $pending_appointments_count > 1 ? 's' : ''; ?></h4>
                                        <p>Awaiting confirmation</p>
                                    </div>
                                    <div class="pending-action">
                                        <a href="/admin/appointments.php?status=pending" class="btn btn-sm btn-primary">Review</a>
                                    </div>
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($unpaid_invoices_count > 0): ?>
                                <div class="pending-item">
                                    <div class="pending-icon">💳</div>
                                    <div class="pending-content">
                                        <h4><?php echo $unpaid_invoices_count; ?> Unpaid Invoice<?php echo $unpaid_invoices_count > 1 ? 's' : ''; ?></h4>
                                        <p>Payment collection needed</p>
                                    </div>
                                    <div class="pending-action">
                                        <a href="/admin/reports.php" class="btn btn-sm btn-primary">Send Reminder</a>
                                    </div>
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($unread_messages_count > 0): ?>
                                <div class="pending-item">
                                    <div class="pending-icon">💬</div>
                                    <div class="pending-content">
                                        <h4><?php echo $unread_messages_count; ?> Unread Message<?php echo $unread_messages_count > 1 ? 's' : ''; ?></h4>
                                        <p>Client inquiries</p>
                                    </div>
                                    <div class="pending-action">
                                        <a href="#" class="btn btn-sm btn-primary">View Messages</a>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Recent Activity Feed -->
            <div class="activity-feed">
                <div class="section-header">
                    <h2>Recent Activity</h2>
                    <a href="/admin/reports.php" class="btn-link">View All Reports</a>
                </div>
                
                <?php if (empty($recent_activity)): ?>
                    <div class="empty-state">
                        <p>No recent activity to display.</p>
                    </div>
                <?php else: ?>
                    <div class="activity-items">
                        <?php foreach ($recent_activity as $activity): ?>
                            <div class="activity-item">
                                <div class="activity-icon">
                                    <?php
                                    $icon = '<svg width="24" height="24" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M7 3h10a2 2 0 0 1 2 2v14H5V5a2 2 0 0 1 2-2Z" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><path d="M7 8h10m-8-3v2m6-2v2" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>';
                                    switch ($activity['event_type']) {
                                        case 'appointment_booked':
                                            $icon = '<svg width="24" height="24" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><rect x="4" y="5" width="16" height="15" rx="2" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="M4 9h16M9 3v4m6-4v4" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/><circle cx="9" cy="13" r="1.1" fill="currentColor"/><path d="M11 17h5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>';
                                            break;
                                        case 'appointment_cancelled':
                                            $icon = '<svg width="24" height="24" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="10" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="m9 9 6 6m0-6-6 6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>';
                                            break;
                                        case 'appointment_completed':
                                            $icon = '<svg width="24" height="24" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="10" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="m8.5 12.5 2.5 2.5 4.5-5.5" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>';
                                            break;
                                        case 'registration':
                                            $icon = '<svg width="24" height="24" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="12" cy="8" r="3.5" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="M6 19c0-3 2.686-5 6-5s6 2 6 5" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>';
                                            break;
                                        case 'payment_received':
                                            $icon = '<svg width="24" height="24" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><rect x="4" y="7" width="16" height="10" rx="2" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="M8 11h6m-6 3h4m4-7.5v11" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>';
                                            break;
                                    }
                                    echo $icon;
                                    ?>
                                </div>
                                <div class="activity-content">
                                    <h4><?php echo htmlspecialchars(activity_label($activity['event_type'])); ?></h4>
                                    <p><?php echo activity_details($activity); ?></p>
                                    <div class="activity-meta">
                                        <?php if (!empty($activity['first_name'])): ?>
                                            <span>by <?php echo htmlspecialchars($activity['first_name'] . ' ' . $activity['last_name']); ?></span>
                                        <?php endif; ?>
                                        <span class="activity-time"><?php echo time_ago($activity['created_at']); ?></span>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <?php include __DIR__ . '/../includes/partials/admin-footer.php'; ?>
    
    <!-- Appointment Modal -->
    <?php include __DIR__ . '/../includes/partials/appointment-modal.php'; ?>
    
    <script src="/assets/js/admin.js"></script>
</body>
</html>
