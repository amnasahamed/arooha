<?php
session_start();
require_once '../config/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

requireLogin();
checkSessionTimeout();

$user = getCurrentUser();

// Get statistics
$dbConfig = require BASE_PATH . '/config/database.php';
$prefix = $dbConfig['prefix'];
$stats = [];
$stats['contacts'] = db()->fetchOne("SELECT COUNT(*) as count FROM {$prefix}contacts WHERE status = 'pending'")['count'];
$stats['newsletters'] = db()->fetchOne("SELECT COUNT(*) as count FROM {$prefix}newsletter_subscribers WHERE status = 'active'")['count'];
$stats['packages'] = db()->fetchOne("SELECT COUNT(*) as count FROM {$prefix}packages WHERE status = 'active'")['count'];
$stats['articles'] = db()->fetchOne("SELECT COUNT(*) as count FROM {$prefix}articles WHERE status = 'active'")['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #f5f5f5; }

        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .header h1 { font-size: 24px; }
        .user-info { display: flex; align-items: center; gap: 15px; }
        .logout-btn {
            background: rgba(255,255,255,0.2);
            color: white;
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
        }

        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .stat-card h3 {
            color: #666;
            font-size: 14px;
            margin-bottom: 10px;
        }
        .stat-card .number {
            font-size: 32px;
            font-weight: bold;
            color: #667eea;
        }
        .stat-card i {
            float: right;
            font-size: 40px;
            color: #667eea;
            opacity: 0.3;
        }

        .sections-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }
        .section-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .section-card h2 {
            font-size: 18px;
            margin-bottom: 15px;
            color: #333;
        }
        .section-card ul {
            list-style: none;
        }
        .section-card li {
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }
        .section-card li:last-child {
            border-bottom: none;
        }
        .section-card a {
            color: #667eea;
            text-decoration: none;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .section-card a:hover {
            color: #764ba2;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-content">
            <h1><i class="fas fa-tachometer-alt"></i> Admin Dashboard</h1>
            <div class="user-info">
                <span><i class="fas fa-user"></i> <?php echo htmlspecialchars($user['username']); ?></span>
                <a href="?logout=1" class="logout-btn" onclick="return confirm('Are you sure you want to logout?')">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="stats-grid">
            <div class="stat-card">
                <i class="fas fa-envelope"></i>
                <h3>Pending Contacts</h3>
                <div class="number"><?php echo $stats['contacts']; ?></div>
            </div>
            <div class="stat-card">
                <i class="fas fa-newspaper"></i>
                <h3>Newsletter Subscribers</h3>
                <div class="number"><?php echo $stats['newsletters']; ?></div>
            </div>
            <div class="stat-card">
                <i class="fas fa-box"></i>
                <h3>Active Packages</h3>
                <div class="number"><?php echo $stats['packages']; ?></div>
            </div>
            <div class="stat-card">
                <i class="fas fa-blog"></i>
                <h3>Published Articles</h3>
                <div class="number"><?php echo $stats['articles']; ?></div>
            </div>
        </div>

        <div class="sections-grid">
            <div class="section-card">
                <h2><i class="fas fa-cog"></i> Content Management</h2>
                <ul>
                    <li><a href="banner-video.php">Banner Video Management <i class="fas fa-chevron-right"></i></a></li>
                    <li><a href="packages.php">Tour Packages <i class="fas fa-chevron-right"></i></a></li>
                    <li><a href="articles.php">Blog Articles <i class="fas fa-chevron-right"></i></a></li>
                    <li><a href="gallery.php">Gallery <i class="fas fa-chevron-right"></i></a></li>
                    <li><a href="slider.php">Home Slider <i class="fas fa-chevron-right"></i></a></li>
                    <li><a href="testimonials.php">Testimonials <i class="fas fa-chevron-right"></i></a></li>
                </ul>
            </div>

            <div class="section-card">
                <h2><i class="fas fa-users"></i> User Management</h2>
                <ul>
                    <li><a href="contacts.php">Contact Form Submissions <i class="fas fa-chevron-right"></i></a></li>
                    <li><a href="newsletter.php">Newsletter Subscribers <i class="fas fa-chevron-right"></i></a></li>
                </ul>
            </div>

            <div class="section-card">
                <h2><i class="fas fa-info-circle"></i> Quick Links</h2>
                <ul>
                    <li><a href="../api/" target="_blank">API Documentation <i class="fas fa-external-link-alt"></i></a></li>
                    <li><a href="<?php echo SITE_URL; ?>" target="_blank">View Website <i class="fas fa-external-link-alt"></i></a></li>
                </ul>
            </div>
        </div>
    </div>

    <?php
    // Handle logout
    if (isset($_GET['logout'])) {
        logout();
        header('Location: index.php');
        exit;
    }
    ?>
</body>
</html>
