<?php
/**
 * Admin Appointments Management - Lawrence Jackson Lawn Service
 *
 * This page provides comprehensive appointment management with calendar view,
 * list view, filtering, and status update capabilities.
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
require_once __DIR__ . '/../includes/email.php';

// Initialize secure session
init_session();

// Require admin role
require_admin();

// Get current admin user data
$admin_user = get_current_user_data();

// Ensure SMS queue table exists (local only, no provider configured yet)
if (DB_TYPE === 'mysql') {
    execute_update("
        CREATE TABLE IF NOT EXISTS sms_queue (
            id INT AUTO_INCREMENT PRIMARY KEY,
            appointment_id INT NOT NULL,
            user_id INT NOT NULL,
            phone VARCHAR(50) NOT NULL,
            message TEXT NOT NULL,
            status ENUM('queued','sent','failed') NOT NULL DEFAULT 'queued',
            error TEXT NULL,
            scheduled_at DATETIME NULL,
            sent_at DATETIME NULL,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");
} else {
    execute_update("
        CREATE TABLE IF NOT EXISTS sms_queue (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            appointment_id INTEGER NOT NULL,
            user_id INTEGER NOT NULL,
            phone TEXT NOT NULL,
            message TEXT NOT NULL,
            status TEXT NOT NULL DEFAULT 'queued',
            error TEXT NULL,
            scheduled_at TEXT NULL,
            sent_at TEXT NULL,
            created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
        );
    ");
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $post_action = $_POST['action'] ?? '';

    if ($post_action === 'create_appointment') {
        require_csrf_token('post', 'csrf_token');

        $form_data = [
            'client_id' => sanitize_int($_POST['client_id'] ?? 0),
            'property_id' => sanitize_int($_POST['property_id'] ?? 0),
            'service_id' => sanitize_int($_POST['service_id'] ?? 0),
            'appointment_date' => trim($_POST['appointment_date'] ?? ''),
            'appointment_time' => trim($_POST['appointment_time'] ?? ''),
            'status' => $_POST['status'] ?? 'pending',
            'estimated_cost' => trim($_POST['estimated_cost'] ?? ''),
            'admin_notes' => trim($_POST['admin_notes'] ?? '')
        ];

        $errors = [];

        if (empty($form_data['client_id'])) {
            $errors[] = 'Please select a client.';
        }

        if (empty($form_data['service_id'])) {
            $errors[] = 'Please select a service.';
        }

        if (empty($form_data['property_id'])) {
            $errors[] = 'Please select a property for this client.';
        }

        if (empty($form_data['appointment_date']) || !validate_date($form_data['appointment_date'], 'Y-m-d')) {
            $errors[] = 'Please provide a valid appointment date.';
        }

        if (empty($form_data['appointment_time']) || !validate_time($form_data['appointment_time'], 'H:i')) {
            $errors[] = 'Please provide a valid appointment time.';
        }

        $allowed_statuses = ['pending', 'confirmed', 'in_progress', 'completed', 'cancelled'];
        $validated_status = validate_enum($form_data['status'], $allowed_statuses);
        $form_data['status'] = $validated_status !== false ? $validated_status : 'pending';

        if ($form_data['estimated_cost'] !== '') {
            if (!is_numeric($form_data['estimated_cost']) || $form_data['estimated_cost'] < 0) {
                $errors[] = 'Estimated cost must be a positive number.';
            }
        }

        // Validate client exists
        $client = null;
        if (empty($errors)) {
            $client = fetch_one("SELECT id FROM users WHERE id = ? AND role = 'client'", [$form_data['client_id']]);
            if (!$client) {
                $errors[] = 'Selected client could not be found.';
            }
        }

        // Validate service
        $service = null;
        if (empty($errors)) {
            $service = fetch_one("SELECT id FROM services WHERE id = ?", [$form_data['service_id']]);
            if (!$service) {
                $errors[] = 'Selected service could not be found.';
            }
        }

        // Validate property belongs to client
        if (empty($errors)) {
            $property = fetch_one(
                "SELECT id FROM properties WHERE id = ? AND user_id = ?",
                [$form_data['property_id'], $form_data['client_id']]
            );

            if (!$property) {
                $errors[] = 'Selected property does not belong to the chosen client.';
            }
        }

        if (!empty($errors)) {
            $_SESSION['add_appointment_form'] = $form_data;
            set_flash_message(implode(' ', $errors), 'error');
            header('Location: ' . $_SERVER['PHP_SELF'] . '?action=add');
            exit;
        }

        $estimated_cost = ($form_data['estimated_cost'] !== '') ? sanitize_float($form_data['estimated_cost']) : null;
        $admin_notes = $form_data['admin_notes'] !== '' ? sanitize_string($form_data['admin_notes']) : null;

        execute_insert(
            "INSERT INTO appointments (user_id, property_id, service_id, appointment_date, appointment_time, status, estimated_cost, actual_cost, notes, admin_notes, created_at, updated_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, NULL, '', ?, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP)",
            [
                $form_data['client_id'],
                $form_data['property_id'],
                $form_data['service_id'],
                $form_data['appointment_date'],
                $form_data['appointment_time'],
                $form_data['status'],
                $estimated_cost,
                $admin_notes
            ]
        );

        log_auth_event('appointment_created', [
            'admin_id' => get_current_user_id(),
            'client_id' => $form_data['client_id'],
            'service_id' => $form_data['service_id'],
            'appointment_date' => $form_data['appointment_date'],
            'appointment_time' => $form_data['appointment_time']
        ]);

        unset($_SESSION['add_appointment_form']);

        set_flash_message('Appointment scheduled successfully.', 'success');
        header('Location: ' . $_SERVER['PHP_SELF'] . '?view=list');
        exit;

    } elseif ($post_action === 'update_status') {
        // CSRF validation
        require_csrf_token('post', 'csrf_token');
        
        // Input validation
        $appointment_id = sanitize_int($_POST['appointment_id']);
        $new_status = validate_enum($_POST['new_status'], ['pending', 'confirmed', 'in_progress', 'completed', 'cancelled']);
        $actual_cost = !empty($_POST['actual_cost']) ? sanitize_float($_POST['actual_cost']) : null;
        $admin_notes = sanitize_string($_POST['admin_notes'] ?? '');

        // Fetch current appointment
        $current_appointment = fetch_one("SELECT status FROM appointments WHERE id = ?", [$appointment_id]);

        if (!$current_appointment) {
            set_flash_message('Appointment not found.', 'error');
        } else {
            $old_status = $current_appointment['status'];

            // Validate status transition
            $valid_transitions = [
                'pending' => ['pending', 'confirmed', 'in_progress', 'completed', 'cancelled'],
                'confirmed' => ['confirmed', 'in_progress', 'completed', 'cancelled'],
                'in_progress' => ['in_progress', 'completed', 'cancelled'],
                'completed' => ['completed'], // Allow notes updates while keeping status
                'cancelled' => ['cancelled']   // Allow notes updates while keeping status
            ];

            if (!in_array($new_status, $valid_transitions[$old_status])) {
                set_flash_message('Invalid status transition from ' . $old_status . ' to ' . $new_status, 'error');
            } else {
                // Prepare update data
                $completed_at = ($new_status === 'completed') ? date('Y-m-d H:i:s') : null;

                // Update appointment
                execute_update(
                    "UPDATE appointments SET status = ?, actual_cost = ?, admin_notes = ?, completed_at = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?",
                    [$new_status, $actual_cost, $admin_notes, $completed_at, $appointment_id]
                );

                // Send email notification for status change
                $email_sent = false;
                $email_error = '';

                try {
                    if ($new_status === 'confirmed') {
                        // Send confirmation email to client
                        $email_sent = send_appointment_confirmation($appointment_id);
                    } elseif ($new_status === 'completed') {
                        // Send completion notification (future template)
                        // $email_sent = send_appointment_completion_notification($appointment_id);
                    } elseif ($new_status === 'cancelled') {
                        // Send cancellation notification (future template)
                        // $email_sent = send_appointment_cancellation_notification($appointment_id);
                    }
                } catch (Exception $e) {
                    $email_error = $e->getMessage();
                    error_log("Failed to send appointment status email: " . $email_error);
                }

                // Log admin action
                log_auth_event('appointment_status_updated', [
                    'appointment_id' => $appointment_id,
                    'old_status' => $old_status,
                    'new_status' => $new_status,
                    'admin_id' => get_current_user_id(),
                    'email_sent' => $email_sent
                ]);

                // Set appropriate success message
                if ($email_sent) {
                    set_flash_message('Appointment status updated successfully. Client has been notified.', 'success');
                } elseif (!empty($email_error)) {
                    set_flash_message('Appointment status updated but email notification failed. You may want to contact the client directly.', 'warning');
                } else {
                    set_flash_message('Appointment status updated successfully.', 'success');
                }
            }
        }

        // Redirect to prevent form resubmission
        header('Location: ' . $_SERVER['PHP_SELF'] . '?' . http_build_query($_GET));
        exit;
    } elseif ($post_action === 'delete_appointment') {
        require_csrf_token('post', 'csrf_token');
        $appointment_id = sanitize_int($_POST['appointment_id'] ?? 0);

        if (!$appointment_id) {
            set_flash_message('Invalid appointment id.', 'error');
            header('Location: ' . $_SERVER['PHP_SELF'] . '?' . http_build_query($_GET));
            exit;
        }

        $appt = fetch_one("SELECT status FROM appointments WHERE id = ?", [$appointment_id]);
        if (!$appt) {
            set_flash_message('Appointment not found.', 'error');
            header('Location: ' . $_SERVER['PHP_SELF'] . '?' . http_build_query($_GET));
            exit;
        }

        if ($appt['status'] !== 'cancelled') {
            set_flash_message('Only cancelled appointments can be deleted.', 'warning');
            header('Location: ' . $_SERVER['PHP_SELF'] . '?' . http_build_query($_GET));
            exit;
        }

        execute_update("DELETE FROM appointments WHERE id = ?", [$appointment_id]);
        log_auth_event('appointment_deleted', [
            'appointment_id' => $appointment_id,
            'admin_id' => get_current_user_id()
        ]);

        set_flash_message('Appointment deleted.', 'success');
        header('Location: ' . $_SERVER['PHP_SELF'] . '?' . http_build_query(array_merge($_GET, ['view' => 'list'])));
        exit;
    } elseif ($post_action === 'queue_sms') {
        require_csrf_token('post', 'csrf_token');
        $ids_raw = trim($_POST['sms_ids'] ?? '');
        $message = trim($_POST['sms_message'] ?? '');
        $sms_time_block = trim($_POST['sms_time_block'] ?? '');
        $scheduled_at = trim($_POST['sms_schedule'] ?? '');

        if ($ids_raw === '' || $message === '') {
            set_flash_message('Select recipients and enter a message.', 'error');
            header('Location: ' . $_SERVER['PHP_SELF'] . '?' . http_build_query($_GET));
            exit;
        }

        $ids = array_filter(array_map('sanitize_int', explode(',', $ids_raw)));
        if (empty($ids)) {
            set_flash_message('No valid recipients selected.', 'error');
            header('Location: ' . $_SERVER['PHP_SELF'] . '?' . http_build_query($_GET));
            exit;
        }

        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $params = $ids;
        $rows = fetch_all(
            "SELECT a.id, a.user_id, a.status, u.phone, u.first_name, u.last_name, a.appointment_date, a.appointment_time
             FROM appointments a
             JOIN users u ON a.user_id = u.id
             WHERE a.id IN ($placeholders)",
            $params
        );

        $queued = 0;
        $skipped = 0;
        foreach ($rows as $row) {
            if ($row['status'] !== 'confirmed') {
                $skipped++;
                continue;
            }
            $phone = trim($row['phone'] ?? '');
            if ($phone === '') {
                $skipped++;
                continue;
            }
            execute_insert(
                "INSERT INTO sms_queue (appointment_id, user_id, phone, message, status, scheduled_at, created_at, updated_at)
                 VALUES (?, ?, ?, ?, 'queued', ?, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP)",
                [
                    $row['id'],
                    $row['user_id'],
                    $phone,
                    $sms_time_block ? ($message . ' | Time block: ' . $sms_time_block) : $message,
                    $scheduled_at !== '' ? ($scheduled_at . ' 00:00:00') : null
                ]
            );
            $queued++;
        }

        $info = "Queued {$queued} SMS messages.";
        if ($skipped) {
            $info .= " Skipped {$skipped} (not confirmed or no phone).";
        }
        $info .= " Sending is not yet configured; messages remain in queue.";
        set_flash_message($info, 'info');

        header('Location: ' . $_SERVER['PHP_SELF'] . '?' . http_build_query(array_merge($_GET, ['view' => 'list'])));
        exit;
    } elseif ($post_action === 'bulk_generate') {
        require_csrf_token('post', 'csrf_token');

        $client_id = sanitize_int($_POST['bulk_client_id'] ?? 0);
        $property_id = sanitize_int($_POST['bulk_property_id'] ?? 0);
        $service_id = sanitize_int($_POST['bulk_service_id'] ?? 0);
        $start_date = trim($_POST['bulk_start_date'] ?? '');
        $appointment_time = trim($_POST['bulk_time'] ?? '');
        $weekday = isset($_POST['bulk_weekday']) ? (int)$_POST['bulk_weekday'] : null; // 0-6
        $weeks = max(1, min(52, (int)($_POST['bulk_weeks'] ?? 4)));
        $status = 'pending';
        $mode = $_POST['bulk_mode'] ?? 'generate'; // preview or generate

        $errors = [];
        if (!$client_id) $errors[] = 'Select a client.';
        if (!$property_id) $errors[] = 'Select a property.';
        if (!$service_id) $errors[] = 'Select a service.';
        if (!$start_date || !validate_date($start_date, 'Y-m-d')) $errors[] = 'Provide a valid start date.';
        if (!$appointment_time || !validate_time($appointment_time, 'H:i')) $errors[] = 'Provide a valid time.';

        // Validate property belongs to client
        if (empty($errors)) {
            $propCheck = fetch_one("SELECT id FROM properties WHERE id = ? AND user_id = ?", [$property_id, $client_id]);
            if (!$propCheck) {
                $errors[] = 'Selected property is not linked to that client.';
            }
        }

        // Validate service
        if (empty($errors)) {
            $svcCheck = fetch_one("SELECT id FROM services WHERE id = ?", [$service_id]);
            if (!$svcCheck) {
                $errors[] = 'Selected service not found.';
            }
        }

        if (!empty($errors)) {
            set_flash_message(implode(' ', $errors), 'error');
            header('Location: ' . $_SERVER['PHP_SELF'] . '?' . http_build_query($_GET));
            exit;
        }

        $preview_dates = [];
        try {
            $dt = new DateTime($start_date);
            if ($weekday !== null && $weekday >= 0 && $weekday <= 6) {
                while ((int)$dt->format('w') !== $weekday) {
                    $dt->modify('+1 day');
                }
            }

            for ($i = 0; $i < $weeks; $i++) {
                $dateStr = $dt->format('Y-m-d');
                $preview_dates[] = $dateStr;
                $dt->modify('+7 day');
            }
        } catch (Exception $e) {
            set_flash_message('Bulk scheduling failed: ' . $e->getMessage(), 'error');
            header('Location: ' . $_SERVER['PHP_SELF'] . '?' . http_build_query($_GET));
            exit;
        }

        if ($mode === 'preview') {
            $_SESSION['bulk_preview'] = [
                'client_id' => $client_id,
                'property_id' => $property_id,
                'service_id' => $service_id,
                'start_date' => $start_date,
                'appointment_time' => $appointment_time,
                'weekday' => $weekday,
                'weeks' => $weeks,
                'dates' => $preview_dates
            ];
            set_flash_message('Preview generated below. Review dates before confirming.', 'info');
            header('Location: ' . $_SERVER['PHP_SELF'] . '?' . http_build_query(array_merge($_GET, ['view' => 'list'])));
            exit;
        }

        $created = 0;
        $skipped = 0;
        $skipped_dates = [];

        try {
            foreach ($preview_dates as $dateStr) {
                $exists = fetch_one(
                    "SELECT id FROM appointments WHERE property_id = ? AND appointment_date = ? AND appointment_time = ? LIMIT 1",
                    [$property_id, $dateStr, $appointment_time]
                );
                if ($exists) {
                    $skipped++;
                    $skipped_dates[] = $dateStr;
                } else {
                    execute_insert(
                        "INSERT INTO appointments (user_id, property_id, service_id, appointment_date, appointment_time, status, estimated_cost, actual_cost, notes, admin_notes, created_at, updated_at)
                         VALUES (?, ?, ?, ?, ?, ?, NULL, NULL, '', '', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP)",
                        [$client_id, $property_id, $service_id, $dateStr, $appointment_time, $status]
                    );
                    $created++;
                }
            }

            $detail = $skipped ? " Skipped: {$skipped} (" . implode(', ', array_slice($skipped_dates, 0, 5)) . ($skipped > 5 ? ', …' : '') . ")." : '';
            set_flash_message("Bulk scheduling complete: {$created} created, {$skipped} skipped (duplicates).{$detail}", 'success');
        } catch (Exception $e) {
            set_flash_message('Bulk scheduling failed: ' . $e->getMessage(), 'error');
        }

        unset($_SESSION['bulk_preview']);
        header('Location: ' . $_SERVER['PHP_SELF'] . '?' . http_build_query(array_merge($_GET, ['view' => 'list'])));
        exit;
    }
}

// Detect and auto-migrate latitude/longitude support
$properties_have_coordinates = false;
$map_auto_migration_error = '';

if (DB_TYPE === 'mysql') {
    try {
        $columns = fetch_one(
            "SELECT COUNT(*) as total FROM information_schema.COLUMNS
             WHERE TABLE_SCHEMA = ? AND TABLE_NAME = 'properties'
               AND COLUMN_NAME IN ('latitude', 'longitude')",
            [DB_NAME]
        );
        $properties_have_coordinates = (($columns['total'] ?? 0) === 2);

        if (!$properties_have_coordinates) {
            // Attempt to add missing columns automatically
            execute_update("ALTER TABLE properties ADD COLUMN latitude DECIMAL(9,6) NULL AFTER special_instructions");
            execute_update("ALTER TABLE properties ADD COLUMN longitude DECIMAL(9,6) NULL AFTER latitude");
            $properties_have_coordinates = true;
        }

        if ($properties_have_coordinates) {
            // Seed demo coordinates if blank (idempotent)
            execute_update("UPDATE properties SET latitude = 38.6266, longitude = -90.1994 WHERE address = '123 Main Street' AND city = 'St. Louis' AND latitude IS NULL");
            execute_update("UPDATE properties SET latitude = 38.6494, longitude = -90.3276 WHERE address = '456 Oak Avenue' AND city = 'Clayton' AND latitude IS NULL");
            execute_update("UPDATE properties SET latitude = 38.6696, longitude = -90.3073 WHERE address = '789 Pine Lane' AND city = 'University City' AND latitude IS NULL");
        }
    } catch (Exception $e) {
        $map_auto_migration_error = $e->getMessage();
        $properties_have_coordinates = false;
    }
}

// Get query parameters
$view = $_GET['view'] ?? 'calendar';
$status_filter = $_GET['status'] ?? 'all';
$service_filter = $_GET['service'] ?? 'all';
$date_filter = $_GET['date'] ?? '';
$search = $_GET['search'] ?? '';
$month_param = $_GET['month'] ?? '';
$page = sanitize_int($_GET['page'] ?? 1);
$per_page = sanitize_int($_GET['per_page'] ?? 20);

// Sanitize parameters
$view = in_array($view, ['calendar', 'list', 'map']) ? $view : 'calendar';
$status_filter = in_array($status_filter, ['all', 'pending', 'confirmed', 'in_progress', 'completed', 'cancelled']) ? $status_filter : 'all';
$date_filter = sanitize_string($date_filter);
$search = sanitize_string($search);

// Bounds check pagination parameters
$page = max(1, $page);
$per_page = in_array($per_page, [10, 20, 50, 100]) ? $per_page : 20;
$offset = ($page - 1) * $per_page;

// Keep service_filter as string initially, only sanitize to int when not 'all'
if ($service_filter !== 'all') {
    $service_filter = sanitize_int($service_filter);
}

// Handle month parameter for calendar navigation
if (!empty($month_param) && preg_match('/^\d{4}-\d{2}$/', $month_param)) {
    $current_month = $month_param;
} else {
    $current_month = date('Y-m');
}

// Build dynamic query
$select_columns = "a.*, u.first_name, u.last_name, u.email, u.phone,
                               s.name as service_name, s.base_price,
                               p.address, p.city, p.state";
if ($properties_have_coordinates) {
    $select_columns .= ", p.latitude, p.longitude";
}

$sql = "SELECT $select_columns
                               FROM appointments a
                               JOIN users u ON a.user_id = u.id
                               JOIN services s ON a.service_id = s.id
                               JOIN properties p ON a.property_id = p.id
        WHERE 1=1";
$params = [];

// Add filters
if ($status_filter !== 'all') {
    $sql .= " AND a.status = ?";
    $params[] = $status_filter;
}

if ($service_filter !== 'all') {
    $sql .= " AND a.service_id = ?";
    $params[] = $service_filter;
}

if (!empty($date_filter)) {
    $sql .= " AND a.appointment_date = ?";
    $params[] = $date_filter;
}

if (!empty($search)) {
    $sql .= " AND (CONCAT(u.first_name, ' ', u.last_name) LIKE ? OR p.address LIKE ?)";
    $search_param = '%' . $search . '%';
    $params[] = $search_param;
    $params[] = $search_param;
}

// Add ordering
$sql .= " ORDER BY a.appointment_date DESC, a.appointment_time DESC";

// For list view, add pagination
if ($view === 'list') {
    // Get total count for pagination
    $count_sql = str_replace("SELECT a.*, u.first_name, u.last_name, u.email, u.phone,
                               s.name as service_name, s.base_price,
                               p.address, p.city, p.state", "SELECT COUNT(*) as total", $sql);
    $count_sql = str_replace("ORDER BY a.appointment_date DESC, a.appointment_time DESC", "", $count_sql);
    $total_result = fetch_one($count_sql, $params);
    $total_appointments = $total_result['total'] ?? 0;

    // Add pagination to main query
    $sql .= " LIMIT ? OFFSET ?";
    $params[] = $per_page;
    $params[] = $offset;
}

// Fetch appointments
$appointments = fetch_all($sql, $params);

$visible_appointment_ids = array_column($appointments, 'id');
$visible_confirmed_ids = array_column(array_filter($appointments, function ($appt) {
    return ($appt['status'] ?? '') === 'confirmed';
}), 'id');

// Fetch services for filter dropdown and form usage
$services = fetch_all("SELECT id, name, base_price, duration_minutes FROM services WHERE active = TRUE ORDER BY display_order ASC", []);

// Data for appointment creation form
$form_clients = fetch_all(
    "SELECT id, first_name, last_name FROM users WHERE role = 'client' ORDER BY last_name, first_name",
    []
);

$form_properties = fetch_all(
    "SELECT id, user_id, address, city, state FROM properties ORDER BY user_id, created_at",
    []
);

$add_appointment_form = [
    'client_id' => '',
    'property_id' => '',
    'service_id' => '',
    'appointment_date' => '',
    'appointment_time' => '',
    'status' => 'pending',
    'estimated_cost' => '',
    'admin_notes' => ''
];

$open_add_appointment_modal = false;

if (!empty($_SESSION['add_appointment_form'])) {
    $add_appointment_form = array_merge($add_appointment_form, $_SESSION['add_appointment_form']);
    unset($_SESSION['add_appointment_form']);
    $open_add_appointment_modal = true;
}

if (($_GET['action'] ?? '') === 'add') {
    $open_add_appointment_modal = true;
}

// Get current date for calendar
$current_date = date('Y-m-d');
$prev_month = date('Y-m', strtotime($current_month . '-01 -1 month'));
$next_month = date('Y-m', strtotime($current_month . '-01 +1 month'));

// Helper functions
function format_currency($amount) {
    return '$' . number_format($amount ?? 0, 2);
}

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

function get_appointments_for_date($appointments, $date) {
    $date_appointments = [];
    foreach ($appointments as $appointment) {
        if ($appointment['appointment_date'] === $date) {
            $date_appointments[] = $appointment;
        }
    }
    return $date_appointments;
}

function get_days_in_month($year, $month) {
    return date('t', mktime(0, 0, 0, $month, 1, $year));
}

function get_first_day_of_month($year, $month) {
    return date('w', mktime(0, 0, 0, $month, 1, $year));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointments Management - LJ Lawn Service</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/vendor/bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/main.css">
    <?php $admin_css_v = filemtime(__DIR__ . '/../assets/css/admin-panel.css'); ?>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/admin-panel.css?v=<?php echo $admin_css_v; ?>">
    <style>
        /* Inline safety net to ensure calendar renders as a grid even if cached CSS lags */
        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, minmax(0, 1fr));
            gap: 12px;
            margin-top: 16px;
        }
        .calendar-day-header {
            text-align: center;
            font-weight: 600;
            color: #6B7280;
        }
        #appointments-map {
            height: 500px;
            width: 100%;
            background: #e5e7eb;
}
        .calendar-day {
            background: #F9FAFB;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            min-height: 120px;
            padding: 10px;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }
        /* Inline safety for filter inputs so they are styled even if old CSS is cached */
        .filters-form select,
        .filters-form input[type="text"],
        .filters-form input[type="date"],
        .filters-form input[type="search"] {
            height: 48px;
            padding: 10px 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 16px;
            background: #fff;
            color: #1f2937;
        }
        .filters-form {
            gap: 24px;
        }
        .filter-group {
            padding: 6px 0;
        }
        .filters-form select:focus,
        .filters-form input[type="text"]:focus,
        .filters-form input[type="date"]:focus,
        .filters-form input[type="search"]:focus {
            outline: none;
            border-color: #2D5016;
            box-shadow: 0 0 0 3px rgba(45, 80, 22, 0.15);
        }
        .appointment-card + .appointment-card {
            margin-top: 24px;
            padding-top: calc(24px + 4px);
            border-top: 1px solid #e5e7eb;
        }
    </style>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/redesign/portal.css?v=arch">
</head>
<body>
    <?php include __DIR__ . '/../includes/partials/admin-header.php'; ?>

    <div class="admin-page">
            <!-- Hidden CSRF token for AJAX requests -->
            <input type="hidden" name="csrf_token" value="<?php echo get_csrf_token(); ?>" id="global-csrf-token">

            <div class="page-header">
                <h1>Appointments</h1>
                <div class="header-actions">
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addAppointmentModal" onclick="updatePropertyOptionsForClient()">Add New Appointment</button>
                    <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#bulkScheduleModal" onclick="updatePropertyOptionsForBulk()">Bulk Schedule</button>
                    <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#smsModal">Notify Clients</button>
                    <?php if (!empty($_GET['client_id'])): ?>
                        <a class="btn btn-secondary" href="/admin/client-detail.php?id=<?php echo (int)$_GET['client_id']; ?>#properties-tab">Manage Properties</a>
                    <?php endif; ?>
                </div>
            </div>

            <?php include __DIR__ . '/../includes/partials/flash-messages.php'; ?>

            <?php
                $toggle_params = $_GET;
                unset($toggle_params['view']);
                $toggle_query = !empty($toggle_params)
                    ? '&' . http_build_query($toggle_params, '', '&', PHP_QUERY_RFC3986)
                    : '';
            ?>
            <!-- View Toggles -->
            <div class="view-toggles">
                <a href="?view=calendar<?php echo $toggle_query; ?>"
                   class="btn <?php echo $view === 'calendar' ? 'btn-primary' : 'btn-secondary'; ?>">
                    <svg width="16" height="16" viewBox="0 0 24 24" aria-hidden="true" focusable="false" style="margin-right:6px;">
                        <rect x="3" y="5" width="18" height="16" rx="2" ry="2" fill="none" stroke="currentColor" stroke-width="2"/>
                        <line x1="3" y1="10" x2="21" y2="10" stroke="currentColor" stroke-width="2"/>
                        <line x1="8" y1="3" x2="8" y2="7" stroke="currentColor" stroke-width="2"/>
                        <line x1="16" y1="3" x2="16" y2="7" stroke="currentColor" stroke-width="2"/>
                    </svg>
                    Calendar View
                </a>
                <a href="?view=list<?php echo $toggle_query; ?>"
                   class="btn <?php echo $view === 'list' ? 'btn-primary' : 'btn-secondary'; ?>">
                    <svg width="16" height="16" viewBox="0 0 24 24" aria-hidden="true" focusable="false" style="margin-right:6px;">
                        <circle cx="6" cy="7" r="1.6" fill="currentColor"/>
                        <circle cx="6" cy="12" r="1.6" fill="currentColor"/>
                        <circle cx="6" cy="17" r="1.6" fill="currentColor"/>
                        <line x1="10" y1="7" x2="20" y2="7" stroke="currentColor" stroke-width="2"/>
                        <line x1="10" y1="12" x2="20" y2="12" stroke="currentColor" stroke-width="2"/>
                        <line x1="10" y1="17" x2="20" y2="17" stroke="currentColor" stroke-width="2"/>
                    </svg>
                    List View
                </a>
                <a href="?view=map<?php echo $toggle_query; ?>"
                   class="btn <?php echo $view === 'map' ? 'btn-primary' : 'btn-secondary'; ?>">
                    <svg width="16" height="16" viewBox="0 0 24 24" aria-hidden="true" focusable="false" style="margin-right:6px;">
                        <path d="M12 2.5C8.962 2.5 6.5 4.962 6.5 8c0 4.05 5.5 9.5 5.5 9.5s5.5-5.45 5.5-9.5c0-3.038-2.462-5.5-5.5-5.5Z" fill="none" stroke="currentColor" stroke-width="2"/>
                        <circle cx="12" cy="8" r="2" fill="currentColor"/>
                    </svg>
                    Map View
                </a>
            </div>

            <?php if (!empty($_SESSION['bulk_preview'])):
                $bp = $_SESSION['bulk_preview'];
            ?>
                <div class="admin-section" style="margin-bottom: var(--space-lg);">
                    <div class="section-header">
                        <h2>Bulk Schedule Preview</h2>
                        <p><?php echo count($bp['dates']); ?> visits starting <?php echo htmlspecialchars($bp['start_date']); ?></p>
                    </div>
                    <p><strong>Client:</strong> <?php echo htmlspecialchars($form_clients[array_search($bp['client_id'], array_column($form_clients, 'id'))]['first_name'] ?? ''); ?> <strong>Property:</strong> <?php echo htmlspecialchars($bp['property_id']); ?> <strong>Service:</strong> <?php echo htmlspecialchars($bp['service_id']); ?></p>
                    <p><strong>Time:</strong> <?php echo htmlspecialchars($bp['appointment_time']); ?> &nbsp; <strong>Weeks:</strong> <?php echo (int)$bp['weeks']; ?></p>
                    <div class="appointment-meta">
                        <?php foreach ($bp['dates'] as $date): ?>
                            <div>
                                <span class="meta-label">Date</span>
                                <span class="meta-value"><?php echo htmlspecialchars($date); ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <form method="POST" action="" style="margin-top: var(--space-md);">
                        <input type="hidden" name="action" value="bulk_generate">
                        <input type="hidden" name="bulk_mode" value="generate">
                        <input type="hidden" name="csrf_token" value="<?php echo get_csrf_token(); ?>">
                        <input type="hidden" name="bulk_client_id" value="<?php echo htmlspecialchars($bp['client_id']); ?>">
                        <input type="hidden" name="bulk_property_id" value="<?php echo htmlspecialchars($bp['property_id']); ?>">
                        <input type="hidden" name="bulk_service_id" value="<?php echo htmlspecialchars($bp['service_id']); ?>">
                        <input type="hidden" name="bulk_start_date" value="<?php echo htmlspecialchars($bp['start_date']); ?>">
                        <input type="hidden" name="bulk_time" value="<?php echo htmlspecialchars($bp['appointment_time']); ?>">
                        <input type="hidden" name="bulk_weekday" value="<?php echo htmlspecialchars($bp['weekday']); ?>">
                        <input type="hidden" name="bulk_weeks" value="<?php echo htmlspecialchars($bp['weeks']); ?>">
                        <div style="display:flex;gap:8px;">
                            <button type="submit" class="btn btn-primary">Confirm Generate</button>
                            <button type="button" class="btn btn-secondary" onclick="window.location.href='<?php echo $_SERVER['PHP_SELF'] . '?' . http_build_query($_GET); ?>'">Cancel</button>
                        </div>
                    </form>
                </div>
            <?php endif; ?>

            <!-- Filters Section -->
            <div class="filters-section">
                <form method="GET" class="filters-form">
                    <input type="hidden" name="view" value="<?php echo htmlspecialchars($view); ?>">
                    <div class="filter-group">
                        <label for="status">Status:</label>
                        <select name="status" id="status">
                            <option value="all" <?php echo $status_filter === 'all' ? 'selected' : ''; ?>>All Statuses</option>
                            <option value="pending" <?php echo $status_filter === 'pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="confirmed" <?php echo $status_filter === 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                            <option value="in_progress" <?php echo $status_filter === 'in_progress' ? 'selected' : ''; ?>>In Progress</option>
                            <option value="completed" <?php echo $status_filter === 'completed' ? 'selected' : ''; ?>>Completed</option>
                            <option value="cancelled" <?php echo $status_filter === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                        </select>
                    </div>

                    <div class="filter-group">
                        <label for="service">Service:</label>
                        <select name="service" id="service">
                            <option value="all" <?php echo $service_filter === 'all' ? 'selected' : ''; ?>>All Services</option>
                            <?php foreach ($services as $service): ?>
                                <option value="<?php echo $service['id']; ?>" <?php echo $service_filter == $service['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($service['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="filter-group">
                        <label for="date">Date:</label>
                        <input type="date" name="date" id="date" value="<?php echo htmlspecialchars($date_filter); ?>">
                    </div>

                    <div class="filter-group">
                        <label for="search">Search:</label>
                        <input type="text" name="search" id="search" placeholder="Client name or address" value="<?php echo htmlspecialchars($search); ?>">
                    </div>

                    <div class="filter-group filter-actions">
                        <button type="submit" class="btn btn-primary">Apply Filters</button>
                        <a href="?" class="btn btn-secondary">Clear</a>
                    </div>
                </form>
            </div>

            <!-- Calendar View -->
            <?php if ($view === 'calendar'): ?>
                <div class="calendar-view">
                    <div class="calendar-header">
                        <h2><?php echo date('F Y', strtotime($current_month . '-01')); ?></h2>
                        <div class="calendar-nav">
                            <a href="?view=calendar&month=<?php echo $prev_month; ?><?php
                                // Preserve other filters in navigation links
                                $query_params = $_GET;
                                unset($query_params['month'], $query_params['view']);
                                if (!empty($query_params)) {
                                    echo '&' . http_build_query($query_params);
                                }
                            ?>" class="btn btn-secondary">← Previous</a>
                            <a href="?view=calendar&month=<?php echo $next_month; ?><?php
                                // Preserve other filters in navigation links
                                $query_params = $_GET;
                                unset($query_params['month'], $query_params['view']);
                                if (!empty($query_params)) {
                                    echo '&' . http_build_query($query_params);
                                }
                            ?>" class="btn btn-secondary">Next →</a>
                        </div>
                    </div>

                    <div class="calendar-grid">
                        <div class="calendar-day-header">Sun</div>
                        <div class="calendar-day-header">Mon</div>
                        <div class="calendar-day-header">Tue</div>
                        <div class="calendar-day-header">Wed</div>
                        <div class="calendar-day-header">Thu</div>
                        <div class="calendar-day-header">Fri</div>
                        <div class="calendar-day-header">Sat</div>

                        <?php
                        $year = date('Y', strtotime($current_month . '-01'));
                        $month = date('n', strtotime($current_month . '-01'));
                        $days_in_month = get_days_in_month($year, $month);
                        $first_day = get_first_day_of_month($year, $month);

                        // Empty cells for days before month starts
                        for ($i = 0; $i < $first_day; $i++) {
                            echo '<div class="calendar-day empty"></div>';
                        }

                        // Days of the month
                        for ($day = 1; $day <= $days_in_month; $day++) {
                            $date = sprintf('%04d-%02d-%02d', $year, $month, $day);
                            $day_appointments = get_appointments_for_date($appointments, $date);
                            $is_today = ($date === $current_date);

                            echo '<div class="calendar-day' . ($is_today ? ' today' : '') . '">';
                            echo '<div class="calendar-date">' . $day . '</div>';

                            if (!empty($day_appointments)) {
                                echo '<div class="calendar-appointments">';
                                foreach ($day_appointments as $appointment) {
                                    echo '<div class="calendar-appointment ' . get_status_badge_class($appointment['status']) . '"
                                               onclick="openAppointmentModal(' . $appointment['id'] . ')">';
                                    echo '<div class="appointment-time">' . date('g:i A', strtotime($appointment['appointment_time'])) . '</div>';
                                    echo '<div class="appointment-client">' . htmlspecialchars($appointment['first_name']) . '</div>';
                                    echo '</div>';
                                }
                                echo '</div>';
                            }

                            echo '</div>';
                        }
                        ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- List View -->
            <?php if ($view === 'list'): ?>
                <div class="list-view">
                    <div class="section-header">
                        <h2>Appointments List</h2>
                        <p>Showing <?php echo count($appointments); ?> of <?php echo $total_appointments ?? count($appointments); ?> appointment<?php echo ($total_appointments ?? count($appointments)) !== 1 ? 's' : ''; ?></p>
                    </div>

                    <?php if (empty($appointments)): ?>
                        <div class="empty-state">
                            <p>No appointments found matching your criteria.</p>
                            <button type="button" class="btn btn-primary" onclick="openAddAppointmentModal()">Add New Appointment</button>
                        </div>
                    <?php else: ?>
                        <div class="admin-table">
                            <div class="appointment-list">
                                <?php foreach ($appointments as $appointment): ?>
                                    <article class="appointment-card status-<?php echo htmlspecialchars($appointment['status']); ?>">
                                        <div>
                                            <strong>Schedule</strong>
                                            <span><?php echo date('M j, Y', strtotime($appointment['appointment_date'])); ?></span>
                                            <span><?php echo date('g:i A', strtotime($appointment['appointment_time'])); ?></span>
                                        </div>
                                        <div>
                                            <strong>Client</strong>
                                            <span><?php echo htmlspecialchars($appointment['first_name'] . ' ' . $appointment['last_name']); ?></span>
                                            <a class="contact-link" href="tel:<?php echo htmlspecialchars($appointment['phone']); ?>">
                                                <?php echo htmlspecialchars($appointment['phone']); ?>
                                            </a>
                                            <a class="contact-link" href="mailto:<?php echo htmlspecialchars($appointment['email']); ?>">
                                                <?php echo htmlspecialchars($appointment['email']); ?>
                                            </a>
                                        </div>
                                        <div>
                                            <strong>Service</strong>
                                            <span><?php echo htmlspecialchars($appointment['service_name']); ?></span>
                                        </div>
                                        <div>
                                            <strong>Property</strong>
                                            <span><?php echo htmlspecialchars($appointment['address']); ?></span>
                                            <span><?php echo htmlspecialchars($appointment['city'] . ', ' . $appointment['state']); ?></span>
                                        </div>
                                        <div>
                                            <strong>Status</strong>
                                            <span class="status-badge <?php echo get_status_badge_class($appointment['status']); ?>" id="status-<?php echo $appointment['id']; ?>">
                                                <?php echo ucfirst($appointment['status']); ?>
                                            </span>
                                        </div>
                                        <div class="action-buttons d-flex" id="actions-<?php echo $appointment['id']; ?>" style="gap:8px; align-items:center;">
                                            <button onclick="openAppointmentModal(<?php echo $appointment['id']; ?>)" class="btn btn-sm btn-secondary">View</button>
                                            <?php if ($appointment['status'] === 'pending'): ?>
                                                <form method="POST" action="" class="d-inline">
                                                    <input type="hidden" name="action" value="update_status">
                                                    <input type="hidden" name="appointment_id" value="<?php echo $appointment['id']; ?>">
                                                    <input type="hidden" name="new_status" value="confirmed">
                                                    <input type="hidden" name="csrf_token" value="<?php echo get_csrf_token(); ?>">
                                                    <button type="submit" class="btn btn-sm btn-primary">Confirm</button>
                                                </form>
                                            <?php elseif ($appointment['status'] === 'confirmed'): ?>
                                                <form method="POST" action="" class="d-inline">
                                                    <input type="hidden" name="action" value="update_status">
                                                    <input type="hidden" name="appointment_id" value="<?php echo $appointment['id']; ?>">
                                                    <input type="hidden" name="new_status" value="completed">
                                                    <input type="hidden" name="csrf_token" value="<?php echo get_csrf_token(); ?>">
                                                    <button type="submit" class="btn btn-sm btn-success">Complete</button>
                                                </form>
                                            <?php elseif ($appointment['status'] === 'completed'): ?>
                                                <button type="button" class="btn btn-sm btn-outline-secondary" disabled>Completed</button>
                                            <?php elseif ($appointment['status'] === 'cancelled'): ?>
                                                 <form method="POST" action="" onsubmit="return confirm('Delete this cancelled appointment?');" class="d-inline">
                                                     <input type="hidden" name="action" value="delete_appointment">
                                                     <input type="hidden" name="appointment_id" value="<?php echo $appointment['id']; ?>">
                                                     <input type="hidden" name="csrf_token" value="<?php echo get_csrf_token(); ?>">
                                                     <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                                 </form>
                                            <?php endif; ?>
                                        </div>
                                    </article>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- Pagination -->
                        <?php if (isset($total_appointments) && $total_appointments > $per_page): ?>
                            <div class="pagination">
                                <?php
                                $total_pages = ceil($total_appointments / $per_page);
                                $current_url = $_SERVER['PHP_SELF'] . '?' . http_build_query(array_merge($_GET, ['page' => '']));

                                // Previous button
                                if ($page > 1): ?>
                                    <a href="<?php echo htmlspecialchars($current_url . ($page - 1)); ?>" class="btn btn-secondary">← Previous</a>
                                <?php endif; ?>

                                <!-- Page numbers -->
                                <?php
                                $start_page = max(1, $page - 2);
                                $end_page = min($total_pages, $page + 2);

                                if ($start_page > 1): ?>
                                    <a href="<?php echo htmlspecialchars($current_url . '1'); ?>" class="btn btn-secondary">1</a>
                                    <?php if ($start_page > 2): ?>
                                        <span class="pagination-ellipsis">...</span>
                                    <?php endif;
                                endif;

                                for ($i = $start_page; $i <= $end_page; $i++): ?>
                                    <a href="<?php echo htmlspecialchars($current_url . $i); ?>"
                                       class="btn <?php echo $i === $page ? 'btn-primary' : 'btn-secondary'; ?>">
                                        <?php echo $i; ?>
                                    </a>
                                <?php endfor;

                                if ($end_page < $total_pages): ?>
                                    <?php if ($end_page < $total_pages - 1): ?>
                                        <span class="pagination-ellipsis">...</span>
                                    <?php endif; ?>
                                    <a href="<?php echo htmlspecialchars($current_url . $total_pages); ?>" class="btn btn-secondary"><?php echo $total_pages; ?></a>
                                <?php endif; ?>

                                <?php // Next button ?>
                                <?php if ($page < $total_pages): ?>
                                    <a href="<?php echo htmlspecialchars($current_url . ($page + 1)); ?>" class="btn btn-secondary">Next →</a>
                                <?php endif; ?>
                            </div>

                            <!-- Per page selector -->
                            <div class="per-page-selector">
                                <form method="GET" class="per-page-form">
                                    <?php foreach ($_GET as $key => $value):
                                        if ($key !== 'per_page'): ?>
                                            <input type="hidden" name="<?php echo htmlspecialchars($key); ?>" value="<?php echo htmlspecialchars($value); ?>">
                                        <?php endif;
                                    endforeach; ?>
                                    <label for="per_page">Show:</label>
                                    <select name="per_page" id="per_page" onchange="this.form.submit()">
                                        <option value="10" <?php echo $per_page === 10 ? 'selected' : ''; ?>>10</option>
                                        <option value="20" <?php echo $per_page === 20 ? 'selected' : ''; ?>>20</option>
                                        <option value="50" <?php echo $per_page === 50 ? 'selected' : ''; ?>>50</option>
                                        <option value="100" <?php echo $per_page === 100 ? 'selected' : ''; ?>>100</option>
                                    </select>
                                    <span>per page</span>
                                </form>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <!-- Map View (Placeholder) -->
<?php if ($view === 'map'): ?>
                <div class="map-view admin-section">
                    <?php
                        $mapAppointments = array_values(array_filter($appointments, function($appointment) {
                            return isset($appointment['latitude'], $appointment['longitude']) && $appointment['latitude'] !== null && $appointment['longitude'] !== null;
                        }));
                        $geocoded_count = count($mapAppointments);
                        $total_for_filters = count($appointments);
                    ?>
                    <div class="map-info">
                        <span><strong><?php echo $geocoded_count; ?></strong> of <?php echo $total_for_filters; ?> appointments have coordinates.</span>
<span>Map tiles from OpenStreetMap.</span>                    </div>
                    <div class="map-legend">
                        <span class="map-legend-item"><span class="map-legend-swatch" style="background:#F59E0B"></span>Pending</span>
                        <span class="map-legend-item"><span class="map-legend-swatch" style="background:#2D5016"></span>Confirmed</span>
                        <span class="map-legend-item"><span class="map-legend-swatch" style="background:#ffffff; border:1px solid #d1d5db"></span>In Progress</span>
                        <span class="map-legend-item"><span class="map-legend-swatch" style="background:#3B82F6"></span>Completed</span>
                        <span class="map-legend-item"><span class="map-legend-swatch" style="background:#EF4444"></span>Cancelled</span>
                    </div>
                    <div id="appointments-map" class="appointments-map map-empty">
                        <span>Loading map…</span>
                    </div>
                    <?php if (empty($mapAppointments)): ?>
                        <div class="empty-state">
                            <p>No geocoded appointments for current filters. Add latitude/longitude to properties to enable map.</p>
                        </div>
                    <?php endif; ?>
                    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/vendor/leaflet/leaflet.css">
                    <script src="<?php echo BASE_URL; ?>/assets/vendor/leaflet/leaflet.js"></script>
                    <script>
                        (function initLocalMap() {
                            var mapContainer = document.getElementById('appointments-map');
                            if (!mapContainer) return;

                            var statusColors = {
                                pending: '#F59E0B',
                                confirmed: '#2D5016',
                                in_progress: '#ffffff',
                                completed: '#3B82F6',
                                cancelled: '#EF4444'
                            };

                            var mapData = <?php echo json_encode(array_map(function($appointment) {
                                return [
                                    'id' => (int) $appointment['id'],
                                    'lat' => (float) $appointment['latitude'],
                                    'lng' => (float) $appointment['longitude'],
                                    'client' => htmlspecialchars($appointment['first_name'] . ' ' . $appointment['last_name'], ENT_QUOTES),
                                    'address' => htmlspecialchars($appointment['address'] . ', ' . $appointment['city'] . ', ' . $appointment['state'], ENT_QUOTES),
                                    'service' => htmlspecialchars($appointment['service_name'], ENT_QUOTES),
                                    'date' => date('M j, Y', strtotime($appointment['appointment_date'])),
                                    'time' => date('g:i A', strtotime($appointment['appointment_time'])),
                                    'status' => $appointment['status']
                                ];
                            }, $mapAppointments)); ?>;

                            if (typeof L === 'undefined') {
                                mapContainer.innerHTML = '<div style="text-align:center;color:#6B7280;">Map could not load.</div>';
                                return;
                            }

                            if (!mapData.length) {
                                mapContainer.classList.add('map-empty');
                                mapContainer.innerHTML = '<span>No geocoded appointments found for current filters.</span>';
                                return;
                            }

                            // Clear and init map
                            mapContainer.classList.remove('map-empty');
                            mapContainer.innerHTML = '';
                            var map = L.map('appointments-map');

                            // Fully local base64 tile (no network)
                            // OpenStreetMap tiles
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
    maxZoom: 19
}).addTo(map);

                            var bounds = [];

                            mapData.forEach(function(item, idx) {
                                var color = statusColors[item.status] || '#6B7280';
                                // Small offset to reduce overlap for identical coordinates
                                var angle = (idx % 12) * (Math.PI / 6);
                                var distance = 0.0002 * (1 + Math.floor(idx / 12));
                                var lat = item.lat + Math.sin(angle) * distance;
                                var lng = item.lng + Math.cos(angle) * distance;

                                var marker = L.circleMarker([lat, lng], {
                                    radius: 9,
                                    color: color,
                                    weight: 2,
                                    fillColor: color,
                                    fillOpacity: 0.8
                                }).addTo(map);

                                var popupHtml =
                                    '<div class="map-popup">' +
                                        '<h3>' + item.client + '</h3>' +
                                        '<p><strong>Service:</strong> ' + item.service + '</p>' +
                                        '<p><strong>When:</strong> ' + item.date + ' • ' + item.time + '</p>' +
                                        '<p><strong>Address:</strong><br>' + item.address + '</p>' +
                                        '<p><strong>Status:</strong> ' + item.status.replace(/_/g, ' ').toUpperCase() + '</p>' +
                                        '<button onclick="openAppointmentModal(' + item.id + '); return false;" class="btn btn-sm btn-primary" style="margin-top:8px;">View</button>' +
                                    '</div>';

                                marker.bindPopup(popupHtml);
                                bounds.push([lat, lng]);
                            });

                            if (bounds.length === 1) {
                                map.setView(bounds[0], 13);
                            } else {
                                map.fitBounds(bounds, { padding: [32, 32] });
                            }

                            var FitControl = L.Control.extend({
                                options: { position: 'topright' },
                                onAdd: function () {
                                    var btn = L.DomUtil.create('button', 'map-control-btn');
                                    btn.innerHTML = 'Fit to markers';
                                    L.DomEvent.on(btn, 'click', function(e) {
                                        L.DomEvent.stopPropagation(e);
                                        L.DomEvent.preventDefault(e);
                                        if (bounds.length === 1) {
                                            map.setView(bounds[0], 13);
                                        } else {
                                            map.fitBounds(bounds, { padding: [32, 32] });
                                        }
                                    });
                                    return btn;
                                }
                            });
                            map.addControl(new FitControl());
                        })();
                    </script>
                </div>
            <?php endif; ?>
        </div>
    </div>

<?php include __DIR__ . '/../includes/partials/admin-footer.php'; ?>

    <!-- Appointment Modal -->
    <?php include __DIR__ . '/../includes/partials/appointment-modal.php'; ?>

    <!-- Add Appointment Modal (Bootstrap) -->
    <div class="modal fade admin-modal" id="addAppointmentModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Schedule New Appointment</h5>
                    <button type="button" class="btn-close" aria-label="Close" onclick="closeAddAppointmentModal()"></button>
                </div>
                
                <form method="POST" action="">
                    <input type="hidden" name="action" value="create_appointment">
                    <input type="hidden" name="csrf_token" value="<?php echo get_csrf_token(); ?>">
                    <div class="modal-body">
                        <div class="modal-form-grid">
                            <div class="form-group">
                                <label for="appointment-client">Client *</label>
                                <select id="appointment-client" name="client_id" required>
                                    <option value="">Select client</option>
                                    <?php foreach ($form_clients as $client_option): ?>
                                        <?php $client_name = trim($client_option['first_name'] . ' ' . $client_option['last_name']); ?>
                                        <option value="<?php echo $client_option['id']; ?>" <?php echo (string)$add_appointment_form['client_id'] === (string)$client_option['id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($client_name); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="appointment-property">Property *</label>
                                <select id="appointment-property" name="property_id" required>
                                    <option value="">Select property</option>
                                    <?php foreach ($form_properties as $property_option):
                                        $address_label = trim($property_option['address'] . ', ' . $property_option['city'] . ', ' . $property_option['state']);
                                        $is_visible = (string)$property_option['user_id'] === (string)$add_appointment_form['client_id'];
                                    ?>
                                        <option value="<?php echo $property_option['id']; ?>"
                                                data-client="<?php echo $property_option['user_id']; ?>"
                                                <?php echo $is_visible ? '' : 'hidden'; ?>
                                                <?php echo (string)$add_appointment_form['property_id'] === (string)$property_option['id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($address_label); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <p class="status-helper" id="appointment-property-helper">Choose a property associated with the selected client.</p>
                            </div>
                            <div class="form-group">
                                <label for="appointment-service">Service *</label>
                                <select id="appointment-service" name="service_id" required>
                                    <option value="">Select service</option>
                                    <?php foreach ($services as $service_option): ?>
                                        <option value="<?php echo $service_option['id']; ?>" <?php echo (string)$add_appointment_form['service_id'] === (string)$service_option['id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($service_option['name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="appointment-date">Date *</label>
                                <input type="date" id="appointment-date" name="appointment_date" value="<?php echo htmlspecialchars($add_appointment_form['appointment_date']); ?>" required>
                            </div>
                        <div class="form-group">
                            <label for="appointment-time">Time *</label>
                            <select id="appointment-time" name="appointment_time" required>
                                <option value="">Select time block</option>
                                <option value="08:00">8:00 AM - 12:00 PM</option>
                                <option value="12:00">12:00 PM - 4:00 PM</option>
                                <option value="16:00">4:00 PM - 7:00 PM</option>
                            </select>
                        </div>
                            <div class="form-group">
                                <label for="appointment-status-create">Status</label>
                                <select id="appointment-status-create" name="status">
                                    <?php
                                    $status_options = ['pending' => 'Pending', 'confirmed' => 'Confirmed', 'in_progress' => 'In Progress', 'completed' => 'Completed', 'cancelled' => 'Cancelled'];
                                    foreach ($status_options as $value => $label): ?>
                                        <option value="<?php echo $value; ?>" <?php echo $add_appointment_form['status'] === $value ? 'selected' : ''; ?>>
                                            <?php echo $label; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="appointment-estimated-cost">Estimated Cost</label>
                                <input type="number" step="0.01" min="0" id="appointment-estimated-cost" name="estimated_cost" placeholder="Optional" value="<?php echo htmlspecialchars($add_appointment_form['estimated_cost']); ?>">
                            </div>
                            <div class="form-group span-2">
                                <label for="appointment-admin-notes">Admin Notes</label>
                                <textarea id="appointment-admin-notes" name="admin_notes" rows="3" placeholder="Internal notes for the crew or office team..."><?php echo htmlspecialchars($add_appointment_form['admin_notes']); ?></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="closeAddAppointmentModal()">Cancel</button>
                        <button type="submit" class="btn btn-primary">Create Appointment</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bulk Schedule Modal (Bootstrap) -->
    <div class="modal fade admin-modal" id="bulkScheduleModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Bulk Schedule</h5>
                    <button type="button" class="btn-close" aria-label="Close" onclick="closeBulkScheduleModal()"></button>
                </div>
                
                <form method="POST" action="">
                    <input type="hidden" name="action" value="bulk_generate">
                    <input type="hidden" name="csrf_token" value="<?php echo get_csrf_token(); ?>">
                    <div class="modal-body">
                        <div class="modal-form-grid">
                            <div class="form-group">
                                <label for="bulk-client">Client *</label>
                                <select id="bulk-client" name="bulk_client_id" required>
                                    <option value="">Select client</option>
                                    <?php foreach ($form_clients as $client_option): ?>
                                        <?php $client_name = trim($client_option['first_name'] . ' ' . $client_option['last_name']); ?>
                                        <option value="<?php echo $client_option['id']; ?>">
                                            <?php echo htmlspecialchars($client_name); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="bulk-property">Property *</label>
                                <select id="bulk-property" name="bulk_property_id" required>
                                    <option value="">Select property</option>
                                    <?php foreach ($form_properties as $property_option):
                                        $address_label = trim($property_option['address'] . ', ' . $property_option['city'] . ', ' . $property_option['state']);
                                    ?>
                                        <option value="<?php echo $property_option['id']; ?>"
                                                data-client="<?php echo $property_option['user_id']; ?>">
                                            <?php echo htmlspecialchars($address_label); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <p class="status-helper" id="bulk-property-helper">Choose a property associated with the selected client.</p>
                            </div>
                            <div class="form-group">
                                <label for="bulk-service">Service *</label>
                                <select id="bulk-service" name="bulk_service_id" required>
                                    <option value="">Select service</option>
                                    <?php foreach ($services as $service_option): ?>
                                        <option value="<?php echo $service_option['id']; ?>">
                                            <?php echo htmlspecialchars($service_option['name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="bulk-start-date">Start Date *</label>
                                <input type="date" id="bulk-start-date" name="bulk_start_date" required>
                            </div>
                            <div class="form-group">
                                <label for="bulk-weekday">Day of Week *</label>
                                <select id="bulk-weekday" name="bulk_weekday" required>
                                    <option value="0">Sunday</option>
                                    <option value="1">Monday</option>
                                    <option value="2">Tuesday</option>
                                    <option value="3">Wednesday</option>
                                    <option value="4">Thursday</option>
                                    <option value="5">Friday</option>
                                    <option value="6">Saturday</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="bulk-weeks">Number of Weeks</label>
                                <input type="number" id="bulk-weeks" name="bulk_weeks" min="1" max="52" value="4" required>
                                <p class="status-helper">Creates one visit per week.</p>
                            </div>
                            <div class="form-group">
                                <label for="bulk-time">Time Block *</label>
                                <select id="bulk-time" name="bulk_time" required>
                                    <option value="08:00">8:00 AM - 12:00 PM</option>
                                    <option value="12:00">12:00 PM - 4:00 PM</option>
                                    <option value="16:00">4:00 PM - 7:00 PM</option>
                                </select>
                                <p class="status-helper">Stores the block start time; adjust per visit if needed.</p>
                            </div>
                            <div class="form-group">
                                <label for="bulk-mode">Mode</label>
                                <select id="bulk-mode" name="bulk_mode">
                                    <option value="preview">Preview only</option>
                                    <option value="generate">Generate now</option>
                                </select>
                                <p class="status-helper">Preview lets you review the dates before creating.</p>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="closeBulkScheduleModal()">Cancel</button>
                        <button type="submit" class="btn btn-primary">Continue</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- SMS Notify Modal (Bootstrap) -->
    <div class="modal fade admin-modal" id="smsModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Notify Clients (SMS)</h5>
                    <button type="button" class="btn-close" aria-label="Close" onclick="closeSmsModal()"></button>
                </div>
                <form method="POST" action="">
                    <input type="hidden" name="action" value="queue_sms">
                    <input type="hidden" name="csrf_token" value="<?php echo get_csrf_token(); ?>">
                    <input type="hidden" name="sms_ids" value="<?php echo htmlspecialchars(implode(',', $visible_confirmed_ids)); ?>">
                    <div class="modal-body">
                        <p><strong><?php echo count($visible_confirmed_ids); ?></strong> confirmed appointments in current view. SMS sending is not configured; messages will be queued only.</p>
                        <div class="form-group">
                            <label for="sms-message">Message *</label>
                            <textarea id="sms-message" name="sms_message" rows="4" required placeholder="Example: We'll service your lawn on {date} around {time}."></textarea>
                            <p class="status-helper">Include details like date/time. Placeholders are not processed yet.</p>
                        </div>
                        <div class="form-group">
                            <label for="sms-schedule">Schedule (optional)</label>
                            <input type="date" id="sms-schedule" name="sms_schedule">
                            <p class="status-helper">Leave blank to queue immediately. Uses midnight for the selected date.</p>
                        </div>
                        <div class="form-group">
                            <label for="sms-time-block">Time Block</label>
                            <select id="sms-time-block" name="sms_time_block">
                                <option value="">No time block</option>
                                <option value="8:00 AM - 12:00 PM">8:00 AM - 12:00 PM</option>
                                <option value="12:00 PM - 4:00 PM">12:00 PM - 4:00 PM</option>
                                <option value="4:00 PM - 7:00 PM">4:00 PM - 7:00 PM</option>
                            </select>
                            <p class="status-helper">Optional note to include in the message (not auto-inserted yet).</p>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="closeSmsModal()">Cancel</button>
                        <button type="submit" class="btn btn-primary">Queue SMS</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
<?php
    $appointments_for_js = array_map(function ($appointment) {
        return [
            'id' => (int) $appointment['id'],
            'client_name' => trim(($appointment['first_name'] ?? '') . ' ' . ($appointment['last_name'] ?? '')),
                'service_name' => $appointment['service_name'] ?? '',
                'appointment_date' => $appointment['appointment_date'],
                'appointment_time' => $appointment['appointment_time'],
                'status' => $appointment['status'],
                'status_label' => ucfirst(str_replace('_', ' ', $appointment['status'])),
                'phone' => $appointment['phone'] ?? '',
                'email' => $appointment['email'] ?? '',
                'address' => $appointment['address'] ?? '',
                'city' => $appointment['city'] ?? '',
                'state' => $appointment['state'] ?? '',
                'actual_cost' => isset($appointment['actual_cost']) ? (float) $appointment['actual_cost'] : null,
                'estimated_cost' => isset($appointment['estimated_cost']) ? (float) $appointment['estimated_cost'] : null,
                'admin_notes' => $appointment['admin_notes'] ?? '',
                'created_at' => $appointment['created_at'] ?? null,
                'updated_at' => $appointment['updated_at'] ?? null
            ];
        }, $appointments);
?>
<script>
    window.AdminAppointments = <?php echo json_encode($appointments_for_js, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;
    window.AdminAppointmentFormConfig = {
        openOnLoad: <?php echo $open_add_appointment_modal ? 'true' : 'false'; ?>
    };
</script>
<script src="<?php echo BASE_URL; ?>/assets/vendor/bootstrap/bootstrap.bundle.min.js"></script>
<script src="<?php echo BASE_URL; ?>/assets/js/admin.js"></script>
<script>
// Ensure dropdowns are refreshed when modals open (bootstrap data attributes)
document.addEventListener('DOMContentLoaded', function() {
    const addModalEl = document.getElementById('addAppointmentModal');
    const bulkModalEl = document.getElementById('bulkScheduleModal');

    if (addModalEl) {
        addModalEl.addEventListener('show.bs.modal', function() {
            updatePropertyOptionsForClient();
        });
    }

    if (bulkModalEl) {
        bulkModalEl.addEventListener('show.bs.modal', function() {
            updatePropertyOptionsForBulk();
        });
    }
});
</script>
</body>
</html>
