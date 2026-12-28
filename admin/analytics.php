<?php
/**
 * Admin Website Analytics - Lawrence Jackson Lawn Service
 *
 * This page displays website traffic analytics including page views,
 * visitors, device types, browsers, and traffic sources.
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
require_once __DIR__ . '/../includes/analytics.php';

// Initialize secure session
init_session();

// Require admin role
require_admin();

// Get current admin user data
$admin_user = get_current_user_data();

// Get query parameters
$range = $_GET['range'] ?? '7days';
$start_date = $_GET['start_date'] ?? '';
$end_date = $_GET['end_date'] ?? '';

// Sanitize parameters
$range = in_array($range, ['today', '7days', '30days', 'month', 'custom']) ? $range : '7days';

// Calculate date range based on selection
switch ($range) {
    case 'today':
        $start_date = date('Y-m-d');
        $end_date = date('Y-m-d');
        break;
    case '7days':
        $start_date = date('Y-m-d', strtotime('-6 days'));
        $end_date = date('Y-m-d');
        break;
    case '30days':
        $start_date = date('Y-m-d', strtotime('-29 days'));
        $end_date = date('Y-m-d');
        break;
    case 'month':
        $start_date = date('Y-m-01');
        $end_date = date('Y-m-t');
        break;
    case 'custom':
        // Use provided dates or default to last 7 days
        $start_date = !empty($start_date) ? $start_date : date('Y-m-d', strtotime('-6 days'));
        $end_date = !empty($end_date) ? $end_date : date('Y-m-d');
        break;
}

// Validate dates
if (!validate_date($start_date) || !validate_date($end_date)) {
    $start_date = date('Y-m-d', strtotime('-6 days'));
    $end_date = date('Y-m-d');
}

// Get analytics data
$summary = get_analytics_summary($start_date, $end_date);
$views_by_page = get_views_by_page($start_date, $end_date, 10);
$views_by_device = get_views_by_device($start_date, $end_date);
$views_by_browser = get_views_by_browser($start_date, $end_date);
$views_by_source = get_views_by_source($start_date, $end_date);
$daily_views = get_daily_views($start_date, $end_date);

// Calculate totals for percentages
$total_device_views = array_sum(array_column($views_by_device, 'views'));
$total_browser_views = array_sum(array_column($views_by_browser, 'views'));
$total_source_views = array_sum(array_column($views_by_source, 'views'));
$total_page_views = array_sum(array_column($views_by_page, 'views'));

// Format page names for display
function format_page_name($path) {
    if ($path === '/' || $path === '/index.php') return 'Home';
    if (strpos($path, '/about') !== false) return 'About';
    if (strpos($path, '/services') !== false) return 'Services';
    if (strpos($path, '/contact') !== false) return 'Contact';
    if (strpos($path, '/careers') !== false) return 'Careers';
    if (strpos($path, '/auth/login') !== false) return 'Login';
    if (strpos($path, '/privacy') !== false) return 'Privacy Policy';
    if (strpos($path, '/terms') !== false) return 'Terms of Service';

    // Clean up path for display
    $path = trim($path, '/');
    $path = str_replace(['.php', '-', '_'], [' ', ' ', ' '], $path);
    return ucwords($path) ?: 'Unknown';
}

// Prepare chart data
$chart_labels = [];
$chart_views = [];
$chart_visitors = [];
foreach ($daily_views as $day) {
    $chart_labels[] = date('M j', strtotime($day['date']));
    $chart_views[] = (int)$day['views'];
    $chart_visitors[] = (int)$day['visitors'];
}

// Get max value for chart scaling
$max_views = max(array_merge($chart_views, [1]));

// Page title
$page_title = 'Website Analytics';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - Admin Panel</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/main.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/admin-panel.css">
    <style>
        /* Analytics Specific Styles */
        .analytics-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: var(--space-md);
        }

        .analytics-header .admin-page-title {
            margin: 0;
        }

        .date-range-selector {
            display: flex;
            gap: var(--space-sm);
            flex-wrap: wrap;
            align-items: center;
        }

        .range-btn {
            padding: var(--space-sm) var(--space-md);
            border: 1px solid var(--color-border);
            background: var(--color-light);
            border-radius: var(--border-radius-sm);
            cursor: pointer;
            font-size: var(--text-small);
            transition: all 0.2s ease;
            color: var(--color-dark-gray);
        }

        .range-btn:hover {
            background: var(--color-white);
            box-shadow: var(--shadow-subtle);
        }

        .range-btn.active {
            background: var(--color-primary);
            color: var(--color-white);
            border-color: var(--color-primary);
            box-shadow: var(--shadow-sm);
        }

        .custom-date-form {
            display: flex;
            gap: var(--space-sm);
            align-items: center;
        }

        .custom-date-form input[type="date"] {
            padding: var(--space-sm);
            border: 1px solid var(--color-border);
            border-radius: var(--border-radius-sm);
            background: var(--color-white);
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: var(--space-lg);
            margin-bottom: var(--space-xl);
        }

        .stat-card {
            background: var(--color-white);
            border-radius: var(--radius-md);
            padding: var(--space-lg);
            box-shadow: var(--shadow-sm);
            text-align: center;
        }

        .stat-value {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--color-primary);
            line-height: 1;
        }

        .stat-label {
            color: var(--color-medium-gray);
            margin-top: var(--space-sm);
            font-size: var(--text-small);
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        /* Charts Section */
        .charts-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: var(--space-lg);
            margin-bottom: var(--space-xl);
        }

        @media (min-width: 1024px) {
            .charts-grid {
                grid-template-columns: 2fr 1fr;
            }
        }

        .chart-card {
            background: var(--color-white);
            border-radius: var(--radius-md);
            padding: var(--space-lg);
            box-shadow: var(--shadow-sm);
        }

        .chart-title {
            font-size: var(--text-lg);
            font-weight: 600;
            margin-bottom: var(--space-md);
            color: var(--color-dark);
        }

        /* Simple Bar Chart */
        .bar-chart {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            height: 200px;
            gap: 4px;
            padding: var(--space-md) 0;
        }

        .bar-group {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: var(--space-xs);
        }

        .bar {
            width: 100%;
            max-width: 40px;
            background: var(--color-primary);
            border-radius: var(--radius-sm) var(--radius-sm) 0 0;
            min-height: 4px;
            transition: height 0.3s ease;
        }

        .bar-label {
            font-size: 10px;
            color: var(--color-medium-gray);
            text-align: center;
            white-space: nowrap;
        }

        /* Progress Bars for Breakdown */
        .breakdown-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .breakdown-item {
            margin-bottom: var(--space-md);
        }

        .breakdown-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: var(--space-xs);
            font-size: var(--text-small);
        }

        .breakdown-name {
            font-weight: 500;
        }

        .breakdown-value {
            color: var(--color-medium-gray);
        }

        .breakdown-bar {
            height: 8px;
            background: var(--color-light-gray);
            border-radius: var(--radius-full);
            overflow: hidden;
        }

        .breakdown-fill {
            height: 100%;
            background: var(--color-primary);
            border-radius: var(--radius-full);
            transition: width 0.3s ease;
        }

        .breakdown-fill.device-desktop { background: #3B82F6; }
        .breakdown-fill.device-mobile { background: #10B981; }
        .breakdown-fill.device-tablet { background: #F59E0B; }

        .breakdown-fill.browser-Chrome { background: #4285F4; }
        .breakdown-fill.browser-Safari { background: #000000; }
        .breakdown-fill.browser-Firefox { background: #FF7139; }
        .breakdown-fill.browser-Edge { background: #0078D4; }
        .breakdown-fill.browser-Other { background: #6B7280; }

        .breakdown-fill.source-Direct { background: #10B981; }
        .breakdown-fill.source-Search { background: #3B82F6; }
        .breakdown-fill.source-Social { background: #EC4899; }
        .breakdown-fill.source-Referral { background: #F59E0B; }
        .breakdown-fill.source-Internal { background: #6B7280; }

        /* Pages Table */
        .pages-table {
            width: 100%;
            border-collapse: collapse;
        }

        .pages-table th,
        .pages-table td {
            padding: var(--space-sm) var(--space-md);
            text-align: left;
            border-bottom: 1px solid var(--color-border);
        }

        .pages-table th {
            font-weight: 600;
            font-size: var(--text-small);
            color: var(--color-medium-gray);
            text-transform: uppercase;
        }

        .pages-table td:last-child,
        .pages-table th:last-child {
            text-align: right;
        }

        .page-rank {
            font-weight: 600;
            color: var(--color-primary);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: var(--space-xl);
            color: var(--color-medium-gray);
        }

        .empty-state svg {
            width: 64px;
            height: 64px;
            margin-bottom: var(--space-md);
            opacity: 0.5;
        }

        /* Two column layout for bottom charts */
        .bottom-charts {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: var(--space-lg);
        }
    </style>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/redesign/portal.css?v=arch">
</head>
<body class="admin-body">
    <?php include __DIR__ . '/../includes/partials/admin-header.php'; ?>

    <div class="admin-page">
        <div class="admin-page-header">
            <div>
                <h1 class="admin-page-title"><?php echo $page_title; ?></h1>
                <p class="admin-page-subtitle">Traffic, devices, sources, and browsers for the selected period.</p>
            </div>
            <div class="admin-page-actions">
                <div class="date-range-selector">
                    <a href="?range=today" class="range-btn <?php echo $range === 'today' ? 'active' : ''; ?>">Today</a>
                    <a href="?range=7days" class="range-btn <?php echo $range === '7days' ? 'active' : ''; ?>">7 Days</a>
                    <a href="?range=30days" class="range-btn <?php echo $range === '30days' ? 'active' : ''; ?>">30 Days</a>
                    <a href="?range=month" class="range-btn <?php echo $range === 'month' ? 'active' : ''; ?>">This Month</a>
                    <form class="custom-date-form" method="get">
                        <input type="hidden" name="range" value="custom">
                        <input type="date" name="start_date" value="<?php echo htmlspecialchars($start_date); ?>">
                        <span>to</span>
                        <input type="date" name="end_date" value="<?php echo htmlspecialchars($end_date); ?>">
                        <button type="submit" class="btn btn-sm btn-secondary">Apply</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="admin-section">
            <!-- Stats Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-value"><?php echo number_format($summary['total_views']); ?></div>
                    <div class="stat-label">Page Views</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value"><?php echo number_format($summary['unique_visitors']); ?></div>
                    <div class="stat-label">Unique Visitors</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value"><?php echo $summary['pages_per_visit']; ?></div>
                    <div class="stat-label">Pages / Visit</div>
                </div>
            </div>
        </div>

        <div class="admin-section">
            <!-- Traffic Chart & Devices -->
            <div class="charts-grid">
                <!-- Traffic Over Time -->
                <div class="chart-card">
                    <h3 class="chart-title">Traffic Over Time</h3>
                    <?php if (!empty($daily_views)): ?>
                    <div class="bar-chart">
                        <?php foreach ($daily_views as $i => $day): ?>
                            <?php
                            $height = $max_views > 0 ? ($day['views'] / $max_views) * 180 : 4;
                            ?>
                            <div class="bar-group">
                                <div class="bar" style="height: <?php echo max(4, $height); ?>px;" title="<?php echo $day['views']; ?> views"></div>
                                <div class="bar-label"><?php echo date('M j', strtotime($day['date'])); ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <?php else: ?>
                    <div class="empty-state">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                        <p>No traffic data for this period</p>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Device Breakdown -->
                <div class="chart-card">
                    <h3 class="chart-title">Devices</h3>
                    <?php if (!empty($views_by_device)): ?>
                    <ul class="breakdown-list">
                        <?php foreach ($views_by_device as $device): ?>
                            <?php
                            $percentage = $total_device_views > 0 ? ($device['views'] / $total_device_views) * 100 : 0;
                            $device_name = ucfirst($device['device_type']);
                            ?>
                            <li class="breakdown-item">
                                <div class="breakdown-header">
                                    <span class="breakdown-name"><?php echo $device_name; ?></span>
                                    <span class="breakdown-value"><?php echo number_format($device['views']); ?> (<?php echo round($percentage); ?>%)</span>
                                </div>
                                <div class="breakdown-bar">
                                    <div class="breakdown-fill device-<?php echo $device['device_type']; ?>" style="width: <?php echo $percentage; ?>%"></div>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <?php else: ?>
                    <div class="empty-state">
                        <p>No device data available</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="admin-section">
            <!-- Popular Pages -->
            <div class="chart-card" style="margin-bottom: var(--space-lg);">
                <h3 class="chart-title">Popular Pages</h3>
                <?php if (!empty($views_by_page)): ?>
                <div class="admin-table-scroll">
                    <table class="pages-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Page</th>
                                <th>Views</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($views_by_page as $i => $page): ?>
                                <?php
                                $percentage = $total_page_views > 0 ? ($page['views'] / $total_page_views) * 100 : 0;
                                ?>
                                <tr>
                                    <td class="page-rank"><?php echo $i + 1; ?></td>
                                    <td><?php echo htmlspecialchars(format_page_name($page['page_path'])); ?></td>
                                    <td><?php echo number_format($page['views']); ?> (<?php echo round($percentage); ?>%)</td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="empty-state">
                    <p>No page view data available</p>
                </div>
                <?php endif; ?>
            </div>

            <!-- Traffic Sources & Browsers -->
            <div class="bottom-charts">
                <!-- Traffic Sources -->
                <div class="chart-card">
                    <h3 class="chart-title">Traffic Sources</h3>
                    <?php if (!empty($views_by_source)): ?>
                    <ul class="breakdown-list">
                        <?php foreach ($views_by_source as $source): ?>
                            <?php
                            $percentage = $total_source_views > 0 ? ($source['views'] / $total_source_views) * 100 : 0;
                            ?>
                            <li class="breakdown-item">
                                <div class="breakdown-header">
                                    <span class="breakdown-name"><?php echo htmlspecialchars($source['source']); ?></span>
                                    <span class="breakdown-value"><?php echo number_format($source['views']); ?> (<?php echo round($percentage); ?>%)</span>
                                </div>
                                <div class="breakdown-bar">
                                    <div class="breakdown-fill source-<?php echo $source['source']; ?>" style="width: <?php echo $percentage; ?>%"></div>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <?php else: ?>
                    <div class="empty-state">
                        <p>No source data available</p>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Browsers -->
                <div class="chart-card">
                    <h3 class="chart-title">Browsers</h3>
                    <?php if (!empty($views_by_browser)): ?>
                    <ul class="breakdown-list">
                        <?php foreach ($views_by_browser as $browser): ?>
                            <?php
                            $percentage = $total_browser_views > 0 ? ($browser['views'] / $total_browser_views) * 100 : 0;
                            ?>
                            <li class="breakdown-item">
                                <div class="breakdown-header">
                                    <span class="breakdown-name"><?php echo htmlspecialchars($browser['browser']); ?></span>
                                    <span class="breakdown-value"><?php echo number_format($browser['views']); ?> (<?php echo round($percentage); ?>%)</span>
                                </div>
                                <div class="breakdown-bar">
                                    <div class="breakdown-fill browser-<?php echo str_replace(' ', '', $browser['browser']); ?>" style="width: <?php echo $percentage; ?>%"></div>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <?php else: ?>
                    <div class="empty-state">
                        <p>No browser data available</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <?php include __DIR__ . '/../includes/partials/admin-footer.php'; ?>

    <script src="<?php echo BASE_URL; ?>/assets/js/admin.js"></script>
</body>
</html>
