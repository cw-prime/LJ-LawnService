<?php
/**
 * Admin - Flexible Content Manager
 *
 * Shared controller for page content (About, Services, Contact).
 * Expects the following variables to be set by the including file:
 * - $content_page_key (string): page identifier, e.g., 'about'
 * - $content_page_label (string): human-readable label
 */

if (!defined('LJ_LAWN_SERVICE')) {
    define('LJ_LAWN_SERVICE', true);
}

if (!isset($content_page_key) || !isset($content_page_label)) {
    exit('Content page key/label are required.');
}

require_once __DIR__ . '/../includes/headers.php';
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/content.php';

init_session();
require_admin();

$admin_user = get_current_user_data();
$admin_user_id = $admin_user['id'] ?? null;

$allowed_section_types = [
    'hero' => 'Hero',
    'rich_text' => 'Rich Text',
    'list' => 'Bullet List',
    'timeline_item' => 'Timeline Item',
    'faq' => 'FAQ',
    'service_card' => 'Service Card',
    'team_member' => 'Team Member',
    'contact_info' => 'Contact Info',
    'cta' => 'CTA'
];

/**
 * Build payload array for a given section type from request data.
 */
function build_section_payload($section_type, $request) {
    $payload = [];

    switch ($section_type) {
        case 'hero':
            $payload = [
                'headline' => sanitize_string($request['headline'] ?? ''),
                'subheadline' => sanitize_string($request['subheadline'] ?? ''),
                'background_image' => sanitize_string($request['background_image'] ?? ''),
                'cta_text' => sanitize_string($request['cta_text'] ?? ''),
                'cta_url' => sanitize_string($request['cta_url'] ?? ''),
                'secondary_cta_text' => sanitize_string($request['secondary_cta_text'] ?? ''),
                'secondary_cta_url' => sanitize_string($request['secondary_cta_url'] ?? '')
            ];
            break;
        case 'rich_text':
            $payload = [
                'heading' => sanitize_string($request['heading'] ?? ''),
                'body' => trim($request['body'] ?? '')
            ];
            break;
        case 'list':
            $items_raw = isset($request['items']) ? explode("\n", $request['items']) : [];
            $items = array_values(array_filter(array_map('trim', $items_raw), fn($item) => $item !== ''));
            $payload = [
                'heading' => sanitize_string($request['heading'] ?? ''),
                'items' => $items
            ];
            break;
        case 'timeline_item':
            $payload = [
                'year' => sanitize_string($request['year'] ?? ''),
                'heading' => sanitize_string($request['heading'] ?? ''),
                'description' => trim($request['description'] ?? '')
            ];
            break;
        case 'faq':
            $payload = [
                'question' => sanitize_string($request['question'] ?? ''),
                'answer' => trim($request['answer'] ?? '')
            ];
            break;
        case 'service_card':
            $items_raw = isset($request['items']) ? explode("\n", $request['items']) : [];
            $items = array_values(array_filter(array_map('trim', $items_raw), fn($item) => $item !== ''));
            $payload = [
                'name' => sanitize_string($request['name'] ?? ''),
                'tagline' => sanitize_string($request['tagline'] ?? ''),
                'price' => sanitize_string($request['price'] ?? ''),
                'cta_url' => sanitize_string($request['cta_url'] ?? ''),
                'media_url' => sanitize_string($request['media_url'] ?? ''),
                'items' => $items
            ];
            break;
        case 'team_member':
            $payload = [
                'name' => sanitize_string($request['name'] ?? ''),
                'role' => sanitize_string($request['role'] ?? ''),
                'bio' => trim($request['bio'] ?? ''),
                'photo_url' => sanitize_string($request['photo_url'] ?? '')
            ];
            break;
        case 'contact_info':
            $hours_raw = isset($request['hours']) ? explode("\n", $request['hours']) : [];
            $hours = array_values(array_filter(array_map('trim', $hours_raw), fn($item) => $item !== ''));
            $payload = [
                'phone' => sanitize_string($request['phone'] ?? ''),
                'email' => sanitize_string($request['email'] ?? ''),
                'address' => sanitize_string($request['address'] ?? ''),
                'hours' => $hours
            ];
            break;
        case 'cta':
            $payload = [
                'heading' => sanitize_string($request['heading'] ?? ''),
                'subheading' => sanitize_string($request['subheading'] ?? ''),
                'primary_text' => sanitize_string($request['primary_text'] ?? ''),
                'primary_url' => sanitize_string($request['primary_url'] ?? ''),
                'secondary_text' => sanitize_string($request['secondary_text'] ?? ''),
                'secondary_url' => sanitize_string($request['secondary_url'] ?? '')
            ];
            break;
        default:
            $payload = [];
    }

    return $payload;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        set_flash_message('Invalid CSRF token. Please refresh and try again.', 'error');
        header('Location: ' . $_SERVER['REQUEST_URI']);
        exit;
    }

    $action = $_POST['action'] ?? '';

    if ($action === 'create') {
        $section_type = $_POST['section_type'] ?? '';
        if (!array_key_exists($section_type, $allowed_section_types)) {
            set_flash_message('Invalid section type.', 'error');
            header('Location: ' . $_SERVER['REQUEST_URI']);
            exit;
        }

        $title = sanitize_string($_POST['title'] ?? '');
        $status = normalize_section_status($_POST['status'] ?? 'draft');
        $display_order = sanitize_int($_POST['display_order'] ?? 0);
        $payload = build_section_payload($section_type, $_POST);

        create_page_section([
            'page' => $content_page_key,
            'section_type' => $section_type,
            'title' => $title,
            'payload' => $payload,
            'status' => $status,
            'display_order' => $display_order,
            'updated_by' => $admin_user_id
        ]);

        set_flash_message('Section added.', 'success');
        header('Location: ' . $_SERVER['REQUEST_URI']);
        exit;
    }

    if ($action === 'update') {
        $section_id = sanitize_int($_POST['section_id'] ?? 0);
        $section = get_page_section($section_id);
        if (!$section || $section['page'] !== $content_page_key) {
            set_flash_message('Section not found.', 'error');
            header('Location: ' . $_SERVER['REQUEST_URI']);
            exit;
        }

        $section_type = $section['section_type'];
        $title = sanitize_string($_POST['title'] ?? '');
        $status = normalize_section_status($_POST['status'] ?? 'draft');
        $display_order = sanitize_int($_POST['display_order'] ?? 0);
        $payload = build_section_payload($section_type, $_POST);

        update_page_section($section_id, [
            'title' => $title,
            'payload' => $payload,
            'status' => $status,
            'display_order' => $display_order,
            'updated_by' => $admin_user_id
        ]);

        set_flash_message('Section updated.', 'success');
        header('Location: ' . $_SERVER['REQUEST_URI']);
        exit;
    }

    if ($action === 'delete') {
        $section_id = sanitize_int($_POST['section_id'] ?? 0);
        $section = get_page_section($section_id);
        if ($section && $section['page'] === $content_page_key) {
            delete_page_section($section_id);
            set_flash_message('Section deleted.', 'success');
        } else {
            set_flash_message('Section not found.', 'error');
        }

        header('Location: ' . $_SERVER['REQUEST_URI']);
        exit;
    }
}

$sections = get_page_sections($content_page_key, null);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($content_page_label); ?> - Content Manager</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/vendor/bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/main.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/admin-panel.css">
    <style>
        .content-section-card {
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 16px;
            margin-bottom: 14px;
            background: #fff;
        }
        .content-section-card h3 {
            margin: 0 0 4px;
        }
        .content-section-card .meta {
            font-size: 13px;
            color: #6b7280;
            margin-bottom: 8px;
        }
        .content-form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 12px;
        }
        .payload-preview {
            font-size: 13px;
            color: #374151;
            background: #f9fafb;
            padding: 10px;
            border-radius: 8px;
            border: 1px dashed #e5e7eb;
            max-height: 160px;
            overflow: auto;
            white-space: pre-wrap;
        }
    </style>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/redesign/portal.css?v=arch">
</head>
<body>
<?php include __DIR__ . '/../includes/partials/admin-header.php'; ?>

<div class="admin-page">
    <div class="page-header">
        <h1><?php echo htmlspecialchars($content_page_label); ?></h1>
        <p class="page-subtitle">Add, reorder, and publish sections for the <?php echo htmlspecialchars($content_page_label); ?>.</p>
    </div>

    <?php include __DIR__ . '/../includes/partials/flash-messages.php'; ?>

    <section class="admin-section">
        <div class="section-header">
            <h2>Add Section</h2>
        </div>
        <form method="POST" class="admin-form">
            <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
            <input type="hidden" name="action" value="create">

            <div class="content-form-grid">
                <div class="mb-3">
                    <label class="form-label">Section Type</label>
                    <select name="section_type" class="form-select" required>
                        <?php foreach ($allowed_section_types as $value => $label): ?>
                            <option value="<?php echo $value; ?>"><?php echo $label; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Title (optional)</label>
                    <input type="text" name="title" class="form-control" maxlength="255" placeholder="Internal title">
                </div>
                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="draft">Draft</option>
                        <option value="published">Published</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Display Order</label>
                    <input type="number" name="display_order" class="form-control" value="0">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Heading</label>
                <input type="text" name="heading" class="form-control" placeholder="Hero headline / section heading">
            </div>
            <div class="mb-3">
                <label class="form-label">Subheading / Tagline</label>
                <input type="text" name="subheadline" class="form-control" placeholder="Optional subheadline">
            </div>
            <div class="mb-3">
                <label class="form-label">Body / Answer</label>
                <textarea name="body" class="form-control" rows="3" placeholder="Paragraph or answer text"></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">List Items (one per line)</label>
                <textarea name="items" class="form-control" rows="3" placeholder="Item one&#10;Item two&#10;Item three"></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Media URL (image/video)</label>
                <input type="text" name="media_url" class="form-control" placeholder="https://... or /assets/uploads/...">
            </div>
            <div class="content-form-grid">
                <div class="mb-3">
                    <label class="form-label">CTA Text</label>
                    <input type="text" name="cta_text" class="form-control" placeholder="Primary CTA label">
                </div>
                <div class="mb-3">
                    <label class="form-label">CTA URL</label>
                    <input type="text" name="cta_url" class="form-control" placeholder="/contact.php">
                </div>
                <div class="mb-3">
                    <label class="form-label">Secondary CTA Text</label>
                    <input type="text" name="secondary_cta_text" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Secondary CTA URL</label>
                    <input type="text" name="secondary_cta_url" class="form-control">
                </div>
            </div>

            <!-- Specialized fields -->
            <div class="content-form-grid">
                <div class="mb-3">
                    <label class="form-label">Year (timeline)</label>
                    <input type="text" name="year" class="form-control" placeholder="2013">
                </div>
                <div class="mb-3">
                    <label class="form-label">Price (service)</label>
                    <input type="text" name="price" class="form-control" placeholder="Starting at $50">
                </div>
                <div class="mb-3">
                    <label class="form-label">Name (team/service)</label>
                    <input type="text" name="name" class="form-control" placeholder="Team member or service name">
                </div>
                <div class="mb-3">
                    <label class="form-label">Role / Tagline</label>
                    <input type="text" name="tagline" class="form-control" placeholder="Role or short line">
                </div>
            </div>

            <div class="content-form-grid">
                <div class="mb-3">
                    <label class="form-label">Phone (contact)</label>
                    <input type="text" name="phone" class="form-control" placeholder="314-258-3229">
                </div>
                <div class="mb-3">
                    <label class="form-label">Email (contact)</label>
                    <input type="email" name="email" class="form-control" placeholder="info@example.com">
                </div>
                <div class="mb-3">
                    <label class="form-label">Address (contact)</label>
                    <input type="text" name="address" class="form-control" placeholder="123 Main St, City, ST">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Hours (contact, one per line)</label>
                <textarea name="hours" class="form-control" rows="2" placeholder="Mon-Fri: 7am-7pm&#10;Sat: 8am-4pm"></textarea>
            </div>

            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-primary">Add Section</button>
            </div>
        </form>
    </section>

    <section class="admin-section">
        <div class="section-header">
            <h2>Existing Sections</h2>
            <p class="text-muted mb-0">Edit, publish, or remove sections. Higher display order appears first.</p>
        </div>

        <?php if (empty($sections)): ?>
            <div class="empty-state">
                <p>No sections yet. Add your first section above.</p>
            </div>
        <?php else: ?>
            <?php foreach ($sections as $section): ?>
                <?php $payload = decode_section_payload($section['payload']); ?>
                <div class="content-section-card">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h3><?php echo htmlspecialchars($section['title'] ?: ($allowed_section_types[$section['section_type']] ?? $section['section_type'])); ?></h3>
                            <div class="meta">
                                Type: <?php echo htmlspecialchars($allowed_section_types[$section['section_type']] ?? $section['section_type']); ?> |
                                Status: <?php echo htmlspecialchars(ucfirst($section['status'])); ?> |
                                Order: <?php echo (int) $section['display_order']; ?>
                            </div>
                        </div>
                        <form method="POST" onsubmit="return confirm('Delete this section?');">
                            <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="section_id" value="<?php echo $section['id']; ?>">
                            <button type="submit" class="btn btn-link text-danger">Delete</button>
                        </form>
                    </div>

                    <div class="payload-preview"><?php echo htmlspecialchars(json_encode($payload, JSON_PRETTY_PRINT)); ?></div>

                    <details class="mt-3">
                        <summary>Edit Section</summary>
                        <form method="POST" class="mt-3">
                            <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                            <input type="hidden" name="action" value="update">
                            <input type="hidden" name="section_id" value="<?php echo $section['id']; ?>">

                            <div class="content-form-grid">
                                <div class="mb-3">
                                    <label class="form-label">Title (optional)</label>
                                    <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($section['title']); ?>">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Status</label>
                                    <select name="status" class="form-select">
                                        <option value="draft" <?php echo $section['status'] === 'draft' ? 'selected' : ''; ?>>Draft</option>
                                        <option value="published" <?php echo $section['status'] === 'published' ? 'selected' : ''; ?>>Published</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Display Order</label>
                                    <input type="number" name="display_order" class="form-control" value="<?php echo (int) $section['display_order']; ?>">
                                </div>
                            </div>

                            <?php include __DIR__ . '/partials/content-edit-fields.php'; ?>

                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-secondary">Save Changes</button>
                            </div>
                        </form>
                    </details>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>
</div>
</body>
</html>
