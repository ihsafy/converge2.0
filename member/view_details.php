<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/config.php';

// Allow Members and Admins to view profiles
require_role(['member', 'super_admin', 'member_manager', 'event_manager']);

$id = (int)($_GET['id'] ?? 0);
// If no ID is provided, show the logged-in user's own profile
if (!$id) {
    $id = $_SESSION['user_id'];
}

// Fetch User Details
$stmt = $conn->prepare("SELECT name, email, role, profile_photo, student_id FROM users WHERE id = ?");
$stmt->execute([$id]);
$viewUser = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$viewUser) die('User not found');

// Fetch recent activity
$eventStmt = $conn->prepare("
    SELECT e.title, e.event_time, r.event_role 
    FROM event_registrations r 
    JOIN events e ON r.event_id = e.id 
    WHERE r.user_id = ? 
    ORDER BY e.event_time DESC LIMIT 3
");
$eventStmt->execute([$id]);
$recentEvents = $eventStmt->fetchAll(PDO::FETCH_ASSOC);

// Profile Photo Fallback
$photoPath = !empty($viewUser['profile_photo']) 
    ? '../assets/images/profiles/' . $viewUser['profile_photo'] 
    : 'https://ui-avatars.com/api/?name=' . urlencode($viewUser['name']) . '&size=200&background=6366f1&color=fff';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($viewUser['name']) ?> | Profile</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        :root {
            /* Dark Theme Variables */
            --bg-page: #0f172a;       /* Slate 900 */
            --bg-card: #1e293b;       /* Slate 800 */
            --bg-hover: #334155;      /* Slate 700 */
            --primary: #818cf8;       /* Lighter Indigo for dark mode */
            --text-main: #f1f5f9;     /* Slate 50 */
            --text-muted: #94a3b8;    /* Slate 400 */
            --border: #334155;        /* Slate 700 */
        }

        body {
            margin: 0;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background: var(--bg-page);
            color: var(--text-main);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .profile-card {
            background: var(--bg-card);
            border-radius: 24px;
            width: 100%;
            max-width: 420px;
            overflow: hidden;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.5); /* Stronger shadow for dark mode */
            border: 1px solid var(--border);
        }

        .profile-header {
            /* Dark gradient */
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            padding: 40px 20px 30px;
            text-align: center;
            border-bottom: 1px solid var(--border);
        }

        .profile-photo {
            width: 110px;
            height: 110px;
            border-radius: 50%;
            border: 4px solid var(--bg-card); /* Matches card bg instead of white */
            box-shadow: 0 4px 10px rgba(0,0,0,0.3);
            object-fit: cover;
            margin-bottom: 15px;
        }

        .user-name { font-size: 1.5rem; font-weight: 800; margin: 0; color: var(--text-main); }
        
        .user-role { 
            display: inline-block;
            background: rgba(99, 102, 241, 0.2); /* Transparent indigo */
            color: var(--primary);
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            margin-top: 8px;
            border: 1px solid rgba(99, 102, 241, 0.3);
        }

        .profile-body { padding: 30px; }

        .info-group {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }
        .icon-box {
            width: 36px;
            height: 36px;
            background: var(--bg-hover); /* Dark grey */
            color: var(--primary);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .info-text label { display: block; font-size: 0.7rem; color: var(--text-muted); font-weight: 600; text-transform: uppercase; }
        .info-text span { display: block; font-size: 0.95rem; font-weight: 500; }

        .activity-section {
            margin-top: 25px;
            padding-top: 25px;
            border-top: 1px solid var(--border);
        }
        .activity-section h4 { font-size: 0.85rem; color: var(--text-muted); margin-bottom: 15px; text-transform: uppercase; }

        .activity-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            font-size: 0.9rem;
        }
        .activity-item:not(:last-child) { border-bottom: 1px dashed var(--border); }

        .footer-nav {
            background: rgba(0,0,0,0.2); /* Darker than card body */
            padding: 20px;
            text-align: center;
            border-top: 1px solid var(--border);
        }
        .btn-back {
            text-decoration: none;
            color: var(--text-muted);
            font-size: 0.85rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: 0.3s;
        }
        .btn-back:hover { color: var(--primary); }
    </style>
</head>
<body>

<div class="profile-card animate__animated animate__fadeIn">
    <div class="profile-header">
        <img src="<?= $photoPath ?>" class="profile-photo" alt="Profile">
        <h2 class="user-name"><?= htmlspecialchars($viewUser['name']) ?></h2>
        <span class="user-role"><?= htmlspecialchars($viewUser['role']) ?></span>
    </div>

    <div class="profile-body">
        <div class="info-group">
            <div class="icon-box"><i class="fas fa-envelope"></i></div>
            <div class="info-text">
                <label>Email Address</label>
                <span><?= htmlspecialchars($viewUser['email']) ?></span>
            </div>
        </div>

        <?php if ($viewUser['student_id']): ?>
        <div class="info-group">
            <div class="icon-box"><i class="fas fa-fingerprint"></i></div>
            <div class="info-text">
                <label>Member ID</label>
                <span><?= htmlspecialchars($viewUser['student_id']) ?></span>
            </div>
        </div>
        <?php endif; ?>

        <div class="activity-section">
            <h4>Recent Participation</h4>
            <?php if (empty($recentEvents)): ?>
                <p style="font-size: 0.85rem; color: var(--text-muted); font-style: italic;">No recent events joined.</p>
            <?php else: ?>
                <?php foreach ($recentEvents as $event): ?>
                    <div class="activity-item">
                        <span><?= htmlspecialchars($event['title']) ?></span>
                        <span style="color: var(--primary); font-weight: 700;"><?= $event['event_role'] ?: 'Attendee' ?></span>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <div class="footer-nav">
        <a href="javascript:history.back()" class="btn-back">
            <i class="fas fa-chevron-left"></i> Back to Dashboard
        </a>
    </div>
</div>

</body>
</html>