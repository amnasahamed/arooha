<?php
/**
 * File Upload Handler
 * Handles image and video uploads
 */

require_once '../config/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

session_start();
handleCORS();

if (!isLoggedIn()) {
    errorResponse('Unauthorized', 401);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    errorResponse('Method not allowed', 405);
}

if (!isset($_FILES['file'])) {
    errorResponse('No file uploaded');
}

$type = $_POST['type'] ?? 'image';
$section = $_POST['section'] ?? null;

if (!in_array($type, ['image', 'video'])) {
    errorResponse('Invalid file type');
}

$upload = uploadFile($_FILES['file'], $type, $section);

if ($upload['success']) {
    successResponse($upload, 'File uploaded successfully');
} else {
    errorResponse($upload['error']);
}
