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
        .header-actions {
            display: flex;
            gap: var(--space-md);
            align-items: center;
        }
        
        @media (max-width: 768px) {
            .header-actions {
                flex-direction: column;
                width: 100%;
            }
            
            .header-actions .btn {
                width: 100%;
            }
        }
    </style>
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
                                        <?php
                                        // Service icons based on service name
                                        $service_name = strtolower($appointment['service_name']);
                                        if (strpos($service_name, 'mow') !== false) {
                                            echo '🌱';
                                        } elseif (strpos($service_name, 'fertil') !== false) {
                                            echo '🌿';
                                        } elseif (strpos($service_name, 'aerat') !== false) {
                                            echo '🔧';
                                        } elseif (strpos($service_name, 'weed') !== false) {
                                            echo '🚫';
                                        } else {
                                            echo '🌱';
                                        }
                                        ?>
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
                                    <?php if ($appointment['status'] === 'pending' || $appointment['status'] === 'confirmed'): ?>
                                        <button class="btn btn-secondary" disabled>Reschedule</button>
                                        <button class="btn btn-danger" disabled>Cancel</button>
                                    <?php elseif ($appointment['status'] === 'completed'): ?>
                                        <button class="btn btn-outline" disabled>View Details</button>
                                        <button class="btn btn-primary" disabled>Book Again</button>
                                    <?php elseif ($appointment['status'] === 'cancelled'): ?>
                                        <button class="btn btn-primary" disabled>Book Again</button>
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
