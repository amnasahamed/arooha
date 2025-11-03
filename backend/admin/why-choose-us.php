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
        'description' => sanitize($_POST['description']),
        'icon' => sanitize($_POST['icon']),
    ];

    if ($id) {
        db()->update('why_choose_us', $data, 'id = ?', [$id]);
        $message = "Item updated successfully!";
    } else {
        db()->insert('why_choose_us', $data);
        $message = "Item added successfully!";
    }
}

if (isset($_GET['delete'])) {
    db()->delete('why_choose_us', 'id = ?', [$_GET['delete']]);
    header('Location: why-choose-us.php');
    exit;
}

$editItem = null;
if (isset($_GET['edit'])) {
    $editItem = db()->fetchOne("SELECT * FROM {$prefix}why_choose_us WHERE id = ?", [$_GET['edit']]);
}

$items = db()->fetchAll("SELECT * FROM {$prefix}why_choose_us ORDER BY id ASC");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Why Choose Us - <?php echo SITE_NAME; ?></title>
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
            <h1><i class="fas fa-question-circle"></i> Why Choose Us</h1>
            <a href="dashboard.php" class="back-btn"><i class="fas fa-arrow-left"></i> Back</a>
        </div>
    </div>
    <div class="container">
        <?php if ($message): ?><div class="alert-success"><?php echo $message; ?></div><?php endif; ?>
        <div class="card">
            <h2><?php echo $editItem ? 'Edit' : 'Add New'; ?> Item</h2>
            <form method="POST">
                <input type="hidden" name="id" value="<?php echo $editItem['id'] ?? ''; ?>">
                <div class="form-group">
                    <label>Title *</label>
                    <input type="text" name="title" value="<?php echo $editItem['title'] ?? ''; ?>" required>
                </div>
                <div class="form-group">
                    <label>Description *</label>
                    <textarea name="description" required><?php echo $editItem['description'] ?? ''; ?></textarea>
                </div>
                <div class="form-group">
                    <label>Icon *</label>
                    <input type="text" name="icon" value="<?php echo $editItem['icon'] ?? ''; ?>" required>
                    <p class="help-text">Enter a Font Awesome or Flaticon class (e.g., 'fas fa-thumbs-up', 'flaticon-price').</p>
                </div>
                <button type="submit" class="btn"><?php echo $editItem ? 'Update' : 'Add'; ?> Item</button>
                <?php if ($editItem): ?>
                    <a href="why-choose-us.php" class="btn btn-secondary">Cancel</a>
                <?php endif; ?>
            </form>
        </div>
        <div class="card">
            <h2>All Items (<?php echo count($items); ?>)</h2>
            <?php if (empty($items)): ?>
                <p>No items yet.</p>
            <?php else: ?>
                <table>
                    <tr>
                        <th>Icon</th>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Action</th>
                    </tr>
                    <?php foreach ($items as $item): ?>
                    <tr>
                        <td><i class="<?php echo $item['icon']; ?>"></i></td>
                        <td><?php echo htmlspecialchars($item['title']); ?></td>
                        <td><?php echo htmlspecialchars($item['description']); ?></td>
                        <td>
                            <a href="why-choose-us.php?edit=<?php echo $item['id']; ?>" class="btn btn-sm">Edit</a>
                            <a href="why-choose-us.php?delete=<?php echo $item['id']; ?>" onclick="return confirm('Delete?')" class="btn btn-sm btn-danger">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
