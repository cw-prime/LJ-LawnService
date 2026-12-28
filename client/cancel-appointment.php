<?php
/**
 * Cancel Appointment Page
 *
 * Purpose: Cancel appointment with confirmation and CSRF protection
 * Dependencies: Requires 'auth.php', 'security.php', 'db.php' for authentication and database operations
 * Usage: Accessible only to logged-in clients for cancelling their appointments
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

// Require login to cancel appointment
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
    "SELECT a.*, s.name as service_name, p.address, p.city, p.state, p.zip_code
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

// Check if appointment can be cancelled (not completed or already cancelled)
if (!in_array($appointment['status'], ['pending', 'confirmed'])) {
    set_flash_message('This appointment cannot be cancelled', 'error');
    header('Location: appointment-details.php?id=' . $appointment_id);
    exit;
}

// Initialize variables
$errors = [];
$success = false;

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF validation
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $errors['general'] = 'Security validation failed. Please try again.';
        log_auth_event('csrf_failure', ['form' => 'cancel_appointment', 'user_id' => $user_id]);
    } else {
        // Get cancellation reason
        $cancellation_reason = sanitize_string($_POST['cancellation_reason'] ?? '');

        try {
            // Re-verify appointment exists and belongs to user
            $current_appointment = fetch_one(
                "SELECT status FROM appointments WHERE id = ? AND user_id = ?",
                [$appointment_id, $user_id]
            );

            if (!$current_appointment) {
                $errors['general'] = 'Appointment not found';
            } elseif (!in_array($current_appointment['status'], ['pending', 'confirmed'])) {
                $errors['general'] = 'This appointment cannot be cancelled';
            } else {
                // Update appointment status to cancelled
                execute_update(
                    "UPDATE appointments
                     SET status = 'cancelled',
                         admin_notes = CONCAT(COALESCE(admin_notes, ''), '\nCancelled by client on ', NOW(), ': ', ?),
                         updated_at = NOW()
                     WHERE id = ? AND user_id = ?",
                    [$cancellation_reason, $appointment_id, $user_id]
                );

                // Log cancellation event
                log_auth_event('appointment_cancelled', [
                    'appointment_id' => $appointment_id,
                    'reason' => $cancellation_reason
                ]);

                // Set success message and redirect
                set_flash_message('Appointment cancelled successfully.', 'success');
                header('Location: appointments.php');
                exit;
            }
        } catch (Exception $e) {
            error_log('Cancellation failed: ' . $e->getMessage());
            $errors['general'] = 'An error occurred while cancelling the appointment. Please try again.';
        }
    }
}

// Format appointment date and time
$appointment_date = new DateTime($appointment['appointment_date']);
$appointment_time = new DateTime($appointment['appointment_time']);
$formatted_date = $appointment_date->format('l, F j, Y');
$formatted_time = $appointment_time->format('g:i A');

// Page chrome
$page_title = 'Cancel Appointment';
$page_description = 'Cancel your lawn care appointment';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include __DIR__ . '/../includes/partials/meta-tags.php'; ?>
    <?php render_meta_tags($page_title, $page_description); ?>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/main.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/client-portal.css">
    <style>
.cancel-container {
    max-width: 800px;
    margin: 0 auto;
    padding: var(--space-lg);
}

.cancel-card {
    background: white;
    border-radius: var(--border-radius-lg);
    box-shadow: var(--shadow-medium);
    overflow: hidden;
}

.cancel-warning {
    display: flex;
    align-items: flex-start;
    gap: var(--space-md);
    padding: var(--space-xl);
    background: rgba(244, 67, 54, 0.1);
    border-bottom: 1px solid rgba(244, 67, 54, 0.2);
}

.warning-icon {
    font-size: 48px;
    flex-shrink: 0;
}

.cancel-warning h2 {
    font-size: var(--text-h3-mobile);
    color: var(--color-error);
    margin-bottom: var(--space-sm);
}

.cancel-warning p {
    color: var(--color-dark-gray);
    line-height: 1.5;
}

.appointment-summary {
    padding: var(--space-lg);
    border-bottom: 1px solid var(--color-light-gray);
}

.appointment-summary h3 {
    font-size: var(--text-h4-mobile);
    color: var(--color-dark-gray);
    margin-bottom: var(--space-md);
}

.summary-item {
    display: flex;
    justify-content: space-between;
    padding: var(--space-sm) 0;
    border-bottom: 1px solid var(--color-light-gray);
}

.summary-item:last-child {
    border-bottom: none;
}

.summary-item .label {
    font-weight: var(--font-medium);
    color: var(--color-dark-gray);
}

.summary-item .value {
    color: var(--color-medium-gray);
    text-align: right;
    max-width: 60%;
}

.cancellation-policy {
    padding: var(--space-lg);
    border-bottom: 1px solid var(--color-light-gray);
}

.cancellation-policy h3 {
    font-size: var(--text-h4-mobile);
    color: var(--color-dark-gray);
    margin-bottom: var(--space-md);
}

.policy-content p {
    margin-bottom: var(--space-md);
    color: var(--color-dark-gray);
    line-height: 1.5;
}

.policy-content p:last-child {
    margin-bottom: 0;
}

.cancel-form {
    padding: var(--space-lg);
}

.form-group {
    margin-bottom: var(--space-lg);
}

.form-group label {
    display: block;
    margin-bottom: var(--space-sm);
    font-weight: var(--font-medium);
    color: var(--color-dark-gray);
}

.form-group textarea {
    width: 100%;
    padding: var(--space-sm);
    border: 2px solid var(--color-light-gray);
    border-radius: var(--border-radius-sm);
    font-size: var(--text-base);
    transition: border-color 0.3s ease;
    resize: vertical;
    min-height: 100px;
    box-sizing: border-box;
}

.form-group textarea:focus {
    outline: none;
    border-color: var(--color-primary-green);
    box-shadow: 0 0 0 3px rgba(46, 125, 50, 0.1);
}

.checkbox-label {
    display: flex;
    align-items: flex-start;
    gap: var(--space-sm);
    cursor: pointer;
    font-weight: var(--font-normal);
    line-height: 1.5;
}

.checkbox-label input[type="checkbox"] {
    margin-top: 0.25rem;
    width: auto;
}

.form-actions {
    display: flex;
    gap: var(--space-md);
    justify-content: center;
    margin-top: var(--space-xl);
}

.btn {
    padding: var(--space-md) var(--space-xl);
    border-radius: var(--border-radius-md);
    text-decoration: none;
    font-weight: var(--font-semibold);
    text-align: center;
    cursor: pointer;
    transition: all 0.3s ease;
    border: none;
    min-width: 200px;
}

.btn-secondary {
    background: var(--color-medium-gray);
    color: white;
}

.btn-secondary:hover {
    background: var(--color-dark-gray);
}

.btn-danger {
    background: var(--color-error);
    color: white;
}

.btn-danger:hover:not(:disabled) {
    background: #c62828;
}

.btn:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

.alert-error {
    background: rgba(244, 67, 54, 0.1);
    border: 1px solid var(--color-error);
    color: var(--color-error);
    padding: var(--space-md);
    border-radius: var(--border-radius-md);
    margin-bottom: var(--space-lg);
}

@media (max-width: 768px) {
    .cancel-container {
        padding: var(--space-md);
    }

    .cancel-warning {
        flex-direction: column;
        text-align: center;
    }

    .summary-item {
        flex-direction: column;
        gap: var(--space-xs);
    }

    .summary-item .value {
        text-align: left;
        max-width: 100%;
    }

    .form-actions {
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
            <a href="appointment-details.php?id=<?php echo $appointment_id; ?>">Details</a> >
            <span>Cancel Appointment</span>
        </div>
        <h1>Cancel Appointment</h1>
    </div>

    <div class="cancel-container">
        <div class="cancel-card">
            <div class="cancel-warning">
                <div class="warning-icon">⚠️</div>
                <h2>Are you sure you want to cancel this appointment?</h2>
                <p>This action cannot be undone. If you need to reschedule, please consider using the reschedule option instead.</p>
            </div>

            <?php if (!empty($errors['general'])): ?>
                <div class="alert alert-error">
                    <?php echo htmlspecialchars($errors['general']); ?>
                </div>
            <?php endif; ?>

            <div class="appointment-summary">
                <h3>Appointment Details</h3>
                <div class="summary-item">
                    <span class="label">Service:</span>
                    <span class="value"><?php echo htmlspecialchars($appointment['service_name']); ?></span>
                </div>
                <div class="summary-item">
                    <span class="label">Date:</span>
                    <span class="value"><?php echo $formatted_date; ?></span>
                </div>
                <div class="summary-item">
                    <span class="label">Time:</span>
                    <span class="value"><?php echo $formatted_time; ?></span>
                </div>
                <div class="summary-item">
                    <span class="label">Property:</span>
                    <span class="value">
                        <?php echo htmlspecialchars($appointment['address']); ?>,
                        <?php echo htmlspecialchars($appointment['city']); ?>,
                        <?php echo htmlspecialchars($appointment['state']); ?>
                        <?php echo htmlspecialchars($appointment['zip_code']); ?>
                    </span>
                </div>
                <?php if (!empty($appointment['estimated_cost'])): ?>
                    <div class="summary-item">
                        <span class="label">Estimated Cost:</span>
                        <span class="value">$<?php echo number_format($appointment['estimated_cost'], 2); ?></span>
                    </div>
                <?php endif; ?>
            </div>

            <div class="cancellation-policy">
                <h3>Cancellation Policy</h3>
                <div class="policy-content">
                    <p><strong>24-Hour Notice Required:</strong> Please provide at least 24 hours notice when cancelling appointments to avoid any cancellation fees.</p>
                    <p><strong>Late Cancellations:</strong> Cancellations made less than 24 hours before the scheduled appointment may be subject to a cancellation fee.</p>
                    <p><strong>Same-Day Cancellations:</strong> We understand that emergencies happen. Please call us at 314-258-3229 if you need to cancel on the same day.</p>
                </div>
            </div>

            <form class="cancel-form" method="post" action="<?php echo htmlspecialchars($_SERVER['REQUEST_URI']); ?>">
                <input type="hidden" name="csrf_token" value="<?php echo get_csrf_token(); ?>">

                <div class="form-group">
                    <label for="cancellation_reason">Cancellation Reason (Optional)</label>
                    <textarea id="cancellation_reason" name="cancellation_reason" rows="4"
                              placeholder="Please let us know why you're cancelling (this helps us improve our service)"><?php echo htmlspecialchars($_POST['cancellation_reason'] ?? ''); ?></textarea>
                </div>

                <div class="form-group">
                    <label class="checkbox-label">
                        <input type="checkbox" id="confirm_cancellation" name="confirm_cancellation" required>
                        <span>I understand that this appointment will be cancelled and I may need to reschedule for a future date</span>
                    </label>
                </div>

                <div class="form-actions">
                    <a href="appointment-details.php?id=<?php echo $appointment_id; ?>" class="btn btn-secondary">
                        No, Keep Appointment
                    </a>
                    <button type="submit" class="btn btn-danger" id="cancel-button" disabled>
                        Yes, Cancel Appointment
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/partials/footer.php'; ?>
<script src="<?php echo BASE_URL; ?>/assets/js/main.js" defer></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const confirmCheckbox = document.getElementById('confirm_cancellation');
    const cancelButton = document.getElementById('cancel-button');

    if (confirmCheckbox && cancelButton) {
        confirmCheckbox.addEventListener('change', function() {
            cancelButton.disabled = !this.checked;
        });
    }
});
</script>
</body>
</html>
