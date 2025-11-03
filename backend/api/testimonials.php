<?php
/**
 * Testimonials Management API
 */

require_once '../config/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

session_start();
handleCORS();

$method = getRequestMethod();

switch ($method) {
    case 'GET':
        getTestimonials();
        break;
    case 'POST':
        createTestimonial();
        break;
    case 'PUT':
        updateTestimonial();
        break;
    case 'DELETE':
        deleteTestimonial();
        break;
    default:
        errorResponse('Method not allowed', 405);
}

function getTestimonials() {
    $page = $_GET['page'] ?? 1;
    $result = paginate('testimonials', $page, ITEMS_PER_PAGE, 'status = ?', ['active']);
    successResponse($result);
}

function createTestimonial() {
    if (!isLoggedIn()) errorResponse('Unauthorized', 401);

    $input = getJsonInput();

    $data = [
        'name' => sanitize($input['name']),
        'designation' => sanitize($input['designation'] ?? ''),
        'description' => sanitize($input['description']),
        'image' => sanitize($input['image'] ?? ''),
        'rating' => floatval($input['rating'] ?? 5.0),
        'status' => $input['status'] ?? 'active'
    ];

    $id = db()->insert('testimonials', $data);
    $id ? successResponse(['id' => $id], 'Testimonial created') : errorResponse('Failed to create');
}

function updateTestimonial() {
    if (!isLoggedIn()) errorResponse('Unauthorized', 401);

    $input = getJsonInput();
    if (!isset($input['id'])) errorResponse('ID required');

    $data = array_filter([
        'name' => sanitize($input['name'] ?? ''),
        'designation' => sanitize($input['designation'] ?? ''),
        'description' => sanitize($input['description'] ?? ''),
        'rating' => $input['rating'] ?? null,
        'status' => $input['status'] ?? ''
    ]);

    db()->update('testimonials', $data, 'id = ?', [$input['id']]) ?
        successResponse(null, 'Testimonial updated') : errorResponse('Update failed');
}

function deleteTestimonial() {
    if (!isLoggedIn()) errorResponse('Unauthorized', 401);

    $input = getJsonInput();
    if (!isset($input['id'])) errorResponse('ID required');

    db()->delete('testimonials', 'id = ?', [$input['id']]) ?
        successResponse(null, 'Testimonial deleted') : errorResponse('Delete failed');
}
