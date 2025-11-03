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
            'title' => sanitize($_POST['title'] ?? 'Gallery Image'),
            'location_name' => sanitize($_POST['location_name'] ?? ''),
            'image_url' => $upload['url'],
            'filename' => $upload['filename'],
            'status' => 'active'
        ];
        $id = db()->insert('gallery', $data);
        if ($id) $message = "Image uploaded successfully!";
    }
}

if (isset($_GET['delete'])) {
    $item = db()->fetchOne("SELECT * FROM {$prefix}gallery WHERE id = ?", [$_GET['delete']]);
    if ($item) {
        deleteFile($item['filename'], 'image');
        db()->delete('gallery', 'id = ?', [$_GET['delete']]);
    }
    header('Location: gallery.php');
    exit;
}

$images = db()->fetchAll("SELECT * FROM {$prefix}gallery ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Gallery - <?php echo SITE_NAME; ?></title>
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
        .gallery-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 20px; margin-top: 20px; }
        .gallery-item { position: relative; }
        .gallery-item img { width: 100%; height: 200px; object-fit: cover; border-radius: 5px; }
        .gallery-item .delete-btn { position: absolute; top: 10px; right: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-content">
            <h1><i class="fas fa-images"></i> Gallery</h1>
            <a href="dashboard.php" class="back-btn"><i class="fas fa-arrow-left"></i> Back</a>
        </div>
    </div>
    <div class="container">
        <?php if ($message): ?><div class="alert-success"><?php echo $message; ?></div><?php endif; ?>
        <div class="card">
            <h2>Upload New Image</h2>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="section" value="gallery">
                <div class="form-group">
                    <label>Image File *</label>
                    <input type="file" name="image" accept="image/*" required>
                    <p class="help-text">Required dimensions: 800x600px</p>
                </div>
                <div class="form-group">
                    <label>Title</label>
                    <input type="text" name="title" placeholder="Gallery Image">
                </div>
                <div class="form-group">
                    <label>Location Name</label>
                    <input type="text" name="location_name">
                </div>
                <button type="submit" class="btn">Upload Image</button>
            </form>
        </div>
        <div class="card">
            <h2>Gallery Images (<?php echo count($images); ?>)</h2>
            <?php if (empty($images)): ?>
                <p>No images yet.</p>
            <?php else: ?>
                <div class="gallery-grid">
                    <?php foreach ($images as $img): ?>
                    <div class="gallery-item">
                        <img src="<?php echo $img['image_url']; ?>" alt="<?php echo htmlspecialchars($img['title']); ?>">
                        <a href="?delete=<?php echo $img['id']; ?>" onclick="return confirm('Delete?')" class="btn btn-sm btn-danger delete-btn">Delete</a>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
