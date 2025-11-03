<?php
/**
 * Home Slider Management API
 */

require_once '../config/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

session_start();
handleCORS();

$method = getRequestMethod();

switch ($method) {
    case 'GET':
        getSlides();
        break;
    case 'POST':
        addSlide();
        break;
    case 'PUT':
        updateSlide();
        break;
    case 'DELETE':
        deleteSlide();
        break;
    default:
        errorResponse('Method not allowed', 405);
}

function getSlides() {
    $slides = db()->fetchAll(
        "SELECT * FROM home_slides WHERE status = ? ORDER BY display_order ASC",
        ['active']
    );
    successResponse($slides);
}

function addSlide() {
    if (!isLoggedIn()) errorResponse('Unauthorized', 401);

    if (!isset($_FILES['image'])) errorResponse('No image uploaded');

    $upload = uploadFile($_FILES['image'], 'image');
    if (!$upload['success']) errorResponse($upload['error']);

    $data = [
        'title' => sanitize($_POST['title'] ?? 'Slide'),
        'location_name' => sanitize($_POST['location_name'] ?? ''),
        'image_url' => $upload['url'],
        'filename' => $upload['filename'],
        'display_order' => intval($_POST['display_order'] ?? 0),
        'status' => 'active'
    ];

    $id = db()->insert('home_slides', $data);
    $id ? successResponse(['id' => $id], 'Slide added') : errorResponse('Failed to add slide');
}

function updateSlide() {
    if (!isLoggedIn()) errorResponse('Unauthorized', 401);

    $input = getJsonInput();
    if (!isset($input['id'])) errorResponse('ID required');

    $data = array_filter([
        'title' => sanitize($input['title'] ?? ''),
        'location_name' => sanitize($input['location_name'] ?? ''),
        'display_order' => $input['display_order'] ?? null,
        'status' => $input['status'] ?? ''
    ]);

    db()->update('home_slides', $data, 'id = ?', [$input['id']]) ?
        successResponse(null, 'Slide updated') : errorResponse('Update failed');
}

function deleteSlide() {
    if (!isLoggedIn()) errorResponse('Unauthorized', 401);

    $input = getJsonInput();
    if (!isset($input['id'])) errorResponse('ID required');

    $slide = db()->fetchOne("SELECT * FROM home_slides WHERE id = ?", [$input['id']]);
    if (!$slide) errorResponse('Slide not found', 404);

    if (db()->delete('home_slides', 'id = ?', [$input['id']])) {
        deleteFile($slide['filename'], 'image');
        successResponse(null, 'Slide deleted');
    } else {
        errorResponse('Delete failed');
    }
}
