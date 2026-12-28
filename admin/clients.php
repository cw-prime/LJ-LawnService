<?php
/**
 * Admin Clients Management - Lawrence Jackson Lawn Service
 * 
 * This page displays all clients with search, filtering, and access to 
 * individual client profiles.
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

// Initialize secure session
init_session();

// Require admin role
require_admin();

// Get current admin user data
$admin_user = get_current_user_data();

// Helper for temporary passwords
function generate_temp_password($length = 12) {
    $bytes = random_bytes($length * 2);
    $password = substr(preg_replace('/[^a-zA-Z0-9]/', '', base64_encode($bytes)), 0, $length);
    if (strlen($password) < $length) {
        $password .= substr(str_shuffle('ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789'), 0, $length - strlen($password));
    }
    return $password;
}

$client_form_data = [
    'first_name' => '',
    'last_name' => '',
    'email' => '',
    'phone' => '',
    'status' => 'active',
    // Primary property fields
    'property_address' => '',
    'property_city' => 'St. Louis',
    'property_state' => 'MO',
    'property_zip' => '',
    'property_size' => ''
];
$reopen_add_client_modal = false;

if (isset($_SESSION['add_client_form'])) {
    $client_form_data = $_SESSION['add_client_form'];
    unset($_SESSION['add_client_form']);
    $reopen_add_client_modal = true;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'create_client') {
        require_csrf_token('post', 'csrf_token');

        $client_form_data = [
            'first_name' => trim($_POST['first_name'] ?? ''),
            'last_name' => trim($_POST['last_name'] ?? ''),
            'email' => strtolower(trim($_POST['email'] ?? '')),
            'phone' => trim($_POST['phone'] ?? ''),
            'status' => $_POST['status'] ?? 'active',
            'property_address' => trim($_POST['property_address'] ?? ''),
            'property_city' => trim($_POST['property_city'] ?? 'St. Louis'),
            'property_state' => strtoupper(trim($_POST['property_state'] ?? 'MO')),
            'property_zip' => trim($_POST['property_zip'] ?? ''),
            'property_size' => trim($_POST['property_size'] ?? '')
        ];

        $password_input = trim($_POST['password'] ?? '');
        $errors = [];

        if (!validate_required($client_form_data['first_name']) || !validate_length($client_form_data['first_name'], 2, 80)) {
            $errors[] = 'First name must be between 2 and 80 characters.';
        }

        if (!validate_required($client_form_data['last_name']) || !validate_length($client_form_data['last_name'], 2, 80)) {
            $errors[] = 'Last name must be between 2 and 80 characters.';
        }

        if (!validate_required($client_form_data['email']) || !validate_email($client_form_data['email'])) {
            $errors[] = 'Please provide a valid email address.';
        }

        $sanitized_phone = sanitize_phone($client_form_data['phone']);
        if (!validate_required($client_form_data['phone']) || !validate_phone($client_form_data['phone'])) {
            $errors[] = 'Please provide a valid phone number.';
        }

        if (!validate_enum($client_form_data['status'], ['active', 'inactive', 'suspended'])) {
            $errors[] = 'Invalid status selection.';
        }

        // Primary property validation
        if (!validate_required($client_form_data['property_address']) || !validate_length($client_form_data['property_address'], 5, 255)) {
            $errors[] = 'Property address is required.';
        }
        if (!validate_required($client_form_data['property_zip']) || !validate_length($client_form_data['property_zip'], 5, 10)) {
            $errors[] = 'ZIP code is required.';
        }
        if (!validate_length($client_form_data['property_city'], 2, 100)) {
            $errors[] = 'City must be between 2 and 100 characters.';
        }
        if (!validate_length($client_form_data['property_state'], 2, 2)) {
            $errors[] = 'State must be 2 letters.';
        }
        if (!empty($client_form_data['property_size']) && !validate_enum($client_form_data['property_size'], ['small','medium','large'])) {
            $errors[] = 'Invalid property size.';
        }

        $password_to_use = $password_input;
        $generated_password = false;
        if (!validate_required($password_input)) {
            $password_to_use = generate_temp_password();
            $generated_password = true;
        } elseif (!validate_length($password_input, 8, 100)) {
            $errors[] = 'Password must be at least 8 characters.';
        }

        // Check email uniqueness
        if (empty($errors)) {
            $existing_user = fetch_one("SELECT id FROM users WHERE email = ?", [$client_form_data['email']]);
            if ($existing_user) {
                $errors[] = 'A client with that email already exists.';
            }
        }

        if (!empty($errors)) {
            $_SESSION['add_client_form'] = $client_form_data;
            $reopen_add_client_modal = true;
            set_flash_message(implode(' ', $errors), 'error');
            header('Location: /admin/clients.php');
            exit;
        }

        // All good, create client
        $password_hash = hash_password($password_to_use);

        try {
            $client_id = execute_insert(
                "INSERT INTO users (email, password_hash, first_name, last_name, phone, role, status, email_verified)
                 VALUES (?, ?, ?, ?, ?, 'client', ?, TRUE)",
                [
                    $client_form_data['email'],
                    $password_hash,
                    $client_form_data['first_name'],
                    $client_form_data['last_name'],
                    $sanitized_phone,
                    $client_form_data['status']
                ]
            );

            log_auth_event('client_created', [
                'admin_id' => get_current_user_id(),
                'client_id' => $client_id,
                'email' => $client_form_data['email']
            ]);

            // Create primary property
            execute_insert(
                "INSERT INTO properties (user_id, address, city, state, zip_code, property_size, special_instructions)
                 VALUES (?, ?, ?, ?, ?, ?, NULL)",
                [
                    $client_id,
                    $client_form_data['property_address'],
                    $client_form_data['property_city'],
                    $client_form_data['property_state'],
                    $client_form_data['property_zip'],
                    $client_form_data['property_size'] ?: null
                ]
            );

            $success_message = 'Client added successfully.';
            if ($generated_password) {
                $success_message .= ' Temporary password: ' . $password_to_use;
            }

            set_flash_message($success_message, 'success');
            header('Location: /admin/clients.php');
            exit;
        } catch (Exception $e) {
            error_log('Failed to create client: ' . $e->getMessage());
            $_SESSION['add_client_form'] = $client_form_data;
            set_flash_message('Unable to add client right now. Please try again.', 'error');
            header('Location: /admin/clients.php');
            exit;
        }
    } elseif ($action === 'delete_client') {
        require_csrf_token('post', 'csrf_token');

        $client_id = sanitize_int($_POST['client_id'] ?? 0);

        if (empty($client_id)) {
            set_flash_message('Invalid client selected.', 'error');
            header('Location: /admin/clients.php');
            exit;
        }

        $client = fetch_one("SELECT id, first_name, last_name FROM users WHERE id = ? AND role = 'client'", [$client_id]);

        if (!$client) {
            set_flash_message('Client not found.', 'error');
            header('Location: /admin/clients.php');
            exit;
        }

        $appointment_count = fetch_one(
            "SELECT COUNT(*) AS total FROM appointments WHERE user_id = ?",
            [$client_id]
        )['total'] ?? 0;

        if ($appointment_count > 0) {
            set_flash_message('Cannot delete client with existing appointments. Please cancel or reassign them first.', 'error');
            header('Location: /admin/clients.php');
            exit;
        }

        // Remove related properties (no appointments tied at this point)
        execute_update("DELETE FROM properties WHERE user_id = ?", [$client_id]);

        execute_update("DELETE FROM users WHERE id = ? AND role = 'client'", [$client_id]);

        log_auth_event('client_deleted', [
            'admin_id' => get_current_user_id(),
            'client_id' => $client_id
        ]);

        set_flash_message('Client deleted successfully.', 'success');
        header('Location: /admin/clients.php');
        exit;
    }
}

// Get query parameters
$search = $_GET['search'] ?? '';
$status_filter = $_GET['status'] ?? 'all';
$sort = $_GET['sort'] ?? 'name';
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$per_page = 10;
$offset = ($page - 1) * $per_page;

// Sanitize parameters
$search = sanitize_string($search);
$status_filter = in_array($status_filter, ['all', 'active', 'inactive', 'suspended']) ? $status_filter : 'all';
$sort = in_array($sort, ['name', 'date_added', 'total_spent', 'last_service']) ? $sort : 'name';

// Build dynamic query
$sql = "SELECT u.*, 
               COUNT(DISTINCT a.id) as total_appointments, 
               SUM(CASE WHEN a.status = 'completed' THEN a.actual_cost ELSE 0 END) as total_spent, 
               MAX(a.appointment_date) as last_service_date
        FROM users u 
        LEFT JOIN appointments a ON u.id = a.user_id 
        WHERE u.role = 'client'";
$params = [];

// Add search filter
if (!empty($search)) {
    $sql .= " AND (CONCAT(u.first_name, ' ', u.last_name) LIKE ? OR u.email LIKE ? OR u.phone LIKE ?)";
    $search_param = '%' . $search . '%';
    $params[] = $search_param;
    $params[] = $search_param;
    $params[] = $search_param;
}

// Add status filter
if ($status_filter !== 'all') {
    $sql .= " AND u.status = ?";
    $params[] = $status_filter;
}

// Group by user
$sql .= " GROUP BY u.id";

// Add sorting
switch ($sort) {
    case 'name':
        $sql .= " ORDER BY u.last_name ASC, u.first_name ASC";
        break;
    case 'date_added':
        $sql .= " ORDER BY u.created_at DESC";
        break;
    case 'total_spent':
        $sql .= " ORDER BY total_spent DESC";
        break;
    case 'last_service':
        $sql .= " ORDER BY last_service_date DESC";
        break;
}

// Total count (before pagination)
$count_sql = "SELECT COUNT(*) as total FROM users u WHERE u.role = 'client'";
$count_params = [];
if (!empty($search)) {
    $count_sql .= " AND (CONCAT(u.first_name, ' ', u.last_name) LIKE ? OR u.email LIKE ? OR u.phone LIKE ?)";
    $search_param = '%' . $search . '%';
    $count_params[] = $search_param;
    $count_params[] = $search_param;
    $count_params[] = $search_param;
}
if ($status_filter !== 'all') {
    $count_sql .= " AND u.status = ?";
    $count_params[] = $status_filter;
}
$total_clients_all = (int)(fetch_one($count_sql, $count_params)['total'] ?? 0);
$total_pages = (int)max(1, ceil($total_clients_all / $per_page));
if ($page > $total_pages) {
    $page = $total_pages;
    $offset = ($page - 1) * $per_page;
}

// Apply pagination
$sql .= " LIMIT ? OFFSET ?";
$params[] = $per_page;
$params[] = $offset;

// Fetch clients
$clients = fetch_all($sql, $params);

// Calculate summary stats
$total_clients = $total_clients_all;
$new_this_month = fetch_one(
    "SELECT COUNT(*) as total FROM users WHERE role = 'client' AND MONTH(created_at) = MONTH(CURDATE())",
    []
)['total'] ?? 0;

$active_clients = 0;
foreach ($clients as $client) {
    if ($client['status'] === 'active') {
        $active_clients++;
    }
}

// Helper functions
function format_currency($amount) {
    return '$' . number_format($amount ?? 0, 2);
}

function format_date($date) {
    if (empty($date)) return 'Never';
    return date('M j, Y', strtotime($date));
}

function get_status_badge_class($status) {
    switch ($status) {
        case 'active': return 'status-active';
        case 'inactive': return 'status-inactive';
        case 'suspended': return 'status-suspended';
        default: return 'status-unknown';
    }
}

$range_start = $total_clients_all > 0 ? $offset + 1 : 0;
$range_end = min($offset + count($clients), $total_clients_all);

// Helper to build pagination URLs while keeping filters
function build_clients_page_url($page, $search, $status_filter, $sort) {
    $params = [
        'search' => $search,
        'status' => $status_filter,
        'sort'   => $sort,
        'page'   => $page
    ];
    return '?' . http_build_query($params);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clients Management - LJ Lawn Service</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/vendor/bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/main.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/admin-panel.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/redesign/portal.css?v=arch">
</head>
<body>
    <?php include __DIR__ . '/../includes/partials/admin-header.php'; ?>
    
    <div class="admin-page">
            <div class="page-header">
                <h1>Clients</h1>
                <div class="header-actions">
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addClientModal">Add New Client</button>
                </div>
            </div>
            
            <?php include __DIR__ . '/../includes/partials/flash-messages.php'; ?>
            
            <!-- Summary Stats -->
            <div class="admin-stats-grid">
                <div class="admin-stat-card">
                    <div class="stat-icon">
                        <svg width="32" height="32" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                            <path d="M16 11c1.657 0 3-1.79 3-4s-1.343-4-3-4-3 1.79-3 4 1.343 4 3 4Z" fill="none" stroke="currentColor" stroke-width="1.7"/>
                            <path d="M8 11c1.657 0 3-1.79 3-4S9.657 3 8 3 5 4.79 5 7s1.343 4 3 4Z" fill="none" stroke="currentColor" stroke-width="1.7"/>
                            <path d="M3 20c0-2.761 2.686-5 6-5h0c3.314 0 6 2.239 6 5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                            <path d="M14 15.2c.587-.133 1.205-.2 1.84-.2 3.314 0 6 2.239 6 5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <div class="stat-value"><?php echo $total_clients; ?></div>
                        <div class="stat-label">Total Clients</div>
                        <div class="stat-trend"><?php echo $active_clients; ?> active</div>
                    </div>
                </div>
                
                <div class="admin-stat-card">
                    <div class="stat-icon">
                        <svg width="32" height="32" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                            <path d="M4 18.5V5.5M20 18.5H4" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                            <path d="m6.5 13.5 3-3 3 2.5 5-5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="m16.5 8 2 1.5V7" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <div class="stat-value"><?php echo $new_this_month; ?></div>
                        <div class="stat-label">New This Month</div>
                        <div class="stat-trend">Recent signups</div>
                    </div>
                </div>
                
                <div class="admin-stat-card">
                    <div class="stat-icon">
                        <svg width="32" height="32" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                            <path d="M5 7h14a1 1 0 0 1 1 1v8a1 1 0 0 1-1 1H5a2 2 0 0 1-2-2V9a2 2 0 0 1 2-2Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M7 9h10v6H7z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                            <circle cx="12" cy="12" r="1.5" fill="none" stroke="currentColor" stroke-width="1.7"/>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <div class="stat-value"><?php echo count(array_filter($clients, function($c) { return $c['total_spent'] > 0; })); ?></div>
                        <div class="stat-label">Paying Clients</div>
                        <div class="stat-trend">With completed services</div>
                    </div>
                </div>
                
                <div class="admin-stat-card">
                    <div class="stat-icon">
                        <svg width="32" height="32" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                            <path d="M6 14v4h4" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M18 10V6h-4" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M20 13a8 8 0 0 1-12.47 3.8L6 18M4 11a8 8 0 0 1 12.47-3.8L18 6" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <div class="stat-value"><?php echo count(array_filter($clients, function($c) { return $c['total_appointments'] > 1; })); ?></div>
                        <div class="stat-label">Returning Clients</div>
                        <div class="stat-trend">Multiple appointments</div>
                    </div>
                </div>
            </div>
            
            <!-- Search and Filters -->
            <div class="filters-section">
                <form method="GET" class="filters-form">
                    <div class="filter-group">
                        <label for="search">Search:</label>
                        <input type="text" name="search" id="search" placeholder="Name, phone, or email" value="<?php echo htmlspecialchars($search); ?>">
                    </div>
                    
                    <div class="filter-group">
                        <label for="status">Status:</label>
                        <select name="status" id="status">
                            <option value="all" <?php echo $status_filter === 'all' ? 'selected' : ''; ?>>All Clients</option>
                            <option value="active" <?php echo $status_filter === 'active' ? 'selected' : ''; ?>>Active</option>
                            <option value="inactive" <?php echo $status_filter === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                            <option value="suspended" <?php echo $status_filter === 'suspended' ? 'selected' : ''; ?>>Suspended</option>
                        </select>
                    </div>
                    
                    <div class="filter-group">
                        <label for="sort">Sort By:</label>
                        <select name="sort" id="sort">
                            <option value="name" <?php echo $sort === 'name' ? 'selected' : ''; ?>>Name</option>
                            <option value="date_added" <?php echo $sort === 'date_added' ? 'selected' : ''; ?>>Date Added</option>
                            <option value="total_spent" <?php echo $sort === 'total_spent' ? 'selected' : ''; ?>>Total Spent</option>
                            <option value="last_service" <?php echo $sort === 'last_service' ? 'selected' : ''; ?>>Last Service</option>
                        </select>
                    </div>
                    
                    <div class="filter-group filter-actions">
                        <button type="submit" class="btn btn-primary">Apply Filters</button>
                        <a href="?" class="btn btn-secondary">Clear</a>
                    </div>
                </form>
            </div>
            
            <!-- Results Count -->
            <div class="results-count">
                <p>
                    Showing <?php echo $range_start; ?>–<?php echo $range_end; ?> of <?php echo $total_clients; ?> client<?php echo $total_clients !== 1 ? 's' : ''; ?>
                </p>
            </div>
            
            <!-- Client List -->
            <?php if (empty($clients)): ?>
                <div class="empty-state">
                    <p>No clients found matching your criteria.</p>
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addClientModal">Add New Client</button>
                </div>
            <?php else: ?>
                <div class="client-grid">
                    <?php foreach ($clients as $client): ?>
                        <div class="client-card">
                            <div class="client-header">
                                <div class="client-avatar">
                                    <?php echo strtoupper(substr($client['first_name'], 0, 1) . substr($client['last_name'], 0, 1)); ?>
                                </div>
                                <div class="client-info">
                                    <h3><?php echo htmlspecialchars($client['first_name'] . ' ' . $client['last_name']); ?></h3>
                                    <span class="status-badge <?php echo get_status_badge_class($client['status']); ?>">
                                        <?php echo ucfirst($client['status']); ?>
                                    </span>
                                </div>
                            </div>
                            
                            <div class="client-details">
                                <div class="client-contact">
                                    <p><strong>Email:</strong> <a href="mailto:<?php echo htmlspecialchars($client['email']); ?>"><?php echo htmlspecialchars($client['email']); ?></a></p>
                                    <p><strong>Phone:</strong> <a href="tel:<?php echo htmlspecialchars($client['phone']); ?>"><?php echo htmlspecialchars($client['phone']); ?></a></p>
                                </div>
                                
                                <div class="client-stats">
                                    <div class="stat-item">
                                        <span class="stat-label">Appointments:</span>
                                        <span class="stat-value"><?php echo $client['total_appointments']; ?></span>
                                    </div>
                                    <div class="stat-item">
                                        <span class="stat-label">Total Spent:</span>
                                        <span class="stat-value"><?php echo format_currency($client['total_spent']); ?></span>
                                    </div>
                                    <div class="stat-item">
                                        <span class="stat-label">Last Service:</span>
                                        <span class="stat-value"><?php echo format_date($client['last_service_date']); ?></span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="client-actions">
                                <a href="/admin/client-detail.php?id=<?php echo $client['id']; ?>" class="btn btn-sm btn-primary">View Profile</a>
                                <a href="tel:<?php echo htmlspecialchars($client['phone']); ?>" class="btn btn-sm btn-secondary">Call</a>
                                <a href="mailto:<?php echo htmlspecialchars($client['email']); ?>" class="btn btn-sm btn-secondary">Email</a>
                                <a href="/admin/appointments.php?action=add&client_id=<?php echo $client['id']; ?>" class="btn btn-sm btn-success">Book Appointment</a>
                                <button type="button"
                                        class="btn btn-sm btn-danger"
                                        onclick="openDeleteClientModal(<?php echo $client['id']; ?>, '<?php echo htmlspecialchars($client['first_name'] . ' ' . $client['last_name'], ENT_QUOTES); ?>')">
                                    Delete
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <?php if ($total_pages > 1): ?>
                    <nav aria-label="Clients pagination" class="pagination-wrapper">
                        <ul class="pagination">
                            <li class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
                                <a class="page-link" href="<?php echo $page > 1 ? build_clients_page_url($page - 1, $search, $status_filter, $sort) : '#'; ?>" aria-label="Previous">
                                    &laquo;
                                </a>
                            </li>
                            <?php
                            $window = 2;
                            $start_page = max(1, $page - $window);
                            $end_page = min($total_pages, $page + $window);
                            if ($start_page > 1) {
                                echo '<li class="page-item"><a class="page-link" href="' . build_clients_page_url(1, $search, $status_filter, $sort) . '">1</a></li>';
                                if ($start_page > 2) {
                                    echo '<li class="page-item disabled"><span class="page-link">…</span></li>';
                                }
                            }
                            for ($i = $start_page; $i <= $end_page; $i++) {
                                $active = $i === $page ? 'active' : '';
                                echo '<li class="page-item ' . $active . '"><a class="page-link" href="' . build_clients_page_url($i, $search, $status_filter, $sort) . '">' . $i . '</a></li>';
                            }
                            if ($end_page < $total_pages) {
                                if ($end_page < $total_pages - 1) {
                                    echo '<li class="page-item disabled"><span class="page-link">…</span></li>';
                                }
                                echo '<li class="page-item"><a class="page-link" href="' . build_clients_page_url($total_pages, $search, $status_filter, $sort) . '">' . $total_pages . '</a></li>';
                            }
                            ?>
                            <li class="page-item <?php echo $page >= $total_pages ? 'disabled' : ''; ?>">
                                <a class="page-link" href="<?php echo $page < $total_pages ? build_clients_page_url($page + 1, $search, $status_filter, $sort) : '#'; ?>" aria-label="Next">
                                    &raquo;
                                </a>
                            </li>
                        </ul>
                    </nav>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Add Client Modal (Bootstrap) -->
    <div class="modal fade admin-modal" id="addClientModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Client</h5>
                    <button type="button" class="btn-close" aria-label="Close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="">
                    <input type="hidden" name="action" value="create_client">
                    <input type="hidden" name="csrf_token" value="<?php echo get_csrf_token(); ?>">
                    <div class="modal-body">
                        <div class="modal-form-grid">
                            <div class="form-group">
                                <label for="client_first_name">First Name *</label>
                                <input type="text" class="form-control" id="client_first_name" name="first_name" required minlength="2" maxlength="80" value="<?php echo htmlspecialchars($client_form_data['first_name']); ?>">
                            </div>
                            <div class="form-group">
                                <label for="client_last_name">Last Name *</label>
                                <input type="text" class="form-control" id="client_last_name" name="last_name" required minlength="2" maxlength="80" value="<?php echo htmlspecialchars($client_form_data['last_name']); ?>">
                            </div>
                            <div class="form-group span-2">
                                <label for="client_email">Email *</label>
                                <input type="email" class="form-control" id="client_email" name="email" required value="<?php echo htmlspecialchars($client_form_data['email']); ?>">
                            </div>
                            <div class="form-group">
                                <label for="client_phone">Phone *</label>
                                <input type="tel" class="form-control" id="client_phone" name="phone" required placeholder="314-555-0100" value="<?php echo htmlspecialchars($client_form_data['phone']); ?>">
                            </div>
                            <div class="form-group">
                                <label for="client_status">Status</label>
                                <select class="form-select" id="client_status" name="status">
                                    <option value="active" <?php echo $client_form_data['status'] === 'active' ? 'selected' : ''; ?>>Active</option>
                                    <option value="inactive" <?php echo $client_form_data['status'] === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                                    <option value="suspended" <?php echo $client_form_data['status'] === 'suspended' ? 'selected' : ''; ?>>Suspended</option>
                                </select>
                            </div>
                            <div class="form-group span-2">
                                <label for="client_password">Temporary Password</label>
                                <input type="text" class="form-control" id="client_password" name="password" minlength="8" maxlength="100" placeholder="Leave blank to auto-generate">
                                <small>Provide a password for the client or leave blank to generate a secure temporary password automatically.</small>
                            </div>
                            <div class="form-group span-2">
                                <label for="property_address">Primary Property Address *</label>
                                <input type="text" class="form-control" id="property_address" name="property_address" required value="<?php echo htmlspecialchars($client_form_data['property_address']); ?>">
                            </div>
                            <div class="form-group">
                                <label for="property_city">City</label>
                                <input type="text" class="form-control" id="property_city" name="property_city" value="<?php echo htmlspecialchars($client_form_data['property_city']); ?>">
                            </div>
                            <div class="form-group">
                                <label for="property_state">State</label>
                                <input type="text" class="form-control" id="property_state" name="property_state" maxlength="2" value="<?php echo htmlspecialchars($client_form_data['property_state']); ?>">
                            </div>
                            <div class="form-group">
                                <label for="property_zip">ZIP Code *</label>
                                <input type="text" class="form-control" id="property_zip" name="property_zip" required value="<?php echo htmlspecialchars($client_form_data['property_zip']); ?>">
                            </div>
                            <div class="form-group">
                                <label for="property_size">Property Size</label>
                                <select class="form-select" id="property_size" name="property_size">
                                    <option value="" <?php echo $client_form_data['property_size'] === '' ? 'selected' : ''; ?>>Select size (optional)</option>
                                    <option value="small" <?php echo $client_form_data['property_size'] === 'small' ? 'selected' : ''; ?>>Small</option>
                                    <option value="medium" <?php echo $client_form_data['property_size'] === 'medium' ? 'selected' : ''; ?>>Medium</option>
                                    <option value="large" <?php echo $client_form_data['property_size'] === 'large' ? 'selected' : ''; ?>>Large</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Client</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Delete Client Modal -->
    <div id="deleteClientModal" class="admin-modal" style="display: none;">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Delete Client</h3>
                <button onclick="closeDeleteClientModal()" class="btn-close" aria-label="Close delete client modal">&times;</button>
            </div>
            <form method="POST" action="">
                <input type="hidden" name="action" value="delete_client">
                <input type="hidden" name="client_id" id="delete_client_id">
                <input type="hidden" name="csrf_token" value="<?php echo get_csrf_token(); ?>">
                <div class="modal-body">
                    <p>Are you sure you want to remove <strong id="delete_client_name">this client</strong> from the system?</p>
                    <div class="warning">
                        <p><strong>Heads up:</strong> Clients with existing appointments cannot be deleted. Cancel or reassign their appointments first.</p>
                        <p>All saved properties for this client will be removed.</p>
                    </div>
                </div>
                <div class="modal-actions">
                    <button type="submit" class="btn btn-danger">Delete Client</button>
                    <button type="button" class="btn btn-secondary" onclick="closeDeleteClientModal()">Cancel</button>
                </div>
            </form>
        </div>
    </div>
    
    <?php include __DIR__ . '/../includes/partials/admin-footer.php'; ?>
    
    <?php if ($reopen_add_client_modal): ?>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                openAddClientModal();
            });
        </script>
    <?php endif; ?>

    <script src="<?php echo BASE_URL; ?>/assets/vendor/bootstrap/bootstrap.bundle.min.js"></script>
    <script src="<?php echo BASE_URL; ?>/assets/js/admin.js"></script>
</body>
</html>
