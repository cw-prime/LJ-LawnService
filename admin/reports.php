<?php
/**
 * Admin Reports - Lawrence Jackson Lawn Service
 * 
 * This page displays business analytics and reporting with revenue,
 * appointment statistics, and client metrics.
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
$range = $_GET['range'] ?? 'month';
$start_date = $_GET['start_date'] ?? '';
$end_date = $_GET['end_date'] ?? '';

// Sanitize parameters
$range = in_array($range, ['today', '7days', '30days', 'month', 'year', 'custom']) ? $range : 'month';

// Calculate date range based on selection
switch ($range) {
    case 'today':
        $start_date = date('Y-m-d');
        $end_date = date('Y-m-d');
        break;
    case '7days':
        $start_date = date('Y-m-d', strtotime('-7 days'));
        $end_date = date('Y-m-d');
        break;
    case '30days':
        $start_date = date('Y-m-d', strtotime('-30 days'));
        $end_date = date('Y-m-d');
        break;
    case 'month':
        $start_date = date('Y-m-01');
        $end_date = date('Y-m-t');
        break;
    case 'year':
        $start_date = date('Y-01-01');
        $end_date = date('Y-12-31');
        break;
    case 'custom':
        // Use provided dates or default to current month
        $start_date = !empty($start_date) ? $start_date : date('Y-m-01');
        $end_date = !empty($end_date) ? $end_date : date('Y-m-t');
        break;
}

// Validate dates
if (!validate_date($start_date) || !validate_date($end_date)) {
    $start_date = date('Y-m-01');
    $end_date = date('Y-m-t');
}

// Revenue Queries
$total_revenue = fetch_one(
    "SELECT SUM(actual_cost) as revenue, COUNT(*) as appointment_count 
     FROM appointments 
     WHERE status = 'completed' AND completed_at BETWEEN ? AND ?",
    [$start_date . ' 00:00:00', $end_date . ' 23:59:59']
);

$revenue_by_service = fetch_all(
    "SELECT s.name, SUM(a.actual_cost) as revenue, COUNT(a.id) as count 
     FROM appointments a 
     JOIN services s ON a.service_id = s.id 
     WHERE a.status = 'completed' AND a.completed_at BETWEEN ? AND ? 
     GROUP BY s.id 
     ORDER BY revenue DESC",
    [$start_date . ' 00:00:00', $end_date . ' 23:59:59']
);

$revenue_trend = fetch_all(
    "SELECT DATE(completed_at) as date, SUM(actual_cost) as daily_revenue 
     FROM appointments 
     WHERE status = 'completed' AND completed_at BETWEEN ? AND ? 
     GROUP BY DATE(completed_at) 
     ORDER BY date ASC",
    [$start_date . ' 00:00:00', $end_date . ' 23:59:59']
);

// Appointment Statistics
$appointments_by_status = fetch_all(
    "SELECT status, COUNT(*) as count 
     FROM appointments 
     WHERE appointment_date BETWEEN ? AND ? 
     GROUP BY status",
    [$start_date, $end_date]
);

$appointments_by_service = fetch_all(
    "SELECT s.name, COUNT(a.id) as count 
     FROM appointments a 
     JOIN services s ON a.service_id = s.id 
     WHERE a.appointment_date BETWEEN ? AND ? 
     GROUP BY s.id 
     ORDER BY count DESC",
    [$start_date, $end_date]
);

// Client Metrics
$new_clients = fetch_one(
    "SELECT COUNT(*) as total FROM users WHERE role = 'client' AND created_at BETWEEN ? AND ?",
    [$start_date . ' 00:00:00', $end_date . ' 23:59:59']
);

$returning_clients = fetch_one(
    "SELECT COUNT(DISTINCT user_id) as returning_clients 
     FROM appointments 
     WHERE status = 'completed' AND user_id IN (
         SELECT user_id FROM appointments WHERE status = 'completed' 
         GROUP BY user_id HAVING COUNT(*) > 1
     )",
    []
);

$top_clients = fetch_all(
    "SELECT u.first_name, u.last_name, u.email, 
            SUM(a.actual_cost) as total_spent, 
            COUNT(a.id) as appointment_count 
     FROM users u 
     JOIN appointments a ON u.id = a.user_id 
     WHERE a.status = 'completed' AND a.completed_at BETWEEN ? AND ? 
     GROUP BY u.id 
     ORDER BY total_spent DESC 
     LIMIT 10",
    [$start_date . ' 00:00:00', $end_date . ' 23:59:59']
);

// Calculate completion rate
$total_appointments = array_sum(array_column($appointments_by_status, 'count'));
$completed_appointments = 0;
foreach ($appointments_by_status as $status) {
    if ($status['status'] === 'completed') {
        $completed_appointments = $status['count'];
        break;
    }
}
$completion_rate = $total_appointments > 0 ? round(($completed_appointments / $total_appointments) * 100, 1) : 0;

// Helper functions
function format_currency($amount) {
    return '$' . number_format($amount ?? 0, 2);
}

function format_date($date) {
    return date('M j, Y', strtotime($date));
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

function get_percentage_change($current, $previous) {
    if ($previous == 0) return $current > 0 ? 100 : 0;
    return round((($current - $previous) / $previous) * 100, 1);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports & Analytics - LJ Lawn Service</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/main.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/admin-panel.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/redesign/portal.css?v=arch">
</head>
<body>
    <?php include __DIR__ . '/../includes/partials/admin-header.php'; ?>
    
    <div class="admin-page">
            <div class="page-header">
                <h1>Reports & Analytics</h1>
                <div class="header-actions">
                    <button onclick="exportReport()" class="btn btn-secondary">Export to PDF</button>
                    <button onclick="exportCSV()" class="btn btn-secondary">Export to CSV</button>
                </div>
            </div>
            
            <?php include __DIR__ . '/../includes/partials/flash-messages.php'; ?>
            
            <!-- Date Range Selector -->
            <div class="date-range-selector">
                <form method="GET" class="date-range-form">
                    <div class="range-buttons">
                        <button type="submit" name="range" value="today" class="btn <?php echo $range === 'today' ? 'btn-primary' : 'btn-secondary'; ?>">Today</button>
                        <button type="submit" name="range" value="7days" class="btn <?php echo $range === '7days' ? 'btn-primary' : 'btn-secondary'; ?>">Last 7 Days</button>
                        <button type="submit" name="range" value="30days" class="btn <?php echo $range === '30days' ? 'btn-primary' : 'btn-secondary'; ?>">Last 30 Days</button>
                        <button type="submit" name="range" value="month" class="btn <?php echo $range === 'month' ? 'btn-primary' : 'btn-secondary'; ?>">This Month</button>
                        <button type="submit" name="range" value="year" class="btn <?php echo $range === 'year' ? 'btn-primary' : 'btn-secondary'; ?>">This Year</button>
                        <button type="submit" name="range" value="custom" class="btn <?php echo $range === 'custom' ? 'btn-primary' : 'btn-secondary'; ?>">Custom</button>
                    </div>
                    
                    <?php if ($range === 'custom'): ?>
                        <div class="custom-dates">
                            <input type="date" name="start_date" value="<?php echo htmlspecialchars($start_date); ?>">
                            <span>to</span>
                            <input type="date" name="end_date" value="<?php echo htmlspecialchars($end_date); ?>">
                            <button type="submit" class="btn btn-primary">Apply</button>
                        </div>
                    <?php endif; ?>
                </form>
            </div>
            
            <!-- Revenue Overview -->
            <div class="report-section">
                <h2>Revenue Overview</h2>
                <div class="admin-stats-grid">
                    <div class="admin-stat-card">
                        <div class="stat-icon">
                            <svg width="32" height="32" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                <path d="M6 7.5c0-1.38 1.79-2.5 4-2.5h4c2.21 0 4 1.12 4 2.5S16.21 10 14 10H10c-2.21 0-4 1.12-4 2.5S7.79 15 10 15h4c2.21 0 4-1.12 4-2.5M12 5v14" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                            </svg>
                        </div>
                        <div class="stat-content">
                            <div class="stat-value"><?php echo format_currency($total_revenue['revenue']); ?></div>
                            <div class="stat-label">Total Revenue</div>
                            <div class="stat-trend positive"><?php echo $total_revenue['appointment_count']; ?> appointments</div>
                        </div>
                    </div>
                    
                    <div class="admin-stat-card">
                        <div class="stat-icon">
                            <svg width="32" height="32" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                <path d="M4 19V5m0 14h16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                                <rect x="6" y="11" width="3" height="6" rx="1" fill="none" stroke="currentColor" stroke-width="1.6"/>
                                <rect x="11" y="8" width="3" height="9" rx="1" fill="none" stroke="currentColor" stroke-width="1.6"/>
                                <rect x="16" y="6" width="3" height="11" rx="1" fill="none" stroke="currentColor" stroke-width="1.6"/>
                            </svg>
                        </div>
                        <div class="stat-content">
                            <div class="stat-value"><?php echo format_currency($total_revenue['appointment_count'] > 0 ? $total_revenue['revenue'] / $total_revenue['appointment_count'] : 0); ?></div>
                            <div class="stat-label">Average per Appointment</div>
                            <div class="stat-trend">Revenue per service</div>
                        </div>
                    </div>
                    
                    <div class="admin-stat-card">
                        <div class="stat-icon">
                            <svg width="32" height="32" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                <path d="M4 19V5m0 14h16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                                <path d="m7 13 3.5-3 3 2 3.5-4" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M16 8h2v2" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <div class="stat-content">
                            <div class="stat-value"><?php echo $total_revenue['appointment_count']; ?></div>
                            <div class="stat-label">Total Appointments</div>
                            <div class="stat-trend">Completed services</div>
                        </div>
                    </div>
                    
                    <div class="admin-stat-card">
                        <div class="stat-icon">
                            <svg width="32" height="32" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                <circle cx="12" cy="12" r="10" fill="none" stroke="currentColor" stroke-width="1.6"/>
                                <path d="m8.5 12.5 2.5 2.5 4.5-5.5" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <div class="stat-content">
                            <div class="stat-value"><?php echo $completion_rate; ?>%</div>
                            <div class="stat-label">Completion Rate</div>
                            <div class="stat-trend <?php echo $completion_rate >= 80 ? 'positive' : 'negative'; ?>">
                                <?php echo $completion_rate >= 80 ? 'Good' : 'Needs improvement'; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Revenue Trend Chart -->
            <div class="report-section">
                <h2>Revenue Trend</h2>
                <div class="chart-container">
                    <?php if (empty($revenue_trend)): ?>
                        <div class="empty-state">
                            <p>No revenue data for the selected period.</p>
                        </div>
                    <?php else: ?>
                        <div class="simple-chart">
                            <div class="chart-bars">
                                <?php 
                                $max_revenue = max(array_column($revenue_trend, 'daily_revenue'));
                                foreach ($revenue_trend as $day): 
                                    $height = $max_revenue > 0 ? ($day['daily_revenue'] / $max_revenue) * 100 : 0;
                                ?>
                                    <div class="chart-bar" style="height: <?php echo $height; ?>%;" title="<?php echo format_date($day['date']) . ': ' . format_currency($day['daily_revenue']); ?>">
                                        <div class="bar-value"><?php echo format_currency($day['daily_revenue']); ?></div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <div class="chart-labels">
                                <?php foreach ($revenue_trend as $index => $day): ?>
                                    <?php if ($index % max(1, floor(count($revenue_trend) / 10)) === 0): ?>
                                        <div class="chart-label"><?php echo date('M j', strtotime($day['date'])); ?></div>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="report-grid">
                <!-- Revenue by Service -->
                <div class="report-section">
                    <h2>Revenue by Service</h2>
                    <?php if (empty($revenue_by_service)): ?>
                        <div class="empty-state">
                            <p>No service revenue data for the selected period.</p>
                        </div>
                    <?php else: ?>
                        <div class="service-revenue-list">
                            <?php foreach ($revenue_by_service as $service): ?>
                                <div class="service-revenue-item">
                                    <div class="service-info">
                                        <h4><?php echo htmlspecialchars($service['name']); ?></h4>
                                        <span class="appointment-count"><?php echo $service['count']; ?> appointments</span>
                                    </div>
                                    <div class="revenue-amount"><?php echo format_currency($service['revenue']); ?></div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Appointment Status Distribution -->
                <div class="report-section">
                    <h2>Appointment Status Distribution</h2>
                    <?php if (empty($appointments_by_status)): ?>
                        <div class="empty-state">
                            <p>No appointment data for the selected period.</p>
                        </div>
                    <?php else: ?>
                        <div class="status-distribution">
                            <?php foreach ($appointments_by_status as $status): ?>
                                <div class="status-item">
                                    <div class="status-info">
                                        <span class="status-badge <?php echo get_status_badge_class($status['status']); ?>">
                                            <?php echo ucfirst($status['status']); ?>
                                        </span>
                                    </div>
                                    <div class="status-count"><?php echo $status['count']; ?></div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Client Metrics -->
            <div class="report-section">
                <h2>Client Metrics</h2>
                <div class="admin-stats-grid">
                    <div class="admin-stat-card">
                        <div class="stat-icon">
                            <svg width="32" height="32" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                <circle cx="12" cy="8" r="3.5" fill="none" stroke="currentColor" stroke-width="1.6"/>
                                <path d="M6 19c0-3 2.686-5 6-5s6 2 6 5" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                            </svg>
                        </div>
                        <div class="stat-content">
                            <div class="stat-value"><?php echo $new_clients['total']; ?></div>
                            <div class="stat-label">New Clients</div>
                            <div class="stat-trend">During this period</div>
                        </div>
                    </div>
                    
                    <div class="admin-stat-card">
                        <div class="stat-icon">
                            <svg width="32" height="32" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                <path d="M4 11a8 8 0 0 1 12.47-3.8L18 6m0 0v3h-3" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M20 13a8 8 0 0 1-12.47 3.8L6 18m0 0v-3h3" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <div class="stat-content">
                            <div class="stat-value"><?php echo $returning_clients['returning_clients']; ?></div>
                            <div class="stat-label">Returning Clients</div>
                            <div class="stat-trend">Multiple services</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Top Clients -->
            <div class="report-section">
                <h2>Top Clients by Spending</h2>
                <?php if (empty($top_clients)): ?>
                    <div class="empty-state">
                        <p>No client spending data for the selected period.</p>
                    </div>
                <?php else: ?>
                    <div class="admin-table">
                        <div class="table-header">
                            <div>Client</div>
                            <div>Email</div>
                            <div>Appointments</div>
                            <div>Total Spent</div>
                        </div>
                        
                        <?php foreach ($top_clients as $client): ?>
                            <div class="table-row">
                                <div><?php echo htmlspecialchars($client['first_name'] . ' ' . $client['last_name']); ?></div>
                                <div><?php echo htmlspecialchars($client['email']); ?></div>
                                <div><?php echo $client['appointment_count']; ?></div>
                                <div><?php echo format_currency($client['total_spent']); ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <?php include __DIR__ . '/../includes/partials/admin-footer.php'; ?>
    
    <script src="<?php echo BASE_URL; ?>/assets/js/admin.js"></script>
</body>
</html>
