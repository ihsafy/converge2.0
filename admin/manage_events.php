<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/config.php';

require_role(['super_admin']);

$message = "";

if (isset($_GET['delete'])) {
    $event_id = (int) $_GET['delete'];
    $stmt = $conn->prepare("SELECT title FROM events WHERE id = ?");
    $stmt->execute([$event_id]);
    $event = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($event) {
        $conn->prepare("DELETE FROM event_registrations WHERE event_id = ?")->execute([$event_id]);
        $conn->prepare("DELETE FROM events WHERE id = ?")->execute([$event_id]);

        $log = "[" . date('Y-m-d H:i:s') . "] Event removed: {$event['title']} by Super Admin" . PHP_EOL;
        @file_put_contents(__DIR__ . '/../logs/activity_log.txt', $log, FILE_APPEND);
        $message = "Event successfully cleared.";
    }
}

$events = $conn->query("
    SELECT e.id, e.title, e.location, e.event_time, e.room_number, u.name AS creator
    FROM events e
    LEFT JOIN users u ON e.created_by = u.id
    ORDER BY e.event_time DESC
")->fetchAll(PDO::FETCH_ASSOC);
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
            --card-bg: rgba(255, 255, 255, 0.04);
            --accent: #6366f1;
            --danger: #f43f5e;
            --success: #10b981;
            --text-main: #f8fafc;
            --text-dim: #94a3b8;
        }

        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: var(--bg-dark);
            color: var(--text-main);
            padding: 40px;
        }

        .container { max-width: 1200px; margin: 0 auto; }

        .header-flex {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
        }

        .btn-back {
            text-decoration: none;
            color: var(--text-dim);
            transition: 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .btn-back:hover { color: var(--accent); }

        /* Grid Layout */
        .event-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 25px;
        }

        .event-card {
            background: var(--card-bg);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 25px;
            position: relative;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }

        .event-card:hover {
            transform: translateY(-8px);
            border-color: var(--accent);
            box-shadow: 0 10px 30px -10px rgba(99, 102, 241, 0.3);
        }

        .status-badge {
            position: absolute;
            top: 20px;
            right: 20px;
            font-size: 0.7rem;
            padding: 4px 10px;
            border-radius: 20px;
            text-transform: uppercase;
            font-weight: 800;
        }
        .status-upcoming { background: rgba(16, 185, 129, 0.2); color: var(--success); }
        .status-past { background: rgba(244, 63, 94, 0.2); color: var(--danger); }

        .event-title {
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 15px;
            padding-right: 60px;
            color: var(--accent);
        }

        .info-row {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 10px;
            color: var(--text-dim);
            font-size: 0.9rem;
        }

        .info-row i { color: var(--accent); width: 16px; }

        .creator-tag {
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            font-size: 0.8rem;
            color: var(--text-dim);
        }

        .delete-btn {
            display: block;
            margin-top: 20px;
            text-align: center;
            padding: 10px;
            background: rgba(244, 63, 94, 0.1);
            color: var(--danger);
            text-decoration: none;
            border-radius: 10px;
            font-weight: 600;
            transition: 0.3s;
        }

        .delete-btn:hover { background: var(--danger); color: white; }

        .alert {
            background: var(--success);
            color: white;
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 30px;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="container animate__animated animate__fadeIn">
    <div class="header-flex">
        <h1>Manage Events</h1>
        <a href="dashboard.php" class="btn-back"><i class="fas fa-arrow-left"></i> Dashboard</a>
    </div>

    <?php if ($message): ?>
        <div class="alert animate__animated animate__bounceIn">
            <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <?php if (count($events) === 0): ?>
        <div style="text-align:center; padding:100px; color:var(--text-dim);">
            <i class="far fa-calendar-times" style="font-size: 4rem; margin-bottom: 20px;"></i>
            <p>No events found in the schedule.</p>
        </div>
    <?php else: ?>
        <div class="event-grid">
            <?php foreach ($events as $e): 
                $isPast = strtotime($e['event_time']) < time();
            ?>
                <div class="event-card">
                    <span class="status-badge <?php echo $isPast ? 'status-past' : 'status-upcoming'; ?>">
                        <?php echo $isPast ? 'Past' : 'Upcoming'; ?>
                    </span>
                    
                    <div class="event-title"><?php echo htmlspecialchars($e['title']); ?></div>
                    
                    <div class="info-row">
                        <i class="fas fa-map-marker-alt"></i>
                        <span><?php echo htmlspecialchars($e['location']); ?></span>
                    </div>
                    
                    <div class="info-row">
                        <i class="fas fa-clock"></i>
                        <span><?php echo date('d M Y • h:i A', strtotime($e['event_time'])); ?></span>
                    </div>
                    
                    <div class="info-row">
                        <i class="fas fa-door-open"></i>
                        <span>Room: <?php echo htmlspecialchars($e['room_number']); ?></span>
                    </div>

                    <div class="creator-tag">
                        <i class="fas fa-user-edit"></i> Organized by: <?php echo htmlspecialchars($e['creator'] ?? 'Unknown'); ?>
                    </div>

                    <a href="?delete=<?php echo $e['id']; ?>" 
                       class="delete-btn"
                       onclick="return confirm('Confirm permanent deletion of this event?');">
                       <i class="fas fa-trash-alt"></i> Delete Event
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

</body>
</html>