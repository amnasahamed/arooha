<?php
session_start();
require_once '../config/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

requireLogin();

$message = '';
$error = '';

// Handle video upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['video'])) {
    $upload = uploadFile($_FILES['video'], 'video');

    if ($upload['success']) {
        $dbConfig = require BASE_PATH . '/config/database.php';
        $prefix = $dbConfig['prefix'];

        // Deactivate all previous videos
        db()->query("UPDATE {$prefix}banner_videos SET is_active = 0");

        // Insert new video
        $data = [
            'title' => sanitize($_POST['title'] ?? 'Banner Video'),
            'video_url' => $upload['url'],
            'filename' => $upload['filename'],
            'heading' => sanitize($_POST['heading'] ?? ''),
            'description' => sanitize($_POST['description'] ?? ''),
            'is_active' => 1
        ];

        $id = db()->insert('banner_videos', $data);

        if ($id) {
            $message = 'Banner video uploaded successfully!';
        } else {
            $error = 'Failed to save video information';
        }
    } else {
        $error = $upload['error'];
    }
}

// Get current active video
$dbConfig = require BASE_PATH . '/config/database.php';
$prefix = $dbConfig['prefix'];
$currentVideo = db()->fetchOne("SELECT * FROM {$prefix}banner_videos WHERE is_active = 1 ORDER BY id DESC LIMIT 1");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Banner Video Management - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #f5f5f5; }

        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .back-btn {
            background: rgba(255,255,255,0.2);
            color: white;
            padding: 8px 15px;
            border-radius: 5px;
            text-decoration: none;
        }

        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            color: #333;
        }
        .form-group input[type="text"],
        .form-group input[type="file"],
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }
        .form-group textarea {
            min-height: 100px;
            resize: vertical;
        }

        .btn {
            padding: 12px 30px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: transform 0.2s;
        }
        .btn:hover {
            transform: translateY(-2px);
        }

        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .current-video {
            margin-top: 30px;
        }
        .video-preview {
            max-width: 100%;
            border-radius: 5px;
            margin-top: 10px;
        }

        .help-text {
            font-size: 12px;
            color: #666;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-content">
            <h1><i class="fas fa-video"></i> Banner Video Management</h1>
            <a href="dashboard.php" class="back-btn">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>
    </div>

    <div class="container">
        <?php if ($message): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <div class="card">
            <h2><i class="fas fa-upload"></i> Upload New Banner Video</h2>
            <p style="margin-bottom: 20px; color: #666;">Upload a new video to replace the current homepage banner video.</p>

            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="video"><i class="fas fa-file-video"></i> Video File *</label>
                    <input type="file" id="video" name="video" accept="video/*" required>
                    <div class="help-text">Supported formats: MP4, WEBM, OGG. Max size: 50MB</div>
                </div>

                <div class="form-group">
                    <label for="title">Title *</label>
                    <input type="text" id="title" name="title" placeholder="e.g., Homepage Banner Video" required>
                </div>

                <div class="form-group">
                    <label for="heading">Display Heading</label>
                    <input type="text" id="heading" name="heading" placeholder="e.g., Inspiring Journeys"
                           value="<?php echo htmlspecialchars($currentVideo['heading'] ?? 'Inspiring Journeys'); ?>">
                    <div class="help-text">This text will appear on top of the video</div>
                </div>

                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" placeholder="Enter description..."><?php echo htmlspecialchars($currentVideo['description'] ?? 'Explore the world, embrace new cultures, and create memories that last a lifetime.'); ?></textarea>
                    <div class="help-text">This text will appear below the heading</div>
                </div>

                <button type="submit" class="btn">
                    <i class="fas fa-upload"></i> Upload Video
                </button>
            </form>
        </div>

        <?php if ($currentVideo): ?>
        <div class="card current-video">
            <h2><i class="fas fa-play-circle"></i> Current Active Video</h2>

            <div style="margin-top: 20px;">
                <p><strong>Title:</strong> <?php echo htmlspecialchars($currentVideo['title']); ?></p>
                <p><strong>Heading:</strong> <?php echo htmlspecialchars($currentVideo['heading']); ?></p>
                <p><strong>Description:</strong> <?php echo htmlspecialchars($currentVideo['description']); ?></p>
                <p><strong>Uploaded:</strong> <?php echo date('F j, Y, g:i a', strtotime($currentVideo['created_at'])); ?></p>

                <video class="video-preview" controls>
                    <source src="<?php echo $currentVideo['video_url']; ?>" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
            </div>
        </div>
        <?php else: ?>
        <div class="card current-video">
            <h2><i class="fas fa-info-circle"></i> No Active Video</h2>
            <p style="color: #666;">No banner video has been uploaded yet. Upload your first video using the form above.</p>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>
