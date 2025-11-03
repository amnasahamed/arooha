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
$editDay = null;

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

// Handle day edit
if (isset($_GET['edit'])) {
    $editDay = db()->fetchOne("SELECT * FROM {$prefix}package_days WHERE id = ? AND package_id = ?", [$_GET['edit'], $packageId]);
}

// Handle day creation or update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_day'])) {
    $data = [
        'package_id' => $packageId,
        'day_number' => intval($_POST['day_number']),
        'title' => sanitize($_POST['title']),
        'description' => $_POST['description']
    ];

    if (isset($_POST['day_id']) && !empty($_POST['day_id'])) {
        // Update
        db()->update('package_days', $data, 'id = ?', [$_POST['day_id']]);
        $message = "Day updated successfully!";
    } else {
        // Insert
        db()->insert('package_days', $data);
        $message = "Day added successfully!";
    }
    header("Location: package-itinerary.php?package_id=$packageId&msg=saved");
    exit;
}

// Handle delete
if (isset($_GET['delete'])) {
    db()->delete('package_days', 'id = ? AND package_id = ?', [$_GET['delete'], $packageId]);
    header("Location: package-itinerary.php?package_id=$packageId&msg=deleted");
    exit;
}

if (isset($_GET['msg']) && $_GET['msg'] == 'saved') $message = 'Itinerary day saved successfully!';
if (isset($_GET['msg']) && $_GET['msg'] == 'deleted') $message = 'Day deleted successfully!';

$days = db()->fetchAll("SELECT * FROM {$prefix}package_days WHERE package_id = ? ORDER BY day_number ASC", [$packageId]);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Package Itinerary - <?php echo htmlspecialchars($package['name']); ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #f5f5f5; }
        .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; }
        .header-content { max-width: 1200px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; }
        .back-btn { background: rgba(255,255,255,0.2); color: white; padding: 8px 15px; border-radius: 5px; text-decoration: none; }
        .container { max-width: 1200px; margin: 30px auto; padding: 0 20px; }
        .card { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); margin-bottom: 30px; }
        .form-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 20px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 500; color: #333; }
        .form-group input, .form-group textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px; }
        .form-group textarea { min-height: 150px; resize: vertical; }
        .btn { padding: 12px 30px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; border-radius: 5px; font-size: 16px; cursor: pointer; text-decoration: none; display: inline-block; }
        .btn-sm { padding: 5px 10px; font-size: 12px; }
        .btn-secondary { background: #6c757d; }
        .btn-warning { background: #ffc107; color: #000; }
        .btn-danger { background: #dc3545; }
        .alert-success { background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        .day-list { margin-top: 20px; }
        .day-item { border: 1px solid #ddd; padding: 15px; margin-bottom: 15px; border-radius: 5px; }
        .day-item h4 { color: #667eea; margin-bottom: 10px; }
        .day-item .actions { margin-top: 10px; display: flex; gap: 10px; }
        .package-info { background: #f8f9fa; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-content">
            <h1><i class="fas fa-route"></i> Package Itinerary</h1>
            <a href="packages.php" class="back-btn"><i class="fas fa-arrow-left"></i> Back to Packages</a>
        </div>
    </div>
    <div class="container">
        <?php if ($message): ?>
            <div class="alert-success"><?php echo $message; ?></div>
        <?php endif; ?>

        <div class="package-info">
            <h3><?php echo htmlspecialchars($package['name']); ?></h3>
            <p><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($package['location']); ?> |
               <i class="fas fa-calendar"></i> <?php echo $package['days']; ?> Days / <?php echo $package['nights']; ?> Nights</p>
        </div>

        <div class="card">
            <h2><?php echo $editDay ? 'Edit Itinerary Day' : 'Add Itinerary Day'; ?></h2>
            <form method="POST">
                <?php if ($editDay): ?>
                    <input type="hidden" name="day_id" value="<?php echo $editDay['id']; ?>">
                <?php endif; ?>

                <div class="form-row">
                    <div class="form-group">
                        <label>Day Number *</label>
                        <input type="number" name="day_number" required min="1" value="<?php echo $editDay['day_number'] ?? ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Day Title * (e.g., "Arrival - Amsterdam - 29 November")</label>
                        <input type="text" name="title" required value="<?php echo htmlspecialchars($editDay['title'] ?? ''); ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label>Day Description *</label>
                    <textarea name="description" required placeholder="Detailed description of activities for this day..."><?php echo htmlspecialchars($editDay['description'] ?? ''); ?></textarea>
                </div>

                <button type="submit" name="save_day" class="btn">
                    <?php echo $editDay ? 'Update Day' : 'Add Day'; ?>
                </button>
                <?php if ($editDay): ?>
                    <a href="package-itinerary.php?package_id=<?php echo $packageId; ?>" class="btn btn-secondary">Cancel</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="card">
            <h2>Itinerary Days (<?php echo count($days); ?>)</h2>
            <?php if (empty($days)): ?>
                <p style="margin-top: 20px;">No itinerary days added yet.</p>
            <?php else: ?>
                <div class="day-list">
                    <?php foreach ($days as $day): ?>
                    <div class="day-item">
                        <h4>Day <?php echo $day['day_number']; ?> - <?php echo htmlspecialchars($day['title']); ?></h4>
                        <p><?php echo nl2br(htmlspecialchars(substr($day['description'], 0, 200))); ?>...</p>
                        <div class="actions">
                            <a href="?package_id=<?php echo $packageId; ?>&edit=<?php echo $day['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                            <a href="?package_id=<?php echo $packageId; ?>&delete=<?php echo $day['id']; ?>" onclick="return confirm('Delete this day?')" class="btn btn-sm btn-danger">Delete</a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
