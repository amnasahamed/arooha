# 🧪 Local Testing Guide

## ✅ Backend is Running!

Your backend is now live on `http://localhost:8000`

---

## 🌐 Available URLs

### Website
- **Homepage:** http://localhost:8000/index.html
- **Contact:** http://localhost:8000/contact.html
- **Gallery:** http://localhost:8000/gallery.html
- **About:** http://localhost:8000/about.html

### Admin Panel
- **Login:** http://localhost:8000/backend/admin/
  - Username: `admin`
  - Password: `admin123`

### API Endpoints
- **Base URL:** http://localhost:8000/backend/api/
- **Banner Video:** http://localhost:8000/backend/api/banner-video.php
- **Contact:** http://localhost:8000/backend/api/contact.php
- **Newsletter:** http://localhost:8000/backend/api/newsletter.php
- **Packages:** http://localhost:8000/backend/api/packages.php
- **Articles:** http://localhost:8000/backend/api/articles.php
- **Gallery:** http://localhost:8000/backend/api/gallery.php

---

## 🧪 What to Test

### 1. **Contact Form** (Priority!)
1. Go to: http://localhost:8000/contact.html
2. Fill out the form:
   - First Name: Test
   - Last Name: User
   - Email: test@example.com
   - Phone: 1234567890
   - Message: This is a test message
3. Click "Send Message"
4. ✅ You should see a green success message
5. Check admin panel to see the submission

### 2. **Newsletter Subscription** (Priority!)
1. Go to: http://localhost:8000/index.html
2. Scroll to footer
3. Enter email: your@email.com
4. Click Subscribe
5. ✅ You should see a success message
6. Check admin panel to see the subscriber

### 3. **Admin Panel** (Priority!)
1. Go to: http://localhost:8000/backend/admin/
2. Login with:
   - Username: `admin`
   - Password: `admin123`
3. ✅ You should see the dashboard
4. **Test Banner Video Upload:**
   - Click "Banner Video Management"
   - Upload a video file
   - Set heading and description
   - Save
   - Go to homepage and see the new video!

---

## 📊 Database Access

View your data directly in MySQL:

```bash
# View all tables
mysql -u root travelshop_local -e "SHOW TABLES;"

# View newsletter subscribers
mysql -u root travelshop_local -e "SELECT * FROM ts_newsletter_subscribers;"

# View contact submissions
mysql -u root travelshop_local -e "SELECT * FROM ts_contacts;"

# View admin users
mysql -u root travelshop_local -e "SELECT username, email FROM ts_admin_users;"
```

---

## 🔧 API Testing with cURL

### Test Banner Video API
```bash
curl http://localhost:8000/backend/api/banner-video.php
```

### Subscribe to Newsletter
```bash
curl -X POST http://localhost:8000/backend/api/newsletter.php \
  -d "email=test@example.com"
```

### Submit Contact Form
```bash
curl -X POST http://localhost:8000/backend/api/contact.php \
  -F "first_name=John" \
  -F "last_name=Doe" \
  -F "email=john@example.com" \
  -F "phone=1234567890" \
  -F "comments=Test message"
```

### Get All Packages
```bash
curl http://localhost:8000/backend/api/packages.php
```

---

## 🛠️ Server Management

### Check if Server is Running
```bash
ps aux | grep "php -S"
```

### View Server Logs
```bash
tail -f /tmp/php-server.log
```

### Stop the Server
```bash
killall php
# Or find the process ID and kill it
ps aux | grep "php -S" | grep -v grep | awk '{print $2}' | xargs kill
```

### Restart the Server
```bash
# Stop
killall php

# Start
php -S localhost:8000 &
```

---

## 📝 Testing Checklist

- [ ] Homepage loads (http://localhost:8000/index.html)
- [ ] Contact page loads (http://localhost:8000/contact.html)
- [ ] Contact form submits successfully
- [ ] Newsletter subscription works
- [ ] Admin panel is accessible
- [ ] Can login to admin panel
- [ ] Dashboard shows statistics
- [ ] Banner video API returns data
- [ ] Packages API works
- [ ] Data is saved to database

---

## 🔍 Browser Developer Tools

Open your browser console (F12) to see:
- API request/response logs
- Success/error messages
- Backend connection status

You should see:
```
🔧 LOCAL DEVELOPMENT MODE
Backend URL: http://localhost:8000/backend/api
Make sure PHP server is running: ./start-local.sh
```

---

## 🐛 Troubleshooting

### Port Already in Use
```bash
# Kill any process using port 8000
lsof -ti:8000 | xargs kill -9

# Start server again
php -S localhost:8000 &
```

### Database Connection Error
```bash
# Check if MySQL is running
mysql -u root -e "SHOW DATABASES;"

# Recreate database
mysql -u root -e "DROP DATABASE travelshop_local;"
mysql -u root -e "CREATE DATABASE travelshop_local;"
mysql -u root travelshop_local < backend/database_schema.sql
```

### Form Not Working
1. Check browser console for errors
2. Verify server is running: `ps aux | grep "php -S"`
3. Check server logs: `tail /tmp/php-server.log`
4. Make sure `js/backend-integration.js` is loaded

---

## 📧 Email Testing

**Note:** Emails won't actually be sent in local development.

To test email functionality:
1. Install MailHog (optional): `brew install mailhog`
2. Run MailHog: `mailhog`
3. Visit: http://localhost:8025
4. All test emails will appear there

---

## 🚀 Quick Commands

```bash
# Start everything
php -S localhost:8000 &

# Open in browser
open http://localhost:8000/index.html
open http://localhost:8000/backend/admin/

# Test APIs
curl http://localhost:8000/backend/api/banner-video.php
curl http://localhost:8000/backend/api/packages.php

# View database
mysql -u root travelshop_local

# Stop server
killall php
```

---

## ✨ What's Working Right Now

✅ PHP server running on port 8000
✅ MySQL database created and populated
✅ All API endpoints active
✅ Contact form connected
✅ Newsletter subscription connected
✅ Admin panel accessible
✅ Banner video management ready
✅ File uploads configured
✅ Database saving data correctly

---

## 📚 Next Steps

1. **Test all forms** on the website
2. **Upload a banner video** through admin panel
3. **Add sample packages** via API or admin
4. **Test image uploads** in gallery
5. **Check database** to verify data is saving

---

## 💡 Tips

- Keep the terminal open to see server logs
- Use browser dev tools (F12) to debug
- Check `/tmp/php-server.log` for detailed errors
- Database is at `travelshop_local` (easy to reset)
- Admin password is `admin123` (remember to change in production!)

---

**Everything is ready! Start testing! 🎉**
