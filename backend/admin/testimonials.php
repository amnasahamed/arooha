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
            'name' => sanitize($_POST['name']),
            'designation' => sanitize($_POST['designation'] ?? ''),
            'description' => sanitize($_POST['description']),
            'rating' => intval($_POST['rating'] ?? 5),
            'image_url' => $upload['url'],
            'filename' => $upload['filename'],
            'status' => 'active'
        ];
        $id = db()->insert('testimonials', $data);
        if ($id) $message = "Testimonial added successfully!";
    }
}

if (isset($_GET['delete'])) {
    $item = db()->fetchOne("SELECT * FROM {$prefix}testimonials WHERE id = ?", [$_GET['delete']]);
    if ($item) {
        deleteFile($item['filename'], 'image');
        db()->delete('testimonials', 'id = ?', [$_GET['delete']]);
    }
    header('Location: testimonials.php');
    exit;
}

$testimonials = db()->fetchAll("SELECT * FROM {$prefix}testimonials ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Testimonials - <?php echo SITE_NAME; ?></title>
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
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
        .form-group textarea { min-height: 100px; resize: vertical; }
        .btn { padding: 12px 30px; background: #667eea; color: white; border: none; border-radius: 5px; cursor: pointer; }
        .btn-sm { padding: 5px 10px; font-size: 12px; }
        .btn-danger { background: #dc3545; }
        .alert-success { background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #f8f9fa; font-weight: 600; }
        tr:hover { background: #f8f9fa; }
        .testimonial-img { width: 50px; height: 50px; border-radius: 50%; object-fit: cover; }
        .rating { color: #ffa500; }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-content">
            <h1><i class="fas fa-quote-right"></i> Testimonials</h1>
            <a href="dashboard.php" class="back-btn"><i class="fas fa-arrow-left"></i> Back</a>
        </div>
    </div>
    <div class="container">
        <?php if ($message): ?><div class="alert-success"><?php echo $message; ?></div><?php endif; ?>
        <div class="card">
            <h2>Add New Testimonial</h2>
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Customer Name *</label>
                    <input type="text" name="name" required>
                </div>
                <div class="form-group">
                    <label>Designation</label>
                    <input type="text" name="designation" placeholder="e.g., Tourist, Travel Blogger">
                </div>
                <div class="form-group">
                    <label>Testimonial Description *</label>
                    <textarea name="description" required></textarea>
                </div>
                <div class="form-group">
                    <label>Rating *</label>
                    <select name="rating" required>
                        <option value="5" selected>5 Stars - Excellent</option>
                        <option value="4">4 Stars - Very Good</option>
                        <option value="3">3 Stars - Good</option>
                        <option value="2">2 Stars - Fair</option>
                        <option value="1">1 Star - Poor</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Customer Photo *</label>
                    <input type="file" name="image" accept="image/*" required>
                    <input type="hidden" name="section" value="reviews">
                    <p class="help-text">Required dimensions: 100x100px</p>
                </div>
                <button type="submit" class="btn">Add Testimonial</button>
            </form>
        </div>
        <div class="card">
            <h2>All Testimonials (<?php echo count($testimonials); ?>)</h2>
            <?php if (empty($testimonials)): ?>
                <p>No testimonials yet.</p>
            <?php else: ?>
                <table>
                    <tr>
                        <th>Photo</th>
                        <th>Name</th>
                        <th>Designation</th>
                        <th>Description</th>
                        <th>Rating</th>
                        <th>Action</th>
                    </tr>
                    <?php foreach ($testimonials as $test): ?>
                    <tr>
                        <td><img src="<?php echo $test['image_url']; ?>" alt="" class="testimonial-img"></td>
                        <td><?php echo htmlspecialchars($test['name']); ?></td>
                        <td><?php echo htmlspecialchars($test['designation']); ?></td>
                        <td><?php echo htmlspecialchars(substr($test['description'], 0, 100)); ?>...</td>
                        <td class="rating">
                            <?php for($i=0; $i<$test['rating']; $i++) echo '★'; ?>
                            <?php for($i=$test['rating']; $i<5; $i++) echo '☆'; ?>
                        </td>
                        <td>
                            <a href="?delete=<?php echo $test['id']; ?>" onclick="return confirm('Delete?')" class="btn btn-sm btn-danger">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
