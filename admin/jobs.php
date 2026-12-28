<?php
define('LJ_LAWN_SERVICE', true);

require_once __DIR__ . '/../includes/headers.php';
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';

init_session();
require_admin();

// Ensure table exists without requiring CREATE privileges if already installed.
try {
    fetch_one("SELECT 1 FROM job_applications LIMIT 1", []);
} catch (Exception $e) {
    execute_update("CREATE TABLE job_applications (
        id INT AUTO_INCREMENT PRIMARY KEY,
        full_name VARCHAR(180) NOT NULL,
        email VARCHAR(180) NOT NULL,
        phone VARCHAR(50) NOT NULL,
        role VARCHAR(120) NOT NULL,
        availability VARCHAR(120) DEFAULT NULL,
        experience TEXT,
        resume_url TEXT,
        status ENUM('new','contacted','interviewed','hired','archived') DEFAULT 'new',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
}

$status_filter = $_GET['status'] ?? 'active';
$status_filter = in_array($status_filter, ['all','active','new','contacted','interviewed','hired','archived']) ? $status_filter : 'active';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'update_status') {
        verify_csrf_token($_POST['csrf_token']);
        $id = sanitize_int($_POST['id'] ?? 0);
        $new_status = $_POST['status'] ?? 'new';
        if ($id && in_array($new_status, ['new','contacted','interviewed','hired','archived'])) {
            execute_update("UPDATE job_applications SET status = ? WHERE id = ?", [$new_status, $id]);
            set_flash_message('Status updated.','success');
        }
        header('Location: /admin/jobs.php' . ($_GET['status'] ?? '' ? '?status=' . urlencode($_GET['status'] ?? 'active') : ''));
        exit;
    } elseif ($action === 'archive') {
        verify_csrf_token($_POST['csrf_token']);
        $id = sanitize_int($_POST['id'] ?? 0);
        if ($id) {
            execute_update("UPDATE job_applications SET status = 'archived' WHERE id = ?", [$id]);
            set_flash_message('Applicant archived.','success');
        }
        header('Location: /admin/jobs.php' . ($_GET['status'] ?? '' ? '?status=' . urlencode($_GET['status'] ?? 'active') : ''));
        exit;
    }
}

// Pagination parameters
$page = sanitize_int($_GET['page'] ?? 1);
$per_page = 10;
$page = max(1, $page);
$offset = ($page - 1) * $per_page;

// Build WHERE clause
$params = [];
$where = "";
if ($status_filter === 'active') {
    $where = " WHERE status != 'archived'";
} elseif ($status_filter !== 'all') {
    $where = " WHERE status = ?";
    $params[] = $status_filter;
}

// Get total count for pagination
$count_sql = "SELECT COUNT(*) as count FROM job_applications" . $where;
$total_apps = (int)(fetch_one($count_sql, $params)['count'] ?? 0);
$total_pages = (int)max(1, ceil($total_apps / $per_page));

// Bounds check
if ($page > $total_pages) {
    $page = $total_pages;
    $offset = ($page - 1) * $per_page;
}

// Fetch applications with pagination
$sql = "SELECT * FROM job_applications" . $where . " ORDER BY created_at DESC LIMIT ? OFFSET ?";
$params[] = $per_page;
$params[] = $offset;
$apps = fetch_all($sql, $params);

function badge_class($status) {
    switch ($status) {
        case 'new': return 'status-pending';
        case 'contacted': return 'status-confirmed';
        case 'interviewed': return 'status-in-progress';
        case 'hired': return 'status-completed';
        case 'archived': return 'status-inactive';
        default: return 'status-unknown';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Applications - LJ Lawn Service</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/vendor/bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/main.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/admin-panel.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/redesign/portal.css?v=arch">
</head>
<body>
<?php include __DIR__ . '/../includes/partials/admin-header.php'; ?>

<div class="admin-page">
    <div class="page-header">
        <h1>Job Applicants</h1>
    </div>

    <?php include __DIR__ . '/../includes/partials/flash-messages.php'; ?>

    <div class="filters-section">
        <form method="get" class="filters-form">
            <div class="filter-group">
                <label for="status">Status</label>
                <select class="form-select" id="status" name="status">
                    <option value="active" <?php echo $status_filter === 'active' ? 'selected' : ''; ?>>Active (Not Archived)</option>
                    <option value="all" <?php echo $status_filter === 'all' ? 'selected' : ''; ?>>All</option>
                    <option value="new" <?php echo $status_filter === 'new' ? 'selected' : ''; ?>>New</option>
                    <option value="contacted" <?php echo $status_filter === 'contacted' ? 'selected' : ''; ?>>Contacted</option>
                    <option value="interviewed" <?php echo $status_filter === 'interviewed' ? 'selected' : ''; ?>>Interviewed</option>
                    <option value="hired" <?php echo $status_filter === 'hired' ? 'selected' : ''; ?>>Hired</option>
                    <option value="archived" <?php echo $status_filter === 'archived' ? 'selected' : ''; ?>>Archived</option>
                </select>
            </div>
            <div class="filter-group filter-actions">
                <button type="submit" class="btn btn-primary">Apply</button>
            </div>
        </form>
    </div>

    <?php if (empty($apps)): ?>
        <div class="empty-state"><p>No job applications yet.</p></div>
    <?php else: ?>
        <div class="client-grid">
            <?php foreach ($apps as $app): ?>
                <div class="client-card">
                    <div class="client-header">
                        <div class="client-avatar">
                            <?php echo strtoupper(substr($app['full_name'],0,2)); ?>
                        </div>
                        <div class="client-info">
                            <h3><?php echo htmlspecialchars($app['full_name']); ?></h3>
                            <span class="status-badge <?php echo badge_class($app['status']); ?>"><?php echo ucfirst($app['status']); ?></span>
                        </div>
                    </div>
                    <div class="client-details jobs-details">
                        <div class="client-stats">
                            <div class="stat-item">
                                <span class="stat-label">Email:</span>
                                <span class="stat-value small-text"><a href="mailto:<?php echo htmlspecialchars($app['email']); ?>"><?php echo htmlspecialchars($app['email']); ?></a></span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-label">Phone:</span>
                                <span class="stat-value small-text"><a href="tel:<?php echo htmlspecialchars($app['phone']); ?>"><?php echo htmlspecialchars($app['phone']); ?></a></span>
                            </div>
                        </div>
                        <div class="client-stats">
                            <div class="stat-item">
                                <span class="stat-label">Role:</span>
                                <span class="stat-value small-text"><?php echo htmlspecialchars($app['role']); ?></span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-label">Availability:</span>
                                <span class="stat-value small-text"><?php echo htmlspecialchars($app['availability'] ?: 'Not provided'); ?></span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-label">Applied:</span>
                                <span class="stat-value small-text"><?php echo date('M j, Y', strtotime($app['created_at'])); ?></span>
                            </div>
                        </div>
                        <?php if (!empty($app['experience'])): ?>
                            <div class="client-stats" style="margin-top: 1rem;">
                                <div class="stat-item" style="flex-direction: column; align-items: flex-start;">
                                    <span class="stat-label">Notes:</span>
                                    <span class="stat-value small-text" style="margin-top: 0.25rem;"><?php echo nl2br(htmlspecialchars($app['experience'])); ?></span>
                                </div>
                            </div>
                        <?php endif; ?>
                        <?php if (!empty($app['resume_url'])): ?>
                            <div class="client-stats" style="margin-top: 0.5rem;">
                                <div class="stat-item">
                                    <span class="stat-label">Resume:</span>
                                    <span class="stat-value small-text"><a href="<?php echo htmlspecialchars($app['resume_url']); ?>" target="_blank" rel="noopener">View Resume</a></span>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="client-actions" style="gap:10px; align-items:center; display:flex; flex-wrap:wrap;">
                        <form method="post" style="display:flex; gap:10px; align-items:center; flex:1;">
                            <input type="hidden" name="csrf_token" value="<?php echo get_csrf_token(); ?>">
                            <input type="hidden" name="action" value="update_status">
                            <input type="hidden" name="id" value="<?php echo $app['id']; ?>">
                            <label for="status_<?php echo $app['id']; ?>" class="stat-label" style="margin:0;">Update:</label>
                            <select class="form-select" name="status" id="status_<?php echo $app['id']; ?>" style="width: 180px;">
                                <option value="new" <?php echo $app['status']==='new'?'selected':''; ?>>New</option>
                                <option value="contacted" <?php echo $app['status']==='contacted'?'selected':''; ?>>Contacted</option>
                                <option value="interviewed" <?php echo $app['status']==='interviewed'?'selected':''; ?>>Interviewed</option>
                                <option value="hired" <?php echo $app['status']==='hired'?'selected':''; ?>>Hired</option>
                                <option value="archived" <?php echo $app['status']==='archived'?'selected':''; ?>>Archived</option>
                            </select>
                            <button type="submit" class="btn btn-sm btn-primary">Save</button>
                        </form>
                        <?php if ($app['status'] !== 'archived'): ?>
                        <form method="post" style="display:inline;">
                            <input type="hidden" name="csrf_token" value="<?php echo get_csrf_token(); ?>">
                            <input type="hidden" name="action" value="archive">
                            <input type="hidden" name="id" value="<?php echo $app['id']; ?>">
                            <button type="submit" class="btn btn-sm btn-secondary" onclick="return confirm('Archive this applicant?');" title="Archive this applicant">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align: middle;">
                                    <path d="M3 6h18M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2m3 0v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6h14Z"/>
                                </svg>
                                Archive
                            </button>
                        </form>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Pagination -->
        <?php if ($total_apps > $per_page): ?>
            <nav aria-label="Job applications pagination" class="pagination-wrapper" style="margin-top: 2rem;">
                <ul class="pagination">
                    <li class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
                        <a class="page-link" href="<?php echo $page > 1 ? '?page=' . ($page - 1) . '&status=' . urlencode($status_filter) : '#'; ?>" aria-label="Previous">
                            <span aria-hidden="true">&laquo;</span>
                        </a>
                    </li>

                    <?php
                    // Show page numbers with ellipsis for large page counts
                    if ($total_pages <= 7) {
                        // Show all pages
                        for ($i = 1; $i <= $total_pages; $i++) {
                            $active = $i === $page ? 'active' : '';
                            echo '<li class="page-item ' . $active . '"><a class="page-link" href="?page=' . $i . '&status=' . urlencode($status_filter) . '">' . $i . '</a></li>';
                        }
                    } else {
                        // Show first page
                        echo '<li class="page-item"><a class="page-link" href="?page=1&status=' . urlencode($status_filter) . '">1</a></li>';
                        if ($page > 3) {
                            echo '<li class="page-item disabled"><span class="page-link">…</span></li>';
                        }

                        // Show pages around current page
                        for ($i = max(2, $page - 1); $i <= min($total_pages - 1, $page + 1); $i++) {
                            $active = $i === $page ? 'active' : '';
                            echo '<li class="page-item ' . $active . '"><a class="page-link" href="?page=' . $i . '&status=' . urlencode($status_filter) . '">' . $i . '</a></li>';
                        }

                        // Show last page
                        if ($page < $total_pages - 2) {
                            echo '<li class="page-item disabled"><span class="page-link">…</span></li>';
                        }
                        echo '<li class="page-item"><a class="page-link" href="?page=' . $total_pages . '&status=' . urlencode($status_filter) . '">' . $total_pages . '</a></li>';
                    }
                    ?>

                    <li class="page-item <?php echo $page >= $total_pages ? 'disabled' : ''; ?>">
                        <a class="page-link" href="<?php echo $page < $total_pages ? '?page=' . ($page + 1) . '&status=' . urlencode($status_filter) : '#'; ?>" aria-label="Next">
                            <span aria-hidden="true">&raquo;</span>
                        </a>
                    </li>
                </ul>
                <div class="pagination-info">
                    Showing <?php echo min($offset + 1, $total_apps); ?>-<?php echo min($offset + $per_page, $total_apps); ?> of <?php echo $total_apps; ?> applications
                </div>
            </nav>
        <?php endif; ?>
    <?php endif; ?>
</div>

<script src="<?php echo BASE_URL; ?>/assets/vendor/bootstrap/bootstrap.bundle.min.js"></script>
<script src="<?php echo BASE_URL; ?>/assets/js/admin.js"></script>
</body>
</html>
