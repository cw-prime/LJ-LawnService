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

// Ensure table exists
execute_update("CREATE TABLE IF NOT EXISTS job_applications (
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

$status_filter = $_GET['status'] ?? 'all';
$status_filter = in_array($status_filter, ['all','new','contacted','interviewed','hired','archived']) ? $status_filter : 'all';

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
        header('Location: /admin/jobs.php');
        exit;
    }
}

$params = [];
$sql = "SELECT * FROM job_applications";
if ($status_filter !== 'all') {
    $sql .= " WHERE status = ?";
    $params[] = $status_filter;
}
$sql .= " ORDER BY created_at DESC";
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
    <link rel="stylesheet" href="/assets/vendor/bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="/assets/css/main.css">
    <link rel="stylesheet" href="/assets/css/admin-panel.css">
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
                        <div class="client-contact">
                            <p><strong>Email:</strong> <a href="mailto:<?php echo htmlspecialchars($app['email']); ?>"><?php echo htmlspecialchars($app['email']); ?></a></p>
                            <p><strong>Phone:</strong> <a href="tel:<?php echo htmlspecialchars($app['phone']); ?>"><?php echo htmlspecialchars($app['phone']); ?></a></p>
                        </div>
                        <div class="client-stats">
                            <div class="stat-item"><span class="stat-label">Role:</span><span class="stat-value small-text"><?php echo htmlspecialchars($app['role']); ?></span></div>
                            <div class="stat-item"><span class="stat-label">Availability:</span><span class="stat-value small-text"><?php echo htmlspecialchars($app['availability'] ?: 'Not provided'); ?></span></div>
                            <div class="stat-item"><span class="stat-label">Applied:</span><span class="stat-value small-text"><?php echo date('M j, Y', strtotime($app['created_at'])); ?></span></div>
                        </div>
                        <?php if (!empty($app['experience'])): ?>
                            <p class="small-text"><strong>Notes:</strong> <?php echo nl2br(htmlspecialchars($app['experience'])); ?></p>
                        <?php endif; ?>
                        <?php if (!empty($app['resume_url'])): ?>
                            <p class="small-text"><strong>Resume:</strong> <a href="<?php echo htmlspecialchars($app['resume_url']); ?>" target="_blank" rel="noopener">View</a></p>
                        <?php endif; ?>
                    </div>
                    <form method="post" class="client-actions" style="gap:10px; align-items:center;">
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
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<script src="/assets/vendor/bootstrap/bootstrap.bundle.min.js"></script>
<script src="/assets/js/admin.js"></script>
</body>
</html>
