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
$editPricing = null;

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

// Handle pricing edit
if (isset($_GET['edit'])) {
    $editPricing = db()->fetchOne("SELECT * FROM {$prefix}package_pricing WHERE id = ? AND package_id = ?", [$_GET['edit'], $packageId]);
}

// Handle pricing creation or update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_pricing'])) {
    $data = [
        'package_id' => $packageId,
        'departure_date' => $_POST['departure_date'],
        'adult_price' => floatval($_POST['adult_price']),
        'single_price' => floatval($_POST['single_price']),
        'child_6_11_price' => floatval($_POST['child_6_11_price']),
        'child_2_5_price' => floatval($_POST['child_2_5_price']),
        'infant_price' => floatval($_POST['infant_price'])
    ];

    if (isset($_POST['pricing_id']) && !empty($_POST['pricing_id'])) {
        // Update
        db()->update('package_pricing', $data, 'id = ?', [$_POST['pricing_id']]);
        $message = "Pricing updated successfully!";
    } else {
        // Insert
        db()->insert('package_pricing', $data);
        $message = "Pricing added successfully!";
    }
    header("Location: package-pricing.php?package_id=$packageId&msg=saved");
    exit;
}

// Handle delete
if (isset($_GET['delete'])) {
    db()->delete('package_pricing', 'id = ? AND package_id = ?', [$_GET['delete'], $packageId]);
    header("Location: package-pricing.php?package_id=$packageId&msg=deleted");
    exit;
}

if (isset($_GET['msg']) && $_GET['msg'] == 'saved') $message = 'Pricing saved successfully!';
if (isset($_GET['msg']) && $_GET['msg'] == 'deleted') $message = 'Pricing deleted successfully!';

$pricings = db()->fetchAll("SELECT * FROM {$prefix}package_pricing WHERE package_id = ? ORDER BY departure_date ASC", [$packageId]);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Package Pricing - <?php echo htmlspecialchars($package['name']); ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #f5f5f5; }
        .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; }
        .header-content { max-width: 1200px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; }
        .back-btn { background: rgba(255,255,255,0.2); color: white; padding: 8px 15px; border-radius: 5px; text-decoration: none; }
        .container { max-width: 1200px; margin: 30px auto; padding: 0 20px; }
        .card { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); margin-bottom: 30px; }
        .form-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 20px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 500; color: #333; }
        .form-group input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px; }
        .btn { padding: 12px 30px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; border-radius: 5px; font-size: 16px; cursor: pointer; text-decoration: none; display: inline-block; }
        .btn-sm { padding: 5px 10px; font-size: 12px; }
        .btn-secondary { background: #6c757d; }
        .btn-warning { background: #ffc107; color: #000; }
        .btn-danger { background: #dc3545; }
        .alert-success { background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #f8f9fa; font-weight: 600; }
        tr:hover { background: #f8f9fa; }
        .package-info { background: #f8f9fa; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        .action-buttons { display: flex; gap: 5px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-content">
            <h1><i class="fas fa-dollar-sign"></i> Package Pricing</h1>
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
            <h2><?php echo $editPricing ? 'Edit Pricing' : 'Add Pricing'; ?></h2>
            <form method="POST">
                <?php if ($editPricing): ?>
                    <input type="hidden" name="pricing_id" value="<?php echo $editPricing['id']; ?>">
                <?php endif; ?>

                <div class="form-group">
                    <label>Departure Date *</label>
                    <input type="date" name="departure_date" required value="<?php echo $editPricing['departure_date'] ?? ''; ?>">
                </div>

                <h4 style="margin: 20px 0 10px 0; color: #667eea;">Pricing (AED)</h4>
                <div class="form-row">
                    <div class="form-group">
                        <label>Adult Price *</label>
                        <input type="number" name="adult_price" required step="0.01" value="<?php echo $editPricing['adult_price'] ?? ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Single Price *</label>
                        <input type="number" name="single_price" required step="0.01" value="<?php echo $editPricing['single_price'] ?? ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Child (6-11 yrs) *</label>
                        <input type="number" name="child_6_11_price" required step="0.01" value="<?php echo $editPricing['child_6_11_price'] ?? ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Child (2-5 yrs) *</label>
                        <input type="number" name="child_2_5_price" required step="0.01" value="<?php echo $editPricing['child_2_5_price'] ?? ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Infant Price *</label>
                        <input type="number" name="infant_price" required step="0.01" value="<?php echo $editPricing['infant_price'] ?? ''; ?>">
                    </div>
                </div>

                <button type="submit" name="save_pricing" class="btn">
                    <?php echo $editPricing ? 'Update Pricing' : 'Add Pricing'; ?>
                </button>
                <?php if ($editPricing): ?>
                    <a href="package-pricing.php?package_id=<?php echo $packageId; ?>" class="btn btn-secondary">Cancel</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="card">
            <h2>Pricing Table (<?php echo count($pricings); ?>)</h2>
            <?php if (empty($pricings)): ?>
                <p style="margin-top: 20px;">No pricing options added yet.</p>
            <?php else: ?>
                <table>
                    <tr>
                        <th>Departure Date</th>
                        <th>Adult</th>
                        <th>Single</th>
                        <th>Child (6-11)</th>
                        <th>Child (2-5)</th>
                        <th>Infant</th>
                        <th>Actions</th>
                    </tr>
                    <?php foreach ($pricings as $pricing): ?>
                    <tr>
                        <td><?php echo date('M d, Y', strtotime($pricing['departure_date'])); ?></td>
                        <td>AED <?php echo number_format($pricing['adult_price'], 2); ?></td>
                        <td>AED <?php echo number_format($pricing['single_price'], 2); ?></td>
                        <td>AED <?php echo number_format($pricing['child_6_11_price'], 2); ?></td>
                        <td>AED <?php echo number_format($pricing['child_2_5_price'], 2); ?></td>
                        <td>AED <?php echo number_format($pricing['infant_price'], 2); ?></td>
                        <td>
                            <div class="action-buttons">
                                <a href="?package_id=<?php echo $packageId; ?>&edit=<?php echo $pricing['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                                <a href="?package_id=<?php echo $packageId; ?>&delete=<?php echo $pricing['id']; ?>" onclick="return confirm('Delete this pricing?')" class="btn btn-sm btn-danger">Delete</a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
