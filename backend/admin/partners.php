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
        'name' => sanitize($_POST['name']),
        'website' => sanitize($_POST['website'] ?? null),
    ];

    if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
        $upload = uploadFile($_FILES['logo'], 'image', 'partners');
        if ($upload['success']) {
            $data['logo_url'] = $upload['url'];
            if ($id) {
                $item = db()->fetchOne("SELECT * FROM {$prefix}partners WHERE id = ?", [$id]);
                if ($item) {
                    deleteFile(basename($item['logo_url']), 'image');
                }
            }
        } else {
            $message = "Error: " . $upload['error'];
        }
    }

    if (empty($message)) {
        if ($id) {
            db()->update('partners', $data, 'id = ?', [$id]);
            $message = "Partner updated successfully!";
        } else {
            db()->insert('partners', $data);
            $message = "Partner added successfully!";
        }
    }
}

if (isset($_GET['delete'])) {
    $item = db()->fetchOne("SELECT * FROM {$prefix}partners WHERE id = ?", [$_GET['delete']]);
    if ($item) {
        deleteFile(basename($item['logo_url']), 'image');
        db()->delete('partners', 'id = ?', [$_GET['delete']]);
    }
    header('Location: partners.php');
    exit;
}

$editItem = null;
if (isset($_GET['edit'])) {
    $editItem = db()->fetchOne("SELECT * FROM {$prefix}partners WHERE id = ?", [$_GET['edit']]);
}

$partners = db()->fetchAll("SELECT * FROM {$prefix}partners ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Partners - <?php echo SITE_NAME; ?></title>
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
            <h1><i class="fas fa-handshake"></i> Partners</h1>
            <a href="dashboard.php" class="back-btn"><i class="fas fa-arrow-left"></i> Back</a>
        </div>
    </div>
    <div class="container">
        <?php if ($message): ?><div class="alert-success"><?php echo $message; ?></div><?php endif; ?>
        <div class="card">
            <h2><?php echo $editItem ? 'Edit' : 'Add New'; ?> Partner</h2>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?php echo $editItem['id'] ?? ''; ?>">
                <input type="hidden" name="section" value="partners">
                <div class="form-group">
                    <label>Name *</label>
                    <input type="text" name="name" value="<?php echo $editItem['name'] ?? ''; ?>" required>
                </div>
                <div class="form-group">
                    <label>Logo *</label>
                    <input type="file" name="logo" accept="image/*" <?php echo $editItem ? '' : 'required'; ?>>
                    <p class="help-text">Required dimensions: 200x100px</p>
                    <?php if ($editItem && $editItem['logo_url']): ?>
                        <p>Current logo: <img src="<?php echo $editItem['logo_url']; ?>" alt="" width="100"></p>
                    <?php endif; ?>
                </div>
                <div class="form-group">
                    <label>Website</label>
                    <input type="text" name="website" value="<?php echo $editItem['website'] ?? ''; ?>">
                </div>
                <button type="submit" class="btn"><?php echo $editItem ? 'Update' : 'Add'; ?> Partner</button>
                <?php if ($editItem): ?>
                    <a href="partners.php" class="btn btn-secondary">Cancel</a>
                <?php endif; ?>
            </form>
        </div>
        <div class="card">
            <h2>All Partners (<?php echo count($partners); ?>)</h2>
            <?php if (empty($partners)): ?>
                <p>No partners yet.</p>
            <?php else: ?>
                <table>
                    <tr>
                        <th>Logo</th>
                        <th>Name</th>
                        <th>Website</th>
                        <th>Action</th>
                    </tr>
                    <?php foreach ($partners as $partner): ?>
                    <tr>
                        <td><img src="<?php echo $partner['logo_url']; ?>" alt="" width="100"></td>
                        <td><?php echo htmlspecialchars($partner['name']); ?></td>
                        <td><?php echo htmlspecialchars($partner['website']); ?></td>
                        <td>
                            <a href="partners.php?edit=<?php echo $partner['id']; ?>" class="btn btn-sm">Edit</a>
                            <a href="partners.php?delete=<?php echo $partner['id']; ?>" onclick="return confirm('Delete?')" class="btn btn-sm btn-danger">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
