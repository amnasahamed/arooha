<?php
/**
 * Authentication API
 */

require_once '../config/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

session_start();
handleCORS();

$method = getRequestMethod();

switch ($method) {
    case 'POST':
        $action = $_GET['action'] ?? 'login';
        if ($action === 'login') {
            handleLogin();
        } elseif ($action === 'logout') {
            handleLogout();
        }
        break;
    case 'GET':
        checkAuth();
        break;
    default:
        errorResponse('Method not allowed', 405);
}

function handleLogin() {
    $input = getJsonInput();

    if (empty($input['username']) || empty($input['password'])) {
        errorResponse('Username and password are required');
    }

    $result = login($input['username'], $input['password']);

    if ($result['success']) {
        successResponse($result['user'], 'Login successful');
    } else {
        errorResponse($result['error'], 401);
    }
}

function handleLogout() {
    logout();
    successResponse(null, 'Logout successful');
}

function checkAuth() {
    if (isLoggedIn() && checkSessionTimeout()) {
        successResponse(getCurrentUser());
    } else {
        errorResponse('Not authenticated', 401);
    }
}
