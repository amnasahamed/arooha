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

if (!isset($_GET['package_id'])) {
    header('Location: packages.php');
    exit;
}

$packageId = intval($_GET['package_id']);
$package = db()->fetchOne("SELECT * FROM {$prefix}packages WHERE id = ?", [$packageId]);

if (!$package) {
    header('Location: packages.php');
    exit;
}

// Handle image upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['image'])) {
    $upload = uploadFile($_FILES['image'], 'image', $_POST['section'] ?? null);
    if ($upload['success']) {
        $data = [
            'package_id' => $packageId,
            'image_url' => $upload['url'],
            'filename' => $upload['filename'],
            'caption' => sanitize($_POST['caption'] ?? '')
        ];
        db()->insert('package_highlight_images', $data);
        $message = "Highlight image added successfully!";
        header("Location: package-highlights.php?package_id=$packageId&msg=added");
        exit;
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $item = db()->fetchOne("SELECT * FROM {$prefix}package_highlight_images WHERE id = ? AND package_id = ?", [$_GET['delete'], $packageId]);
    if ($item) {
        deleteFile($item['filename'], 'image');
        db()->delete('package_highlight_images', 'id = ? AND package_id = ?', [$_GET['delete'], $packageId]);
    }
    header("Location: package-highlights.php?package_id=$packageId&msg=deleted");
    exit;
}

if (isset($_GET['msg']) && $_GET['msg'] == 'added') $message = 'Highlight image added successfully!';
if (isset($_GET['msg']) && $_GET['msg'] == 'deleted') $message = 'Image deleted successfully!';

$highlights = db()->fetchAll("SELECT * FROM {$prefix}package_highlight_images WHERE package_id = ? ORDER BY id ASC", [$packageId]);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Package Highlights - <?php echo htmlspecialchars($package['name']); ?></title>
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
        .form-group label { display: block; margin-bottom: 5px; font-weight: 500; color: #333; }
        .form-group input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px; }
        .btn { padding: 12px 30px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; border-radius: 5px; font-size: 16px; cursor: pointer; text-decoration: none; display: inline-block; }
        .btn-sm { padding: 5px 10px; font-size: 12px; }
        .btn-danger { background: #dc3545; }
        .alert-success { background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        .package-info { background: #f8f9fa; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        .highlights-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; margin-top: 20px; }
        .highlight-item { position: relative; border: 1px solid #ddd; border-radius: 5px; overflow: hidden; }
        .highlight-item img { width: 100%; height: 250px; object-fit: cover; }
        .highlight-item .caption { padding: 10px; background: #f8f9fa; }
        .highlight-item .delete-btn { position: absolute; top: 10px; right: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-content">
            <h1><i class="fas fa-images"></i> Package Highlight Images</h1>
            <a href="packages.php" class="back-btn"><i class="fas fa-arrow-left"></i> Back to Packages</a>
        </div>
    </div>
    <div class="container">
        <?php if ($message): ?>
            <div class="alert-success"><?php echo $message; ?></div>
        <?php endif; ?>

        <div class="package-info">
            <h3><?php echo htmlspecialchars($package['name']); ?></h3>
            <p><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($package['location']); ?></p>
        </div>

        <div class="card">
            <h2>Add Highlight Image</h2>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="section" value="highlights">
                <div class="form-group">
                    <label>Image File *</label>
                    <input type="file" name="image" accept="image/*" required>
                    <p class="help-text">Required dimensions: 270x270px</p>
                </div>
                <div class="form-group">
                    <label>Caption (Optional)</label>
                    <input type="text" name="caption" placeholder="Image caption">
                </div>
                <button type="submit" class="btn">Add Highlight Image</button>
            </form>
        </div>

        <div class="card">
            <h2>Highlight Images (<?php echo count($highlights); ?>)</h2>
            <p style="color: #666; margin-bottom: 20px;">These images will be displayed in the sidebar of the package detail page.</p>
            <?php if (empty($highlights)): ?>
                <p style="margin-top: 20px;">No highlight images yet.</p>
            <?php else: ?>
                <div class="highlights-grid">
                    <?php foreach ($highlights as $highlight): ?>
                    <div class="highlight-item">
                        <img src="<?php echo $highlight['image_url']; ?>" alt="<?php echo htmlspecialchars($highlight['caption']); ?>">
                        <?php if (!empty($highlight['caption'])): ?>
                            <div class="caption"><?php echo htmlspecialchars($highlight['caption']); ?></div>
                        <?php endif; ?>
                        <a href="?package_id=<?php echo $packageId; ?>&delete=<?php echo $highlight['id']; ?>"
                           onclick="return confirm('Delete this image?')"
                           class="btn btn-sm btn-danger delete-btn">Delete</a>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
