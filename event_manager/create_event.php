<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/csrf.php';

// Only Super Admin & Event Manager
require_role(['super_admin', 'event_manager']);

$message = "";
$status = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_validate($_POST['csrf_token'] ?? '')) {
        die('Invalid CSRF token');
    }

    $title       = trim($_POST['title'] ?? '');
    $location    = trim($_POST['location'] ?? '');
    $event_time  = $_POST['event_time'] ?? '';
    $room_number = trim($_POST['room_number'] ?? '');

    if ($title === '' || $location === '' || $event_time === '') {
        $message = "Please fill all required fields.";
        $status = "error";
    } else {
        $image_name = null; // Default to null
        $upload_ok = true;  // Flag to track upload success

        // --- FIXED: Handle Image Upload with Error Reporting ---
        if (!empty($_FILES['image']['name'])) {
            
            $file_error = $_FILES['image']['error'];
            
            // Check for upload errors
            if ($file_error !== 0) {
                $upload_ok = false;
                $status = "error";
                // Common PHP File Upload Errors
                if ($file_error == 1) $message = "Image is too large (Check php.ini upload_max_filesize).";
                elseif ($file_error == 4) $message = "No file was uploaded.";
                else $message = "Error uploading file. Code: $file_error";
            } else {
                // Validate Extension
                $allowed = ['jpg','jpeg','png', 'webp'];
                $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));

                if (!in_array($ext, $allowed)) {
                    $upload_ok = false;
                    $message = "Invalid format. Only JPG, PNG, and WebP allowed.";
                    $status = "error";
                } else {
                    // Path Logic
                    $uploadDir = __DIR__ . '/../assets/images/events/';
                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0777, true);
                    }

                    $image_name = 'event_' . time() . '.' . $ext;
                    
                    if (!move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $image_name)) {
                        $upload_ok = false;
                        $message = "Failed to move uploaded file. Check folder permissions.";
                        $status = "error";
                    }
                }
            }
        }
        // -------------------------------------------------------

        // Only proceed if upload was successful (or no image was attempted)
        if ($upload_ok) {
            try {
                // Insert Event
                $stmt = $conn->prepare("INSERT INTO events (title, location, event_time, room_number, image, created_by) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([$title, $location, $event_time, $room_number, $image_name, $_SESSION['user_id']]);

                // Notify Members
                $notif_msg = "New event posted: " . $title;
                $conn->prepare("INSERT INTO notifications (user_id, message) SELECT id, ? FROM users WHERE role = 'member'")
                     ->execute([$notif_msg]);

                $message = "Event created successfully!";
                $status = "success";
                
                // Clear POST data to prevent resubmission
                $_POST = []; 
            } catch (PDOException $e) {
                $message = "Database Error: " . $e->getMessage();
                $status = "error";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Event | CONVERGE</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        :root {
            --bg-dark: #0f172a;
            --card-bg: rgba(255, 255, 255, 0.04);
            --accent: #6366f1;
            --text-main: #f8fafc;
            --text-dim: #94a3b8;
            --glass-border: rgba(255, 255, 255, 0.1);
        }
        body { margin: 0; font-family: 'Inter', sans-serif; background: var(--bg-dark); color: var(--text-main); display: flex; justify-content: center; align-items: center; min-height: 100vh; padding: 40px 20px; }
        .creation-container { background: var(--card-bg); backdrop-filter: blur(20px); border: 1px solid var(--glass-border); width: 100%; max-width: 700px; border-radius: 24px; padding: 40px; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5); }
        .header { margin-bottom: 30px; }
        .header h1 { font-size: 1.8rem; margin: 0; display: flex; align-items: center; gap: 12px; }
        .header h1 i { color: var(--accent); }
        .header p { color: var(--text-dim); margin-top: 5px; }
        .grid-form { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .full-width { grid-column: span 2; }
        .form-group { display: flex; flex-direction: column; gap: 8px; }
        label { font-size: 0.85rem; font-weight: 600; color: var(--text-dim); text-transform: uppercase; }
        input, select { background: rgba(255, 255, 255, 0.05); border: 1px solid var(--glass-border); border-radius: 12px; padding: 12px 15px; color: white; font-size: 1rem; outline: none; transition: 0.3s; }
        input:focus { border-color: var(--accent); background: rgba(255,255,255,0.08); }
        .file-upload-wrapper { position: relative; border: 2px dashed var(--glass-border); border-radius: 12px; padding: 20px; text-align: center; transition: 0.3s; }
        .file-upload-wrapper:hover { border-color: var(--accent); }
        .file-upload-wrapper input[type="file"] { position: absolute; top: 0; left: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer; }
        .btn-create { width: 100%; padding: 16px; background: var(--accent); color: white; border: none; border-radius: 12px; font-size: 1rem; font-weight: 700; cursor: pointer; margin-top: 30px; transition: 0.3s; display: flex; justify-content: center; align-items: center; gap: 10px; }
        .btn-create:hover { background: #4f46e5; transform: translateY(-2px); }
        .alert { padding: 15px; border-radius: 12px; margin-bottom: 25px; text-align: center; font-size: 0.9rem; }
        .alert-success { background: rgba(16, 185, 129, 0.1); color: #10b981; border: 1px solid #10b981; }
        .alert-error { background: rgba(239, 68, 68, 0.1); color: #ef4444; border: 1px solid #ef4444; }
        .back-link { display: block; text-align: center; margin-top: 25px; color: var(--text-dim); text-decoration: none; font-size: 0.9rem; }
        .back-link:hover { color: var(--accent); }
    </style>
</head>
<body>

<div class="creation-container animate__animated animate__fadeIn">
    <div class="header">
        <h1><i class="fas fa-calendar-plus"></i> Create New Event</h1>
        <p>Fill in the details to schedule a new campus event.</p>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-<?= $status; ?> animate__animated animate__shakeX">
            <?= htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" class="grid-form">
        <?= csrf_field(); ?>

        <div class="form-group full-width">
            <label>Event Title</label>
            <input type="text" name="title" placeholder="e.g. Annual Tech Symposium" required value="<?= htmlspecialchars($_POST['title'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Location</label>
            <input type="text" name="location" placeholder="e.g. Main Auditorium" required value="<?= htmlspecialchars($_POST['location'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Room / Section</label>
            <input type="text" name="room_number" placeholder="e.g. Hall B-12" value="<?= htmlspecialchars($_POST['room_number'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Date & Time</label>
            <input type="datetime-local" name="event_time" required value="<?= htmlspecialchars($_POST['event_time'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Event Poster</label>
            <div class="file-upload-wrapper">
                <i class="fas fa-cloud-upload-alt" style="font-size: 1.5rem; margin-bottom: 5px; color: var(--accent);"></i>
                <p style="font-size: 0.75rem; margin: 0;">Click to upload image</p>
                <input type="file" name="image" accept="image/*" onchange="document.querySelector('.file-upload-wrapper p').textContent = this.files[0].name">
            </div>
        </div>

        <button type="submit" class="btn-create full-width">
            <i class="fas fa-bullhorn"></i> Launch Event
        </button>
    </form>

    <a href="dashboard.php" class="back-link">
        <i class="fas fa-arrow-left"></i> Back to Dashboard
    </a>
</div>

</body>
</html>