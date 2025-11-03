<?php
/**
 * Gallery Management API
 */

require_once '../config/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

session_start();
handleCORS();

$method = getRequestMethod();

switch ($method) {
    case 'GET':
        getGallery();
        break;
    case 'POST':
        addGalleryItem();
        break;
    case 'DELETE':
        deleteGalleryItem();
        break;
    default:
        errorResponse('Method not allowed', 405);
}

function getGallery() {
    $page = $_GET['page'] ?? 1;
    $result = paginate('gallery', $page, 20, 'status = ?', ['active']);
    successResponse($result);
}

function addGalleryItem() {
    if (!isLoggedIn()) errorResponse('Unauthorized', 401);

    if (!isset($_FILES['image'])) errorResponse('No image uploaded');

    $upload = uploadFile($_FILES['image'], 'image');
    if (!$upload['success']) errorResponse($upload['error']);

    $data = [
        'title' => sanitize($_POST['title'] ?? 'Gallery Image'),
        'location_name' => sanitize($_POST['location_name'] ?? ''),
        'image_url' => $upload['url'],
        'filename' => $upload['filename'],
        'status' => 'active'
    ];

    $id = db()->insert('gallery', $data);
    $id ? successResponse(['id' => $id], 'Image added to gallery') : errorResponse('Failed to add image');
}

function deleteGalleryItem() {
    if (!isLoggedIn()) errorResponse('Unauthorized', 401);

    $input = getJsonInput();
    if (!isset($input['id'])) errorResponse('ID required');

    $item = db()->fetchOne("SELECT * FROM gallery WHERE id = ?", [$input['id']]);
    if (!$item) errorResponse('Item not found', 404);

    if (db()->delete('gallery', 'id = ?', [$input['id']])) {
        deleteFile($item['filename'], 'image');
        successResponse(null, 'Gallery item deleted');
    } else {
        errorResponse('Delete failed');
    }
}
