<?php
/**
 * Admin - Home Content Manager
 *
 * Allows admins to configure hero media (image/video) and before/after gallery images.
 * Uses existing settings table via includes/settings.php.
 */

define('LJ_LAWN_SERVICE', true);

require_once __DIR__ . '/../includes/headers.php';
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/settings.php';

init_session();
require_admin();

$message = '';
$error = '';

// Default values
$defaults = [
    'hero_media_type' => 'image',
    'hero_image_url' => BASE_URL . '/assets/images/hero-lawn.jpg',
    'hero_video_url' => '',
    'gallery_1_image' => BASE_URL . '/assets/images/before-after-lawn-1.jpg',
    'gallery_1_caption' => 'Full yard refresh',
    'gallery_2_image' => BASE_URL . '/assets/images/before-after-aeration-1.jpg',
    'gallery_2_caption' => 'Backyard transformation',
    'gallery_3_image' => BASE_URL . '/assets/images/before-after-fertilization-1.jpg',
    'gallery_3_caption' => 'Thicker, greener turf',
    'gallery_4_image' => BASE_URL . '/assets/images/before-after-weed-control-1.jpg',
    'gallery_4_caption' => 'Weed-free lawn',
];

$settings = get_settings(array_keys($defaults), $defaults);

// Upload helper
function handle_upload($field, $allowed_mime, $prefix) {
    if (!isset($_FILES[$field]) || $_FILES[$field]['error'] !== UPLOAD_ERR_OK) {
        return null;
    }

    $tmp_name = $_FILES[$field]['tmp_name'];
    $mime = mime_content_type($tmp_name);
    if (!in_array($mime, $allowed_mime, true)) {
        return null;
    }

    $ext_map = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/gif' => 'gif',
        'video/mp4' => 'mp4',
        'video/webm' => 'webm',
        'video/ogg' => 'ogv',
    ];

    $ext = $ext_map[$mime] ?? 'bin';
    $upload_dir = __DIR__ . '/../assets/uploads/home';
    if (!is_dir($upload_dir)) {
        @mkdir($upload_dir, 0755, true);
    }

    $filename = $prefix . '-' . uniqid('', true) . '.' . $ext;
    $dest_path = $upload_dir . '/' . $filename;

    if (move_uploaded_file($tmp_name, $dest_path)) {
        return BASE_URL . '/assets/uploads/home/' . $filename;
    }

    return null;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid CSRF token. Please refresh and try again.';
    } else {
        $hero_media_type = sanitize_string($_POST['hero_media_type'] ?? 'image');
        $hero_image_url = $settings['hero_image_url'];
        $hero_video_url = $settings['hero_video_url'];

        $remove_hero_image = isset($_POST['remove_hero_image']) && $_POST['remove_hero_image'] === '1';
        $uploaded_hero_image = handle_upload('hero_image_file', ['image/jpeg', 'image/png', 'image/webp', 'image/gif'], 'hero-image');
        if ($uploaded_hero_image) {
            delete_file_if_local($hero_image_url);
            $hero_image_url = $uploaded_hero_image;
        } elseif ($remove_hero_image) {
            delete_file_if_local($hero_image_url);
            $hero_image_url = $defaults['hero_image_url'];
        } else {
            $hero_image_url = sanitize_string($_POST['hero_image_url'] ?? $hero_image_url);
        }

        $uploaded_hero_video = handle_upload('hero_video_file', ['video/mp4', 'video/webm', 'video/ogg'], 'hero-video');
        if ($uploaded_hero_video) {
            delete_file_if_local($hero_video_url);
            $hero_video_url = $uploaded_hero_video;
        } else {
            $hero_video_url = sanitize_string($_POST['hero_video_url'] ?? $hero_video_url);
        }

        $settings_to_save = [
            'hero_media_type' => $hero_media_type,
            'hero_image_url' => $hero_image_url,
            'hero_video_url' => $hero_video_url,
        ];

        // Gallery uploads
        for ($i = 1; $i <= 4; $i++) {
            $image_key = "gallery_{$i}_image";
            $caption_key = "gallery_{$i}_caption";
            $current_image = $settings[$image_key] ?? $defaults[$image_key];
            $caption = sanitize_string($_POST[$caption_key] ?? $defaults[$caption_key]);
            $remove_flag = isset($_POST["remove_gallery_{$i}"]) && $_POST["remove_gallery_{$i}"] === '1';

            $upload = handle_upload("gallery_{$i}_file", ['image/jpeg', 'image/png', 'image/webp', 'image/gif'], "gallery-{$i}");
            if ($upload) {
                delete_file_if_local($current_image);
            } elseif ($remove_flag) {
                delete_file_if_local($current_image);
            }

            if ($upload) {
                $settings_to_save[$image_key] = $upload;
            } elseif ($remove_flag) {
                $settings_to_save[$image_key] = $defaults[$image_key];
            } else {
                $settings_to_save[$image_key] = $current_image;
            }
            $settings_to_save[$caption_key] = $caption;
        }

        foreach ($settings_to_save as $key => $value) {
            set_setting($key, $value);
        }

        $settings = get_settings(array_keys($defaults), $defaults);
        $message = 'Homepage content updated successfully.';
    }
}

// Cleanup helper for replacing images
function delete_file_if_local($url) {
    if (!$url) return;
    if (strpos($url, BASE_URL . '/assets/uploads/home/') === 0) {
        $path = __DIR__ . '/../' . str_replace(BASE_URL . '/', '', $url);
        if (is_file($path)) {
            @unlink($path);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Home Content</title>
    <link rel="stylesheet" href="/assets/vendor/bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/main.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/admin-panel.css">
    <style>
        .home-content-page .admin-main { padding-top: var(--space-sm); }
        .home-content-page .admin-content { margin-top: 0; }
        .home-content-page .admin-page { margin-top: 0; }
        .upload-preview img {
            max-width: 220px;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            margin-top: 8px;
            display: block;
        }
        .upload-preview small {
            display: block;
            margin-top: 4px;
            color: var(--color-medium-gray);
        }
    </style>
</head>
<body class="home-content-page">
<?php include __DIR__ . '/../includes/partials/admin-header.php'; ?>

<main class="admin-main">
    <div class="admin-content">
        <div class="admin-page">
            <div class="admin-page-header">
                <div>
                    <h1>Homepage Content</h1>
                    <p class="admin-page-subtitle">Update hero media and the before/after gallery for the public homepage</p>
                </div>
            </div>

            <?php include __DIR__ . '/../includes/partials/flash-messages.php'; ?>
            <?php if ($message): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="post" class="admin-form" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?php echo get_csrf_token(); ?>">

                <section class="admin-section">
                    <div class="section-header">
                        <div>
                            <h2>Hero Media</h2>
                            <p class="section-subtitle">Control the homepage hero image or video</p>
                        </div>
                    </div>
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="hero_media_type">Media Type</label>
                            <select name="hero_media_type" id="hero_media_type" class="form-select">
                                <option value="image" <?php echo ($settings['hero_media_type'] === 'image') ? 'selected' : ''; ?>>Image</option>
                                <option value="video" <?php echo ($settings['hero_media_type'] === 'video') ? 'selected' : ''; ?>>Video</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="hero_image_url">Hero Image URL (also used as video poster)</label>
                            <input type="file" class="form-control" name="hero_image_file" id="hero_image_file" accept="image/*">
                            <div class="upload-preview">
                                <small class="text-muted">Current:</small>
                                <img id="hero_image_preview" src="<?php echo htmlspecialchars($settings['hero_image_url']); ?>" alt="Hero image preview">
                                <button type="button" class="btn btn-link text-danger p-0 mt-1" id="hero_image_remove_btn">Remove image</button>
                            </div>
                            <input type="hidden" name="hero_image_url" id="hero_image_url" data-default="<?php echo htmlspecialchars($defaults['hero_image_url']); ?>" value="<?php echo htmlspecialchars($settings['hero_image_url']); ?>">
                            <input type="hidden" name="remove_hero_image" id="remove_hero_image" value="0">
                        </div>
                        <div class="form-group">
                            <label for="hero_video_url">Hero Video URL (MP4 or hosted link)</label>
                            <input type="file" class="form-control" name="hero_video_file" id="hero_video_file" accept="video/mp4,video/webm,video/ogg">
                            <small class="text-muted">Current: <?php echo htmlspecialchars($settings['hero_video_url'] ?: 'None'); ?></small>
                            <input type="hidden" name="hero_video_url" value="<?php echo htmlspecialchars($settings['hero_video_url']); ?>">
                        </div>
                    </div>
                </section>

                <section class="admin-section">
                    <div class="section-header">
                        <div>
                            <h2>Before/After Gallery (4 slots)</h2>
                            <p class="section-subtitle">Add up to four transformation images with captions</p>
                        </div>
                    </div>
                    <div class="gallery-grid">
                    <?php for ($i = 1; $i <= 4; $i++): ?>
                        <div class="admin-card">
                            <div class="form-group">
                                <label for="gallery_<?php echo $i; ?>_image">Image URL (Slot <?php echo $i; ?>)</label>
                                <input type="file" class="form-control" name="gallery_<?php echo $i; ?>_file" id="gallery_<?php echo $i; ?>_file" accept="image/*">
                                <div class="upload-preview">
                                    <small class="text-muted d-block mt-1">Current:</small>
                                    <img id="gallery_<?php echo $i; ?>_preview" src="<?php echo htmlspecialchars($settings["gallery_{$i}_image"]); ?>" alt="Gallery slot <?php echo $i; ?> preview">
                                    <button type="button" class="btn btn-link text-danger p-0 mt-1" id="gallery_<?php echo $i; ?>_remove_btn">Remove image</button>
                                </div>
                                <input type="hidden" name="gallery_<?php echo $i; ?>_image" id="gallery_<?php echo $i; ?>_image" data-default="<?php echo htmlspecialchars($defaults["gallery_{$i}_image"]); ?>" value="<?php echo htmlspecialchars($settings["gallery_{$i}_image"]); ?>">
                                <input type="hidden" name="remove_gallery_<?php echo $i; ?>" id="remove_gallery_<?php echo $i; ?>" value="0">
                            </div>
                            <div class="form-group">
                                <label for="gallery_<?php echo $i; ?>_caption">Caption (Slot <?php echo $i; ?>)</label>
                                <input type="text" class="form-control" name="gallery_<?php echo $i; ?>_caption" id="gallery_<?php echo $i; ?>_caption"
                                       value="<?php echo htmlspecialchars($settings["gallery_{$i}_caption"]); ?>">
                            </div>
                        </div>
                    <?php endfor; ?>
                    </div>
                </section>

                <div class="admin-actions">
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</main>

<script src="/assets/vendor/bootstrap/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    function bindPreview(inputId, imgId) {
        const input = document.getElementById(inputId);
        const img = document.getElementById(imgId);
        if (!input || !img) return;
        input.addEventListener('change', function(e) {
            const file = e.target.files && e.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = function(evt) {
                img.src = evt.target.result;
                img.style.display = 'block';
            };
            reader.readAsDataURL(file);
        });
    }

    bindPreview('hero_image_file', 'hero_image_preview');
    for (let i = 1; i <= 4; i++) {
        bindPreview(`gallery_${i}_file`, `gallery_${i}_preview`);
    }

    function bindRemove(btnId, hiddenId, previewId, fileId, flagId) {
        const btn = document.getElementById(btnId);
        const hidden = document.getElementById(hiddenId);
        const preview = document.getElementById(previewId);
        const fileInput = document.getElementById(fileId);
        const flag = document.getElementById(flagId);
        if (!btn || !hidden || !preview || !fileInput || !flag) return;

        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const fallback = hidden.dataset.default || '';
            hidden.value = fallback;
            preview.src = '';
            preview.style.display = 'none';
            fileInput.value = '';
            flag.value = '1';
        });
    }

    bindRemove('hero_image_remove_btn', 'hero_image_url', 'hero_image_preview', 'hero_image_file', 'remove_hero_image');
    for (let i = 1; i <= 4; i++) {
        bindRemove(`gallery_${i}_remove_btn`, `gallery_${i}_image`, `gallery_${i}_preview`, `gallery_${i}_file`, `remove_gallery_${i}`);
    }
});
</script>
</body>
</html>
