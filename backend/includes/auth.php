<?php
/**
 * Authentication Handler
 */

/**
 * Login function
 */
function login($username, $password) {
    $config = require BASE_PATH . '/config/database.php';
    $prefix = $config['prefix'];

    $user = db()->fetchOne(
        "SELECT * FROM {$prefix}admin_users WHERE username = ? OR email = ?",
        [$username, $username]
    );

    if (!$user) {
        return ['success' => false, 'error' => 'Invalid credentials'];
    }

    if (!password_verify($password, $user['password'])) {
        return ['success' => false, 'error' => 'Invalid credentials'];
    }

    // Set session
    $_SESSION['admin_logged_in'] = true;
    $_SESSION['admin_user_id'] = $user['id'];
    $_SESSION['admin_username'] = $user['username'];
    $_SESSION['admin_email'] = $user['email'];
    $_SESSION['login_time'] = time();

    return [
        'success' => true,
        'user' => [
            'id' => $user['id'],
            'username' => $user['username'],
            'email' => $user['email']
        ]
    ];
}

/**
 * Logout function
 */
function logout() {
    $_SESSION = [];
    session_destroy();
    return ['success' => true];
}

/**
 * Check session timeout
 */
function checkSessionTimeout() {
    if (isset($_SESSION['login_time'])) {
        if (time() - $_SESSION['login_time'] > SESSION_TIMEOUT) {
            logout();
            return false;
        }
        $_SESSION['login_time'] = time(); // Refresh
    }
    return true;
}

/**
 * Get current admin user
 */
function getCurrentUser() {
    if (!isLoggedIn()) {
        return null;
    }

    return [
        'id' => $_SESSION['admin_user_id'] ?? null,
        'username' => $_SESSION['admin_username'] ?? null,
        'email' => $_SESSION['admin_email'] ?? null
    ];
}
