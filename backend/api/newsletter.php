<?php
/**
 * Newsletter Subscription API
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
        getSubscribers();
        break;
    case 'POST':
        subscribe();
        break;
    case 'DELETE':
        unsubscribe();
        break;
    default:
        errorResponse('Method not allowed', 405);
}

/**
 * Get all subscribers (admin only)
 */
function getSubscribers() {
    if (!isLoggedIn()) {
        errorResponse('Unauthorized', 401);
    }

    $page = $_GET['page'] ?? 1;
    $status = $_GET['status'] ?? 'active';

    $where = 'status = ?';
    $params = [$status];

    $result = paginate('newsletter_subscribers', $page, ITEMS_PER_PAGE, $where, $params);
    successResponse($result);
}

/**
 * Subscribe to newsletter
 */
function subscribe() {
    $input = $_POST;

    // Validate email
    if (empty($input['email']) || !validateEmail($input['email'])) {
        errorResponse('Please provide a valid email address');
    }

    $email = sanitize($input['email']);

    // Check if already subscribed
    $existing = db()->fetchOne(
        "SELECT * FROM newsletter_subscribers WHERE email = ?",
        [$email]
    );

    if ($existing) {
        if ($existing['status'] === 'active') {
            errorResponse('This email is already subscribed to our newsletter');
        } else {
            // Reactivate subscription
            $success = db()->update(
                'newsletter_subscribers',
                ['status' => 'active'],
                'email = ?',
                [$email]
            );

            if ($success) {
                // Send confirmation email
                $emailHandler = new EmailHandler();
                $emailHandler->sendNewsletterConfirmation($email);

                successResponse(null, 'Welcome back! You have been resubscribed to our newsletter.');
            } else {
                errorResponse('Failed to resubscribe');
            }
        }
    } else {
        // New subscription
        $id = db()->insert('newsletter_subscribers', [
            'email' => $email,
            'status' => 'active'
        ]);

        if ($id) {
            // Send confirmation email
            $emailHandler = new EmailHandler();
            $emailHandler->sendNewsletterConfirmation($email);

            successResponse(
                ['id' => $id],
                'Thank you for subscribing to our newsletter!'
            );
        } else {
            errorResponse('Failed to subscribe');
        }
    }
}

/**
 * Unsubscribe from newsletter
 */
function unsubscribe() {
    $input = getJsonInput();

    if (empty($input['email'])) {
        errorResponse('Email is required');
    }

    $email = sanitize($input['email']);

    $success = db()->update(
        'newsletter_subscribers',
        ['status' => 'unsubscribed'],
        'email = ?',
        [$email]
    );

    if ($success) {
        successResponse(null, 'You have been unsubscribed from our newsletter');
    } else {
        errorResponse('Failed to unsubscribe');
    }
}
