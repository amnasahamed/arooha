# Plesk Deployment Guide - Travelshop Backend

## Complete Step-by-Step Guide for Deploying on Plesk Hosting

---

## Table of Contents
1. [Prerequisites](#prerequisites)
2. [Database Setup](#database-setup)
3. [File Upload](#file-upload)
4. [Configuration](#configuration)
5. [Email Setup](#email-setup)
6. [Testing](#testing)
7. [Admin Panel Access](#admin-panel-access)
8. [Troubleshooting](#troubleshooting)

---

## Prerequisites

Before starting, ensure you have:
- ✅ Plesk hosting account with PHP 7.4+ support
- ✅ MySQL/MariaDB database access
- ✅ FTP or File Manager access
- ✅ Domain name configured in Plesk
- ✅ Email account configured for notifications

---

## Step 1: Database Setup

### 1.1 Create Database in Plesk

1. **Log in to Plesk**
2. **Navigate to:** Databases → Add Database
3. **Fill in:**
   - Database name: `travelshop_db`
   - Database user: Create new user (e.g., `travelshop_user`)
   - Password: Create strong password
4. **Click "OK"** to create database

### 1.2 Import Database Schema

1. **Go to:** Databases → phpMyAdmin
2. **Select** your newly created database
3. **Click** "Import" tab
4. **Choose file:** `backend/database_schema.sql`
5. **Click "Go"** to import

✅ **Verify:** Check that all tables are created (should see tables like `ts_admin_users`, `ts_packages`, etc.)

---

## Step 2: File Upload

### 2.1 Upload Files via Plesk File Manager

1. **Navigate to:** Files → File Manager
2. **Go to:** `httpdocs` or `public_html` directory
3. **Upload** the entire project:
   - Upload `backend/` folder
   - Upload `js/` folder (with `backend-integration.js`)
   - Upload all HTML files
   - Upload `css/`, `images/`, `fonts/` folders

### 2.2 Set File Permissions

1. **Right-click** on `backend/uploads` folder
2. **Change permissions** to `755`
3. **Apply recursively** to subfolders:
   - `backend/uploads/images/` → 755
   - `backend/uploads/videos/` → 755
   - `backend/uploads/documents/` → 755

---

## Step 3: Configuration

### 3.1 Update Database Configuration

1. **Navigate to:** `backend/config/database.php`
2. **Click "Edit"**
3. **Update with your Plesk database credentials:**

```php
return [
    'host' => 'localhost',
    'database' => 'travelshop_db',  // Your database name from Plesk
    'username' => 'travelshop_user',  // Your database username
    'password' => 'YOUR_DATABASE_PASSWORD',  // Your database password
    'charset' => 'utf8mb4',
    'collation' => 'utf8mb4_unicode_ci',
    'prefix' => 'ts_'
];
```

4. **Save the file**

### 3.2 Update Main Configuration

1. **Navigate to:** `backend/config/config.php`
2. **Update:**

```php
// Change this to your actual domain
define('SITE_URL', 'https://yourdomain.com');
define('ADMIN_EMAIL', 'mail@aroohaleisure.com');
```

3. **Save the file**

### 3.3 Update Backend Integration Script

1. **Navigate to:** `js/backend-integration.js`
2. **Update the API URL:**

```javascript
const BACKEND_URL = '/backend/api';
// Or if backend is in subdomain:
// const BACKEND_URL = 'https://yourdomain.com/backend/api';
```

3. **Save the file**

---

## Step 4: Email Setup

### 4.1 Configure Email in Plesk

1. **Navigate to:** Mail → Email Addresses
2. **Create email** if not exists: `mail@aroohaleisure.com`
3. **Note down:**
   - SMTP server: Usually `mail.yourdomain.com`
   - Port: 587 (TLS) or 465 (SSL)
   - Username: Full email address
   - Password: Your email password

### 4.2 Update Email Configuration

1. **Navigate to:** `backend/config/email.php`
2. **Update with your email settings:**

```php
return [
    'method' => 'smtp',

    'smtp' => [
        'host' => 'mail.yourdomain.com',  // Your mail server
        'port' => 587,
        'username' => 'mail@aroohaleisure.com',
        'password' => 'YOUR_EMAIL_PASSWORD',
        'encryption' => 'tls',
        'from_email' => 'mail@aroohaleisure.com',
        'from_name' => 'Arooha Leisure'
    ],

    'notifications' => [
        'contact_form' => 'mail@aroohaleisure.com',
        'newsletter' => 'mail@aroohaleisure.com',
        'bookings' => 'mail@aroohaleisure.com'
    ]
];
```

3. **Save the file**

---

## Step 5: PHP Settings in Plesk

### 5.1 Update PHP Settings

1. **Navigate to:** Domains → PHP Settings
2. **Update the following:**
   - `upload_max_filesize`: 50M
   - `post_max_size`: 50M
   - `max_execution_time`: 300
   - `max_input_time`: 300
   - `memory_limit`: 256M
3. **Click "OK"**

### 5.2 Enable Required PHP Extensions

Ensure these extensions are enabled:
- ✅ PDO
- ✅ PDO_MySQL
- ✅ mbstring
- ✅ OpenSSL
- ✅ JSON
- ✅ Fileinfo

---

## Step 6: Testing

### 6.1 Test Database Connection

1. **Create test file:** `backend/test.php`

```php
<?php
require_once 'config/config.php';
require_once 'includes/db.php';

try {
    $db = Database::getInstance();
    echo "✅ Database connection successful!";

    // Test query
    $result = $db->fetchOne("SELECT COUNT(*) as count FROM admin_users");
    echo "<br>✅ Admin users found: " . $result['count'];
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>
```

2. **Visit:** `https://yourdomain.com/backend/test.php`
3. **Should see:** "Database connection successful!"
4. **Delete `test.php` after testing**

### 6.2 Test Contact Form

1. **Visit:** `https://yourdomain.com/contact.html`
2. **Fill out** the contact form
3. **Submit** and check for success message
4. **Check email** for notification

### 6.3 Test Newsletter Subscription

1. **Visit:** `https://yourdomain.com/index.html`
2. **Scroll to footer**
3. **Enter email** in newsletter form
4. **Submit** and check for success message

---

## Step 7: Admin Panel Access

### 7.1 Access Admin Panel

1. **Visit:** `https://yourdomain.com/backend/admin/`
2. **Default Login:**
   - Username: `admin`
   - Password: `admin123`

⚠️ **IMPORTANT:** Change the default password immediately!

### 7.2 Change Admin Password

Run this in phpMyAdmin:

```sql
-- Replace 'your_new_password' with your actual password
UPDATE ts_admin_users
SET password = '$2y$10$YOUR_HASHED_PASSWORD'
WHERE username = 'admin';
```

To generate a hashed password, create a temp file `hash.php`:

```php
<?php
echo password_hash('your_new_password', PASSWORD_DEFAULT);
// Delete this file after getting the hash!
?>
```

### 7.3 Admin Panel Features

- **Banner Video Management** - Upload and manage homepage video
- **Packages Management** - Add/edit tour packages
- **Articles/Blog** - Manage blog content
- **Gallery** - Upload gallery images
- **Home Slider** - Manage homepage slider images
- **Testimonials** - Add customer reviews
- **Contact Submissions** - View contact form entries
- **Newsletter Subscribers** - Manage subscribers

---

## Step 8: Security Hardening

### 8.1 Protect Config Files

Add to `backend/.htaccess`:

```apache
<FilesMatch "(config\.php|database\.php|email\.php)$">
    Order allow,deny
    Deny from all
</FilesMatch>
```

### 8.2 Enable HTTPS (SSL)

1. **In Plesk:** Domains → SSL/TLS Certificates
2. **Get free SSL** using Let's Encrypt
3. **Enable:** Permanent SEO-safe redirect from HTTP to HTTPS

### 8.3 Update Error Reporting (Production)

In `backend/config/config.php`:

```php
// Set to 0 in production
error_reporting(0);
ini_set('display_errors', 0);
```

---

## Troubleshooting

### Issue: Database Connection Failed

**Solution:**
1. Verify database credentials in `config/database.php`
2. Check if database exists in Plesk → Databases
3. Verify database user has permissions

### Issue: File Upload Fails

**Solution:**
1. Check folder permissions (should be 755)
2. Verify PHP upload limits in Plesk
3. Check `backend/uploads/` directory exists

### Issue: Emails Not Sending

**Solution:**
1. Verify SMTP credentials in `config/email.php`
2. Test email account in Plesk webmail
3. Check spam folder
4. Try changing port (587 or 465)
5. Verify firewall allows SMTP

### Issue: 500 Internal Server Error

**Solution:**
1. Check PHP error logs in Plesk → Logs
2. Verify all config files have correct syntax
3. Check file permissions
4. Ensure all required PHP extensions are enabled

### Issue: Admin Panel Not Accessible

**Solution:**
1. Check if `backend/admin/` directory exists
2. Verify `.htaccess` is uploaded
3. Clear browser cache
4. Check Plesk → Apache & nginx Settings

---

## API Endpoints Reference

All API endpoints are located at: `https://yourdomain.com/backend/api/`

### Public Endpoints:
- `POST /contact.php` - Contact form submission
- `POST /newsletter.php` - Newsletter subscription
- `GET /banner-video.php` - Get active banner video
- `GET /packages.php` - Get all packages
- `GET /articles.php` - Get all articles
- `GET /gallery.php` - Get gallery images
- `GET /testimonials.php` - Get testimonials
- `GET /slider.php` - Get home slider images

### Protected Endpoints (Require Login):
- All POST/PUT/DELETE operations
- File uploads
- Content management

---

## Support & Maintenance

### Regular Maintenance Tasks:

1. **Backup Database** - Weekly via Plesk → Backup Manager
2. **Check Logs** - Monthly in Plesk → Logs
3. **Update Admin Password** - Every 3 months
4. **Clean Uploads** - Remove unused files monthly
5. **Monitor Email Queue** - Check delivery reports

### Getting Help:

If you encounter issues:
1. Check Plesk error logs
2. Check PHP error logs
3. Verify all configuration files
4. Test API endpoints individually
5. Contact Plesk support for server issues

---

## Summary Checklist

Before going live, ensure:

- [ ] Database created and schema imported
- [ ] All files uploaded with correct permissions
- [ ] Database configuration updated
- [ ] Email configuration updated and tested
- [ ] Site URL updated in config
- [ ] PHP settings adjusted
- [ ] SSL certificate installed and HTTPS enabled
- [ ] Admin password changed from default
- [ ] Contact form tested and working
- [ ] Newsletter subscription tested
- [ ] Email notifications working
- [ ] Admin panel accessible
- [ ] Banner video management tested
- [ ] Error reporting disabled for production
- [ ] Regular backups scheduled

---

## Quick Reference

### File Locations:
- Backend: `/httpdocs/backend/`
- Config: `/httpdocs/backend/config/`
- Uploads: `/httpdocs/backend/uploads/`
- Admin Panel: `/httpdocs/backend/admin/`
- API: `/httpdocs/backend/api/`

### URLs:
- Website: `https://yourdomain.com`
- Admin Panel: `https://yourdomain.com/backend/admin/`
- API Base: `https://yourdomain.com/backend/api/`

### Default Credentials:
- Username: `admin`
- Password: `admin123` (CHANGE THIS!)

---

**Deployment Complete!** 🎉

Your Travelshop backend is now live on Plesk. For additional features or customization, refer to the API documentation or contact your developer.
