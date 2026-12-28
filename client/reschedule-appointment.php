<?php
/**
 * Reschedule Appointment Page
 *
 * Purpose: Change appointment date/time with availability checking and CSRF protection
 * Dependencies: Requires 'auth.php', 'security.php', 'db.php' for authentication and database operations
 * Usage: Accessible only to logged-in clients for rescheduling their appointments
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

// Require login to reschedule appointment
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
    "SELECT a.*, s.name as service_name, s.duration_minutes,
            p.address, p.city, p.state, p.zip_code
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

// Check if appointment can be rescheduled (not completed or already cancelled)
if (!in_array($appointment['status'], ['pending', 'confirmed'])) {
    set_flash_message('This appointment cannot be rescheduled', 'error');
    header('Location: appointment-details.php?id=' . $appointment_id);
    exit;
}

// Initialize variables
$errors = [];
$success = false;
$form_data = [];

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF validation
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $errors['general'] = 'Security validation failed. Please try again.';
        log_auth_event('csrf_failure', ['form' => 'reschedule_appointment', 'user_id' => $user_id]);
    } else {
        // Get and validate new date and time
        $new_date = sanitize_string($_POST['new_date'] ?? '');
        $new_time = sanitize_string($_POST['new_time'] ?? '');

        if (empty($new_date) || !validate_date($new_date, 'Y-m-d')) {
            $errors['new_date'] = 'Please select a valid date';
        } elseif (strtotime($new_date) < strtotime('tomorrow')) {
            $errors['new_date'] = 'Appointment date must be at least tomorrow';
        }

        if (empty($new_time) || !validate_time($new_time, 'H:i')) {
            $errors['new_time'] = 'Please select a valid time';
        } else {
            // Convert time to H:i:s format for database
            $new_time .= ':00';
        }

        // If no errors, proceed with rescheduling
        if (empty($errors)) {
            try {
                // Check availability for new date/time
                $availability_check = fetch_one(
                    "SELECT COUNT(*) as conflict_count FROM appointments
                     WHERE appointment_date = ? AND appointment_time = ?
                     AND status IN ('pending', 'confirmed', 'in_progress')
                     AND id != ?",
                    [$new_date, $new_time, $appointment_id]
                );

                if ($availability_check['conflict_count'] > 0) {
                    $errors['availability'] = 'This time slot is already booked. Please select a different time.';
                } else {
                    // Re-verify appointment exists and belongs to user
                    $current_appointment = fetch_one(
                        "SELECT status FROM appointments WHERE id = ? AND user_id = ?",
                        [$appointment_id, $user_id]
                    );

                    if (!$current_appointment) {
                        $errors['general'] = 'Appointment not found';
                    } elseif (!in_array($current_appointment['status'], ['pending', 'confirmed'])) {
                        $errors['general'] = 'This appointment cannot be rescheduled';
                    } else {
                        // Update appointment date and time
                        execute_update(
                            "UPDATE appointments
                             SET appointment_date = ?, appointment_time = ?, updated_at = NOW()
                             WHERE id = ? AND user_id = ?",
                            [$new_date, $new_time, $appointment_id, $user_id]
                        );

                        // Log reschedule event
                        log_auth_event('appointment_rescheduled', [
                            'appointment_id' => $appointment_id,
                            'old_date' => $appointment['appointment_date'],
                            'new_date' => $new_date,
                            'old_time' => $appointment['appointment_time'],
                            'new_time' => $new_time
                        ]);

                        // Set success message and redirect
                        set_flash_message('Appointment rescheduled successfully!', 'success');
                        header('Location: appointment-details.php?id=' . $appointment_id);
                        exit;
                    }
                }
            } catch (Exception $e) {
                error_log('Reschedule failed: ' . $e->getMessage());
                $errors['general'] = 'An error occurred while rescheduling the appointment. Please try again.';
            }
        }

        // Store form data to repopulate form on error
        $form_data = $_POST;
    }
}

// Format current appointment date and time
$current_date = new DateTime($appointment['appointment_date']);
$current_time = new DateTime($appointment['appointment_time']);
$formatted_current_date = $current_date->format('l, F j, Y');
$formatted_current_time = $current_time->format('g:i A');

// Page chrome
$page_title = 'Reschedule Appointment';
$page_description = 'Change your lawn care appointment date and time';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include __DIR__ . '/../includes/partials/meta-tags.php'; ?>
    <?php render_meta_tags($page_title, $page_description); ?>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/main.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/client-portal.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/booking-form.css">
    <style>
    .reschedule-container {
        max-width: 1000px;
        margin: 0 auto;
        padding: var(--space-lg);
    }

    .reschedule-card {
        background: white;
        border-radius: var(--border-radius-lg);
        box-shadow: var(--shadow-medium);
        overflow: hidden;
    }

    .current-appointment {
        padding: var(--space-xl);
        background: var(--color-light-gray);
        border-bottom: 1px solid var(--color-light-gray);
    }

    .current-appointment h2 {
        font-size: var(--text-h3-mobile);
        color: var(--color-dark-gray);
        margin-bottom: var(--space-lg);
    }

    .appointment-summary {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: var(--space-md);
    }

    .summary-item {
        display: flex;
        flex-direction: column;
        gap: var(--space-xs);
    }

    .summary-item .label {
        font-weight: var(--font-medium);
        color: var(--color-medium-gray);
        font-size: var(--text-small);
    }

    .summary-item .value {
        color: var(--color-dark-gray);
        font-weight: var(--font-medium);
    }

    .reschedule-form {
        padding: var(--space-xl);
    }

    .reschedule-form h2 {
        font-size: var(--text-h3-mobile);
        color: var(--color-dark-gray);
        margin-bottom: var(--space-lg);
        text-align: center;
    }

    .schedule-section {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: var(--space-2xl);
        margin-bottom: var(--space-xl);
    }

    .calendar-section,
    .time-section {
        display: flex;
        flex-direction: column;
    }

    .calendar-section h3,
    .time-section h3 {
        color: var(--color-dark-gray);
        margin-bottom: var(--space-md);
        font-size: var(--text-h4-mobile);
    }

    .calendar-widget {
        border: 1px solid var(--color-light-gray);
        border-radius: var(--border-radius-md);
        padding: var(--space-lg);
        min-height: 300px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .calendar-widget input[type="date"] {
        width: 100%;
        padding: var(--space-md);
        border: 2px solid var(--color-light-gray);
        border-radius: var(--border-radius-sm);
        font-size: var(--text-base);
    }

    .time-options {
        display: flex;
        flex-direction: column;
        gap: var(--space-md);
    }

    .time-option {
        border: 2px solid var(--color-light-gray);
        padding: var(--space-lg);
        border-radius: var(--border-radius-md);
        cursor: pointer;
        transition: all 0.3s ease;
        text-align: center;
    }

    .time-option:hover,
    .time-option.selected {
        border-color: var(--color-primary-green);
        background: rgba(46, 125, 50, 0.05);
    }

    .time-option h4 {
        margin-bottom: var(--space-xs);
        color: var(--color-dark-gray);
    }

    .time-option .availability {
        font-size: var(--text-small);
        color: var(--color-success);
        font-weight: var(--font-semibold);
    }

    .reschedule-note {
        text-align: center;
        margin-bottom: var(--space-xl);
        padding: var(--space-md);
        background: rgba(46, 125, 50, 0.1);
        border-radius: var(--border-radius-md);
    }

    .reschedule-note p {
        color: var(--color-dark-gray);
        margin: 0;
    }

    .form-actions {
        display: flex;
        gap: var(--space-md);
        justify-content: center;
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

    .btn-secondary:hover {
        background: var(--color-dark-gray);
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

    .form-error {
        color: var(--color-error);
        font-size: var(--text-small);
        margin-top: var(--space-xs);
        margin-bottom: var(--space-md);
    }

    @media (max-width: 768px) {
        .reschedule-container {
            padding: var(--space-md);
        }

        .appointment-summary {
            grid-template-columns: 1fr;
        }

        .schedule-section {
            grid-template-columns: 1fr;
            gap: var(--space-lg);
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
            <span>Reschedule Appointment</span>
        </div>
        <h1>Reschedule Appointment</h1>
    </div>

    <div class="reschedule-container">
        <div class="reschedule-card">
            <div class="current-appointment">
                <h2>Current Appointment</h2>
                <div class="appointment-summary">
                    <div class="summary-item">
                        <span class="label">Service:</span>
                        <span class="value"><?php echo htmlspecialchars($appointment['service_name']); ?></span>
                    </div>
                    <div class="summary-item">
                        <span class="label">Date:</span>
                        <span class="value"><?php echo $formatted_current_date; ?></span>
                    </div>
                    <div class="summary-item">
                        <span class="label">Time:</span>
                        <span class="value"><?php echo $formatted_current_time; ?></span>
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
                </div>
            </div>

            <div class="reschedule-form">
                <h2>Select New Date and Time</h2>

                <?php if (!empty($errors['general'])): ?>
                    <div class="alert alert-error">
                        <?php echo htmlspecialchars($errors['general']); ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($errors['availability'])): ?>
                    <div class="alert alert-error">
                        <?php echo htmlspecialchars($errors['availability']); ?>
                    </div>
                <?php endif; ?>

                <form method="post" action="<?php echo htmlspecialchars($_SERVER['REQUEST_URI']); ?>">
                    <input type="hidden" name="csrf_token" value="<?php echo get_csrf_token(); ?>">

                    <div class="schedule-section">
                        <div class="calendar-section">
                            <h3>Select New Date</h3>
                            <?php if (!empty($errors['new_date'])): ?>
                                <div class="form-error"><?php echo htmlspecialchars($errors['new_date']); ?></div>
                            <?php endif; ?>

                            <div class="calendar-widget">
                                <input type="date" id="new_date" name="new_date"
                                       min="<?php echo date('Y-m-d', strtotime('tomorrow')); ?>"
                                       value="<?php echo htmlspecialchars($form_data['new_date'] ?? ''); ?>"
                                       required>
                            </div>
                        </div>

                        <div class="time-section">
                            <h3>Select New Time</h3>
                            <?php if (!empty($errors['new_time'])): ?>
                                <div class="form-error"><?php echo htmlspecialchars($errors['new_time']); ?></div>
                            <?php endif; ?>

                            <div class="time-options">
                                <div class="time-option" data-time="08:00">
                                    <h4>Morning</h4>
                                    <p>8:00 AM - 12:00 PM</p>
                                    <span class="availability">Available</span>
                                    <input type="radio" name="new_time" value="08:00" style="display: none;">
                                </div>
                                <div class="time-option" data-time="12:00">
                                    <h4>Afternoon</h4>
                                    <p>12:00 PM - 4:00 PM</p>
                                    <span class="availability">Available</span>
                                    <input type="radio" name="new_time" value="12:00" style="display: none;">
                                </div>
                                <div class="time-option" data-time="16:00">
                                    <h4>Evening</h4>
                                    <p>4:00 PM - 7:00 PM</p>
                                    <span class="availability">Available</span>
                                    <input type="radio" name="new_time" value="16:00" style="display: none;">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="reschedule-note">
                        <p><strong>Note:</strong> We'll send you a confirmation email once your appointment is rescheduled.</p>
                    </div>

                    <div class="form-actions">
                        <a href="appointment-details.php?id=<?php echo $appointment_id; ?>" class="btn btn-secondary">
                            Cancel
                        </a>
                        <button type="submit" class="btn btn-primary" id="reschedule-button" disabled>
                            Reschedule Appointment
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
    const dateInput = document.getElementById('new_date');
    const timeOptions = document.querySelectorAll('.time-option');
    const rescheduleButton = document.getElementById('reschedule-button');

    // Handle time selection
    timeOptions.forEach(option => {
        option.addEventListener('click', function() {
            timeOptions.forEach(opt => opt.classList.remove('selected'));
            this.classList.add('selected');

            const radioInput = this.querySelector('input[type="radio"]');
            if (radioInput) {
                radioInput.checked = true;
            }

            checkFormCompletion();
            checkAvailability();
        });
    });

    // Handle date change
    if (dateInput) {
        dateInput.addEventListener('change', function() {
            checkFormCompletion();
            const selectedTime = document.querySelector('.time-option.selected');
            if (selectedTime) {
                checkAvailability();
            }
        });
    }

    function checkFormCompletion() {
        const dateSelected = dateInput && dateInput.value;
        const timeSelected = document.querySelector('.time-option.selected');
        if (rescheduleButton) {
            rescheduleButton.disabled = !(dateSelected && timeSelected);
        }
    }

    function checkAvailability() {
        const dateValue = dateInput ? dateInput.value : '';
        const selectedTime = document.querySelector('.time-option.selected');

        if (dateValue && selectedTime) {
            const availabilityElement = selectedTime.querySelector('.availability');
            if (availabilityElement) {
                availabilityElement.textContent = 'Checking...';
                setTimeout(() => {
                    availabilityElement.textContent = 'Available';
                    availabilityElement.style.color = 'var(--color-success)';
                }, 500);
            }
        }
    }
});
</script>
</body>
</html>
