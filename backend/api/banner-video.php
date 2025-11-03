<?php
/**
 * Banner Video Management API
 * Priority feature for client
 */

require_once '../config/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

session_start();
handleCORS();

$method = getRequestMethod();

switch ($method) {
    case 'GET':
        getBannerVideo();
        break;
    case 'POST':
        uploadBannerVideo();
        break;
    case 'PUT':
        updateBannerVideo();
        break;
    case 'DELETE':
        deleteBannerVideo();
        break;
    default:
        errorResponse('Method not allowed', 405);
}

/**
 * Get active banner video
 */
function getBannerVideo() {
    $sql = "SELECT * FROM banner_videos WHERE is_active = 1 ORDER BY id DESC LIMIT 1";
    $video = db()->fetchOne($sql);

    if ($video) {
        successResponse($video);
    } else {
        // Return default video info
        successResponse([
            'video_url' => '../images/tour.mp4',
            'heading' => 'Inspiring Journeys',
            'description' => 'Explore the world, embrace new cultures, and create memories that last a lifetime.'
        ]);
    }
}

/**
 * Upload new banner video
 */
function uploadBannerVideo() {
    // Check if admin is logged in
    if (!isLoggedIn()) {
        errorResponse('Unauthorized', 401);
    }

    if (!isset($_FILES['video'])) {
        errorResponse('No video file uploaded');
    }

    $upload = uploadFile($_FILES['video'], 'video');

    if (!$upload['success']) {
        errorResponse($upload['error']);
    }

    // Get additional data
    $title = sanitize($_POST['title'] ?? 'Banner Video');
    $heading = sanitize($_POST['heading'] ?? '');
    $description = sanitize($_POST['description'] ?? '');

    // Deactivate all previous videos
    db()->query("UPDATE banner_videos SET is_active = 0");

    // Insert new video
    $data = [
        'title' => $title,
        'video_url' => $upload['url'],
        'filename' => $upload['filename'],
        'heading' => $heading,
        'description' => $description,
        'is_active' => 1
    ];

    $id = db()->insert('banner_videos', $data);

    if ($id) {
        successResponse(['id' => $id, 'video' => $data], 'Banner video uploaded successfully');
    } else {
        // Delete uploaded file if database insert failed
        deleteFile($upload['filename'], 'video');
        errorResponse('Failed to save video information');
    }
}

/**
 * Update banner video details
 */
function updateBannerVideo() {
    if (!isLoggedIn()) {
        errorResponse('Unauthorized', 401);
    }

    $input = getJsonInput();
    $id = $input['id'] ?? null;

    if (!$id) {
        errorResponse('Video ID is required');
    }

    $data = [
        'heading' => sanitize($input['heading'] ?? ''),
        'description' => sanitize($input['description'] ?? ''),
        'is_active' => $input['is_active'] ?? 1
    ];

    $success = db()->update('banner_videos', $data, 'id = ?', [$id]);

    if ($success) {
        successResponse($data, 'Banner video updated successfully');
    } else {
        errorResponse('Failed to update banner video');
    }
}

/**
 * Delete banner video
 */
function deleteBannerVideo() {
    if (!isLoggedIn()) {
        errorResponse('Unauthorized', 401);
    }

    $input = getJsonInput();
    $id = $input['id'] ?? null;

    if (!$id) {
        errorResponse('Video ID is required');
    }

    // Get video info before deleting
    $video = db()->fetchOne("SELECT * FROM banner_videos WHERE id = ?", [$id]);

    if (!$video) {
        errorResponse('Video not found', 404);
    }

    // Delete from database
    $success = db()->delete('banner_videos', 'id = ?', [$id]);

    if ($success) {
        // Delete file
        deleteFile($video['filename'], 'video');
        successResponse(null, 'Banner video deleted successfully');
    } else {
        errorResponse('Failed to delete banner video');
    }
}
