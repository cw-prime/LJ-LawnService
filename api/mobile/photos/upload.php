<?php
/**
 * Upload Photo for Job
 * POST /api/mobile/jobs/{id}/photos
 *
 * Content-Type: multipart/form-data
 *
 * Form data:
 * - photo: (file) The image file
 * - caption: (string, optional) Photo caption
 * - photo_type: (string, optional) before|after|progress|documentation
 * - latitude: (float, optional) GPS latitude where photo was taken
 * - longitude: (float, optional) GPS longitude where photo was taken
 *
 * Response:
 * {
 *   "success": true,
 *   "photo": {
 *     "id": 1,
 *     "photo_url": "https://example.com/uploads/jobs/photo.jpg",
 *     "photo_filename": "lawn_before.jpg",
 *     "caption": "Before mowing",
 *     "photo_type": "before"
 *   }
 * }
 */

if (!defined('LJ_LAWN_SERVICE')) {
    die('Direct access not permitted');
}

try {
    $pdo = get_db();

    // Verify job exists
    $stmt = $pdo->prepare("SELECT id FROM appointments WHERE id = ?");
    $stmt->execute([$jobId]);
    if (!$stmt->fetch()) {
        sendError('Job not found', 404);
    }

    // Check if file was uploaded
    if (!isset($_FILES['photo']) || $_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
        sendError('Photo file is required', 400);
    }

    $file = $_FILES['photo'];

    // Validate file type
    $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/heic', 'image/heif'];
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if (!in_array($mimeType, $allowedTypes)) {
        sendError('Invalid file type. Only JPEG, PNG, and HEIC images are allowed.', 400);
    }

    // Validate file size (max 10MB)
    $maxSize = 10 * 1024 * 1024; // 10MB
    if ($file['size'] > $maxSize) {
        sendError('File too large. Maximum size is 10MB.', 400);
    }

    // Get form data
    $caption = $_POST['caption'] ?? null;
    $photoType = $_POST['photo_type'] ?? 'documentation';
    $latitude = isset($_POST['latitude']) ? (float)$_POST['latitude'] : null;
    $longitude = isset($_POST['longitude']) ? (float)$_POST['longitude'] : null;

    // Validate photo type
    $validTypes = ['before', 'after', 'progress', 'documentation'];
    if (!in_array($photoType, $validTypes)) {
        $photoType = 'documentation';
    }

    // Create upload directory if it doesn't exist
    $uploadDir = __DIR__ . '/../../../uploads/jobs';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    // Generate unique filename
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    if (empty($extension)) {
        $extension = $mimeType === 'image/jpeg' ? 'jpg' : 'png';
    }
    $filename = 'job_' . $jobId . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $extension;
    $filepath = $uploadDir . '/' . $filename;

    // Move uploaded file
    if (!move_uploaded_file($file['tmp_name'], $filepath)) {
        sendError('Failed to save photo', 500);
    }

    // Generate URL
    $photoUrl = BASE_URL . '/uploads/jobs/' . $filename;

    // Save to database (portable across DB engines)
    $now = date('Y-m-d H:i:s');
    $stmt = $pdo->prepare("
        INSERT INTO job_photos (
            appointment_id,
            photo_filename,
            photo_url,
            photo_latitude,
            photo_longitude,
            caption,
            photo_type,
            file_size_bytes,
            mime_type,
            created_at
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->execute([
        $jobId,
        $file['name'],
        $photoUrl,
        $latitude,
        $longitude,
        $caption,
        $photoType,
        $file['size'],
        $mimeType,
        $now
    ]);

    $photoId = $pdo->lastInsertId();

    sendResponse([
        'success' => true,
        'photo' => [
            'id' => (int)$photoId,
            'photo_url' => $photoUrl,
            'photo_filename' => $file['name'],
            'caption' => $caption,
            'photo_type' => $photoType,
            'photo_latitude' => $latitude,
            'photo_longitude' => $longitude,
            'file_size_bytes' => $file['size']
        ]
    ], 201);

} catch (Exception $e) {
    error_log("Upload photo error: " . $e->getMessage());
    sendError('Failed to upload photo: ' . $e->getMessage(), 500);
}
