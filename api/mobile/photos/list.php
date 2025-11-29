<?php
/**
 * Get Photos for Job
 * GET /api/mobile/jobs/{id}/photos
 *
 * Response:
 * {
 *   "success": true,
 *   "photos": [
 *     {
 *       "id": 1,
 *       "photo_url": "https://example.com/uploads/jobs/photo.jpg",
 *       "photo_filename": "lawn_before.jpg",
 *       "caption": "Before mowing",
 *       "photo_type": "before",
 *       "created_at": "2025-11-29 09:35:00"
 *     }
 *   ]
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

    // Get photos for this job
    $stmt = $pdo->prepare("
        SELECT
            id,
            photo_filename,
            photo_url,
            photo_latitude,
            photo_longitude,
            caption,
            photo_type,
            file_size_bytes,
            mime_type,
            created_at
        FROM job_photos
        WHERE appointment_id = ?
        ORDER BY created_at ASC
    ");

    $stmt->execute([$jobId]);
    $photos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Format photos
    foreach ($photos as &$photo) {
        $photo['id'] = (int)$photo['id'];
        $photo['photo_latitude'] = $photo['photo_latitude'] ? (float)$photo['photo_latitude'] : null;
        $photo['photo_longitude'] = $photo['photo_longitude'] ? (float)$photo['photo_longitude'] : null;
        $photo['file_size_bytes'] = $photo['file_size_bytes'] ? (int)$photo['file_size_bytes'] : null;
    }

    sendResponse([
        'success' => true,
        'count' => count($photos),
        'photos' => $photos
    ]);

} catch (Exception $e) {
    error_log("Get photos error: " . $e->getMessage());
    sendError('Failed to retrieve photos', 500);
}
