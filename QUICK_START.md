# 🚀 Quick Start Guide - Travelshop Backend

## Deploy in 10 Minutes!

---

## Step 1: Upload to Plesk (2 min)

1. Open Plesk File Manager
2. Go to `httpdocs` folder
3. Upload the entire `backend/` folder
4. Upload `js/backend-integration.js`

---

## Step 2: Setup Database (3 min)

1. **Plesk → Databases → Add Database**
   - Name: `travelshop_db`
   - Create user with password

2. **phpMyAdmin → Import**
   - Select file: `backend/database_schema.sql`
   - Click "Go"

---

## Step 3: Configure (3 min)

### Edit 3 Files:

#### A. `backend/config/database.php`
```php
'database' => 'travelshop_db',      // Your database name
'username' => 'your_db_user',        // Your username
'password' => 'your_db_password',    // Your password
```

#### B. `backend/config/email.php`
```php
'host' => 'mail.yourdomain.com',
'username' => 'mail@aroohaleisure.com',
'password' => 'your_email_password',
```

#### C. `backend/config/config.php`
```php
define('SITE_URL', 'https://yourdomain.com');
```

---

## Step 4: Set Permissions (1 min)

Right-click `backend/uploads/` → Change Permissions → `755` (recursive)

---

## Step 5: Test (1 min)

1. **Visit:** `https://yourdomain.com/backend/admin/`
2. **Login:** `admin` / `admin123`
3. **Test Contact Form:** Fill and submit
4. **Upload Banner Video:** Admin panel → Banner Video

---

## ✅ Done!

Your backend is live and working!

---

## Next Steps

1. **Change admin password** (Security!)
2. **Upload your banner video** (Client priority!)
3. **Test email notifications**
4. **Add tour packages**
5. **Enable HTTPS/SSL**

---

## Need Help?

📖 **Full Guide:** `PLESK_DEPLOYMENT_GUIDE.md`
📖 **API Docs:** `backend/README.md`
📖 **Summary:** `BACKEND_SUMMARY.md`

---

## Important URLs

- **Website:** `https://yourdomain.com`
- **Admin Panel:** `https://yourdomain.com/backend/admin/`
- **API:** `https://yourdomain.com/backend/api/`

---

## Default Login

- **Username:** `admin`
- **Password:** `admin123`

⚠️ **CHANGE THIS IMMEDIATELY!**

---

## What Works Right Now

✅ Contact form with email
✅ Newsletter subscription
✅ Banner video management
✅ Admin panel
✅ All APIs active

---

**Questions?** Check the detailed guides! 📚
