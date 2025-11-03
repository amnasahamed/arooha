# Travelshop Backend - PHP API for Plesk

**Lightweight, secure, and Plesk-optimized backend system for Arooha Leisure - Travelshop website**

---

## Overview

This is a complete PHP-based backend system specifically designed for Plesk hosting. It provides all the necessary APIs and admin interfaces to manage your travel website content dynamically.

## Features

### ✅ Client Priority Features
- **Banner Video Management** - Upload and change homepage banner videos dynamically
- **Contact Form** - Working contact form with email notifications
- **Newsletter Subscription** - Email subscription system with confirmations

### ✅ Content Management
- **Tour Packages** - Complete CRUD for travel packages with pricing, itineraries, and images
- **Blog/Articles** - Manage blog content with rich text support
- **Gallery** - Image gallery management
- **Home Slider** - Homepage slider images
- **Testimonials** - Customer reviews and ratings
- **Services** - Service listings

### ✅ Admin Features
- **Simple Admin Panel** - Clean, intuitive interface
- **Secure Authentication** - Password-protected admin access
- **Email Notifications** - Automatic email alerts for form submissions
- **File Upload** - Secure image and video upload system

### ✅ Plesk Optimized
- **No Node.js Required** - Pure PHP solution
- **Easy Configuration** - Simple config files
- **MySQL/MariaDB** - Uses Plesk's built-in database
- **Email Integration** - Works with Plesk email accounts
- **.htaccess Ready** - SEO-friendly URLs

---

## What's Included

### Backend Structure

```
backend/
├── api/                    # API Endpoints
│   ├── auth.php           # Authentication
│   ├── banner-video.php   # Banner video management (Priority!)
│   ├── contact.php        # Contact form
│   ├── newsletter.php     # Newsletter subscriptions
│   ├── packages.php       # Tour packages
│   ├── articles.php       # Blog articles
│   ├── gallery.php        # Gallery management
│   ├── slider.php         # Home slider
│   ├── testimonials.php   # Customer reviews
│   └── upload.php         # File uploads
│
├── admin/                 # Admin Panel
│   ├── index.php         # Login page
│   └── dashboard.php     # Admin dashboard
│
├── config/               # Configuration Files
│   ├── config.php       # Main config
│   ├── database.php     # Database credentials
│   └── email.php        # Email settings
│
├── includes/            # Core Files
│   ├── db.php          # Database handler
│   ├── functions.php   # Helper functions
│   ├── email.php       # Email handler
│   └── auth.php        # Authentication
│
├── uploads/            # File Uploads
│   ├── images/        # Uploaded images
│   ├── videos/        # Uploaded videos
│   └── documents/     # Other files
│
├── .htaccess          # Apache configuration
└── database_schema.sql # Database structure
```

---

## Quick Start

### 1. Database Setup
```sql
-- Import this file in Plesk phpMyAdmin
backend/database_schema.sql
```

### 2. Configure Database
Edit `backend/config/database.php`:
```php
'host' => 'localhost',
'database' => 'your_database_name',
'username' => 'your_db_user',
'password' => 'your_db_password',
```

### 3. Configure Email
Edit `backend/config/email.php`:
```php
'host' => 'mail.yourdomain.com',
'username' => 'mail@aroohaleisure.com',
'password' => 'your_email_password',
```

### 4. Update Site URL
Edit `backend/config/config.php`:
```php
define('SITE_URL', 'https://yourdomain.com');
```

### 5. Access Admin Panel
```
URL: https://yourdomain.com/backend/admin/
Username: admin
Password: admin123 (CHANGE THIS!)
```

---

## API Reference

### Public Endpoints

#### Get Banner Video
```
GET /backend/api/banner-video.php
```

#### Submit Contact Form
```
POST /backend/api/contact.php
Body: {
  first_name, last_name, email, phone, comments
}
```

#### Subscribe to Newsletter
```
POST /backend/api/newsletter.php
Body: { email }
```

#### Get Packages
```
GET /backend/api/packages.php?status=active&page=1
```

#### Get Package Details
```
GET /backend/api/packages.php?id={package_id}
```

#### Get Articles
```
GET /backend/api/articles.php?status=active&page=1
```

#### Get Gallery
```
GET /backend/api/gallery.php
```

#### Get Testimonials
```
GET /backend/api/testimonials.php
```

#### Get Home Slider
```
GET /backend/api/slider.php
```

### Protected Endpoints (Require Admin Login)

All POST/PUT/DELETE operations require authentication via session.

---

## Database Schema

### Main Tables
- `ts_admin_users` - Admin user accounts
- `ts_banner_videos` - Homepage banner videos
- `ts_packages` - Tour packages
- `ts_package_days` - Package itineraries
- `ts_package_pricing` - Package pricing details
- `ts_package_highlight_images` - Package images
- `ts_articles` - Blog articles
- `ts_gallery` - Gallery images
- `ts_home_slides` - Homepage slider
- `ts_testimonials` - Customer reviews
- `ts_contacts` - Contact form submissions
- `ts_newsletter_subscribers` - Newsletter emails

---

## Security Features

✅ **SQL Injection Prevention** - PDO prepared statements
✅ **XSS Protection** - Input sanitization
✅ **CSRF Protection** - Token validation
✅ **Password Hashing** - bcrypt encryption
✅ **Session Management** - Secure session handling
✅ **File Upload Validation** - Type and size checks
✅ **Protected Config Files** - .htaccess restrictions

---

## File Upload Limits

- **Images:** 50MB max, JPG/PNG/GIF/WEBP
- **Videos:** 50MB max, MP4/WEBM/OGG
- **Path:** `backend/uploads/[images|videos]/`

---

## Email Configuration

### SMTP Settings (Recommended)
- Method: SMTP
- Port: 587 (TLS) or 465 (SSL)
- Encryption: TLS
- Authentication: Required

### PHP mail() (Alternative)
Set `'method' => 'mail'` in email config

---

## Frontend Integration

The website forms automatically connect to the backend via:
```javascript
// File: js/backend-integration.js
const BACKEND_URL = '/backend/api';
```

### Forms Connected:
✅ Contact Form (contact.html)
✅ Newsletter Subscription (footer on all pages)
✅ Banner Video (dynamic loading on homepage)

---

## Deployment Checklist

Before going live:

- [ ] Import database schema
- [ ] Update database credentials
- [ ] Update email configuration
- [ ] Set correct SITE_URL
- [ ] Change default admin password
- [ ] Set folder permissions (755 for uploads/)
- [ ] Test contact form
- [ ] Test newsletter subscription
- [ ] Test banner video upload
- [ ] Verify email notifications
- [ ] Enable HTTPS/SSL
- [ ] Disable error display in production

---

## Admin Panel Features

### Banner Video Management (Priority!)
- Upload new banner videos
- Change video heading and description
- Activate/deactivate videos

### Package Management
- Add/edit/delete tour packages
- Manage pricing tiers
- Day-by-day itineraries
- Upload package images
- Set availability

### Content Management
- Blog articles with rich text
- Gallery images
- Homepage slider
- Customer testimonials

### User Management
- View contact submissions
- Mark contacts as contacted/pending
- View newsletter subscribers
- Export email lists

---

## Troubleshooting

### Database Connection Failed
- Check credentials in `config/database.php`
- Verify database exists in Plesk
- Check user permissions

### Email Not Sending
- Verify SMTP credentials
- Check spam folder
- Try alternative port (587/465)
- Test email account in webmail

### File Upload Failed
- Check folder permissions (755)
- Verify PHP upload limits
- Check disk space

### 500 Error
- Check PHP error logs in Plesk
- Verify all config files
- Check file permissions

---

## Performance Tips

1. **Enable Gzip** - Already configured in .htaccess
2. **Image Optimization** - Compress images before upload
3. **Database Indexes** - Already created in schema
4. **Caching** - Consider enabling OPcache in Plesk
5. **CDN** - Use for static assets in production

---

## Support

### Documentation
- **Full Guide:** `PLESK_DEPLOYMENT_GUIDE.md`
- **API Docs:** This file
- **Database Schema:** `database_schema.sql`

### Common Tasks

**Change Admin Password:**
```php
// Run in phpMyAdmin
UPDATE ts_admin_users
SET password = '$2y$10$...'
WHERE username = 'admin';
```

**Add New Admin User:**
```sql
INSERT INTO ts_admin_users (username, email, password)
VALUES ('newadmin', 'admin@example.com', '$2y$10$...');
```

**Clear Sessions:**
```php
// Delete all session files or restart PHP-FPM in Plesk
```

---

## Requirements

- PHP 7.4 or higher
- MySQL 5.7+ or MariaDB 10.2+
- Apache with mod_rewrite
- OpenSSL
- PDO & PDO_MySQL extensions
- Fileinfo extension
- Mbstring extension

---

## Credits

**Developed for:** Arooha Leisure - Travelshop
**Optimized for:** Plesk Hosting
**Version:** 1.0
**Last Updated:** 2025

---

## License

Proprietary - All rights reserved by Arooha Leisure

---

**Need Help?**

Refer to the complete `PLESK_DEPLOYMENT_GUIDE.md` for detailed step-by-step instructions.
