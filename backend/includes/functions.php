<?php
/**
 * Helper Functions
 */

/**
 * Sanitize input data
 */
function sanitize($data) {
    if (is_array($data)) {
        return array_map('sanitize', $data);
    }
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

/**
 * Validate email
 */
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

/**
 * Generate slug from string
 */
function generateSlug($string) {
    $string = strtolower(trim($string));
    $string = preg_replace('/[^a-z0-9-]/', '-', $string);
    $string = preg_replace('/-+/', '-', $string);
    return trim($string, '-');
}

/**
 * JSON Response
 */
function jsonResponse($data, $statusCode = 200) {
    http_response_code($statusCode);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

/**
 * Error Response
 */
function errorResponse($message, $statusCode = 400) {
    jsonResponse(['error' => $message], $statusCode);
}

/**
 * Success Response
 */
function successResponse($data, $message = 'Success') {
    jsonResponse(['success' => true, 'message' => $message, 'data' => $data]);
}

/**
 * Handle CORS
 */
function handleCORS() {
    header('Access-Control-Allow-Origin: ' . ALLOW_ORIGIN);
    header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization');
    header('Access-Control-Max-Age: 86400');

    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit;
    }
}

/**
 * Get request method
 */
function getRequestMethod() {
    return $_SERVER['REQUEST_METHOD'];
}

/**
 * Get JSON input
 */
function getJsonInput() {
    return json_decode(file_get_contents('php://input'), true) ?? [];
}

/**
 * Upload file handler
 */
function uploadFile($file, $type = 'image', $section = null) {
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'error' => 'File upload error'];
    }

    // Validate file size
    if ($file['size'] > MAX_FILE_SIZE) {
        return ['success' => false, 'error' => 'File size exceeds limit'];
    }

    // Validate file type
    $allowedTypes = $type === 'video' ? ALLOWED_VIDEO_TYPES : ALLOWED_IMAGE_TYPES;
    if (!in_array($file['type'], $allowedTypes)) {
        return ['success' => false, 'error' => 'Invalid file type'];
    }

    // Validate image dimensions
    if ($type === 'image' && $section) {
        $dimensions = require BASE_PATH . '/config/image_dimensions.php';
        if (isset($dimensions[$section])) {
            $required = $dimensions[$section];
            list($width, $height) = getimagesize($file['tmp_name']);
            if ($width != $required['width'] || $height != $required['height']) {
                return ['success' => false, 'error' => "Invalid image dimensions for {$section}. Required: {$required['width']}x{$required['height']}px."];
            }
        }
    }

    // Generate unique filename
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . '_' . time() . '.' . $extension;

    // Determine upload directory
    $uploadDir = $type === 'video' ? UPLOAD_PATH . 'videos/' : UPLOAD_PATH . 'images/';
    $uploadPath = $uploadDir . $filename;

    // Ensure directory exists
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
        $url = UPLOAD_URL . ($type === 'video' ? 'videos/' : 'images/') . $filename;
        return ['success' => true, 'filename' => $filename, 'url' => $url];
    }

    return ['success' => false, 'error' => 'Failed to move uploaded file'];
}

/**
 * Delete file
 */
function deleteFile($filename, $type = 'image') {
    $dir = $type === 'video' ? UPLOAD_PATH . 'videos/' : UPLOAD_PATH . 'images/';
    $filepath = $dir . $filename;

    if (file_exists($filepath)) {
        return unlink($filepath);
    }
    return false;
}

/**
 * Paginate results
 */
function paginate($table, $page = 1, $perPage = ITEMS_PER_PAGE, $where = '1=1', $params = []) {
    $offset = ($page - 1) * $perPage;

    $config = require BASE_PATH . '/config/database.php';
    $prefix = $config['prefix'];

    // Get total count
    $countSql = "SELECT COUNT(*) as total FROM {$prefix}{$table} WHERE {$where}";
    $count = db()->fetchOne($countSql, $params);
    $total = $count['total'];

    // Get paginated data
    $sql = "SELECT * FROM {$prefix}{$table} WHERE {$where} LIMIT {$perPage} OFFSET {$offset}";
    $data = db()->fetchAll($sql, $params);

    return [
        'data' => $data,
        'pagination' => [
            'total' => $total,
            'per_page' => $perPage,
            'current_page' => $page,
            'last_page' => ceil($total / $perPage),
            'from' => $offset + 1,
            'to' => min($offset + $perPage, $total)
        ]
    ];
}

/**
 * Generate CSRF Token
 */
function generateCSRFToken() {
    if (!isset($_SESSION[CSRF_TOKEN_NAME])) {
        $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
    }
    return $_SESSION[CSRF_TOKEN_NAME];
}

/**
 * Verify CSRF Token
 */
function verifyCSRFToken($token) {
    return isset($_SESSION[CSRF_TOKEN_NAME]) && hash_equals($_SESSION[CSRF_TOKEN_NAME], $token);
}

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

/**
 * Require login
 */
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: /backend/admin/login.php');
        exit;
    }
}
