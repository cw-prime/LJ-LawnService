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
$active_plans = 0; // Placeholder for future enhancement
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
                    <p class="intro-subtitle">Your Dashboard</p>
                </div>
                <p class="intro-date"><?php echo date('l, F j, Y'); ?></p>
            </header>

            <!-- Summary Stats -->
            <section class="dashboard-summary">
                <article class="summary-card">
                    <span class="summary-label">Total Services</span>
                    <span class="summary-value"><?php echo $total_services; ?></span>
                </article>
                <article class="summary-card">
                    <span class="summary-label">Next Service Date</span>
                    <span class="summary-value">
                        <?php echo $next_service_date ? $next_service_date : 'No Service Scheduled'; ?>
                    </span>
                </article>
                <article class="summary-card">
                    <span class="summary-label">Active Plans</span>
                    <span class="summary-value"><?php echo $active_plans ?: '0'; ?></span>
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
                            <img src="<?php echo BASE_URL; ?>/assets/images/before-after-lawn-1.jpg" alt="Lawn preview" loading="lazy">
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
                            <div class="appointment-actions">
                                <a class="btn btn-primary" href="<?php echo BASE_URL; ?>/client/appointments.php">Reschedule</a>
                                <a class="btn btn-secondary" href="<?php echo BASE_URL; ?>/client/appointments.php">Cancel</a>
                            </div>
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

            <!-- Quick Actions -->
            <section class="dashboard-actions">
                <h2>Quick Actions</h2>
                <div class="actions-grid">
                    <a class="action-tile" href="<?php echo BASE_URL; ?>/client/book-appointment.php">
                        <span class="action-icon">➕</span>
                        <h3>Request New Service</h3>
                        <p>Schedule your next visit in minutes.</p>
                    </a>
                    <a class="action-tile" href="#">
                        <span class="action-icon">🧾</span>
                        <h3>View My Bill</h3>
                        <p>Review invoices and past payments.</p>
                        <span class="badge badge--soon">Coming Soon</span>
                    </a>
                    <a class="action-tile" href="<?php echo BASE_URL; ?>/client/profile.php">
                        <span class="action-icon">☎️</span>
                        <h3>Contact Support</h3>
                        <p>Reach our team for help or questions.</p>
                    </a>
                    <a class="action-tile" href="#">
                        <span class="action-icon">⭐</span>
                        <h3>Leave a Review</h3>
                        <p>Tell us how we did on your last visit.</p>
                        <span class="badge badge--soon">Coming Soon</span>
                    </a>
                </div>
            </section>

            <!-- Info Grid -->
            <section class="dashboard-info">
                <div class="info-grid">
                    <article class="info-card">
                        <h3>Recent Service History</h3>
                        <?php if ($recent_service): ?>
                            <p><?php echo sanitize_string($recent_service['service_name']); ?> – <?php echo date('F j, Y', strtotime($recent_service['completed_at'])); ?></p>
                            <a class="link-quiet" href="<?php echo BASE_URL; ?>/client/appointments.php">View Details</a>
                        <?php else: ?>
                            <p>Your first completed appointment will show here.</p>
                        <?php endif; ?>
                    </article>

                    <article class="info-card">
                        <h3>My Property</h3>
                        <?php if ($primary_property): ?>
                            <p><?php echo sanitize_string($primary_property['address']); ?></p>
                            <a class="link-quiet" href="<?php echo BASE_URL; ?>/client/properties.php">Manage</a>
                        <?php else: ?>
                            <p>Add your property details to start booking.</p>
                            <a class="link-quiet" href="<?php echo BASE_URL; ?>/client/properties.php">Add Property</a>
                        <?php endif; ?>
                    </article>

                    <article class="info-card">
                        <h3>Active Plans</h3>
                        <?php if ($active_plans): ?>
                            <p>You currently have <?php echo $active_plans; ?> active maintenance plan(s).</p>
                            <a class="link-quiet" href="#">View Plans</a>
                        <?php else: ?>
                            <p>No plans yet. Ask us about seasonal care packages.</p>
                        <?php endif; ?>
                    </article>

                    <article class="info-card">
                        <h3>Notifications</h3>
                        <?php if ($next_appointment): ?>
                            <p>Your next service is confirmed for <?php echo $next_service_date; ?>.</p>
                        <?php else: ?>
                            <p>Stay tuned—we’ll notify you about upcoming visits.</p>
                        <?php endif; ?>
                        <a class="link-quiet" href="#">View All</a>
                    </article>

                    <article class="info-card">
                        <h3>Payment Methods</h3>
                        <p>Save a card for faster checkout.</p>
                        <span class="badge badge--soon">Coming Soon</span>
                    </article>

                    <article class="info-card">
                        <h3>Your Rewards</h3>
                        <p>Earn points every time we care for your lawn.</p>
                        <span class="badge badge--soon">Coming Soon</span>
                    </article>

                    <article class="info-card">
                        <h3>Refer a Friend</h3>
                        <p>Share the care and get $25 off your next service.</p>
                        <a class="link-quiet" href="#">Get Referral Link</a>
                    </article>

                    <article class="info-card">
                        <h3>Need Help?</h3>
                        <p>Visit our FAQ or connect with support.</p>
                        <a class="link-quiet" href="#">Go to Help Center</a>
                    </article>
                </div>
            </section>
        </div>
    </main>

    </div>

    <?php include __DIR__ . '/../includes/partials/footer.php'; ?>
    <script src="<?php echo BASE_URL; ?>/assets/js/main.js" defer></script>
</body>
</html>
