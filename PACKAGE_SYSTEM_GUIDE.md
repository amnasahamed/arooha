# Dynamic Package Management System Guide

## Overview
Your backend now supports fully dynamic package detail pages. When you add a package through the admin panel, a complete detail page (like europe.html) is automatically generated from the database.

## How It Works

### 1. Admin Panel Workflow

**Step 1: Create a Package**
- Go to: http://localhost:8000/backend/admin/packages.php
- Fill in all package details:
  - Basic info (name, location, price, days/nights)
  - Breadcrumb title (e.g., "Netherlands | Germany | Switzerland")
  - Heading (main description)
  - Tour inclusions (one per line)
  - Tour exclusions (one per line)
  - Terms and conditions
  - Google Maps embed URL
- Click "Create Package"
- A unique slug will be auto-generated (e.g., "europe-package")

**Step 2: Add Itinerary Days**
- Click the "Itinerary" button next to your package
- Add each day with:
  - Day number (1, 2, 3...)
  - Title (e.g., "Arrival - Amsterdam - 29 November")
  - Full description of activities
- Days will appear as collapsible sections on the frontend

**Step 3: Add Pricing Options**
- Click the "Pricing" button next to your package
- Add pricing rows with:
  - Departure date
  - Prices for: Adult, Single, Child (6-11), Child (2-5), Infant
- Multiple departure dates supported
- All prices displayed in a table with "Book Now" buttons

**Step 4: Add Highlight Images**
- Click the "Highlights" button next to your package
- Upload images that showcase the package
- Optional: Add captions to images
- These appear in the sidebar of the package detail page

### 2. Frontend Access

**Dynamic URL Structure:**
```
http://localhost:8000/package-detail.php?slug=your-package-slug
```

**Example:**
If you create a package named "Europe Tour", the slug will be "europe-tour"
Access it at: `http://localhost:8000/package-detail.php?slug=europe-tour`

### 3. What Gets Displayed

The dynamic page includes everything from europe.html:
- ✅ Breadcrumb with custom title
- ✅ Package name and location
- ✅ Duration (days/nights)
- ✅ Date range (if set)
- ✅ Pickup & drop information
- ✅ Full day-by-day itinerary (collapsible)
- ✅ Inclusions list with checkmarks
- ✅ Exclusions list with X marks
- ✅ Pricing table with all categories
- ✅ Terms and conditions
- ✅ Highlight images in sidebar
- ✅ Google Maps integration
- ✅ "Book Now" buttons linking to contact form

### 4. Linking to Package Pages

**From Package List Page:**
Update your tourlist.html to link to packages dynamically:
```html
<a href="package-detail.php?slug=europe-tour">View Package</a>
```

**From Homepage/Widgets:**
```html
<a href="package-detail.php?slug=maldives-escape">Maldives Escape</a>
```

### 5. Database Tables Used

```
ts_packages                    → Main package info
ts_package_days                → Itinerary days
ts_package_pricing             → Pricing table
ts_package_highlight_images    → Sidebar images
```

### 6. Features

**Auto-Generated Slugs:**
- "Europe Tour" → "europe-tour"
- "Maldives Beach Escape" → "maldives-beach-escape"
- Ensures clean, SEO-friendly URLs

**Edit Capabilities:**
- Edit package details anytime
- Edit/delete itinerary days
- Edit/delete pricing rows
- Delete highlight images

**Frontend Integration:**
- Uses your existing HTML/CSS design
- Matches europe.html exactly
- Responsive and mobile-friendly
- All existing JavaScript works

### 7. Testing Your Packages

1. **Create a test package:**
   - Login: http://localhost:8000/backend/admin/
   - Go to Packages
   - Add a complete package with all details

2. **View the generated page:**
   - Note the slug from the packages list
   - Visit: `http://localhost:8000/package-detail.php?slug=YOUR-SLUG`

3. **Verify all sections:**
   - Check breadcrumb displays correctly
   - Test itinerary collapse/expand
   - Verify pricing table
   - Confirm highlight images load
   - Test map embed

### 8. For Plesk Deployment

When deploying to Plesk:

1. **Update database_updates.sql:**
   - Run the SQL updates on your Plesk database

2. **Update backend/config/database.php:**
   ```php
   'host' => 'localhost',
   'database' => 'your_plesk_database_name',
   'username' => 'your_db_username',
   'password' => 'your_db_password',
   ```

3. **Update backend/config/config.php:**
   ```php
   define('SITE_URL', 'https://yourdomain.com');
   ```

4. **Upload all files** via FTP/File Manager

5. **Set permissions:**
   ```
   backend/uploads/images/   → 755
   backend/uploads/videos/   → 755
   ```

6. **Access admin panel:**
   `https://yourdomain.com/backend/admin/`

### 9. Quick Reference: Admin URLs

```
Dashboard:              /backend/admin/dashboard.php
Packages Management:    /backend/admin/packages.php
Itinerary (for pkg 1):  /backend/admin/package-itinerary.php?package_id=1
Pricing (for pkg 1):    /backend/admin/package-pricing.php?package_id=1
Highlights (for pkg 1): /backend/admin/package-highlights.php?package_id=1
```

### 10. Tips

✅ **Always add at least:**
- 1 itinerary day
- 1 pricing option
- 2-3 highlight images

✅ **For inclusions/exclusions:**
- Write each item on a new line
- Will automatically format with checkmarks/X marks

✅ **For terms and conditions:**
- Can use paragraphs (line breaks preserved)
- HTML not needed, just plain text

✅ **For Google Maps:**
- Use the embed URL (starts with https://www.google.com/maps/embed...)
- Get from Google Maps → Share → Embed a map

## Support

If any package detail page doesn't display correctly:
1. Check the database has data in all related tables
2. Verify the slug in the URL matches the package slug
3. Ensure the package status is 'active'
4. Check PHP error logs for any issues

---

**Your package management system is now fully functional!** 🎉

Every package you create will automatically have a complete detail page matching your existing design.
