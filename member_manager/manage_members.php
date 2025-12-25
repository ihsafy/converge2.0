<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/config.php';

// Only Member Manager & Super Admin
require_role(['member_manager', 'super_admin']);

$message = "";

// Handle delete
if (isset($_GET['delete'])) {
    $user_id = (int) $_GET['delete'];

    // Fetch member info
    $stmt = $conn->prepare("SELECT name, email FROM users WHERE id = ? AND role = 'member'");
    $stmt->execute([$user_id]);
    $member = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($member) {
        $del = $conn->prepare("DELETE FROM users WHERE id = ?");
        $del->execute([$user_id]);

        // Write log
        $log = "[" . date('Y-m-d H:i:s') . "] Member removed: {$member['name']} ({$member['email']}) by " . $_SESSION['user_role'] . PHP_EOL;
        @file_put_contents(__DIR__ . '/../logs/activity_log.txt', $log, FILE_APPEND);

        $message = "success|Member removed successfully.";
    }
}

// Fetch all general members
$members = $conn->query("
    SELECT id, name, email, student_id, created_at
    FROM users
    WHERE role = 'member'
    ORDER BY created_at DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Members | CONVERGE</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        :root {
            --bg-dark: #0f172a;
            --card-bg: #1e293b;
            --accent: #6366f1;
            --danger: #ef4444;
            --text-main: #f8fafc;
            --text-dim: #94a3b8;
            --glass-border: rgba(255, 255, 255, 0.1);
        }

        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: var(--bg-dark);
            color: var(--text-main);
            padding: 40px 20px;
        }

        .container { max-width: 1000px; margin: 0 auto; }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .alert {
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 25px;
            background: rgba(16, 185, 129, 0.1);
            color: #10b981;
            border: 1px solid #10b981;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Table Styling */
        .table-container {
            background: var(--card-bg);
            border-radius: 20px;
            border: 1px solid var(--glass-border);
            overflow: hidden;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.3);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: rgba(255,255,255,0.03);
            text-align: left;
            padding: 18px 20px;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--text-dim);
            border-bottom: 1px solid var(--glass-border);
        }

        td {
            padding: 18px 20px;
            border-bottom: 1px solid var(--glass-border);
            font-size: 0.95rem;
        }

        tr:hover td { background: rgba(255,255,255,0.02); }

        /* User Identity Column */
        .user-info { display: flex; align-items: center; gap: 15px; }
        .avatar {
            width: 40px;
            height: 40px;
            background: var(--accent);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: white;
            text-transform: uppercase;
        }

        .student-id {
            background: rgba(99, 102, 241, 0.1);
            color: var(--accent);
            padding: 2px 8px;
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .btn-delete {
            color: var(--danger);
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
            transition: 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .btn-delete:hover { opacity: 0.7; }

        .back-btn {
            text-decoration: none;
            color: var(--text-dim);
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: 0.3s;
        }
        .back-btn:hover { color: var(--accent); }
    </style>
</head>
<body>

<div class="container animate__animated animate__fadeIn">
    <div class="header">
        <h1>👥 Manage Members</h1>
        <a href="dashboard.php" class="back-btn"><i class="fas fa-arrow-left"></i> Dashboard</a>
    </div>

    <?php if ($message): 
        list($type, $txt) = explode('|', $message); ?>
        <div class="alert">
            <i class="fas fa-check-circle"></i>
            <?= htmlspecialchars($txt) ?>
        </div>
    <?php endif; ?>

    <div class="table-container">
        <?php if (count($members) === 0): ?>
            <div style="padding: 40px; text-align: center; color: var(--text-dim);">
                No registered members found.
            </div>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Member</th>
                        <th>Student ID</th>
                        <th>Joined Date</th>
                        <th style="text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($members as $m): 
                        $initial = substr($m['name'], 0, 1);
                    ?>
                    <tr>
                        <td>
                            <div class="user-info">
                                <div class="avatar"><?= $initial ?></div>
                                <div>
                                    <div style="font-weight: 600; color: white;"><?= htmlspecialchars($m['name']) ?></div>
                                    <div style="font-size: 0.85rem; color: var(--text-dim);"><?= htmlspecialchars($m['email']) ?></div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="student-id"><?= htmlspecialchars($m['student_id'] ?? 'N/A') ?></span>
                        </td>
                        <td style="color: var(--text-dim); font-size: 0.85rem;">
                            <?= date('d M Y', strtotime($m['created_at'])) ?>
                        </td>
                        <td style="text-align: right;">
                            <a href="?delete=<?= $m['id'] ?>" class="btn-delete" 
                               onclick="return confirm('Are you sure you want to remove this member?');">
                                <i class="fas fa-user-minus"></i> Remove
                            </a>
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