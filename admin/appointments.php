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

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_POST['action'] === 'update_status') {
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
                'pending' => ['confirmed', 'cancelled'],
                'confirmed' => ['in_progress', 'cancelled'],
                'in_progress' => ['completed', 'cancelled'],
                'completed' => [], // Cannot change from completed
                'cancelled' => []   // Cannot change from cancelled
            ];
            
            if (!in_array($new_status, $valid_transitions[$old_status])) {
                set_flash_message('Invalid status transition from ' . $old_status . ' to ' . $new_status, 'error');
            } else {
                // Prepare update data
                $completed_at = ($new_status === 'completed') ? date('Y-m-d H:i:s') : null;
                
                // Update appointment
                execute_update(
                    "UPDATE appointments SET status = ?, actual_cost = ?, admin_notes = ?, completed_at = ?, updated_at = NOW() WHERE id = ?",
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

// Fetch services for filter dropdown
$services = fetch_all("SELECT id, name FROM services WHERE active = TRUE ORDER BY display_order ASC", []);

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
    <link rel="stylesheet" href="/assets/css/main.css">
    <link rel="stylesheet" href="/assets/css/admin-panel.css">
</head>
<body>
    <?php include __DIR__ . '/../includes/partials/admin-header.php'; ?>
    
    <div class="admin-page">
            <!-- Hidden CSRF token for AJAX requests -->
            <input type="hidden" name="csrf_token" value="<?php echo get_csrf_token(); ?>" id="global-csrf-token">
            
            <div class="page-header">
                <h1>Appointments</h1>
                <div class="header-actions">
                    <a href="/admin/appointments.php?action=add" class="btn btn-primary">Add New Appointment</a>
                </div>
            </div>
            
            <?php include __DIR__ . '/../includes/partials/flash-messages.php'; ?>
            
            <!-- View Toggles -->
            <div class="view-toggles">
                <a href="?view=calendar<?php echo !empty($_SERVER['QUERY_STRING']) ? '&' . http_build_query($_GET, '', '&', PHP_QUERY_RFC3986) : ''; ?>" 
                   class="btn <?php echo $view === 'calendar' ? 'btn-primary' : 'btn-secondary'; ?>">
                    📅 Calendar View
                </a>
                <a href="?view=list<?php echo !empty($_SERVER['QUERY_STRING']) ? '&' . http_build_query($_GET, '', '&', PHP_QUERY_RFC3986) : ''; ?>" 
                   class="btn <?php echo $view === 'list' ? 'btn-primary' : 'btn-secondary'; ?>">
                    📋 List View
                </a>
                <a href="?view=map<?php echo !empty($_SERVER['QUERY_STRING']) ? '&' . http_build_query($_GET, '', '&', PHP_QUERY_RFC3986) : ''; ?>" 
                   class="btn <?php echo $view === 'map' ? 'btn-primary' : 'btn-secondary'; ?>">
                    🗺️ Map View
                </a>
            </div>
            
            <!-- Filters Section -->
            <div class="filters-section">
                <form method="GET" class="filters-form">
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
                            <a href="/admin/appointments.php?action=add" class="btn btn-primary">Add New Appointment</a>
                        </div>
                    <?php else: ?>
                        <div class="admin-table">
                            <div class="table-header">
                                <div>Date/Time</div>
                                <div>Client</div>
                                <div>Service</div>
                                <div>Address</div>
                                <div>Status</div>
                                <div>Actions</div>
                            </div>
                            
                            <?php foreach ($appointments as $appointment): ?>
                                <div class="table-row">
                                    <div>
                                        <?php echo date('M j, Y', strtotime($appointment['appointment_date'])); ?><br>
                                        <?php echo date('g:i A', strtotime($appointment['appointment_time'])); ?>
                                    </div>
                                    <div>
                                        <?php echo htmlspecialchars($appointment['first_name'] . ' ' . $appointment['last_name']); ?><br>
                                        <a href="tel:<?php echo htmlspecialchars($appointment['phone']); ?>"><?php echo htmlspecialchars($appointment['phone']); ?></a>
                                    </div>
                                    <div><?php echo htmlspecialchars($appointment['service_name']); ?></div>
                                    <div>
                                        <?php echo htmlspecialchars($appointment['address']); ?><br>
                                        <?php echo htmlspecialchars($appointment['city'] . ', ' . $appointment['state']); ?>
                                    </div>
                                    <div>
                                        <span class="status-badge <?php echo get_status_badge_class($appointment['status']); ?>">
                                            <?php echo ucfirst($appointment['status']); ?>
                                        </span>
                                    </div>
                                    <div>
                                        <button onclick="openAppointmentModal(<?php echo $appointment['id']; ?>)" class="btn btn-sm btn-secondary">View</button>
                                        <?php if ($appointment['status'] === 'pending'): ?>
                                            <form method="POST" action="" style="display: inline;">
                                                <input type="hidden" name="action" value="update_status">
                                                <input type="hidden" name="appointment_id" value="<?php echo $appointment['id']; ?>">
                                                <input type="hidden" name="new_status" value="confirmed">
                                                <input type="hidden" name="csrf_token" value="<?php echo get_csrf_token(); ?>">
                                                <button type="submit" class="btn btn-sm btn-primary">Confirm</button>
                                            </form>
                                        <?php elseif ($appointment['status'] === 'confirmed'): ?>
                                            <form method="POST" action="" style="display: inline;">
                                                <input type="hidden" name="action" value="update_status">
                                                <input type="hidden" name="appointment_id" value="<?php echo $appointment['id']; ?>">
                                                <input type="hidden" name="new_status" value="completed">
                                                <input type="hidden" name="csrf_token" value="<?php echo get_csrf_token(); ?>">
                                                <button type="submit" class="btn btn-sm btn-success">Complete</button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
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
                    <?php if ($properties_have_coordinates): ?>
                        <div id="appointments-map" class="appointments-map"></div>
                        <?php
                            $mapAppointments = array_values(array_filter($appointments, function($appointment) {
                                return isset($appointment['latitude'], $appointment['longitude']) && $appointment['latitude'] !== null && $appointment['longitude'] !== null;
                            }));
                        ?>
                        <?php if (empty($mapAppointments)): ?>
                            <div class="empty-state" style="margin-top: var(--space-lg);">
                                <p>No geocoded appointments available. Add latitude and longitude to client properties to display map markers.</p>
                            </div>
                        <?php endif; ?>
                        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-sA+4w76p7G72Gcw7x22d0ykV8ZtLZ7t9v+J2LuwnP2Q=" crossorigin="" />
                        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-SmHtQkD5YFlOGYAn2Nk8C+f7GcGmXQ8RBN8Z9liwRi0=" crossorigin=""></script>
                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                var mapContainer = document.getElementById('appointments-map');
                                if (!mapContainer) {
                                    return;
                                }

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

                                var map = L.map('appointments-map');

                                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                                    attribution: '&copy; <a href="https://www.openstreetmap.org/">OpenStreetMap</a> contributors'
                                }).addTo(map);

                                if (!mapData.length) {
                                    map.setView([38.6270, -90.1994], 11);
                                    return;
                                }

                                var bounds = [];

                                mapData.forEach(function(item) {
                                    var marker = L.circleMarker([item.lat, item.lng], {
                                        radius: 9,
                                        color: '#34A853',
                                        weight: 2,
                                        fillColor: '#34A853',
                                        fillOpacity: 0.8
                                    }).addTo(map);

                                    marker.bindPopup(
                                        '<div class="map-popup">' +
                                            '<h3>' + item.client + '</h3>' +
                                            '<p><strong>Service:</strong> ' + item.service + '</p>' +
                                            '<p><strong>When:</strong> ' + item.date + ' &bull; ' + item.time + '</p>' +
                                            '<p><strong>Address:</strong><br>' + item.address + '</p>' +
                                            '<p><strong>Status:</strong> ' + item.status.replace('_', ' ').toUpperCase() + '</p>' +
                                        '</div>'
                                    );

                                    bounds.push([item.lat, item.lng]);
                                });

                                if (bounds.length === 1) {
                                    map.setView(bounds[0], 13);
                                } else {
                                    map.fitBounds(bounds, { padding: [32, 32] });
                                }
                            });
                        </script>
                    <?php else: ?>
                        <div class="empty-state">
                            <p>Unable to load map data automatically.</p>
                            <?php if (!empty($map_auto_migration_error)): ?>
                                <p>Error: <?php echo htmlspecialchars($map_auto_migration_error); ?></p>
                            <?php endif; ?>
                            <p>Please ensure the <code>properties</code> table has <code>latitude</code> and <code>longitude</code> columns.</p>
                            <p>You can run the SQL in <code>sql/migrations/20251103_add_property_coordinates.sql</code> if needed.</p>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <?php include __DIR__ . '/../includes/partials/admin-footer.php'; ?>
    
    <!-- Appointment Modal -->
    <?php include __DIR__ . '/../includes/partials/appointment-modal.php'; ?>
    
    <script src="/assets/js/admin.js"></script>
</body>
</html>
