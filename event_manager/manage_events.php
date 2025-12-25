<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/config.php';

// Only Event Manager & Super Admin
require_role(['event_manager', 'super_admin']);

$message = "";
$currentUserId = $_SESSION['user_id'];
$isSuperAdmin = ($_SESSION['user_role'] === 'super_admin');

// Handle delete (only own events unless Super Admin)
if (isset($_GET['delete'])) {
    $event_id = (int) $_GET['delete'];

    $stmt = $conn->prepare("SELECT id, title, created_by FROM events WHERE id = ?");
    $stmt->execute([$event_id]);
    $event = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($event) {
        if ($event['created_by'] == $currentUserId || $isSuperAdmin) {
            // Transactional delete to ensure data integrity
            $conn->beginTransaction();
            try {
                $conn->prepare("DELETE FROM event_registrations WHERE event_id = ?")->execute([$event_id]);
                $conn->prepare("DELETE FROM events WHERE id = ?")->execute([$event_id]);
                
                // Log activity
                $log = "[" . date('Y-m-d H:i:s') . "] Event removed: {$event['title']} by {$_SESSION['user_role']} (ID: $currentUserId)" . PHP_EOL;
                @file_put_contents(__DIR__ . '/../logs/activity_log.txt', $log, FILE_APPEND);
                
                $conn->commit();
                $message = "success|Event removed successfully.";
            } catch (Exception $e) {
                $conn->rollBack();
                $message = "error|Failed to delete event.";
            }
        } else {
            $message = "error|You are not allowed to remove this event.";
        }
    }
}

// Fetch events
$query = $isSuperAdmin 
    ? "SELECT e.id, e.title, e.location, e.event_time, e.room_number, u.name AS creator 
       FROM events e LEFT JOIN users u ON e.created_by = u.id ORDER BY e.event_time DESC"
    : "SELECT id, title, location, event_time, room_number, NULL as creator 
       FROM events WHERE created_by = ? ORDER BY event_time DESC";

$stmt = $conn->prepare($query);
$isSuperAdmin ? $stmt->execute() : $stmt->execute([$currentUserId]);
$events = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Events | CONVERGE</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        :root {
            --bg-dark: #0f172a;
            --card-bg: #1e293b;
            --accent: #6366f1;
            --danger: #ef4444;
            --success: #10b981;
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

        .container { max-width: 1100px; margin: 0 auto; }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        /* Alert Styling */
        .alert {
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .alert-success { background: rgba(16, 185, 129, 0.15); color: var(--success); border: 1px solid var(--success); }
        .alert-error { background: rgba(239, 68, 68, 0.15); color: var(--danger); border: 1px solid var(--danger); }

        /* Table Design */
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
            text-align: left;
        }

        th {
            background: rgba(255,255,255,0.03);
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

        tr:last-child td { border-bottom: none; }
        tr:hover td { background: rgba(255,255,255,0.02); }

        .status-badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 700;
        }
        .upcoming { background: rgba(99, 102, 241, 0.2); color: #a5b4fc; }
        .past { background: rgba(148, 163, 184, 0.2); color: var(--text-dim); }

        .btn-delete {
            color: var(--danger);
            text-decoration: none;
            font-size: 0.9rem;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: 0.2s;
            padding: 8px 12px;
            border-radius: 8px;
        }
        .btn-delete:hover { background: rgba(239, 68, 68, 0.1); }

        .back-btn {
            text-decoration: none;
            color: var(--text-dim);
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .back-btn:hover { color: var(--accent); }
    </style>
</head>
<body>

<div class="container animate__animated animate__fadeIn">
    <div class="header">
        <h1>📅 Manage Events</h1>
        <a href="dashboard.php" class="back-btn"><i class="fas fa-arrow-left"></i> Dashboard</a>
    </div>

    <?php if ($message): 
        list($type, $txt) = explode('|', $message); ?>
        <div class="alert alert-<?= $type ?>">
            <i class="fas <?= $type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle' ?>"></i>
            <?= htmlspecialchars($txt) ?>
        </div>
    <?php endif; ?>

    <div class="table-container">
        <?php if (count($events) === 0): ?>
            <div style="padding: 40px; text-align: center; color: var(--text-dim);">
                <i class="fas fa-calendar-times" style="font-size: 3rem; margin-bottom: 15px; display: block;"></i>
                No events found.
            </div>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Event Details</th>
                        <th>Location & Room</th>
                        <th>Status</th>
                        <?php if ($isSuperAdmin): ?><th>Creator</th><?php endif; ?>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($events as $e): 
                        $isPast = strtotime($e['event_time']) < time();
                    ?>
                    <tr>
                        <td>
                            <strong style="color: white;"><?= htmlspecialchars($e['title']) ?></strong><br>
                            <small style="color: var(--text-dim);"><?= date('d M Y • h:i A', strtotime($e['event_time'])) ?></small>
                        </td>
                        <td>
                            <?= htmlspecialchars($e['location']) ?><br>
                            <small style="color: var(--text-dim);">Room: <?= htmlspecialchars($e['room_number']) ?></small>
                        </td>
                        <td>
                            <span class="status-badge <?= $isPast ? 'past' : 'upcoming' ?>">
                                <?= $isPast ? 'PAST' : 'UPCOMING' ?>
                            </span>
                        </td>
                        <?php if ($isSuperAdmin): ?>
                            <td style="font-size: 0.85rem; color: var(--accent);">
                                <?= htmlspecialchars($e['creator'] ?? 'System') ?>
                            </td>
                        <?php endif; ?>
                        <td>
                            <a href="?delete=<?= $e['id'] ?>" class="btn-delete" 
                               onclick="return confirm('Permanently delete this event and all registrations?');">
                                <i class="fas fa-trash-alt"></i> Delete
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