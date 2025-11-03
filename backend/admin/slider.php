<?php
session_start();
require_once '../config/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';
requireLogin();

$dbConfig = require BASE_PATH . '/config/database.php';
$prefix = $dbConfig['prefix'];
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['image'])) {
    $upload = uploadFile($_FILES['image'], 'image', $_POST['section'] ?? null);
    if ($upload['success']) {
        $data = [
            'title' => sanitize($_POST['title'] ?? 'Slider Image'),
            'location_name' => sanitize($_POST['location_name'] ?? ''),
            'image_url' => $upload['url'],
            'filename' => $upload['filename'],
            'display_order' => intval($_POST['display_order'] ?? 0),
            'status' => 'active'
        ];
        $id = db()->insert('home_slides', $data);
        if ($id) $message = "Slide added successfully!";
    }
}

if (isset($_GET['delete'])) {
    $item = db()->fetchOne("SELECT * FROM {$prefix}home_slides WHERE id = ?", [$_GET['delete']]);
    if ($item) {
        deleteFile($item['filename'], 'image');
        db()->delete('home_slides', 'id = ?', [$_GET['delete']]);
    }
    header('Location: slider.php');
    exit;
}

$slides = db()->fetchAll("SELECT * FROM {$prefix}home_slides ORDER BY display_order ASC, created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Home Slider - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #f5f5f5; }
        .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; }
        .header-content { max-width: 1200px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; }
        .back-btn { background: rgba(255,255,255,0.2); color: white; padding: 8px 15px; border-radius: 5px; text-decoration: none; }
        .container { max-width: 1200px; margin: 30px auto; padding: 0 20px; }
        .card { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); margin-bottom: 30px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 500; }
        .form-group input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
        .btn { padding: 12px 30px; background: #667eea; color: white; border: none; border-radius: 5px; cursor: pointer; }
        .btn-sm { padding: 5px 10px; font-size: 12px; }
        .btn-danger { background: #dc3545; }
        .alert-success { background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        .slides-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 20px; margin-top: 20px; }
        .slide-item { position: relative; }
        .slide-item img { width: 100%; height: 200px; object-fit: cover; border-radius: 5px; }
        .slide-item .delete-btn { position: absolute; top: 10px; right: 10px; }
        .slide-item .order-badge { position: absolute; top: 10px; left: 10px; background: #667eea; color: white; padding: 5px 10px; border-radius: 3px; font-size: 12px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-content">
            <h1><i class="fas fa-sliders-h"></i> Home Slider</h1>
            <a href="dashboard.php" class="back-btn"><i class="fas fa-arrow-left"></i> Back</a>
        </div>
    </div>
    <div class="container">
        <?php if ($message): ?><div class="alert-success"><?php echo $message; ?></div><?php endif; ?>
        <div class="card">
            <h2>Add New Slide</h2>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="section" value="slider">
                <div class="form-group">
                    <label>Image File *</label>
                    <input type="file" name="image" accept="image/*" required>
                    <p class="help-text">Required dimensions: 270x400px</p>
                </div>
                <div class="form-group">
                    <label>Title</label>
                    <input type="text" name="title" placeholder="Slide Title">
                </div>
                <div class="form-group">
                    <label>Location Name</label>
                    <input type="text" name="location_name">
                </div>
                <div class="form-group">
                    <label>Display Order</label>
                    <input type="number" name="display_order" value="0" min="0">
                </div>
                <button type="submit" class="btn">Add Slide</button>
            </form>
        </div>
        <div class="card">
            <h2>Slider Images (<?php echo count($slides); ?>)</h2>
            <?php if (empty($slides)): ?>
                <p>No slides yet.</p>
            <?php else: ?>
                <div class="slides-grid">
                    <?php foreach ($slides as $slide): ?>
                    <div class="slide-item">
                        <span class="order-badge">Order: <?php echo $slide['display_order']; ?></span>
                        <img src="<?php echo $slide['image_url']; ?>" alt="<?php echo htmlspecialchars($slide['title']); ?>">
                        <a href="?delete=<?php echo $slide['id']; ?>" onclick="return confirm('Delete?')" class="btn btn-sm btn-danger delete-btn">Delete</a>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
