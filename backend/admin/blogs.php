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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? null;
    $data = [
        'title' => sanitize($_POST['title']),
        'content' => sanitize($_POST['content']),
        'author' => sanitize($_POST['author'] ?? null),
        'published_at' => empty($_POST['published_at']) ? null : date('Y-m-d H:i:s', strtotime($_POST['published_at'])),
    ];

    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $upload = uploadFile($_FILES['image'], 'image', 'blogs');
        if ($upload['success']) {
            $data['image_url'] = $upload['url'];
            if ($id) {
                $item = db()->fetchOne("SELECT * FROM {$prefix}blogs WHERE id = ?", [$id]);
                if ($item) {
                    deleteFile(basename($item['image_url']), 'image');
                }
            }
        } else {
            $message = "Error: " . $upload['error'];
        }
    }

    if (empty($message)) {
        if ($id) {
            db()->update('blogs', $data, 'id = ?', [$id]);
            $message = "Blog post updated successfully!";
        } else {
            db()->insert('blogs', $data);
            $message = "Blog post added successfully!";
        }
    }
}

if (isset($_GET['delete'])) {
    $item = db()->fetchOne("SELECT * FROM {$prefix}blogs WHERE id = ?", [$_GET['delete']]);
    if ($item) {
        deleteFile(basename($item['image_url']), 'image');
        db()->delete('blogs', 'id = ?', [$_GET['delete']]);
    }
    header('Location: blogs.php');
    exit;
}

$editItem = null;
if (isset($_GET['edit'])) {
    $editItem = db()->fetchOne("SELECT * FROM {$prefix}blogs WHERE id = ?", [$_GET['edit']]);
}

$blogs = db()->fetchAll("SELECT * FROM {$prefix}blogs ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Blogs - <?php echo SITE_NAME; ?></title>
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
        .form-group input, .form-group textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
        .btn { padding: 12px 30px; background: #667eea; color: white; border: none; border-radius: 5px; cursor: pointer; }
        .alert-success { background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #f8f9fa; font-weight: 600; }
        tr:hover { background: #f8f9fa; }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-content">
            <h1><i class="fas fa-blog"></i> Blogs</h1>
            <a href="dashboard.php" class="back-btn"><i class="fas fa-arrow-left"></i> Back</a>
        </div>
    </div>
    <div class="container">
        <?php if ($message): ?><div class="alert-success"><?php echo $message; ?></div><?php endif; ?>
        <div class="card">
            <h2><?php echo $editItem ? 'Edit' : 'Add New'; ?> Blog Post</h2>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?php echo $editItem['id'] ?? ''; ?>">
                <input type="hidden" name="section" value="blogs">
                <div class="form-group">
                    <label>Title *</label>
                    <input type="text" name="title" value="<?php echo $editItem['title'] ?? ''; ?>" required>
                </div>
                <div class="form-group">
                    <label>Content *</label>
                    <textarea name="content" required><?php echo $editItem['content'] ?? ''; ?></textarea>
                </div>
                <div class="form-group">
                    <label>Image</label>
                    <input type="file" name="image" accept="image/*">
                    <p class="help-text">Required dimensions: 370x280px</p>
                    <?php if ($editItem && $editItem['image_url']): ?>
                        <p>Current image: <img src="<?php echo $editItem['image_url']; ?>" alt="" width="100"></p>
                    <?php endif; ?>
                </div>
                <div class="form-group">
                    <label>Author</label>
                    <input type="text" name="author" value="<?php echo $editItem['author'] ?? ''; ?>">
                </div>
                <div class="form-group">
                    <label>Published At</label>
                    <input type="datetime-local" name="published_at" value="<?php echo $editItem['published_at'] ? date('Y-m-d\TH:i', strtotime($editItem['published_at'])) : ''; ?>">
                </div>
                <button type="submit" class="btn"><?php echo $editItem ? 'Update' : 'Add'; ?> Blog Post</button>
                <?php if ($editItem): ?>
                    <a href="blogs.php" class="btn btn-secondary">Cancel</a>
                <?php endif; ?>
            </form>
        </div>
        <div class="card">
            <h2>All Blog Posts (<?php echo count($blogs); ?>)</h2>
            <?php if (empty($blogs)): ?>
                <p>No blog posts yet.</p>
            <?php else: ?>
                <table>
                    <tr>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Published At</th>
                        <th>Action</th>
                    </tr>
                    <?php foreach ($blogs as $blog): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($blog['title']); ?></td>
                        <td><?php echo htmlspecialchars($blog['author']); ?></td>
                        <td><?php echo $blog['published_at'] ? date('Y-m-d', strtotime($blog['published_at'])) : 'Draft'; ?></td>
                        <td>
                            <a href="blogs.php?edit=<?php echo $blog['id']; ?>" class="btn btn-sm">Edit</a>
                            <a href="blogs.php?delete=<?php echo $blog['id']; ?>" onclick="return confirm('Delete?')" class="btn btn-sm btn-danger">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
