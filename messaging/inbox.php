<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/config.php';

// Any logged-in user can access inbox
require_login();

$user = current_user();

// Fetch received messages
$stmt = $conn->prepare("
    SELECT m.id, m.message, m.sent_at, u.name AS sender_name, u.role AS sender_role
    FROM messages m
    JOIN users u ON m.sender_id = u.id
    WHERE m.receiver_id = ?
    ORDER BY m.sent_at DESC
");
$stmt->execute([$user['id']]);
$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Helper for back link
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
    <title>Inbox | CONVERGE</title>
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
            min-height: 100vh;
            padding: 40px 20px;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
        }

        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
        }

        .header-section h1 {
            font-size: 2rem;
            margin: 0;
            background: linear-gradient(to right, #fff, var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .action-btns {
            display: flex;
            gap: 15px;
        }

        .btn {
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 12px;
            font-size: 0.9rem;
            font-weight: 600;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary {
            background: var(--accent);
            color: white;
        }

        .btn-primary:hover {
            background: #4f46e5;
            transform: translateY(-2px);
        }

        .btn-outline {
            border: 1px solid var(--glass-border);
            color: var(--text-dim);
        }

        .btn-outline:hover {
            border-color: var(--accent);
            color: var(--accent);
        }

        /* Message List */
        .message-list {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .message-item {
            background: var(--card-bg);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            padding: 20px;
            backdrop-filter: blur(10px);
            transition: transform 0.3s;
        }

        .message-item:hover {
            border-color: rgba(99, 102, 241, 0.4);
        }

        .msg-meta {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 15px;
        }

        .sender-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .avatar {
            width: 40px;
            height: 40px;
            background: rgba(99, 102, 241, 0.1);
            color: var(--accent);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }

        .sender-name {
            font-weight: 700;
            font-size: 1rem;
        }

        .sender-role {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--accent);
            background: rgba(99, 102, 241, 0.1);
            padding: 2px 8px;
            border-radius: 4px;
        }

        .msg-date {
            font-size: 0.8rem;
            color: var(--text-dim);
        }

        .msg-body {
            line-height: 1.6;
            color: #cbd5e1;
            white-space: pre-wrap;
        }

        .empty-state {
            text-align: center;
            padding: 60px;
            background: var(--card-bg);
            border-radius: 20px;
            border: 1px dashed var(--glass-border);
            color: var(--text-dim);
        }

        .empty-state i {
            font-size: 3rem;
            margin-bottom: 15px;
            opacity: 0.5;
        }
    </style>
</head>
<body>

<div class="container animate__animated animate__fadeIn">
    
    <div class="header-section">
        <h1>Inbox</h1>
        <div class="action-btns">
            <a href="send.php" class="btn btn-primary">
                <i class="fas fa-paper-plane"></i> New Message
            </a>
            <a href="<?php echo $dashboardLink; ?>" class="btn btn-outline">
                <i class="fas fa-th-large"></i> Dashboard
            </a>
        </div>
    </div>

    <?php if (count($messages) === 0): ?>
        <div class="empty-state">
            <i class="fas fa-envelope-open"></i>
            <p>Your inbox is currently empty.</p>
        </div>
    <?php else: ?>
        <div class="message-list">
            <?php foreach ($messages as $msg): ?>
                <div class="message-item animate__animated animate__fadeInUp">
                    <div class="msg-meta">
                        <div class="sender-info">
                            <div class="avatar">
                                <i class="fas fa-user"></i>
                            </div>
                            <div>
                                <span class="sender-name"><?php echo htmlspecialchars($msg['sender_name']); ?></span>
                                <span class="sender-role"><?php echo str_replace('_', ' ', $msg['sender_role']); ?></span>
                            </div>
                        </div>
                        <div class="msg-date">
                            <?php echo date('d M, h:i A', strtotime($msg['sent_at'])); ?>
                        </div>
                    </div>
                    <div class="msg-body"><?php echo nl2br(htmlspecialchars($msg['message'])); ?></div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</div>

</body>
</html>