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

// Get query parameters
$search = $_GET['search'] ?? '';
$status_filter = $_GET['status'] ?? 'all';
$sort = $_GET['sort'] ?? 'name';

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

// Fetch clients
$clients = fetch_all($sql, $params);

// Calculate summary stats
$total_clients = count($clients);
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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clients Management - LJ Lawn Service</title>
    <link rel="stylesheet" href="/assets/css/main.css">
    <link rel="stylesheet" href="/assets/css/admin-panel.css">
</head>
<body>
    <?php include __DIR__ . '/../includes/partials/admin-header.php'; ?>
    
    <div class="admin-page">
            <div class="page-header">
                <h1>Clients</h1>
                <div class="header-actions">
                    <a href="/admin/clients.php?action=add" class="btn btn-primary">Add New Client</a>
                </div>
            </div>
            
            <?php include __DIR__ . '/../includes/partials/flash-messages.php'; ?>
            
            <!-- Summary Stats -->
            <div class="admin-stats-grid">
                <div class="admin-stat-card">
                    <div class="stat-icon">👥</div>
                    <div class="stat-content">
                        <div class="stat-value"><?php echo $total_clients; ?></div>
                        <div class="stat-label">Total Clients</div>
                        <div class="stat-trend"><?php echo $active_clients; ?> active</div>
                    </div>
                </div>
                
                <div class="admin-stat-card">
                    <div class="stat-icon">📈</div>
                    <div class="stat-content">
                        <div class="stat-value"><?php echo $new_this_month; ?></div>
                        <div class="stat-label">New This Month</div>
                        <div class="stat-trend">Recent signups</div>
                    </div>
                </div>
                
                <div class="admin-stat-card">
                    <div class="stat-icon">💰</div>
                    <div class="stat-content">
                        <div class="stat-value"><?php echo count(array_filter($clients, function($c) { return $c['total_spent'] > 0; })); ?></div>
                        <div class="stat-label">Paying Clients</div>
                        <div class="stat-trend">With completed services</div>
                    </div>
                </div>
                
                <div class="admin-stat-card">
                    <div class="stat-icon">🔄</div>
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
                <p>Showing <?php echo $total_clients; ?> client<?php echo $total_clients !== 1 ? 's' : ''; ?></p>
            </div>
            
            <!-- Client List -->
            <?php if (empty($clients)): ?>
                <div class="empty-state">
                    <p>No clients found matching your criteria.</p>
                    <a href="/admin/clients.php?action=add" class="btn btn-primary">Add New Client</a>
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
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <?php include __DIR__ . '/../includes/partials/admin-footer.php'; ?>
    
    <script src="/assets/js/admin.js"></script>
</body>
</html>
