<?php
/**
 * Contact Form API
 * Handles contact form submissions and sends email notifications
 */

require_once '../config/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/email.php';

session_start();
handleCORS();

$method = getRequestMethod();

switch ($method) {
    case 'GET':
        getContacts();
        break;
    case 'POST':
        submitContact();
        break;
    case 'PUT':
        updateContactStatus();
        break;
    case 'DELETE':
        deleteContact();
        break;
    default:
        errorResponse('Method not allowed', 405);
}

/**
 * Get all contacts (admin only)
 */
function getContacts() {
    if (!isLoggedIn()) {
        errorResponse('Unauthorized', 401);
    }

    $page = $_GET['page'] ?? 1;
    $status = $_GET['status'] ?? null;

    $where = '1=1';
    $params = [];

    if ($status) {
        $where .= ' AND status = ?';
        $params[] = $status;
    }

    $result = paginate('contacts', $page, ITEMS_PER_PAGE, $where, $params);
    successResponse($result);
}

/**
 * Submit contact form
 */
function submitContact() {
    $input = $_POST;

    // Validate required fields
    $required = ['first_name', 'email', 'comments'];
    foreach ($required as $field) {
        if (empty($input[$field])) {
            errorResponse(ucfirst(str_replace('_', ' ', $field)) . ' is required');
        }
    }

    // Validate email
    if (!validateEmail($input['email'])) {
        errorResponse('Invalid email address');
    }

    // Sanitize data
    $data = [
        'first_name' => sanitize($input['first_name']),
        'last_name' => sanitize($input['last_name'] ?? ''),
        'email' => sanitize($input['email']),
        'phone' => sanitize($input['phone'] ?? ''),
        'comments' => sanitize($input['comments']),
        'status' => 'pending'
    ];

    // Insert into database
    $id = db()->insert('contacts', $data);

    if ($id) {
        // Send email notification
        $emailHandler = new EmailHandler();
        $emailSent = $emailHandler->sendContactNotification($data);

        if ($emailSent) {
            successResponse(
                ['id' => $id],
                'Thank you for contacting us! We will get back to you soon.'
            );
        } else {
            successResponse(
                ['id' => $id, 'email_status' => 'failed'],
                'Your message has been received, but email notification failed.'
            );
        }
    } else {
        errorResponse('Failed to submit contact form');
    }
}

/**
 * Update contact status (admin only)
 */
function updateContactStatus() {
    if (!isLoggedIn()) {
        errorResponse('Unauthorized', 401);
    }

    $input = getJsonInput();
    $id = $input['id'] ?? null;
    $status = $input['status'] ?? null;

    if (!$id || !$status) {
        errorResponse('ID and status are required');
    }

    if (!in_array($status, ['pending', 'contacted'])) {
        errorResponse('Invalid status');
    }

    $success = db()->update('contacts', ['status' => $status], 'id = ?', [$id]);

    if ($success) {
        successResponse(null, 'Contact status updated successfully');
    } else {
        errorResponse('Failed to update contact status');
    }
}

/**
 * Delete contact (admin only)
 */
function deleteContact() {
    if (!isLoggedIn()) {
        errorResponse('Unauthorized', 401);
    }

    $input = getJsonInput();
    $id = $input['id'] ?? null;

    if (!$id) {
        errorResponse('Contact ID is required');
    }

    $success = db()->delete('contacts', 'id = ?', [$id]);

    if ($success) {
        successResponse(null, 'Contact deleted successfully');
    } else {
        errorResponse('Failed to delete contact');
    }
}
