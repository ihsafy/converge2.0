<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/config.php';

// Only General Members
require_role(['member']);

$user = current_user();

// Fetch events the member has joined
$stmt = $conn->prepare("
    SELECT e.id, e.title, e.location, e.event_time, e.room_number, r.event_role
    FROM event_registrations r
    JOIN events e ON r.event_id = e.id
    WHERE r.user_id = ?
    ORDER BY e.event_time ASC
");
$stmt->execute([$user['id']]);
$myEvents = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Separate events into Upcoming and Past for better organization
$upcoming = [];
$past = [];
$now = time();

foreach ($myEvents as $event) {
    if (strtotime($event['event_time']) >= $now) {
        $upcoming[] = $event;
    } else {
        $past[] = $event;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Schedule | CONVERGE</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        :root {
            /* DARK THEME PALETTE */
            --primary: #818cf8;    /* Lighter Indigo */
            --bg-body: #0f172a;    /* Dark Slate */
            --surface: #1e293b;    /* Card Background */
            --text-main: #f8fafc;  /* White */
            --text-muted: #94a3b8; /* Muted Grey */
            --border: #334155;     /* Dark Borders */
        }

        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-body);
            color: var(--text-main);
            line-height: 1.6;
        }

        .container { max-width: 800px; margin: 40px auto; padding: 0 20px; }

        .header-section { margin-bottom: 30px; }
        .header-section h1 { font-size: 2rem; font-weight: 800; letter-spacing: -1px; margin: 0; color: var(--text-main); }
        .header-section p { color: var(--text-muted); }

        .section-title {
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--primary);
            font-weight: 700;
            margin: 40px 0 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Itinerary Card */
        .event-card {
            background: var(--surface);
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 20px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.3);
            transition: transform 0.2s;
            border-left: 5px solid var(--primary);
            border-top: 1px solid var(--border);
            border-right: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
        }

        .event-card:hover { transform: translateX(5px); background: #27354f; }

        .date-badge {
            text-align: center;
            min-width: 60px;
            padding-right: 20px;
            border-right: 1px solid var(--border);
        }
        .date-badge .day { display: block; font-size: 1.2rem; font-weight: 800; color: var(--primary); }
        .date-badge .month { font-size: 0.75rem; text-transform: uppercase; font-weight: 600; color: var(--text-muted); }

        .event-info { flex-grow: 1; }
        .event-info h3 { margin: 0; font-size: 1.1rem; font-weight: 700; color: var(--text-main); }
        
        .role-pill {
            display: inline-block;
            font-size: 0.7rem;
            padding: 2px 10px;
            border-radius: 20px;
            background: rgba(129, 140, 248, 0.2); /* Semi-transparent Primary */
            color: var(--primary);
            font-weight: 700;
            margin-top: 5px;
            border: 1px solid rgba(129, 140, 248, 0.3);
        }

        .meta-details {
            font-size: 0.85rem;
            color: var(--text-muted);
            margin-top: 5px;
            display: flex;
            gap: 15px;
        }

        .meta-details i { margin-right: 4px; }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background: var(--surface);
            border-radius: 20px;
            border: 2px dashed var(--border);
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            color: var(--text-muted);
            font-weight: 600;
            margin-top: 30px;
            transition: color 0.2s;
        }
        
        .btn-back:hover { color: var(--text-main); }
    </style>
</head>
<body>

<div class="container animate__animated animate__fadeIn">
    <div class="header-section">
        <h1>My Schedule</h1>
        <p>Manage your upcoming participation and view past involvement.</p>
    </div>

    <?php if (empty($myEvents)): ?>
        <div class="empty-state">
            <i class="fas fa-calendar-times fa-3x" style="color: var(--border); margin-bottom: 20px;"></i>
            <h3 style="color: var(--text-main);">No events found</h3>
            <p style="color: var(--text-muted);">You haven't joined any events yet. Head over to the Discovery page to get started!</p>
            <a href="events.php" style="color: var(--primary); font-weight: 700; text-decoration: none;">Browse Events</a>
        </div>
    <?php else: ?>
        
        <?php if (!empty($upcoming)): ?>
            <div class="section-title"><i class="fas fa-clock"></i> Upcoming</div>
            <?php foreach ($upcoming as $event): ?>
                <div class="event-card">
                    <div class="date-badge">
                        <span class="day"><?php echo date('d', strtotime($event['event_time'])); ?></span>
                        <span class="month"><?php echo date('M', strtotime($event['event_time'])); ?></span>
                    </div>
                    <div class="event-info">
                        <h3><?php echo htmlspecialchars($event['title']); ?></h3>
                        <div class="meta-details">
                            <span><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($event['location']); ?></span>
                            <span><i class="fas fa-door-open"></i> <?php echo htmlspecialchars($event['room_number']); ?></span>
                        </div>
                        <span class="role-pill">
                            <i class="fas fa-user-tag"></i> Role: <?php echo $event['event_role'] ?: 'Attendee'; ?>
                        </span>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>

        <?php if (!empty($past)): ?>
            <div class="section-title" style="color: var(--text-muted);"><i class="fas fa-history"></i> Past Events</div>
            <?php foreach ($past as $event): ?>
                <div class="event-card" style="border-left-color: var(--border); opacity: 0.6;">
                    <div class="date-badge" style="border-right-color: var(--border);">
                        <span class="day" style="color: var(--text-muted);"><?php echo date('d', strtotime($event['event_time'])); ?></span>
                        <span class="month"><?php echo date('M', strtotime($event['event_time'])); ?></span>
                    </div>
                    <div class="event-info">
                        <h3 style="color: var(--text-muted);"><?php echo htmlspecialchars($event['title']); ?></h3>
                        <div class="meta-details">
                            <span>Finished on <?php echo date('M d, Y', strtotime($event['event_time'])); ?></span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>

    <?php endif; ?>

    <a href="dashboard.php" class="btn-back">
        <i class="fas fa-arrow-left"></i> Back to Dashboard
    </a>
</div>

</body>
</html>