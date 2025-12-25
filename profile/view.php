<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/config.php';

// Any logged-in user can view own profile
require_login();

$user = current_user();

/* ===================== PHOTO LOGIC ===================== */
$stmt = $conn->prepare("SELECT profile_photo FROM users WHERE id = ?");
$stmt->execute([$user['id']]);
$photoData = $stmt->fetch(PDO::FETCH_ASSOC);

$profilePhoto = (!empty($photoData['profile_photo']))
    ? '../assets/images/profiles/' . $photoData['profile_photo']
    : '../assets/images/system/default-avatar.png';
/* ===================== END PHOTO LOGIC ===================== */

// Dashboard link logic
$dashboardLink = "../member/dashboard.php";
switch ($user['role']) {
    case 'super_admin': $dashboardLink = '../admin/dashboard.php'; break;
    case 'member_manager': $dashboardLink = '../member_manager/dashboard.php'; break;
    case 'event_manager': $dashboardLink = '../event_manager/dashboard.php'; break;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile | CONVERGE</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        :root {
            --bg-dark: #0f172a;
            --card-bg: rgba(255, 255, 255, 0.03);
            --accent: #6366f1;
            --text-main: #f8fafc;
            --text-dim: #94a3b8;
            --glass-border: rgba(255, 255, 255, 0.1);
        }

        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: var(--bg-dark);
            color: var(--text-main);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .profile-card {
            background: var(--card-bg);
            backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            width: 100%;
            max-width: 450px;
            border-radius: 32px;
            overflow: hidden;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            text-align: center;
        }

        .profile-header-bg {
            height: 130px;
            background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
        }

        /* Avatar with Upload Overlay */
        .avatar-wrapper {
            position: relative;
            width: 120px;
            height: 120px;
            margin: -60px auto 15px;
            z-index: 10;
        }

        .avatar-img {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
            border: 6px solid var(--bg-dark);
            background: #1e293b;
        }

        .photo-overlay {
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.5);
            border-radius: 50%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            opacity: 0;
            transition: opacity 0.3s ease;
            text-decoration: none;
            color: white;
            font-size: 0.7rem;
            font-weight: 600;
            border: 6px solid transparent; /* matches avatar border spacing */
        }

        .avatar-wrapper:hover .photo-overlay {
            opacity: 1;
        }

        .photo-overlay i { font-size: 1.2rem; margin-bottom: 4px; }

        .profile-info h1 {
            margin: 10px 0 5px;
            font-size: 1.7rem;
            font-weight: 800;
        }

        .role-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(99, 102, 241, 0.1);
            color: var(--accent);
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            margin-bottom: 30px;
            border: 1px solid rgba(99, 102, 241, 0.2);
        }

        /* Menu Actions */
        .menu-grid {
            border-top: 1px solid var(--glass-border);
            text-align: left;
        }

        .menu-item {
            display: flex;
            align-items: center;
            padding: 20px 30px;
            color: var(--text-main);
            text-decoration: none;
            gap: 15px;
            transition: all 0.2s ease;
        }

        .menu-item i {
            font-size: 1.1rem;
            color: var(--text-dim);
            width: 24px;
            text-align: center;
        }

        .menu-item:hover {
            background: rgba(255, 255, 255, 0.05);
        }

        .menu-item:hover i {
            color: var(--accent);
            transform: scale(1.1);
        }

        .menu-item.logout { color: #f87171; }
        .menu-item.logout:hover { background: rgba(248, 113, 113, 0.05); }

        .back-btn {
            display: block;
            padding: 20px;
            background: rgba(0, 0, 0, 0.2);
            color: var(--text-dim);
            text-decoration: none;
            font-size: 0.85rem;
            transition: 0.3s;
        }

        .back-btn:hover { color: var(--accent); }
    </style>
</head>
<body>

<div class="profile-card animate__animated animate__fadeInUp">
    <div class="profile-header-bg"></div>

    <div class="avatar-wrapper">
        <img src="<?php echo htmlspecialchars($profilePhoto); ?>" alt="Profile" class="avatar-img">
        <a href="upload_photo.php" class="photo-overlay">
            <i class="fas fa-camera"></i>
            <span>EDIT</span>
        </a>
    </div>

    <div class="profile-info">
        <h1><?php echo htmlspecialchars($user['name']); ?></h1>
        <div class="role-pill">
            <i class="fas fa-user-shield"></i> 
            <?php echo ucwords(str_replace('_', ' ', $user['role'])); ?>
        </div>
    </div>

    <nav class="menu-grid">
        <a href="edit.php" class="menu-item">
            <i class="fas fa-id-card"></i>
            <span>Edit Personal Details</span>
        </a>
        <a href="change_password.php" class="menu-item">
            <i class="fas fa-fingerprint"></i>
            <span>Change Password</span>
        </a>
        <a href="../logout.php" class="menu-item logout">
            <i class="fas fa-power-off"></i>
            <span>Logout Account</span>
        </a>
    </nav>

    <a href="<?php echo $dashboardLink; ?>" class="back-btn">
        <i class="fas fa-chevron-left"></i> Return to Dashboard
    </a>
</div>

</body>
</html>