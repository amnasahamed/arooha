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
$error = '';
$editPackage = null;

// Handle package edit
if (isset($_GET['edit'])) {
    $editPackage = db()->fetchOne("SELECT * FROM {$prefix}packages WHERE id = ?", [$_GET['edit']]);
}

// Handle package creation or update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_package'])) {
    $slug = generateSlug($_POST['name']);
    $data = [
        'name' => sanitize($_POST['name']),
        'slug' => $slug,
        'breadcrumb_title' => sanitize($_POST['breadcrumb_title'] ?? ''),
        'heading' => sanitize($_POST['heading'] ?? ''),
        'sub_heading' => sanitize($_POST['sub_heading'] ?? ''),
        'location' => sanitize($_POST['location'] ?? ''),
        'price' => floatval($_POST['price']),
        'days' => intval($_POST['days']),
        'nights' => intval($_POST['nights']),
        'start_date' => $_POST['start_date'] ?? null,
        'end_date' => $_POST['end_date'] ?? null,
        'pickup_option' => sanitize($_POST['pickup_option'] ?? 'Included'),
        'tour_inclusions' => $_POST['tour_inclusions'] ?? '',
        'tour_exclusions' => $_POST['tour_exclusions'] ?? '',
        'terms_conditions' => $_POST['terms_conditions'] ?? '',
        'map_location' => sanitize($_POST['map_location'] ?? ''),
        'status' => 'active'
    ];

    if (isset($_POST['package_id']) && !empty($_POST['package_id'])) {
        // Update existing package
        db()->update('packages', $data, 'id = ?', [$_POST['package_id']]);
        $message = "Package updated successfully!";
        header('Location: packages.php?msg=updated');
        exit;
    } else {
        // Insert new package
        $id = db()->insert('packages', $data);
        if ($id) {
            $message = "Package created successfully! Now add itinerary, pricing, and highlight images.";
            header('Location: packages.php?msg=created&id=' . $id);
            exit;
        } else {
            $error = "Failed to create package";
        }
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    db()->delete('packages', 'id = ?', [$_GET['delete']]);
    header('Location: packages.php?msg=deleted');
    exit;
}

if (isset($_GET['msg'])) {
    if ($_GET['msg'] == 'created') $message = 'Package created successfully!';
    if ($_GET['msg'] == 'updated') $message = 'Package updated successfully!';
    if ($_GET['msg'] == 'deleted') $message = 'Package deleted successfully!';
}

$packages = db()->fetchAll("SELECT * FROM {$prefix}packages ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Tour Packages - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #f5f5f5; }
        .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .header-content { max-width: 1200px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; }
        .back-btn { background: rgba(255,255,255,0.2); color: white; padding: 8px 15px; border-radius: 5px; text-decoration: none; }
        .container { max-width: 1200px; margin: 30px auto; padding: 0 20px; }
        .card { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); margin-bottom: 30px; }
        .form-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 20px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 500; color: #333; }
        .form-group input, .form-group textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px; }
        .form-group textarea { min-height: 100px; resize: vertical; }
        .btn { padding: 12px 30px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; border-radius: 5px; font-size: 16px; cursor: pointer; text-decoration: none; display: inline-block; }
        .btn-sm { padding: 5px 10px; font-size: 12px; }
        .btn-secondary { background: #6c757d; }
        .btn-warning { background: #ffc107; color: #000; }
        .btn-danger { background: #dc3545; }
        .btn-info { background: #17a2b8; }
        .alert { padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        .alert-success { background: #d4edda; color: #155724; }
        .alert-error { background: #f8d7da; color: #721c24; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #f8f9fa; font-weight: 600; }
        tr:hover { background: #f8f9fa; }
        .action-buttons { display: flex; gap: 5px; flex-wrap: wrap; }
        .section-title { margin-top: 30px; margin-bottom: 15px; padding-bottom: 10px; border-bottom: 2px solid #667eea; color: #667eea; }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-content">
            <h1><i class="fas fa-box"></i> Tour Packages</h1>
            <a href="dashboard.php" class="back-btn"><i class="fas fa-arrow-left"></i> Back</a>
        </div>
    </div>
    <div class="container">
        <?php if ($message): ?>
            <div class="alert alert-success"><?php echo $message; ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="card">
            <h2><?php echo $editPackage ? 'Edit Package' : 'Add New Package'; ?></h2>
            <form method="POST">
                <?php if ($editPackage): ?>
                    <input type="hidden" name="package_id" value="<?php echo $editPackage['id']; ?>">
                <?php endif; ?>

                <h3 class="section-title">Basic Information</h3>
                <div class="form-row">
                    <div class="form-group">
                        <label>Package Name *</label>
                        <input type="text" name="name" required value="<?php echo htmlspecialchars($editPackage['name'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label>Breadcrumb Title</label>
                        <input type="text" name="breadcrumb_title" placeholder="e.g., Netherlands | Germany | Switzerland" value="<?php echo htmlspecialchars($editPackage['breadcrumb_title'] ?? ''); ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label>Heading (Main Description)</label>
                    <input type="text" name="heading" placeholder="e.g., Europe: A continent where every corner tells a story" value="<?php echo htmlspecialchars($editPackage['heading'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label>Sub Heading</label>
                    <input type="text" name="sub_heading" value="<?php echo htmlspecialchars($editPackage['sub_heading'] ?? ''); ?>">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Location *</label>
                        <input type="text" name="location" required value="<?php echo htmlspecialchars($editPackage['location'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label>Starting Price (AED) *</label>
                        <input type="number" name="price" required step="0.01" value="<?php echo $editPackage['price'] ?? ''; ?>">
                    </div>
                </div>

                <h3 class="section-title">Duration & Dates</h3>
                <div class="form-row">
                    <div class="form-group">
                        <label>Days *</label>
                        <input type="number" name="days" required value="<?php echo $editPackage['days'] ?? ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Nights *</label>
                        <input type="number" name="nights" required value="<?php echo $editPackage['nights'] ?? ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Start Date</label>
                        <input type="date" name="start_date" value="<?php echo $editPackage['start_date'] ?? ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>End Date</label>
                        <input type="date" name="end_date" value="<?php echo $editPackage['end_date'] ?? ''; ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label>Pickup & Drop Option</label>
                    <input type="text" name="pickup_option" value="<?php echo htmlspecialchars($editPackage['pickup_option'] ?? 'Included'); ?>">
                </div>

                <h3 class="section-title">Tour Details</h3>
                <div class="form-group">
                    <label>Tour Inclusions (one per line)</label>
                    <textarea name="tour_inclusions" placeholder="Airport Transfers&#10;Return Flights&#10;Daily breakfast&#10;4 star stay&#10;..."><?php echo htmlspecialchars($editPackage['tour_inclusions'] ?? ''); ?></textarea>
                </div>

                <div class="form-group">
                    <label>Tour Exclusions (one per line)</label>
                    <textarea name="tour_exclusions" placeholder="Personal Expenses&#10;Entrance fees not specified&#10;Meals&#10;..."><?php echo htmlspecialchars($editPackage['tour_exclusions'] ?? ''); ?></textarea>
                </div>

                <div class="form-group">
                    <label>Terms and Conditions</label>
                    <textarea name="terms_conditions" placeholder="Enter terms and conditions..."><?php echo htmlspecialchars($editPackage['terms_conditions'] ?? ''); ?></textarea>
                </div>

                <div class="form-group">
                    <label>Google Maps Embed URL</label>
                    <input type="text" name="map_location" placeholder="Google Maps embed URL" value="<?php echo htmlspecialchars($editPackage['map_location'] ?? ''); ?>">
                </div>

                <button type="submit" name="save_package" class="btn">
                    <?php echo $editPackage ? 'Update Package' : 'Create Package'; ?>
                </button>
                <?php if ($editPackage): ?>
                    <a href="packages.php" class="btn btn-secondary">Cancel</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="card">
            <h2>All Packages (<?php echo count($packages); ?>)</h2>
            <?php if (empty($packages)): ?>
                <p style="margin-top: 20px;">No packages yet.</p>
            <?php else: ?>
                <table>
                    <tr>
                        <th>Name</th>
                        <th>Location</th>
                        <th>Duration</th>
                        <th>Price</th>
                        <th>Actions</th>
                    </tr>
                    <?php foreach ($packages as $pkg): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($pkg['name']); ?></td>
                        <td><?php echo htmlspecialchars($pkg['location']); ?></td>
                        <td><?php echo $pkg['days']; ?>D/<?php echo $pkg['nights']; ?>N</td>
                        <td>AED <?php echo number_format($pkg['price'], 2); ?></td>
                        <td>
                            <div class="action-buttons">
                                <a href="?edit=<?php echo $pkg['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                                <a href="package-itinerary.php?package_id=<?php echo $pkg['id']; ?>" class="btn btn-sm btn-info">Itinerary</a>
                                <a href="package-pricing.php?package_id=<?php echo $pkg['id']; ?>" class="btn btn-sm btn-info">Pricing</a>
                                <a href="package-highlights.php?package_id=<?php echo $pkg['id']; ?>" class="btn btn-sm btn-info">Highlights</a>
                                <a href="?delete=<?php echo $pkg['id']; ?>" onclick="return confirm('Delete this package and all related data?')" class="btn btn-sm btn-danger">Delete</a>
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
