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

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_article'])) {
    $slug = generateSlug($_POST['title']);
    $data = [
        'title' => sanitize($_POST['title']),
        'slug' => $slug,
        'author' => sanitize($_POST['author'] ?? 'Admin'),
        'content' => $_POST['content'],
        'description' => sanitize($_POST['description'] ?? ''),
        'status' => 'active'
    ];
    $id = db()->insert('articles', $data);
    if ($id) $message = "Article created successfully!";
}

if (isset($_GET['delete'])) {
    db()->delete('articles', 'id = ?', [$_GET['delete']]);
    header('Location: articles.php');
    exit;
}

$articles = db()->fetchAll("SELECT * FROM {$prefix}articles ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Blog Articles - <?php echo SITE_NAME; ?></title>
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
        .form-group textarea { min-height: 150px; }
        .btn { padding: 12px 30px; background: #667eea; color: white; border: none; border-radius: 5px; cursor: pointer; }
        .btn-sm { padding: 5px 10px; font-size: 12px; }
        .btn-danger { background: #dc3545; }
        .alert-success { background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #f8f9fa; }
        tr:hover { background: #f8f9fa; }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-content">
            <h1><i class="fas fa-blog"></i> Blog Articles</h1>
            <a href="dashboard.php" class="back-btn"><i class="fas fa-arrow-left"></i> Back</a>
        </div>
    </div>
    <div class="container">
        <?php if ($message): ?><div class="alert-success"><?php echo $message; ?></div><?php endif; ?>
        <div class="card">
            <h2>Add New Article</h2>
            <form method="POST">
                <div class="form-group">
                    <label>Title *</label>
                    <input type="text" name="title" required>
                </div>
                <div class="form-group">
                    <label>Author</label>
                    <input type="text" name="author" value="Admin">
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <input type="text" name="description">
                </div>
                <div class="form-group">
                    <label>Content *</label>
                    <textarea name="content" required></textarea>
                </div>
                <button type="submit" name="add_article" class="btn">Create Article</button>
            </form>
        </div>
        <div class="card">
            <h2>All Articles (<?php echo count($articles); ?>)</h2>
            <?php if (empty($articles)): ?>
                <p>No articles yet.</p>
            <?php else: ?>
                <table>
                    <tr><th>Title</th><th>Author</th><th>Created</th><th>Action</th></tr>
                    <?php foreach ($articles as $art): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($art['title']); ?></td>
                        <td><?php echo htmlspecialchars($art['author']); ?></td>
                        <td><?php echo date('M j, Y', strtotime($art['created_at'])); ?></td>
                        <td><a href="?delete=<?php echo $art['id']; ?>" onclick="return confirm('Delete?')" class="btn btn-sm btn-danger">Delete</a></td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
