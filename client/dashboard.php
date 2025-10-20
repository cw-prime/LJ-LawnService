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
</head>
<body>
    <?php include __DIR__ . '/../includes/partials/header.php'; ?>
    <?php include __DIR__ . '/../includes/partials/flash-messages.php'; ?>

    <main class="client-dashboard">
        <div class="container">
            <!-- Welcome Section -->
            <section class="dashboard-welcome">
                <div>
                    <h1 class="welcome-greeting">Welcome back, <?php echo sanitize_string($user['first_name']); ?>!</h1>
                    <p class="welcome-date"><?php echo date('l, F j, Y'); ?></p>
                </div>
            </section>

            <!-- Quick Stats Grid -->
            <section class="stats-grid">
                <div class="stat-card">
                    <div class="stat-label">Next Appointment</div>
                    <div class="stat-value">
                        <?php if ($next_appointment): ?>
                            <?php echo date('M j', strtotime($next_appointment['appointment_date'])); ?>
                        <?php else: ?>
                            None
                        <?php endif; ?>
                    </div>
                    <div class="stat-description">
                        <?php if ($next_appointment): ?>
                            <?php echo date('g:i A', strtotime($next_appointment['appointment_time'])); ?>
                        <?php else: ?>
                            No upcoming appointments
                        <?php endif; ?>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-label">Total Services</div>
                    <div class="stat-value"><?php echo $total_services; ?></div>
                    <div class="stat-description">Completed services</div>
                </div>

                <div class="stat-card">
                    <div class="stat-label">Account Since</div>
                    <div class="stat-value"><?php echo date('M Y', strtotime($user['created_at'])); ?></div>
                    <div class="stat-description">Client since</div>
                </div>

                <div class="stat-card">
                    <div class="stat-label">Loyalty Points</div>
                    <div class="stat-value">Coming Soon</div>
                    <div class="stat-description">Rewards program</div>
                </div>
            </section>

            <!-- Upcoming Appointments Section -->
            <section class="upcoming-appointments">
                <div class="section-header">
                    <h2 class="section-title">Upcoming Appointments</h2>
                    <a href="<?php echo BASE_URL; ?>/client/book-appointment.php" class="btn btn-primary">Book New Service</a>
                </div>

                <?php if (!empty($upcoming_appointments)): ?>
                    <!-- Featured Appointment (Next One) -->
                    <div class="appointment-card featured">
                        <div class="appointment-header">
                            <div class="service-icon">🌱</div>
                            <div class="appointment-details">
                                <h3><?php echo sanitize_string($upcoming_appointments[0]['service_name']); ?></h3>
                                <div class="date-time">
                                    <?php
                                    echo date('l, F j \a\t g:i A',
                                        strtotime($upcoming_appointments[0]['appointment_date'] . ' ' . $upcoming_appointments[0]['appointment_time'])
                                    );
                                    ?>
                                </div>
                                <div class="address">
                                    <?php echo sanitize_string($upcoming_appointments[0]['address']); ?>,
                                    <?php echo sanitize_string($upcoming_appointments[0]['city']); ?>,
                                    <?php echo sanitize_string($upcoming_appointments[0]['state']); ?>
                                </div>
                            </div>
                            <div class="appointment-status">
                                <span class="badge status-<?php echo str_replace('_', '-', $upcoming_appointments[0]['status']); ?>">
                                    <?php echo ucfirst(str_replace('_', ' ', $upcoming_appointments[0]['status'])); ?>
                                </span>
                            </div>
                        </div>
                        <div class="appointment-actions">
                            <button class="btn btn-secondary" disabled>Reschedule</button>
                            <button class="btn btn-danger" disabled>Cancel</button>
                            <button class="btn btn-outline" disabled>Add to Calendar</button>
                        </div>
                    </div>

                    <!-- Additional Appointments -->
                    <?php if (count($upcoming_appointments) > 1): ?>
                        <?php for ($i = 1; $i < count($upcoming_appointments); $i++): ?>
                            <div class="appointment-card">
                                <div class="appointment-header">
                                    <div class="service-icon">🌱</div>
                                    <div class="appointment-details">
                                        <h3><?php echo sanitize_string($upcoming_appointments[$i]['service_name']); ?></h3>
                                        <div class="date-time">
                                            <?php
                                            echo date('l, F j \a\t g:i A',
                                                strtotime($upcoming_appointments[$i]['appointment_date'] . ' ' . $upcoming_appointments[$i]['appointment_time'])
                                            );
                                            ?>
                                        </div>
                                        <div class="address">
                                            <?php echo sanitize_string($upcoming_appointments[$i]['address']); ?>,
                                            <?php echo sanitize_string($upcoming_appointments[$i]['city']); ?>,
                                            <?php echo sanitize_string($upcoming_appointments[$i]['state']); ?>
                                        </div>
                                    </div>
                                    <div class="appointment-status">
                                        <span class="badge status-<?php echo str_replace('_', '-', $upcoming_appointments[$i]['status']); ?>">
                                            <?php echo ucfirst(str_replace('_', ' ', $upcoming_appointments[$i]['status'])); ?>
                                        </span>
                                    </div>
                                </div>
                                <div class="appointment-actions">
                                    <button class="btn btn-secondary" disabled>Reschedule</button>
                                    <button class="btn btn-danger" disabled>Cancel</button>
                                </div>
                            </div>
                        <?php endfor; ?>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="empty-icon">📅</div>
                        <h3>No upcoming appointments</h3>
                        <p>Schedule your next lawn care service to keep your property looking its best.</p>
                        <a href="<?php echo BASE_URL; ?>/client/book-appointment.php" class="btn btn-primary">Book New Service</a>
                    </div>
                <?php endif; ?>
            </section>

            <!-- Quick Actions Section -->
            <section class="quick-actions">
                <h2 class="section-title">Quick Actions</h2>
                <div class="actions-grid">
                    <a href="<?php echo BASE_URL; ?>/client/book-appointment.php" class="action-card">
                        <div class="action-icon">📅</div>
                        <h3>Book New Service</h3>
                        <p>Schedule your next lawn care appointment</p>
                        <span class="btn btn-primary">Book Now</span>
                    </a>

                    <a href="<?php echo BASE_URL; ?>/client/appointments.php" class="action-card">
                        <div class="action-icon">📋</div>
                        <h3>View Service History</h3>
                        <p>See your past and upcoming appointments</p>
                        <span class="btn btn-outline">View History</span>
                    </a>

                    <a href="<?php echo BASE_URL; ?>/client/profile.php" class="action-card">
                        <div class="action-icon">💳</div>
                        <h3>Update Payment Method</h3>
                        <p>Manage your payment options</p>
                        <span class="btn btn-outline disabled">Coming Soon</span>
                    </a>

                    <a href="#" class="action-card">
                        <div class="action-icon">👥</div>
                        <h3>Refer a Friend</h3>
                        <p>Share our services and earn rewards</p>
                        <span class="btn btn-outline disabled">Coming Soon</span>
                    </a>
                </div>
            </section>

            <!-- Recent Service History Section -->
            <section class="service-history">
                <div class="section-header">
                    <h2 class="section-title">Recent Service History</h2>
                    <a href="<?php echo BASE_URL; ?>/client/appointments.php" class="btn btn-outline">View All History</a>
                </div>

                <?php if (!empty($service_history)): ?>
                    <div class="history-table">
                        <div class="history-header">
                            <div>Date</div>
                            <div>Service</div>
                            <div>Property</div>
                            <div>Status</div>
                            <div>Actions</div>
                        </div>
                        <?php foreach ($service_history as $appointment): ?>
                            <div class="history-row">
                                <div><?php echo date('M j, Y', strtotime($appointment['completed_at'])); ?></div>
                                <div><?php echo sanitize_string($appointment['service_name']); ?></div>
                                <div><?php echo sanitize_string($appointment['address']); ?></div>
                                <div>
                                    <span class="badge status-completed">Completed</span>
                                </div>
                                <div>
                                    <a href="#" class="btn btn-sm btn-outline">View Details</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="empty-icon">📋</div>
                        <h3>Your service history will appear here</h3>
                        <p>After your first appointment is completed, you'll see your service history here.</p>
                    </div>
                <?php endif; ?>
            </section>

            <!-- Property Information Section -->
            <section class="property-section">
                <h2 class="section-title">My Property</h2>
                <?php if ($primary_property): ?>
                    <div class="property-card">
                        <div class="property-details">
                            <h3>My Property</h3>
                            <p><strong>Address:</strong> <?php echo sanitize_string($primary_property['address']); ?></p>
                            <p><strong>City:</strong> <?php echo sanitize_string($primary_property['city']); ?>, <?php echo sanitize_string($primary_property['state']); ?> <?php echo sanitize_string($primary_property['zip_code']); ?></p>
                            <?php if ($primary_property['property_size']): ?>
                                <p><strong>Property Size:</strong>
                                    <?php
                                    $size_labels = [
                                        'small' => 'Small (under 5,000 sq ft)',
                                        'medium' => 'Medium (5,000-10,000 sq ft)',
                                        'large' => 'Large (over 10,000 sq ft)'
                                    ];
                                    echo $size_labels[$primary_property['property_size']] ?? 'Not specified';
                                    ?>
                                </p>
                            <?php endif; ?>
                            <?php if ($primary_property['special_instructions']): ?>
                                <p><strong>Special Instructions:</strong> <?php echo sanitize_string($primary_property['special_instructions']); ?></p>
                            <?php endif; ?>
                        </div>
                        <div class="property-actions">
                            <a href="<?php echo BASE_URL; ?>/client/properties.php" class="btn btn-outline">Edit Property Info</a>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="empty-icon">🏠</div>
                        <h3>Add your property information</h3>
                        <p>Add your property details to get started with booking lawn care services.</p>
                        <a href="<?php echo BASE_URL; ?>/client/properties.php" class="btn btn-primary">Add Property</a>
                    </div>
                <?php endif; ?>
            </section>
        </div>
    </main>

    <?php include __DIR__ . '/../includes/partials/footer.php'; ?>
    <script src="<?php echo BASE_URL; ?>/assets/js/main.js" defer></script>
</body>
</html>
