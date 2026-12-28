<?php
/**
 * Client Appointments Page
 *
 * Purpose: Appointment history page displaying all past and upcoming appointments with filtering and proper data access controls
 * Dependencies: Requires includes/auth.php, includes/security.php, includes/db.php, includes/partials/
 * Security: All queries filtered by user_id for data isolation
 *
 * @author Lawrence Jackson Lawn Service - Phase 6: Client Portal
 * @version 1.0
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

// Initialize session and require login
init_session();
require_login();

// Get current user ID
$user_id = get_current_user_id();

// Handle query parameters for filtering
$status_filter = sanitize_string($_GET['status'] ?? 'all');
$valid_statuses = ['all', 'upcoming', 'completed', 'cancelled'];
if (!in_array($status_filter, $valid_statuses)) {
    $status_filter = 'all';
}

// Build query based on filter
$sql = "SELECT a.*, s.name as service_name, s.base_price, p.address, p.city, p.state
        FROM appointments a
        JOIN services s ON a.service_id = s.id
        JOIN properties p ON a.property_id = p.id
        WHERE a.user_id = ?";
$params = [$user_id];

// Add status filter conditions
switch ($status_filter) {
    case 'upcoming':
        $sql .= " AND a.appointment_date >= CURDATE() AND a.status IN ('pending', 'confirmed', 'in_progress')";
        break;
    case 'completed':
        $sql .= " AND a.status = 'completed'";
        break;
    case 'cancelled':
        $sql .= " AND a.status = 'cancelled'";
        break;
    // 'all' doesn't need additional conditions
}

// Order by date (most recent first)
$sql .= " ORDER BY a.appointment_date DESC, a.appointment_time DESC";

// Fetch appointments
$appointments = fetch_all($sql, $params);

function render_service_icon(string $service_name): string {
    $name = strtolower($service_name);

    $icons = [
        'mow' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M5 15a3 3 0 0 1 3-3h4.59l-1.3-3.25a1 1 0 0 1 .93-1.37h1.78l1.2 3h1.8a1 1 0 0 1 0 2h-.97l1.15 3H20v2h-1a3 3 0 0 1-6 0H9a3 3 0 0 1-6 0 3 3 0 0 1 2-2.83V15zm2.17 1a3 3 0 0 1 5.66 0H7.17zM6 18a1 1 0 1 0-1-1 1 1 0 0 0 1 1zm10 0a1 1 0 1 0-1-1 1 1 0 0 0 1 1z"/></svg>',
        'fertil' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M18 3H6a1 1 0 0 0-1 1v16l7-3 7 3V4a1 1 0 0 0-1-1zm-8.5 8.5a.75.75 0 1 1 .75-.75.75.75 0 0 1-.75.75zm3 2a.75.75 0 1 1 .75-.75.75.75 0 0 1-.75.75zm1-5a.75.75 0 1 1 .75-.75.75.75 0 0 1-.75.75zm-2.5-1a.75.75 0 1 1 .75-.75.75.75 0 0 1-.75.75z"/></svg>',
        'aerat' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M4 8c0-2.21 2.02-4 4.5-4H18a1 1 0 0 1 0 2H8.5C7.12 6 6 6.9 6 8s1.12 2 2.5 2H17a3 3 0 0 1 0 6h-1.5a1 1 0 0 1 0-2H17c.83 0 1.5-.45 1.5-1s-.67-1-1.5-1H8.5C6.02 12 4 10.21 4 8zm2 8a1 1 0 0 1 1-1h3.5a1 1 0 0 1 0 2H7a1 1 0 0 1-1-1z"/></svg>',
        'weed' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M11 21v-4.17l-1.88 1.88-1.41-1.41L11 13v-2.17l-1.88 1.88-1.41-1.41L11 8V4h2v4l3.29-3.29 1.41 1.41L13 10.83V13l3.29-3.29 1.41 1.41L13 15.83V21z"/></svg>',
        'package' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M3 7.2 12 12l9-4.8-9-4.8-9 4.8zm0 2.3v7.3l9 4.8v-7.3l-9-4.8zm18 0-9 4.8v7.3l9-4.8v-7.3z"/></svg>',
        'landsc' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M15.5 4a2.5 2.5 0 0 0-2.06 1.1L11 9.5 7.06 5.1a2.5 2.5 0 0 0-3.88 3.1l4.42 5.9L4 17.5 6.5 20l3.6-3.6 5.9 4.42a2.5 2.5 0 0 0 3.1-3.88L15.5 13l4.4-2.44a2.5 2.5 0 0 0-2.4-4.38L13 8.5 14.9 5.9A2.5 2.5 0 0 0 15.5 4z"/></svg>',
        'soil' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 2a5 5 0 0 0-5 5v2H5a1 1 0 0 0-1 1v2.59l-1.7 1.7a1 1 0 0 0 0 1.42l2 2a1 1 0 0 0 1.42 0L8 15.41V21a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V9a7 7 0 0 0-7-7zm0 2a5 5 0 0 1 5 5v1H9V7a3 3 0 0 1 3-3z"/></svg>',
        'default' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 2a5 5 0 0 1 5 5c0 3.75-5 9-5 9s-5-5.25-5-9a5 5 0 0 1 5-5zm0 6.5a1.5 1.5 0 1 0-1.5-1.5A1.5 1.5 0 0 0 12 8.5zM7 19h10v2H7z"/></svg>',
    ];

    foreach (['mow', 'fertil', 'aerat', 'weed', 'package', 'landsc', 'soil'] as $key) {
        if (strpos($name, $key) !== false) {
            return $icons[$key];
        }
    }

    return $icons['default'];
}

// Get counts for filter tabs
$count_total = fetch_one("SELECT COUNT(*) as total FROM appointments WHERE user_id = ?", [$user_id])['total'];
$count_upcoming = fetch_one(
    "SELECT COUNT(*) as total FROM appointments WHERE user_id = ? AND appointment_date >= CURDATE() AND status IN ('pending', 'confirmed', 'in_progress')",
    [$user_id]
)['total'];
$count_completed = fetch_one("SELECT COUNT(*) as total FROM appointments WHERE user_id = ? AND status = 'completed'", [$user_id])['total'];
$count_cancelled = fetch_one("SELECT COUNT(*) as total FROM appointments WHERE user_id = ? AND status = 'cancelled'", [$user_id])['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include __DIR__ . '/../includes/partials/meta-tags.php'; ?>
    <?php render_meta_tags('My Appointments', 'View your appointment history and upcoming services'); ?>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/main.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/client-portal.css">
    <style>
        .appointments-page .container {
            max-width: 1100px;
        }
        .header-actions {
            display: flex;
            gap: var(--space-md);
            align-items: center;
        }
        .appointment-cards {
            gap: var(--space-lg);
        }
        .appointment-card {
            border: 1px solid var(--color-light-gray);
            box-shadow: var(--shadow-subtle);
        }
        .appointment-header {
            align-items: center;
        }
        .appointment-details h3 {
            margin-bottom: var(--space-xs);
        }
        .appointment-actions {
            justify-content: flex-end;
        }
        @media (max-width: 768px) {
            .header-actions {
                flex-direction: column;
                width: 100%;
            }
            .header-actions .btn {
                width: 100%;
            }
            .appointment-actions {
                justify-content: flex-start;
            }
        }
    </style>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/redesign/portal.css?v=arch">
</head>
<body>
    <?php include __DIR__ . '/../includes/partials/header.php'; ?>
    <?php include __DIR__ . '/../includes/partials/flash-messages.php'; ?>

    <main class="appointments-page">
        <div class="container">
            <div class="page-header">
                <h1>My Appointments</h1>
                <div class="header-actions">
                    <a href="<?php echo BASE_URL; ?>/client/calendar.php" class="btn btn-outline">Calendar View</a>
                    <a href="<?php echo BASE_URL; ?>/client/book-appointment.php" class="btn btn-primary">Book New Service</a>
                </div>
            </div>

            <!-- Filter Tabs -->
            <nav class="filter-tabs" aria-label="Appointment filters">
                <a href="<?php echo BASE_URL; ?>/client/appointments.php?status=all"
                   class="filter-tab <?php echo $status_filter === 'all' ? 'active' : ''; ?>">
                    All
                    <span class="tab-count"><?php echo $count_total; ?></span>
                </a>
                <a href="<?php echo BASE_URL; ?>/client/appointments.php?status=upcoming"
                   class="filter-tab <?php echo $status_filter === 'upcoming' ? 'active' : ''; ?>">
                    Upcoming
                    <span class="tab-count"><?php echo $count_upcoming; ?></span>
                </a>
                <a href="<?php echo BASE_URL; ?>/client/appointments.php?status=completed"
                   class="filter-tab <?php echo $status_filter === 'completed' ? 'active' : ''; ?>">
                    Completed
                    <span class="tab-count"><?php echo $count_completed; ?></span>
                </a>
                <a href="<?php echo BASE_URL; ?>/client/appointments.php?status=cancelled"
                   class="filter-tab <?php echo $status_filter === 'cancelled' ? 'active' : ''; ?>">
                    Cancelled
                    <span class="tab-count"><?php echo $count_cancelled; ?></span>
                </a>
            </nav>

            <!-- Appointments List -->
            <section class="appointments-list">
                <?php if (!empty($appointments)): ?>
                    <div class="appointment-cards">
                        <?php foreach ($appointments as $appointment): ?>
                            <div class="appointment-card" data-appointment-id="<?php echo $appointment['id']; ?>">
                                <div class="appointment-header">
                                    <div class="service-icon">
                                        <?php echo render_service_icon($appointment['service_name']); ?>
                                    </div>
                                    <div class="appointment-details">
                                        <h3><?php echo sanitize_string($appointment['service_name']); ?></h3>
                                        <div class="date-time">
                                            <?php
                                            echo date('l, F j, Y \a\t g:i A',
                                                strtotime($appointment['appointment_date'] . ' ' . $appointment['appointment_time'])
                                            );
                                            ?>
                                        </div>
                                        <div class="address">
                                            <?php echo sanitize_string($appointment['address']); ?>,
                                            <?php echo sanitize_string($appointment['city']); ?>,
                                            <?php echo sanitize_string($appointment['state']); ?>
                                        </div>
                                        <?php if ($appointment['estimated_cost']): ?>
                                            <div class="cost">
                                                Estimated Cost: $<?php echo number_format($appointment['estimated_cost'], 2); ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="appointment-status">
                                        <span class="badge status-<?php echo str_replace('_', '-', $appointment['status']); ?>">
                                            <?php echo ucfirst(str_replace('_', ' ', $appointment['status'])); ?>
                                        </span>
                                    </div>
                                </div>

                                <?php if ($appointment['notes']): ?>
                                    <div class="appointment-notes">
                                        <h4>Notes:</h4>
                                        <p><?php echo sanitize_string($appointment['notes']); ?></p>
                                    </div>
                                <?php endif; ?>

                                <div class="appointment-actions">
                                    <?php if (in_array($appointment['status'], ['pending', 'confirmed', 'in_progress'], true)): ?>
                                        <a class="btn btn-secondary" href="<?php echo BASE_URL; ?>/client/reschedule-appointment.php?id=<?php echo (int)$appointment['id']; ?>">
                                            Reschedule
                                        </a>
                                        <a class="btn btn-danger" href="<?php echo BASE_URL; ?>/client/cancel-appointment.php?id=<?php echo (int)$appointment['id']; ?>">
                                            Cancel
                                        </a>
                                    <?php elseif ($appointment['status'] === 'completed'): ?>
                                        <a class="btn btn-outline" href="<?php echo BASE_URL; ?>/client/appointment-details.php?id=<?php echo (int)$appointment['id']; ?>">
                                            View Details
                                        </a>
                                        <a class="btn btn-primary" href="<?php echo BASE_URL; ?>/client/book-appointment.php?service_id=<?php echo (int)$appointment['service_id']; ?>">
                                            Book Again
                                        </a>
                                    <?php elseif ($appointment['status'] === 'cancelled'): ?>
                                        <a class="btn btn-primary" href="<?php echo BASE_URL; ?>/client/book-appointment.php?service_id=<?php echo (int)$appointment['service_id']; ?>">
                                            Book Again
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="empty-icon">📅</div>
                        <h3>
                            <?php
                            switch ($status_filter) {
                                case 'upcoming':
                                    echo 'No upcoming appointments';
                                    break;
                                case 'completed':
                                    echo 'No completed services yet';
                                    break;
                                case 'cancelled':
                                    echo 'No cancelled appointments';
                                    break;
                                default:
                                    echo 'No appointments yet';
                            }
                            ?>
                        </h3>
                        <p>
                            <?php
                            switch ($status_filter) {
                                case 'upcoming':
                                    echo 'Schedule your next service to keep your lawn looking great.';
                                    break;
                                case 'completed':
                                    echo 'Your completed services will appear here after your first appointment.';
                                    break;
                                case 'cancelled':
                                    echo 'You don\'t have any cancelled appointments.';
                                    break;
                                default:
                                    echo 'Book your first lawn care service to get started.';
                            }
                            ?>
                        </p>
                        <a href="<?php echo BASE_URL; ?>/client/book-appointment.php" class="btn btn-primary">Book New Service</a>
                    </div>
                <?php endif; ?>
            </section>
        </div>
    </main>

    <?php include __DIR__ . '/../includes/partials/footer.php'; ?>
    <script src="<?php echo BASE_URL; ?>/assets/js/main.js" defer></script>
</body>
</html>
