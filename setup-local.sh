#!/bin/bash

echo "🚀 Setting up Travelshop Backend for Local Testing..."
echo ""

# Colors for output
GREEN='\033[0;32m'
BLUE='\033[0;34m'
RED='\033[0;31m'
NC='\033[0m' # No Color

# Database credentials
DB_NAME="travelshop_local"
DB_USER="root"
DB_PASS=""  # Leave empty for no password, or set your MySQL root password

echo "${BLUE}Step 1: Creating local database...${NC}"

# Create database
mysql -u${DB_USER} -e "CREATE DATABASE IF NOT EXISTS ${DB_NAME};" 2>/dev/null

if [ $? -eq 0 ]; then
    echo "${GREEN}✓ Database created: ${DB_NAME}${NC}"
else
    echo "${RED}✗ Failed to create database. Make sure MySQL is running.${NC}"
    echo "Try: brew services start mysql"
    exit 1
fi

echo ""
echo "${BLUE}Step 2: Importing database schema...${NC}"

# Import schema
mysql -u${DB_USER} ${DB_NAME} < backend/database_schema.sql 2>/dev/null

if [ $? -eq 0 ]; then
    echo "${GREEN}✓ Database schema imported${NC}"
else
    echo "${RED}✗ Failed to import schema${NC}"
    exit 1
fi

echo ""
echo "${BLUE}Step 3: Creating local configuration...${NC}"

# Create local database config
cat > backend/config/database.local.php << 'EOF'
<?php
/**
 * Local Development Database Configuration
 */

return [
    'host' => 'localhost',
    'database' => 'travelshop_local',
    'username' => 'root',
    'password' => '',  // Your MySQL root password (leave empty if none)
    'charset' => 'utf8mb4',
    'collation' => 'utf8mb4_unicode_ci',
    'prefix' => 'ts_'
];
EOF

# Backup original and use local config
if [ ! -f backend/config/database.php.backup ]; then
    cp backend/config/database.php backend/config/database.php.backup
fi
cp backend/config/database.local.php backend/config/database.php

echo "${GREEN}✓ Local database configuration created${NC}"

# Create local main config
cat > backend/config/config.local.php << 'EOF'
<?php
/**
 * Local Development Configuration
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
define('UPLOAD_URL', SITE_URL . '/backend/uploads/');

// Upload Settings
define('MAX_FILE_SIZE', 50 * 1024 * 1024);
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
define('JWT_SECRET', 'local-development-secret-key');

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
EOF

# Backup original and use local config
if [ ! -f backend/config/config.php.backup ]; then
    cp backend/config/config.php backend/config/config.php.backup
fi
cp backend/config/config.local.php backend/config/config.php

echo "${GREEN}✓ Local main configuration created${NC}"

# Create local email config (for testing - won't actually send emails)
cat > backend/config/email.local.php << 'EOF'
<?php
/**
 * Local Development Email Configuration
 * Emails will be logged but not actually sent
 */

return [
    'method' => 'mail',  // Using PHP mail for local testing

    'smtp' => [
        'host' => 'localhost',
        'port' => 1025,  // MailHog/MailCatcher port if you have it
        'username' => '',
        'password' => '',
        'encryption' => '',
        'from_email' => 'test@aroohaleisure.com',
        'from_name' => 'Arooha Leisure [LOCAL]'
    ],

    'notifications' => [
        'contact_form' => 'test@aroohaleisure.com',
        'newsletter' => 'test@aroohaleisure.com',
        'bookings' => 'test@aroohaleisure.com'
    ]
];
EOF

# Backup original and use local config
if [ ! -f backend/config/email.php.backup ]; then
    cp backend/config/email.php backend/config/email.php.backup
fi
cp backend/config/email.local.php backend/config/email.php

echo "${GREEN}✓ Local email configuration created${NC}"

echo ""
echo "${BLUE}Step 4: Setting up directories...${NC}"

# Create upload directories if they don't exist
mkdir -p backend/uploads/images
mkdir -p backend/uploads/videos
mkdir -p backend/uploads/documents

# Set permissions
chmod -R 755 backend/uploads

echo "${GREEN}✓ Upload directories ready${NC}"

echo ""
echo "${GREEN}========================================${NC}"
echo "${GREEN}✓ Setup Complete!${NC}"
echo "${GREEN}========================================${NC}"
echo ""
echo "Database: ${DB_NAME}"
echo "Admin Login:"
echo "  Username: admin"
echo "  Password: admin123"
echo ""
echo "${BLUE}To start the server, run:${NC}"
echo "  ./start-local.sh"
echo ""
echo "${BLUE}Or manually:${NC}"
echo "  php -S localhost:8000"
echo ""
