<?php
/**
 * Client Dashboard Page
 *
 * Purpose: Main client dashboard displaying upcoming appointments, quick stats, recent service history, and quick actions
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

// Get current user data
$user = get_current_user_data();
$user_id = get_current_user_id();

// Fetch upcoming appointments
$upcoming_appointments = fetch_all(
    "SELECT a.*, s.name as service_name, s.base_price, p.address, p.city, p.state
     FROM appointments a
     JOIN services s ON a.service_id = s.id
     JOIN properties p ON a.property_id = p.id
     WHERE a.user_id = ? AND a.appointment_date >= CURDATE() AND a.status IN ('pending', 'confirmed', 'in_progress')
     ORDER BY a.appointment_date ASC, a.appointment_time ASC
     LIMIT 5",
    [$user_id]
);

// Fetch recent service history
$service_history = fetch_all(
    "SELECT a.*, s.name as service_name, p.address
     FROM appointments a
     JOIN services s ON a.service_id = s.id
     JOIN properties p ON a.property_id = p.id
     WHERE a.user_id = ? AND a.status = 'completed'
     ORDER BY a.completed_at DESC
     LIMIT 5",
    [$user_id]
);

// Calculate quick stats
$total_services_result = fetch_one(
    "SELECT COUNT(*) as total FROM appointments WHERE user_id = ? AND status = 'completed'",
    [$user_id]
);
$total_services = $total_services_result['total'] ?? 0;

// Get next appointment
$next_appointment = !empty($upcoming_appointments) ? $upcoming_appointments[0] : null;

// Fetch primary property
$primary_property = fetch_one(
    "SELECT * FROM properties WHERE user_id = ? ORDER BY created_at ASC LIMIT 1",
    [$user_id]
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include __DIR__ . '/../includes/partials/meta-tags.php'; ?>
    <?php render_meta_tags('Dashboard', 'Manage your lawn care appointments and account'); ?>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/main.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/client-portal.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/redesign/portal.css?v=arch">
</head>
<body>
    <?php include __DIR__ . '/../includes/partials/client-header.php'; ?>
    <?php include __DIR__ . '/../includes/partials/flash-messages.php'; ?>

    <div class="client-dashboard__wrap">
<?php
$next_status = $next_appointment ? ucfirst(str_replace('_', ' ', $next_appointment['status'])) : 'No visit booked';
$recent_service = $service_history[0] ?? null;
$next_service_date = $next_appointment ? date('F j, Y', strtotime($next_appointment['appointment_date'])) : null;
$next_service_time = $next_appointment ? date('g:i A', strtotime($next_appointment['appointment_time'])) : null;
$next_service_address = $next_appointment ? sprintf(
    '%s, %s %s',
    sanitize_string($next_appointment['address']),
    sanitize_string($next_appointment['city']),
    sanitize_string($next_appointment['state'])
) : null;
?>
    <main class="client-dashboard">
        <div class="container">
            <!-- Intro -->
            <header class="dashboard-intro">
                <div>
                    <h1>Welcome, <?php echo sanitize_string($user['first_name']); ?>!</h1>
                    <p class="intro-subtitle">Your lawn care schedule</p>
                </div>
                <p class="intro-date"><?php echo date('l, F j, Y'); ?></p>
            </header>

            <!-- Summary Stats -->
            <section class="dashboard-summary">
                <article class="summary-card">
                    <span class="summary-label">Services completed</span>
                    <span class="summary-value"><?php echo $total_services; ?></span>
                </article>
                <article class="summary-card">
                    <span class="summary-label">Next visit</span>
                    <span class="summary-value">
                        <?php echo $next_service_date ? $next_service_date : '—'; ?>
                    </span>
                </article>
                <article class="summary-card">
                    <span class="summary-label">Visit status</span>
                    <span class="summary-value"><?= sanitize_string($next_status) ?></span>
                </article>
            </section>

            <!-- Upcoming Appointment Highlight -->
            <section class="dashboard-appointment">
                <div class="section-header">
                    <h2>Upcoming Appointment</h2>
                    <a class="link-quiet" href="<?php echo BASE_URL; ?>/client/appointments.php">View Schedule</a>
                </div>

                <?php if ($next_appointment): ?>
                    <article class="appointment-highlight">
                        <div class="appointment-media">
                            <img src="<?= BASE_URL ?>/redesign/central-west-end.webp" alt="" loading="lazy">
                        </div>
                        <div class="appointment-content">
                            <h3><?php echo sanitize_string($next_appointment['service_name']); ?></h3>
                            <dl class="appointment-meta">
                                <div>
                                    <dt>Date</dt>
                                    <dd><?php echo $next_service_date; ?></dd>
                                </div>
                                <div>
                                    <dt>Time</dt>
                                    <dd><?php echo $next_service_time; ?></dd>
                                </div>
                                <div>
                                    <dt>Location</dt>
                                    <dd><?php echo $next_service_address; ?></dd>
                                </div>
                            </dl>
                            <div class="appointment-links">
                                <?php
                                $start_dt = strtotime($next_appointment['appointment_date'] . ' ' . $next_appointment['appointment_time']);
                                $end_dt = strtotime('+1 hour', $start_dt);
                                $ics = "BEGIN:VCALENDAR\r\n";
                                $ics .= "VERSION:2.0\r\n";
                                $ics .= "PRODID:-//LJ Lawn Service//EN\r\n";
                                $ics .= "BEGIN:VEVENT\r\n";
                                $ics .= "UID:appointment-" . $next_appointment['id'] . "@ljlawn.local\r\n";
                                $ics .= "DTSTAMP:" . gmdate('Ymd\\THis\\Z') . "\r\n";
                                $ics .= "DTSTART:" . date('Ymd\\THis', $start_dt) . "\r\n";
                                $ics .= "DTEND:" . date('Ymd\\THis', $end_dt) . "\r\n";
                                $ics .= "SUMMARY:" . sanitize_string($next_appointment['service_name']) . "\r\n";
                                $ics .= "DESCRIPTION:" . sanitize_string($next_appointment['notes'] ?? 'Lawn service appointment') . "\r\n";
                                $ics .= "LOCATION:" . sanitize_string($next_service_address) . "\r\n";
                                $ics .= "END:VEVENT\r\n";
                                $ics .= "END:VCALENDAR";
                                $ics_data_url = 'data:text/calendar;charset=utf-8,' . rawurlencode($ics);
                                ?>
                                <a href="<?php echo $ics_data_url; ?>" class="link-quiet" download="appointment-<?php echo (int)$next_appointment['id']; ?>.ics">
                                    Add to Calendar
                                </a>
                            </div>
                            <?php if (in_array($next_appointment['status'], ['pending', 'confirmed'], true)): ?>
                                <div class="appointment-actions">
                                    <a class="btn btn-primary" href="<?= BASE_URL ?>/client/reschedule-appointment.php?id=<?= (int)$next_appointment['id'] ?>">Reschedule</a>
                                    <a class="btn btn-secondary" href="<?= BASE_URL ?>/client/cancel-appointment.php?id=<?= (int)$next_appointment['id'] ?>">Cancel visit</a>
                                </div>
                            <?php endif ?>
                        </div>
                    </article>
                <?php else: ?>
                    <div class="empty-highlight">
                        <div class="empty-copy">
                            <h3>No upcoming appointments</h3>
                            <p>Book your next mowing, fertilization, or seasonal cleanup in just a few clicks.</p>
                        </div>
                        <a class="btn btn-primary" href="<?php echo BASE_URL; ?>/client/book-appointment.php">Request Service</a>
                    </div>
                <?php endif; ?>
            </section>

            <section class="dashboard-actions">
                <h2>Manage your lawn care</h2>
                <div class="actions-grid">
                    <a class="action-tile" href="<?= BASE_URL ?>/client/book-appointment.php">
                        <h3>Request service</h3>
                        <p>Choose a service and a time for your next visit.</p>
                    </a>
                    <a class="action-tile" href="<?= BASE_URL ?>/client/appointments.php?status=completed">
                        <h3>Service history</h3>
                        <?php if ($recent_service): ?>
                            <p><?= sanitize_string($recent_service['service_name']) ?> · <?= date('M j, Y', strtotime($recent_service['completed_at'])) ?></p>
                        <?php else: ?>
                            <p>See your past visits here after your first service.</p>
                        <?php endif ?>
                    </a>
                    <a class="action-tile" href="<?= BASE_URL ?>/client/properties.php">
                        <h3>My properties</h3>
                        <p><?= $primary_property ? sanitize_string($primary_property['address']) : 'Add your property to start booking.' ?></p>
                    </a>
                    <a class="action-tile" href="tel:+13145576660">
                        <h3>Call Lawrence</h3>
                        <p>314-557-6660</p>
                    </a>
                </div>
            </section>
        </div>
    </main>

    </div>

    <?php include __DIR__ . '/../includes/partials/footer.php'; ?>
    <script src="<?php echo BASE_URL; ?>/assets/js/main.js" defer></script>
</body>
</html>
