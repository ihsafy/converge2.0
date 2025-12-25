<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/config.php';

require_login();

$user = current_user();
$message = "";
$status = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['photo'])) {
    $allowed = ['jpg', 'jpeg', 'png'];
    $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed)) {
        $message = "Invalid format. Use JPG, JPEG, or PNG.";
        $status = "error";
    } elseif ($_FILES['photo']['size'] > 2 * 1024 * 1024) {
        $message = "File is too heavy. Maximum size is 2MB.";
        $status = "error";
    } else {
        // Prepare file details
        $filename = 'profile_' . $user['id'] . '_' . time() . '.' . $ext;
        $uploadDir = '../assets/images/profiles/';
        $targetPath = $uploadDir . $filename;

        // Ensure directory exists
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        if (move_uploaded_file($_FILES['photo']['tmp_name'], $targetPath)) {
            // Remove old photo from server if it exists
            if (!empty($user['profile_photo']) && file_exists($uploadDir . $user['profile_photo'])) {
                unlink($uploadDir . $user['profile_photo']);
            }

            // Save new filename in DB
            $stmt = $conn->prepare("UPDATE users SET profile_photo = ? WHERE id = ?");
            $stmt->execute([$filename, $user['id']]);

            $message = "Your avatar has been updated!";
            $status = "success";
            
            // Refresh user data for immediate display
            $user['profile_photo'] = $filename;
        } else {
            $message = "System error during upload. Please try again.";
            $status = "error";
        }
    }
}

// Fallback for current image
$currentPhoto = !empty($user['profile_photo']) ? '../assets/images/profiles/' . $user['profile_photo'] : 'https://ui-avatars.com/api/?name=' . urlencode($user['name']) . '&size=200&background=6366f1&color=fff';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Photo | CONVERGE</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        :root {
            --bg-dark: #0f172a;
            --accent: #6366f1;
            --glass: rgba(255, 255, 255, 0.03);
            --border: rgba(255, 255, 255, 0.1);
        }

        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: var(--bg-dark);
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .upload-card {
            background: var(--glass);
            backdrop-filter: blur(20px);
            border: 1px solid var(--border);
            border-radius: 30px;
            padding: 40px;
            width: 100%;
            max-width: 450px;
            text-align: center;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        .preview-container {
            position: relative;
            width: 150px;
            height: 150px;
            margin: 0 auto 30px;
        }

        .preview-circle {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid var(--accent);
            padding: 5px;
            background: var(--bg-dark);
            transition: 0.3s;
        }

        .upload-zone {
            border: 2px dashed var(--border);
            border-radius: 20px;
            padding: 30px 20px;
            cursor: pointer;
            transition: 0.3s;
            position: relative;
            margin-bottom: 25px;
        }

        .upload-zone:hover {
            border-color: var(--accent);
            background: rgba(99, 102, 241, 0.05);
        }

        .upload-zone input {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            opacity: 0;
            cursor: pointer;
        }

        .btn-save {
            background: var(--accent);
            color: white;
            border: none;
            padding: 14px 30px;
            border-radius: 12px;
            font-weight: 700;
            width: 100%;
            cursor: pointer;
            transition: 0.3s;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
        }

        .btn-save:hover { background: #4f46e5; transform: translateY(-2px); }

        .alert {
            font-size: 0.9rem;
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .alert-success { background: rgba(16, 185, 129, 0.1); color: #10b981; }
        .alert-error { background: rgba(239, 68, 68, 0.1); color: #ef4444; }

        .back-link {
            display: inline-block;
            margin-top: 25px;
            color: #94a3b8;
            text-decoration: none;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>

<div class="upload-card animate__animated animate__zoomIn">
    <h2>Update Avatar</h2>
    <p style="color: #94a3b8; font-size: 0.9rem; margin-bottom: 30px;">Choose a clear photo for your profile.</p>

    <?php if ($message): ?>
        <div class="alert alert-<?= $status ?> animate__animated animate__headShake">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <div class="preview-container">
        <img src="<?= $currentPhoto ?>" id="profile-preview" class="preview-circle" alt="Preview">
    </div>

    <form method="POST" enctype="multipart/form-data">
        <div class="upload-zone">
            <i class="fas fa-cloud-arrow-up" style="font-size: 2rem; color: #6366f1; margin-bottom: 10px;"></i>
            <p id="file-label" style="margin: 0; font-size: 0.85rem;">Drag & drop or click to choose</p>
            <input type="file" name="photo" id="photo-input" accept="image/png, image/jpeg" required>
        </div>

        <button type="submit" class="btn-save">
            <i class="fas fa-check-circle"></i> Save Changes
        </button>
    </form>

    <a href="view.php" class="back-link"><i class="fas fa-arrow-left"></i> Back to Profile</a>
</div>

<script>
    const photoInput = document.getElementById('photo-input');
    const preview = document.getElementById('profile-preview');
    const label = document.getElementById('file-label');

    photoInput.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            // Update label
            label.textContent = file.name;
            label.style.color = "#6366f1";
            
            // Update preview
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.classList.add('animate__animated', 'animate__pulse');
            }
            reader.readAsDataURL(file);
        }
    });
</script>

</body>
</html>