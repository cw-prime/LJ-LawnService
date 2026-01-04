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
    $upload_dir = __DIR__ . '/../public/assets/uploads/home';
    if (!is_dir($upload_dir)) {
        @mkdir($upload_dir, 0755, true);
    }

    $filename = $prefix . '-' . uniqid('', true) . '.' . $ext;
    $dest_path = $upload_dir . '/' . $filename;

    if (move_uploaded_file($tmp_name, $dest_path)) {
        // Store as root-relative URL to avoid host/CSP mismatches (localhost vs 127.0.0.1)
        return '/assets/uploads/home/' . $filename;
    }

    return null;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle oversized request (e.g., video too large) before CSRF check
    if (empty($_POST) && $_SERVER['CONTENT_LENGTH'] > 0) {
        $error = 'Upload too large. Please choose a smaller file or increase upload limits.';
    } elseif (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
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

        if (isset($_FILES['hero_image_file']) && $_FILES['hero_image_file']['error'] === UPLOAD_ERR_INI_SIZE) {
            $error = 'Hero image file is too large. Please upload a smaller file.';
        }

        $remove_hero_video = isset($_POST['remove_hero_video']) && $_POST['remove_hero_video'] === '1';
        $uploaded_hero_video = handle_upload('hero_video_file', ['video/mp4', 'video/webm', 'video/ogg'], 'hero-video');
        if ($uploaded_hero_video) {
            delete_file_if_local($hero_video_url);
            $hero_video_url = $uploaded_hero_video;
        } elseif ($remove_hero_video) {
            delete_file_if_local($hero_video_url);
            $hero_video_url = '';
        } else {
            $hero_video_url = sanitize_string($_POST['hero_video_url'] ?? $hero_video_url);
        }
        if (isset($_FILES['hero_video_file']) && $_FILES['hero_video_file']['error'] === UPLOAD_ERR_INI_SIZE) {
            $error = 'Hero video file is too large. Please upload a smaller file.';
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

    // Support both absolute (BASE_URL + path) and root-relative (/assets/uploads/home/...) URLs
    $is_local_abs = strpos($url, BASE_URL . '/assets/uploads/home/') === 0;
    $is_local_rel = strpos($url, '/assets/uploads/home/') === 0;

    if ($is_local_abs || $is_local_rel) {
        if ($is_local_abs) {
            $relative = '/' . ltrim(str_replace(BASE_URL, '', $url), '/');
        } else {
            $relative = $url;
        }
        $path = __DIR__ . '/../public' . $relative;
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
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/vendor/bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/main.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/admin-panel.css">
    <style>
        .home-content-page .admin-main { padding-top: var(--space-sm); }
        .home-content-page .admin-content { margin-top: 0; padding-top: var(--space-sm); }
        .home-content-page .admin-page { margin-top: 0; }
        .home-content-page .admin-page-header { margin-bottom: var(--space-md); }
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

                        <!-- Image Upload (shown when Image is selected) -->
                        <div class="form-group" id="hero_image_section" style="<?php echo ($settings['hero_media_type'] === 'video') ? 'display: none;' : ''; ?>">
                            <label for="hero_image_file">Upload Hero Image</label>
                            <input type="file" class="form-control" name="hero_image_file" id="hero_image_file" accept="image/*">
                            <small class="text-muted d-block mt-1">Recommended: 1920x1080 or larger, JPG/PNG/WebP</small>
                            <div class="upload-preview">
                                <small class="text-muted">Current:</small>
                                <img id="hero_image_preview" src="<?php echo htmlspecialchars($settings['hero_image_url']); ?>" alt="Hero image preview">
                                <button type="button" class="btn btn-link text-danger p-0 mt-1" id="hero_image_remove_btn">Remove image</button>
                            </div>
                            <input type="hidden" name="hero_image_url" id="hero_image_url" data-default="<?php echo htmlspecialchars($defaults['hero_image_url']); ?>" value="<?php echo htmlspecialchars($settings['hero_image_url']); ?>">
                            <input type="hidden" name="remove_hero_image" id="remove_hero_image" value="0">
                        </div>

                        <!-- Video Upload (shown when Video is selected) -->
                        <div class="form-group" id="hero_video_section" style="<?php echo ($settings['hero_media_type'] === 'image') ? 'display: none;' : ''; ?>">
                            <label for="hero_video_file">Upload Hero Video</label>
                            <input type="file" class="form-control" name="hero_video_file" id="hero_video_file" accept="video/mp4,video/webm,video/ogg">
                            <small class="text-muted d-block mt-1">
                                <strong>Recommended specs:</strong> 16:9 ratio (1920x1080), MP4 format, H.264 codec, under 10MB for best performance
                            </small>
                            <div class="upload-preview">
                                <small class="text-muted">Current: <?php echo htmlspecialchars($settings['hero_video_url'] ?: 'None'); ?></small>
                                <?php if (!empty($settings['hero_video_url'])): ?>
                                    <video id="hero_video_preview" style="max-width: 400px; margin-top: 8px; border: 1px solid #e5e7eb; border-radius: 8px;" muted preload="metadata">
                                        <source src="<?php echo htmlspecialchars($settings['hero_video_url']); ?>#t=0.5" type="video/mp4">
                                    </video>
                                    <button type="button" class="btn btn-link text-danger p-0 mt-1" id="hero_video_remove_btn">Remove video</button>
                                <?php endif; ?>
                            </div>
                            <input type="hidden" name="hero_video_url" id="hero_video_url" value="<?php echo htmlspecialchars($settings['hero_video_url']); ?>">
                            <input type="hidden" name="remove_hero_video" id="remove_hero_video" value="0">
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

<script src="<?php echo BASE_URL; ?>/assets/vendor/bootstrap/bootstrap.bundle.min.js"></script>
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

    // Media type toggle handler
    const mediaTypeSelect = document.getElementById('hero_media_type');
    const imageSection = document.getElementById('hero_image_section');
    const videoSection = document.getElementById('hero_video_section');

    if (mediaTypeSelect && imageSection && videoSection) {
        mediaTypeSelect.addEventListener('change', function(e) {
            const mediaType = e.target.value;
            if (mediaType === 'video') {
                imageSection.style.display = 'none';
                videoSection.style.display = 'block';
            } else {
                imageSection.style.display = 'block';
                videoSection.style.display = 'none';
            }
        });
    }

    bindPreview('hero_image_file', 'hero_image_preview');
    for (let i = 1; i <= 4; i++) {
        bindPreview(`gallery_${i}_file`, `gallery_${i}_preview`);
    }

    // Video preview
    const videoInput = document.getElementById('hero_video_file');
    const videoPreview = document.getElementById('hero_video_preview');
    if (videoInput) {
        videoInput.addEventListener('change', function(e) {
            const file = e.target.files && e.target.files[0];
            if (!file) return;

            // Create or update video preview
            let video = videoPreview;
            if (!video) {
                video = document.createElement('video');
                video.id = 'hero_video_preview';
                video.muted = true;
                video.preload = 'metadata';
                video.style.maxWidth = '400px';
                video.style.marginTop = '8px';
                video.style.border = '1px solid #e5e7eb';
                video.style.borderRadius = '8px';
                videoInput.parentElement.querySelector('.upload-preview').appendChild(video);
            }

            const url = URL.createObjectURL(file);
            video.src = url + '#t=0.5'; // Load first frame at 0.5 seconds
            video.style.display = 'block';
            video.load(); // Ensure metadata loads to show thumbnail

            // Show file info
            const fileSize = (file.size / 1024 / 1024).toFixed(2);
            console.log(`Video selected: ${file.name}, Size: ${fileSize}MB`);
        });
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

    // Video removal handler (special case for video element)
    const videoRemoveBtn = document.getElementById('hero_video_remove_btn');
    const videoUrlInput = document.getElementById('hero_video_url');
    const videoPreviewEl = document.getElementById('hero_video_preview');
    const videoFileInput = document.getElementById('hero_video_file');
    const removeVideoFlag = document.getElementById('remove_hero_video');

    if (videoRemoveBtn && videoUrlInput && videoPreviewEl && videoFileInput && removeVideoFlag) {
        videoRemoveBtn.addEventListener('click', function(e) {
            e.preventDefault();
            videoUrlInput.value = '';
            videoPreviewEl.src = '';
            videoPreviewEl.style.display = 'none';
            videoFileInput.value = '';
            removeVideoFlag.value = '1';
            // Hide the remove button after clicking
            videoRemoveBtn.style.display = 'none';
        });
    }
});
</script>
</body>
</html>
