<?php
/**
 * Package Management API
 * Handles tour packages with related data (days, pricing, images, etc.)
 */

require_once '../config/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

session_start();
handleCORS();

$method = getRequestMethod();
$uri = $_SERVER['REQUEST_URI'];
$uriParts = explode('/', trim($uri, '/'));

// Check if it's a single package request
$isDetailRequest = isset($uriParts[3]) && is_numeric($uriParts[3]);

switch ($method) {
    case 'GET':
        if ($isDetailRequest) {
            getPackageById($uriParts[3]);
        } else {
            getAllPackages();
        }
        break;
    case 'POST':
        createPackage();
        break;
    case 'PUT':
        updatePackage();
        break;
    case 'DELETE':
        deletePackage();
        break;
    default:
        errorResponse('Method not allowed', 405);
}

/**
 * Get all packages
 */
function getAllPackages() {
    $page = $_GET['page'] ?? 1;
    $status = $_GET['status'] ?? 'active';
    $location = $_GET['location'] ?? null;
    $search = $_GET['search'] ?? null;

    $where = 'status = ?';
    $params = [$status];

    if ($location) {
        $where .= ' AND location LIKE ?';
        $params[] = '%' . $location . '%';
    }

    if ($search) {
        $where .= ' AND (name LIKE ? OR heading LIKE ? OR location LIKE ?)';
        $params[] = '%' . $search . '%';
        $params[] = '%' . $search . '%';
        $params[] = '%' . $search . '%';
    }

    $result = paginate('packages', $page, ITEMS_PER_PAGE, $where, $params);

    // Get pricing for each package
    foreach ($result['data'] as &$package) {
        $pricing = db()->fetchOne(
            "SELECT * FROM package_pricing WHERE package_id = ? ORDER BY id DESC LIMIT 1",
            [$package['id']]
        );
        $package['pricing'] = $pricing;
    }

    successResponse($result);
}

/**
 * Get package by ID with all related data
 */
function getPackageById($id) {
    $package = db()->fetchOne("SELECT * FROM packages WHERE id = ?", [$id]);

    if (!$package) {
        errorResponse('Package not found', 404);
    }

    // Get package days/itinerary
    $package['days'] = db()->fetchAll(
        "SELECT * FROM package_days WHERE package_id = ? ORDER BY day_number ASC",
        [$id]
    );

    // Get highlight images
    $package['highlight_images'] = db()->fetchAll(
        "SELECT * FROM package_highlight_images WHERE package_id = ?",
        [$id]
    );

    // Get additional details
    $package['additional_details'] = db()->fetchAll(
        "SELECT * FROM package_additional_details WHERE package_id = ?",
        [$id]
    );

    // Get pricing
    $package['pricing'] = db()->fetchAll(
        "SELECT * FROM package_pricing WHERE package_id = ? ORDER BY departure_date ASC",
        [$id]
    );

    successResponse($package);
}

/**
 * Create new package (admin only)
 */
function createPackage() {
    if (!isLoggedIn()) {
        errorResponse('Unauthorized', 401);
    }

    $input = getJsonInput();

    // Validate required fields
    $required = ['name', 'price', 'days', 'nights'];
    foreach ($required as $field) {
        if (!isset($input[$field])) {
            errorResponse(ucfirst($field) . ' is required');
        }
    }

    // Generate slug
    $slug = generateSlug($input['name']);

    // Check if slug already exists
    $existing = db()->fetchOne("SELECT id FROM packages WHERE slug = ?", [$slug]);
    if ($existing) {
        $slug .= '-' . time();
    }

    // Insert main package data
    $packageData = [
        'name' => sanitize($input['name']),
        'slug' => $slug,
        'heading' => sanitize($input['heading'] ?? ''),
        'sub_heading' => sanitize($input['sub_heading'] ?? ''),
        'location' => sanitize($input['location'] ?? ''),
        'price' => floatval($input['price']),
        'start_date' => $input['start_date'] ?? null,
        'end_date' => $input['end_date'] ?? null,
        'pickup_option' => sanitize($input['pickup_option'] ?? ''),
        'reviews' => intval($input['reviews'] ?? 0),
        'rating' => floatval($input['rating'] ?? 5.0),
        'days' => intval($input['days']),
        'nights' => intval($input['nights']),
        'tour_inclusions' => sanitize($input['tour_inclusions'] ?? ''),
        'tour_exclusions' => sanitize($input['tour_exclusions'] ?? ''),
        'map_location' => sanitize($input['map_location'] ?? ''),
        'status' => $input['status'] ?? 'active'
    ];

    $packageId = db()->insert('packages', $packageData);

    if (!$packageId) {
        errorResponse('Failed to create package');
    }

    // Insert package days/itinerary
    if (isset($input['itinerary']) && is_array($input['itinerary'])) {
        foreach ($input['itinerary'] as $day) {
            db()->insert('package_days', [
                'package_id' => $packageId,
                'day_number' => intval($day['day_number']),
                'title' => sanitize($day['title']),
                'description' => sanitize($day['description'])
            ]);
        }
    }

    // Insert pricing
    if (isset($input['pricing'])) {
        $pricing = $input['pricing'];
        db()->insert('package_pricing', [
            'package_id' => $packageId,
            'adult_price' => floatval($pricing['adult_price'] ?? 0),
            'single_price' => floatval($pricing['single_price'] ?? 0),
            'child_6_11_price' => floatval($pricing['child_6_11_price'] ?? 0),
            'child_2_5_price' => floatval($pricing['child_2_5_price'] ?? 0),
            'infant_price' => floatval($pricing['infant_price'] ?? 0),
            'departure_date' => $pricing['departure_date'] ?? date('Y-m-d')
        ]);
    }

    // Insert additional details
    if (isset($input['additional_details']) && is_array($input['additional_details'])) {
        foreach ($input['additional_details'] as $detail) {
            db()->insert('package_additional_details', [
                'package_id' => $packageId,
                'heading' => sanitize($detail['heading']),
                'content' => sanitize($detail['content'])
            ]);
        }
    }

    successResponse(['id' => $packageId, 'slug' => $slug], 'Package created successfully');
}

/**
 * Update package (admin only)
 */
function updatePackage() {
    if (!isLoggedIn()) {
        errorResponse('Unauthorized', 401);
    }

    $input = getJsonInput();
    $id = $input['id'] ?? null;

    if (!$id) {
        errorResponse('Package ID is required');
    }

    // Update main package data
    $packageData = [
        'name' => sanitize($input['name'] ?? ''),
        'heading' => sanitize($input['heading'] ?? ''),
        'sub_heading' => sanitize($input['sub_heading'] ?? ''),
        'location' => sanitize($input['location'] ?? ''),
        'price' => floatval($input['price'] ?? 0),
        'start_date' => $input['start_date'] ?? null,
        'end_date' => $input['end_date'] ?? null,
        'pickup_option' => sanitize($input['pickup_option'] ?? ''),
        'reviews' => intval($input['reviews'] ?? 0),
        'rating' => floatval($input['rating'] ?? 5.0),
        'days' => intval($input['days'] ?? 0),
        'nights' => intval($input['nights'] ?? 0),
        'tour_inclusions' => sanitize($input['tour_inclusions'] ?? ''),
        'tour_exclusions' => sanitize($input['tour_exclusions'] ?? ''),
        'map_location' => sanitize($input['map_location'] ?? ''),
        'status' => $input['status'] ?? 'active'
    ];

    // Remove empty fields
    $packageData = array_filter($packageData, function($value) {
        return $value !== '' && $value !== null;
    });

    $success = db()->update('packages', $packageData, 'id = ?', [$id]);

    if ($success) {
        successResponse(null, 'Package updated successfully');
    } else {
        errorResponse('Failed to update package');
    }
}

/**
 * Delete package (admin only)
 */
function deletePackage() {
    if (!isLoggedIn()) {
        errorResponse('Unauthorized', 401);
    }

    $input = getJsonInput();
    $id = $input['id'] ?? null;

    if (!$id) {
        errorResponse('Package ID is required');
    }

    // Get package images to delete files
    $images = db()->fetchAll("SELECT * FROM package_highlight_images WHERE package_id = ?", [$id]);

    // Delete package (cascade will handle related tables)
    $success = db()->delete('packages', 'id = ?', [$id]);

    if ($success) {
        // Delete image files
        foreach ($images as $image) {
            deleteFile($image['filename'], 'image');
        }

        successResponse(null, 'Package deleted successfully');
    } else {
        errorResponse('Failed to delete package');
    }
}
