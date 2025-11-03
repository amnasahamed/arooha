<?php
/**
 * Main Configuration File - LOCAL DEVELOPMENT
 */

// Error Reporting - Enable for development
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Timezone
date_default_timezone_set('Asia/Dubai');

// Site Configuration
define('SITE_NAME', 'Arooha Leisure - Travelshop [LOCAL]');
define('SITE_URL', 'http://localhost:8000');
define('ADMIN_EMAIL', 'test@aroohaleisure.com');

// Base Paths
define('BASE_PATH', dirname(dirname(__FILE__)));
define('UPLOAD_PATH', BASE_PATH . '/uploads/');
define('UPLOAD_URL', 'http://localhost:8000/backend/uploads/');

// Upload Settings
define('MAX_FILE_SIZE', 50 * 1024 * 1024); // 50MB
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/gif', 'image/webp']);
define('ALLOWED_VIDEO_TYPES', ['video/mp4', 'video/webm', 'video/ogg']);

// Security
define('SESSION_TIMEOUT', 3600);
define('CSRF_TOKEN_NAME', 'csrf_token');

// Pagination
define('ITEMS_PER_PAGE', 10);

// CORS Settings
define('ALLOW_ORIGIN', '*');

// JWT Secret
define('JWT_SECRET', 'local-dev-secret-key');

return [
    'site' => [
        'name' => SITE_NAME,
        'url' => SITE_URL,
        'admin_email' => ADMIN_EMAIL
    ],
    'paths' => [
        'base' => BASE_PATH,
        'upload' => UPLOAD_PATH,
        'upload_url' => UPLOAD_URL
    ],
    'upload' => [
        'max_size' => MAX_FILE_SIZE,
        'allowed_images' => ALLOWED_IMAGE_TYPES,
        'allowed_videos' => ALLOWED_VIDEO_TYPES
    ]
];
