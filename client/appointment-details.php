<?php
/**
 * Appointment Details Page
 *
 * Purpose: View individual appointment details with management options
 * Dependencies: Requires 'auth.php', 'security.php', 'db.php' for authentication and database operations
 * Usage: Accessible only to logged-in clients for viewing their appointment details
 *
 * @author Lawrence Jackson Lawn Service - Phase 7: Appointment Booking System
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

// Initialize session
init_session();

// Require login to access appointment details
require_login();

// Get current user ID
$user_id = get_current_user_id();

// Get appointment ID from URL
$appointment_id = sanitize_int($_GET['id'] ?? 0);

// Validate appointment ID
if (empty($appointment_id)) {
    set_flash_message('Invalid appointment ID', 'error');
    header('Location: appointments.php');
    exit;
}

// Fetch appointment details with ownership verification
$appointment = fetch_one(
    "SELECT a.*, s.name as service_name, s.description as service_description, s.base_price,
            p.address, p.city, p.state, p.zip_code, p.property_size, p.special_instructions
     FROM appointments a
     JOIN services s ON a.service_id = s.id
     JOIN properties p ON a.property_id = p.id
     WHERE a.id = ? AND a.user_id = ?",
    [$appointment_id, $user_id]
);

// Verify appointment exists and belongs to user
if (!$appointment) {
    set_flash_message('Appointment not found or access denied', 'error');
    header('Location: appointments.php');
    exit;
}

// Format appointment date and time
$appointment_date = new DateTime($appointment['appointment_date']);
$appointment_time = new DateTime($appointment['appointment_time']);
$formatted_date = $appointment_date->format('l, F j, Y');
$formatted_time = $appointment_time->format('g:i A');

// Get status badge class
$status_class = '';
switch ($appointment['status']) {
    case 'pending':
        $status_class = 'status-pending';
        break;
    case 'confirmed':
        $status_class = 'status-confirmed';
        break;
    case 'in_progress':
        $status_class = 'status-in-progress';
        break;
    case 'completed':
        $status_class = 'status-completed';
        break;
    case 'cancelled':
        $status_class = 'status-cancelled';
        break;
}

// Page chrome
$page_title = 'Appointment Details';
$page_description = 'View your lawn care appointment details';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include __DIR__ . '/../includes/partials/meta-tags.php'; ?>
    <?php render_meta_tags($page_title, $page_description); ?>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/main.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/client-portal.css">
    <style>
    .appointment-details-container {
        max-width: 1000px;
        margin: 0 auto;
        padding: var(--space-xl);
    }

    .appointment-card {
        background: white;
        border-radius: var(--border-radius-lg);
        box-shadow: var(--shadow-medium);
        overflow: hidden;
    }

    .appointment-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: var(--space-lg);
        background: var(--color-light-gray);
        border-bottom: 1px solid var(--color-light-gray);
    }

    .status-badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: var(--border-radius-full);
        font-weight: var(--font-semibold);
        font-size: var(--text-small);
    }

    .status-pending { background: var(--color-warning); color: var(--color-dark-gray); }
    .status-confirmed { background: var(--color-info); color: white; }
    .status-in-progress { background: #8b5cf6; color: white; }
    .status-completed { background: var(--color-success); color: white; }
    .status-cancelled { background: var(--color-error); color: white; }

    .appointment-id {
        color: var(--color-medium-gray);
        font-size: var(--text-small);
    }

    .appointment-content {
        padding: var(--space-xl);
        display: flex;
        flex-direction: column;
        gap: var(--space-lg);
    }

    .appointment-section h2 {
        margin-bottom: var(--space-md);
        color: var(--color-dark-gray);
    }

    .service-details {
        display: flex;
        gap: var(--space-md);
        align-items: center;
    }

    .service-icon {
        width: 56px;
        height: 56px;
        border-radius: var(--border-radius-md);
        background: var(--color-light-gray);
        display: grid;
        place-items: center;
        color: var(--color-primary-green);
        flex-shrink: 0;
    }

    .service-icon svg {
        width: 32px;
        height: 32px;
    }

    .service-info h3 {
        margin: 0 0 var(--space-xs);
        color: var(--color-dark-gray);
    }

    .service-info p {
        margin: 0;
        color: var(--color-medium-gray);
    }

    .schedule-details,
    .property-details,
    .cost-details,
    .booking-details {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: var(--space-md);
    }

    .schedule-item,
    .property-address,
    .property-size,
    .cost-item,
    .booking-item {
        display: flex;
        gap: var(--space-sm);
        align-items: center;
    }

    .label {
        font-weight: var(--font-semibold);
        color: var(--color-medium-gray);
        min-width: 90px;
    }

    .value {
        color: var(--color-dark-gray);
        font-weight: var(--font-medium);
    }

    .cost-note {
        grid-column: 1 / -1;
        color: var(--color-medium-gray);
        font-size: var(--text-small);
    }

    .appointment-actions {
        display: flex;
        gap: var(--space-sm);
        flex-wrap: wrap;
    }

    .notes-section {
        background: var(--color-light-gray);
        padding: var(--space-md);
        border-radius: var(--border-radius-md);
    }

    .notes-section h3 {
        margin: 0 0 var(--space-xs);
    }

    .btn {
        padding: var(--space-sm) var(--space-lg);
        border-radius: var(--border-radius-md);
        border: none;
        cursor: pointer;
        font-weight: var(--font-semibold);
        transition: all 0.2s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: var(--space-xs);
    }

    .btn-primary { background: var(--color-primary-green); color: white; }
    .btn-primary:hover { background: var(--color-primary-hover); }
    .btn-secondary { background: var(--color-medium-gray); color: white; }
    .btn-secondary:hover { background: var(--color-dark-gray); }
    .btn-danger { background: var(--color-error); color: white; }
    .btn-danger:hover { background: #c62828; }
    .btn-outline { background: transparent; color: var(--color-primary-green); border: 2px solid var(--color-primary-green); }
    .btn-outline:hover { background: var(--color-primary-green); color: white; }

    @media (max-width: 768px) {
        .appointment-details-container {
            padding: var(--space-md);
        }

        .appointment-header {
            flex-direction: column;
            align-items: flex-start;
            gap: var(--space-sm);
        }

        .service-details {
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .schedule-item,
        .property-address,
        .property-size,
        .cost-item,
        .booking-item {
            flex-direction: column;
            align-items: flex-start;
        }

        .appointment-actions {
            flex-direction: column;
        }

        .btn {
            width: 100%;
        }
    }
    </style>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/redesign/portal.css?v=arch">
</head>
<body>
<?php include __DIR__ . '/../includes/partials/header.php'; ?>
<?php include __DIR__ . '/../includes/partials/flash-messages.php'; ?>

<div class="container">
    <div class="page-header">
        <div class="breadcrumbs">
            <a href="dashboard.php">Dashboard</a> >
            <a href="appointments.php">Appointments</a> >
            <span>Appointment Details</span>
        </div>
        <h1>Appointment Details</h1>
    </div>

    <div class="appointment-details-container">
        <div class="appointment-card">
            <div class="appointment-header">
                <div class="appointment-status">
                    <span class="status-badge <?php echo $status_class; ?>">
                        <?php echo ucfirst(htmlspecialchars($appointment['status'])); ?>
                    </span>
                </div>
                <div class="appointment-id">
                    Confirmation #LJ-<?php echo date('Y'); ?>-<?php echo str_pad($appointment['id'], 5, '0', STR_PAD_LEFT); ?>
                </div>
            </div>

            <div class="appointment-content">
                <div class="appointment-section">
                    <h2>Service Information</h2>
                    <div class="service-details">
                        <div class="service-icon">
                            <?php
                            $service_name = strtolower($appointment['service_name']);
                            if (strpos($service_name, 'mow') !== false) {
                                $icon = '<svg viewBox=\"0 0 24 24\" aria-hidden=\"true\"><path fill=\"currentColor\" d=\"M5 15a3 3 0 0 1 3-3h4.59l-1.3-3.25a1 1 0 0 1 .93-1.37h1.78l1.2 3h1.8a1 1 0 0 1 0 2h-.97l1.15 3H20v2h-1a3 3 0 0 1-6 0H9a3 3 0 0 1-6 0 3 3 0 0 1 2-2.83V15zm2.17 1a3 3 0 0 1 5.66 0H7.17zM6 18a1 1 0 1 0-1-1 1 1 0 0 0 1 1zm10 0a1 1 0 1 0-1-1 1 1 0 0 0 1 1z\"/></svg>';
                            } elseif (strpos($service_name, 'fertil') !== false) {
                                $icon = '<svg viewBox=\"0 0 24 24\" aria-hidden=\"true\"><path fill=\"currentColor\" d=\"M18 3H6a1 1 0 0 0-1 1v16l7-3 7 3V4a1 1 0 0 0-1-1zm-8.5 8.5a.75.75 0 1 1 .75-.75.75.75 0 0 1-.75.75zm3 2a.75.75 0 1 1 .75-.75.75.75 0 0 1-.75.75zm1-5a.75.75 0 1 1 .75-.75.75.75 0 0 1-.75.75zm-2.5-1a.75.75 0 1 1 .75-.75.75.75 0 0 1-.75.75z\"/></svg>';
                            } elseif (strpos($service_name, 'aerat') !== false) {
                                $icon = '<svg viewBox=\"0 0 24 24\" aria-hidden=\"true\"><path fill=\"currentColor\" d=\"M4 8c0-2.21 2.02-4 4.5-4H18a1 1 0 0 1 0 2H8.5C7.12 6 6 6.9 6 8s1.12 2 2.5 2H17a3 3 0 0 1 0 6h-1.5a1 1 0 0 1 0-2H17c.83 0 1.5-.45 1.5-1s-.67-1-1.5-1H8.5C6.02 12 4 10.21 4 8zm2 8a1 1 0 0 1 1-1h3.5a1 1 0 0 1 0 2H7a1 1 0 0 1-1-1z\"/></svg>';
                            } elseif (strpos($service_name, 'weed') !== false) {
                                $icon = '<svg viewBox=\"0 0 24 24\" aria-hidden=\"true\"><path fill=\"currentColor\" d=\"M11 21v-4.17l-1.88 1.88-1.41-1.41L11 13v-2.17l-1.88 1.88-1.41-1.41L11 8V4h2v4l3.29-3.29 1.41 1.41L13 10.83V13l3.29-3.29 1.41 1.41L13 15.83V21z\"/></svg>';
                            } elseif (strpos($service_name, 'package') !== false) {
                                $icon = '<svg viewBox=\"0 0 24 24\" aria-hidden=\"true\"><path fill=\"currentColor\" d=\"M3 7.2 12 12l9-4.8-9-4.8-9 4.8zm0 2.3v7.3l9 4.8v-7.3l-9-4.8zm18 0-9 4.8v7.3l9-4.8v-7.3z\"/></svg>';
                            } elseif (strpos($service_name, 'landsc') !== false) {
                                $icon = '<svg viewBox=\"0 0 24 24\" aria-hidden=\"true\"><path fill=\"currentColor\" d=\"M15.5 4a2.5 2.5 0 0 0-2.06 1.1L11 9.5 7.06 5.1a2.5 2.5 0 0 0-3.88 3.1l4.42 5.9L4 17.5 6.5 20l3.6-3.6 5.9 4.42a2.5 2.5 0 0 0 3.1-3.88L15.5 13l4.4-2.44a2.5 2.5 0 0 0-2.4-4.38L13 8.5 14.9 5.9A2.5 2.5 0 0 0 15.5 4z\"/></svg>';
                            } elseif (strpos($service_name, 'soil') !== false) {
                                $icon = '<svg viewBox=\"0 0 24 24\" aria-hidden=\"true\"><path fill=\"currentColor\" d=\"M12 2a5 5 0 0 0-5 5v2H5a1 1 0 0 0-1 1v2.59l-1.7 1.7a1 1 0 0 0 0 1.42l2 2a1 1 0 0 0 1.42 0L8 15.41V21a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V9a7 7 0 0 0-7-7zm0 2a5 5 0 0 1 5 5v1H9V7a3 3 0 0 1 3-3z\"/></svg>';
                            } else {
                                $icon = '<svg viewBox=\"0 0 24 24\" aria-hidden=\"true\"><path fill=\"currentColor\" d=\"M12 2a5 5 0 0 1 5 5c0 3.75-5 9-5 9s-5-5.25-5-9a5 5 0 0 1 5-5zm0 6.5a1.5 1.5 0 1 0-1.5-1.5A1.5 1.5 0 0 0 12 8.5zM7 19h10v2H7z\"/></svg>';
                            }
                            echo $icon;
                            ?>
                        </div>
                        <div class="service-info">
                            <h3><?php echo htmlspecialchars($appointment['service_name']); ?></h3>
                            <p><?php echo htmlspecialchars($appointment['service_description']); ?></p>
                        </div>
                    </div>
                </div>

                <div class="appointment-section">
                    <h2>Schedule</h2>
                    <div class="schedule-details">
                        <div class="schedule-item">
                            <span class="label">Date:</span>
                            <span class="value"><?php echo $formatted_date; ?></span>
                        </div>
                        <div class="schedule-item">
                            <span class="label">Time:</span>
                            <span class="value"><?php echo $formatted_time; ?></span>
                        </div>
                    </div>
                </div>

                <div class="appointment-section">
                    <h2>Property Information</h2>
                    <div class="property-details">
                        <div class="property-address">
                            <span class="label">Address:</span>
                            <span class="value">
                                <?php echo htmlspecialchars($appointment['address']); ?>,
                                <?php echo htmlspecialchars($appointment['city']); ?>,
                                <?php echo htmlspecialchars($appointment['state']); ?>
                                <?php echo htmlspecialchars($appointment['zip_code']); ?>
                            </span>
                        </div>
                        <?php if (!empty($appointment['property_size'])): ?>
                            <div class="property-size">
                                <span class="label">Property Size:</span>
                                <span class="value"><?php echo ucfirst(htmlspecialchars($appointment['property_size'])); ?></span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="appointment-section">
                    <h2>Cost Information</h2>
                    <div class="cost-details">
                        <div class="cost-item">
                            <span class="label">Estimated Cost:</span>
                            <span class="value">$<?php echo number_format($appointment['estimated_cost'], 2); ?></span>
                        </div>
                        <?php if (!empty($appointment['actual_cost'])): ?>
                            <div class="cost-item">
                                <span class="label">Actual Cost:</span>
                                <span class="value">$<?php echo number_format($appointment['actual_cost'], 2); ?></span>
                            </div>
                        <?php endif; ?>
                        <div class="cost-note">
                            <em>Final price will be confirmed after property assessment</em>
                        </div>
                    </div>
                </div>

                <?php if (!empty($appointment['notes'])): ?>
                    <div class="appointment-section">
                        <h2>Client Notes</h2>
                        <div class="notes-content">
                            <?php echo nl2br(htmlspecialchars($appointment['notes'])); ?>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if (!empty($appointment['admin_notes'])): ?>
                    <div class="appointment-section">
                        <h2>Admin Notes</h2>
                        <div class="notes-content">
                            <?php echo nl2br(htmlspecialchars($appointment['admin_notes'])); ?>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="appointment-section">
                    <h2>Booking Information</h2>
                    <div class="booking-details">
                        <div class="booking-item">
                            <span class="label">Booked on:</span>
                            <span class="value"><?php echo (new DateTime($appointment['created_at']))->format('F j, Y \a\t g:i A'); ?></span>
                        </div>
                        <?php if (!empty($appointment['updated_at']) && $appointment['updated_at'] !== $appointment['created_at']): ?>
                            <div class="booking-item">
                                <span class="label">Last updated:</span>
                                <span class="value"><?php echo (new DateTime($appointment['updated_at']))->format('F j, Y \a\t g:i A'); ?></span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="appointment-actions">
                <?php if (in_array($appointment['status'], ['pending', 'confirmed'])): ?>
                    <a href="reschedule-appointment.php?id=<?php echo $appointment['id']; ?>" class="btn btn-secondary">
                        Reschedule Appointment
                    </a>
                    <a href="cancel-appointment.php?id=<?php echo $appointment['id']; ?>" class="btn btn-danger">
                        Cancel Appointment
                    </a>
                <?php endif; ?>

                <?php if ($appointment['status'] === 'completed'): ?>
                    <button class="btn btn-primary" disabled>Book Again</button>
                    <button class="btn btn-secondary" disabled>Leave Review</button>
                <?php endif; ?>

                <?php if ($appointment['status'] === 'cancelled'): ?>
                    <a href="book-appointment.php" class="btn btn-primary">
                        Book New Appointment
                    </a>
                <?php endif; ?>

                <a href="appointments.php" class="btn btn-outline">
                    Back to Appointments
                </a>
            </div>
        </div>
    </div>
</div>

<style>
.appointment-details-container {
    max-width: 800px;
    margin: 0 auto;
    padding: var(--space-lg);
}

.appointment-card {
    background: white;
    border-radius: var(--border-radius-lg);
    box-shadow: var(--shadow-medium);
    overflow: hidden;
}

.appointment-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: var(--space-lg);
    background: var(--color-light-gray);
    border-bottom: 1px solid var(--color-light-gray);
}

.appointment-id {
    font-size: var(--text-small);
    color: var(--color-medium-gray);
    font-weight: var(--font-medium);
}

.status-badge {
    padding: var(--space-xs) var(--space-sm);
    border-radius: var(--border-radius-sm);
    font-size: var(--text-small);
    font-weight: var(--font-semibold);
    text-transform: uppercase;
}

.status-pending {
    background: var(--color-warning);
    color: white;
}

.status-confirmed {
    background: var(--color-primary-green);
    color: white;
}

.status-in-progress {
    background: var(--color-info);
    color: white;
}

.status-completed {
    background: var(--color-success);
    color: white;
}

.status-cancelled {
    background: var(--color-error);
    color: white;
}

.appointment-content {
    padding: var(--space-lg);
}

.appointment-section {
    margin-bottom: var(--space-xl);
}

.appointment-section:last-child {
    margin-bottom: 0;
}

.appointment-section h2 {
    font-size: var(--text-h4-mobile);
    color: var(--color-dark-gray);
    margin-bottom: var(--space-md);
    padding-bottom: var(--space-sm);
    border-bottom: 1px solid var(--color-light-gray);
}

.service-details {
    display: flex;
    align-items: flex-start;
    gap: var(--space-md);
}

.service-icon {
    font-size: 48px;
    flex-shrink: 0;
}

.service-info h3 {
    font-size: var(--text-h3-mobile);
    color: var(--color-dark-gray);
    margin-bottom: var(--space-sm);
}

.service-info p {
    color: var(--color-medium-gray);
    line-height: 1.5;
}

.schedule-details,
.property-details,
.cost-details,
.booking-details {
    display: flex;
    flex-direction: column;
    gap: var(--space-sm);
}

.schedule-item,
.property-address,
.property-size,
.cost-item,
.booking-item {
    display: flex;
    justify-content: space-between;
    padding: var(--space-sm) 0;
}

.label {
    font-weight: var(--font-medium);
    color: var(--color-dark-gray);
}

.value {
    color: var(--color-medium-gray);
    text-align: right;
    max-width: 60%;
}

.cost-note {
    margin-top: var(--space-sm);
    font-size: var(--text-small);
    color: var(--color-medium-gray);
    text-align: center;
    font-style: italic;
}

.notes-content {
    background: var(--color-light-gray);
    padding: var(--space-md);
    border-radius: var(--border-radius-md);
    line-height: 1.5;
    color: var(--color-dark-gray);
}

.appointment-actions {
    display: flex;
    gap: var(--space-md);
    padding: var(--space-lg);
    background: var(--color-light-gray);
    border-top: 1px solid var(--color-light-gray);
    flex-wrap: wrap;
}

.btn {
    padding: var(--space-sm) var(--space-md);
    border-radius: var(--border-radius-md);
    text-decoration: none;
    font-weight: var(--font-medium);
    text-align: center;
    cursor: pointer;
    transition: all 0.3s ease;
    border: none;
    min-width: 150px;
}

.btn-primary {
    background: var(--color-primary-green);
    color: white;
}

.btn-primary:hover:not(:disabled) {
    background: var(--color-dark-green);
}

.btn-secondary {
    background: var(--color-medium-gray);
    color: white;
}

.btn-secondary:hover:not(:disabled) {
    background: var(--color-dark-gray);
}

.btn-danger {
    background: var(--color-error);
    color: white;
}

.btn-danger:hover:not(:disabled) {
    background: #c62828;
}

.btn-outline {
    background: transparent;
    color: var(--color-primary-green);
    border: 2px solid var(--color-primary-green);
}

.btn-outline:hover {
    background: var(--color-primary-green);
    color: white;
}

.btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

@media (max-width: 768px) {
    .appointment-details-container {
        padding: var(--space-md);
    }

    .appointment-header {
        flex-direction: column;
        align-items: flex-start;
        gap: var(--space-sm);
    }

    .service-details {
        flex-direction: column;
        align-items: center;
        text-align: center;
    }

    .schedule-item,
    .property-address,
    .property-size,
    .cost-item,
    .booking-item {
        flex-direction: column;
        gap: var(--space-xs);
    }

    .value {
        text-align: left;
        max-width: 100%;
    }

    .appointment-actions {
        flex-direction: column;
    }

    .btn {
        width: 100%;
    }
}
</style>
<?php include __DIR__ . '/../includes/partials/footer.php'; ?>
<script src="<?php echo BASE_URL; ?>/assets/js/main.js" defer></script>
</body>
</html>
