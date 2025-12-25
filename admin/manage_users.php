<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/config.php';

// Only Super Admin
require_role(['super_admin']);

$message = "";
$currentUserId = $_SESSION['user_id'];

// Handle delete user
if (isset($_GET['delete'])) {
    $user_id = (int) $_GET['delete'];
    if ($user_id !== $currentUserId) {
        $stmt = $conn->prepare("SELECT name, email, role FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            $del = $conn->prepare("DELETE FROM users WHERE id = ?");
            $del->execute([$user_id]);

            // Log activity
            $log = "[" . date('Y-m-d H:i:s') . "] User removed: {$user['name']} ({$user['email']}) Role={$user['role']} by Super Admin" . PHP_EOL;
            @file_put_contents(__DIR__ . '/../logs/activity_log.txt', $log, FILE_APPEND);

            $message = "User removed successfully.";
        }
    } else {
        $message = "You cannot remove yourself.";
    }
}

// Fetch all users
$users = $conn->query("SELECT id, name, email, role, student_id, created_at FROM users ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users | CONVERGE</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        :root {
            --bg-dark: #0f172a;
            --card-bg: rgba(255, 255, 255, 0.03);
            --accent: #6366f1;
            --danger: #ef4444;
            --text-dim: #94a3b8;
        }

        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-dark);
            color: #f8fafc;
            padding: 40px;
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
        }

        .header-flex {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .btn-back {
            text-decoration: none;
            color: var(--text-dim);
            font-size: 0.9rem;
            transition: color 0.3s;
        }
        .btn-back:hover { color: var(--accent); }

        /* Alert Message */
        .alert {
            background: rgba(99, 102, 241, 0.1);
            border: 1px solid var(--accent);
            color: white;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        /* Table Design */
        .table-container {
            background: var(--card-bg);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            overflow: hidden;
            backdrop-filter: blur(10px);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        th {
            background: rgba(255, 255, 255, 0.05);
            padding: 18px;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--text-dim);
        }

        td {
            padding: 18px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            font-size: 0.95rem;
        }

        tr:hover td {
            background: rgba(255, 255, 255, 0.02);
            transition: 0.3s;
        }

        /* Role Badges */
        .badge {
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: bold;
            text-transform: capitalize;
        }
        .role-super_admin { background: rgba(245, 158, 11, 0.2); color: #fbbf24; }
        .role-member { background: rgba(16, 185, 129, 0.2); color: #34d399; }
        .role-default { background: rgba(99, 102, 241, 0.2); color: #818cf8; }

        /* Action Links */
        .btn-delete {
            color: var(--danger);
            text-decoration: none;
            padding: 6px 12px;
            border-radius: 8px;
            transition: all 0.3s;
            font-size: 0.85rem;
        }
        .btn-delete:hover {
            background: rgba(239, 68, 68, 0.1);
        }

        .you-tag {
            color: var(--text-dim);
            font-style: italic;
            font-size: 0.85rem;
        }
    </style>
</head>
<body>

<div class="container animate__animated animate__fadeIn">
    <div class="header-flex">
        <h1>Manage All Users</h1>
        <a href="dashboard.php" class="btn-back"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
    </div>

    <?php if ($message): ?>
        <div class="alert animate__animated animate__headShake">
            <i class="fas fa-info-circle"></i> <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <div class="table-container">
        <?php if (count($users) === 0): ?>
            <div style="padding: 40px; text-align: center; color: var(--text-dim);">
                No users found in the database.
            </div>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>User Info</th>
                        <th>Student ID</th>
                        <th>Role</th>
                        <th>Joined</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $u): ?>
                    <tr>
                        <td>
                            <div style="font-weight: bold;"><?php echo htmlspecialchars($u['name']); ?></div>
                            <div style="font-size: 0.8rem; color: var(--text-dim);"><?php echo htmlspecialchars($u['email']); ?></div>
                        </td>
                        <td><code><?php echo htmlspecialchars($u['student_id'] ?? 'N/A'); ?></code></td>
                        <td>
                            <span class="badge role-<?php echo $u['role']; ?> role-default">
                                <?php echo str_replace('_', ' ', $u['role']); ?>
                            </span>
                        </td>
                        <td><?php echo date('d M Y', strtotime($u['created_at'])); ?></td>
                        <td>
                            <?php if ($u['id'] !== $currentUserId): ?>
                                <a href="?delete=<?php echo $u['id']; ?>" 
                                   class="btn-delete"
                                   onclick="return confirm('Permanent action: Remove this user?');">
                                   <i class="fas fa-trash-alt"></i> Remove
                                </a>
                            <?php else: ?>
                                <span class="you-tag">Admin (You)</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

</body>
</html>