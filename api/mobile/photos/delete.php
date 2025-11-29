<?php
/**
 * Delete Photo
 * DELETE /api/mobile/photos/{id}
 *
 * Response:
 * {
 *   "success": true,
 *   "message": "Photo deleted successfully"
 * }
 */

if (!defined('LJ_LAWN_SERVICE')) {
    die('Direct access not permitted');
}

try {
    $pdo = get_db();

    // Get photo details
    $stmt = $pdo->prepare("
        SELECT photo_url, photo_filename
        FROM job_photos
        WHERE id = ?
    ");

    $stmt->execute([$photoId]);
    $photo = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$photo) {
        sendError('Photo not found', 404);
    }

    // Extract filename from URL
    $filename = basename($photo['photo_url']);
    $filepath = __DIR__ . '/../../../uploads/jobs/' . $filename;

    // Delete from database
    $stmt = $pdo->prepare("DELETE FROM job_photos WHERE id = ?");
    $stmt->execute([$photoId]);

    // Delete file from disk if it exists
    if (file_exists($filepath)) {
        unlink($filepath);
    }

    sendResponse([
        'success' => true,
        'message' => 'Photo deleted successfully'
    ]);

} catch (Exception $e) {
    error_log("Delete photo error: " . $e->getMessage());
    sendError('Failed to delete photo', 500);
}
