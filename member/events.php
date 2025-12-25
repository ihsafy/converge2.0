<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/config.php';

// Only General Members
require_role(['member']);

$user = current_user();
$message = "";
$status = "";

// Handle event registration
if (isset($_GET['join'])) {
    $event_id = (int) $_GET['join'];

    // Check if already registered
    $check = $conn->prepare("SELECT id FROM event_registrations WHERE user_id = ? AND event_id = ?");
    $check->execute([$user['id'], $event_id]);

    if ($check->rowCount() === 0) {
        $stmt = $conn->prepare("INSERT INTO event_registrations (user_id, event_id) VALUES (?, ?)");
        $stmt->execute([$user['id'], $event_id]);
        $message = "You're in! We've reserved your spot.";
        $status = "success";
    } else {
        $message = "You are already on the guest list for this event.";
        $status = "info";
    }
}

// Fetch events with registration status for the current user
$stmt = $conn->prepare("
    SELECT e.*, u.name AS creator,
    (SELECT COUNT(*) FROM event_registrations WHERE event_id = e.id AND user_id = ?) as is_joined
    FROM events e
    LEFT JOIN users u ON e.created_by = u.id
    WHERE e.event_time >= NOW()
    ORDER BY e.event_time ASC
");
$stmt->execute([$user['id']]);
$events = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Explore Events | CONVERGE</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        :root {
            /* Dark Theme Palette (Slate) */
            --bg-body: #0f172a;       /* Very dark blue/slate */
            --bg-surface: #1e293b;    /* Lighter slate for cards/headers */
            --bg-hover: #334155;      /* Hover state */
            --accent: #818cf8;        /* Lighter indigo for contrast on dark */
            --text-main: #f1f5f9;     /* Off-white */
            --text-dim: #94a3b8;      /* Muted blue-gray */
            --border-color: #334155;  /* Dark border */
        }

        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: var(--bg-body);
            color: var(--text-main);
            padding-bottom: 50px;
        }

        /* Header Area */
        .hero-header {
            background: var(--bg-surface);
            color: var(--text-main);
            padding: 60px 20px;
            text-align: center;
            margin-bottom: 40px;
            border-bottom: 1px solid var(--border-color);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.3);
        }
        .hero-header h1 { font-size: 2.5rem; margin: 0; letter-spacing: -1px; }
        .hero-header p { opacity: 0.7; margin-top: 10px; font-size: 1.1rem; color: var(--text-dim); }

        .container { max-width: 1100px; margin: 0 auto; padding: 0 20px; }

        /* Alert Styling - Updated for Dark Mode */
        .alert {
            padding: 15px 25px;
            border-radius: 12px;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 15px;
            font-weight: 500;
        }
        /* Using rgba for transparency to blend with dark bg */
        .alert-success { background: rgba(6, 95, 70, 0.5); color: #6ee7b7; border: 1px solid #059669; }
        .alert-info { background: rgba(12, 74, 110, 0.5); color: #7dd3fc; border: 1px solid #0284c7; }

        /* Event Grid */
        .event-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 30px;
        }

        .event-card {
            background: var(--bg-surface);
            border: 1px solid var(--border-color);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.5); /* Darker shadow */
            transition: 0.3s;
            display: flex;
            flex-direction: column;
        }
        .event-card:hover { 
            transform: translateY(-10px); 
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.6);
            border-color: var(--accent);
        }

        .event-image {
            width: 100%;
            height: 180px;
            background: var(--bg-hover);
            object-fit: cover;
            opacity: 0.9; /* Slight dim for images to fit dark theme */
        }

        .event-content { padding: 25px; flex-grow: 1; }
        .event-date {
            color: var(--accent);
            font-size: 0.85rem;
            font-weight: 700;
            text-transform: uppercase;
            margin-bottom: 10px;
            display: block;
        }
        .event-title { font-size: 1.4rem; margin: 0 0 15px 0; font-weight: 800; line-height: 1.2; color: var(--text-main); }
        
        .meta-item {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--text-dim);
            font-size: 0.9rem;
            margin-bottom: 8px;
        }

        .event-footer {
            padding: 20px 25px;
            border-top: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(0,0,0,0.2); /* Slightly darker footer area */
        }

        .btn-join {
            background: var(--accent);
            color: #0f172a; /* Dark text on bright button for contrast */
            padding: 10px 20px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 700;
            font-size: 0.9rem;
            transition: 0.3s;
        }
        .btn-join:hover { background: #6366f1; color: white; }
        
        .btn-joined {
            background: var(--bg-hover);
            color: var(--text-dim);
            pointer-events: none;
            border: 1px solid var(--border-color);
        }

        .empty-state {
            text-align: center;
            padding: 100px 20px;
            color: var(--text-dim);
        }
        .empty-state i { font-size: 4rem; margin-bottom: 20px; opacity: 0.2; }
    </style>
</head>
<body>

<div class="hero-header">
    <div class="container">
        <h1>Upcoming Experiences</h1>
        <p>Don't miss out on the best campus events this month.</p>
    </div>
</div>

<div class="container">
    <?php if ($message): ?>
        <div class="alert alert-<?= $status; ?> animate__animated animate__fadeInDown">
            <i class="fas <?= $status === 'success' ? 'fa-check-circle' : 'fa-info-circle'; ?>"></i>
            <?= htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <?php if (count($events) === 0): ?>
        <div class="empty-state">
            <i class="fas fa-calendar-day"></i>
            <h2>No upcoming events found</h2>
            <p>Check back later for new workshops, seminars, and meetups.</p>
            <a href="dashboard.php" style="color: var(--accent); font-weight: 600;">Go back to Dashboard</a>
        </div>
    <?php else: ?>
        <div class="event-grid">
            <?php foreach ($events as $event): ?>
                <div class="event-card animate__animated animate__fadeInUp">
                    <?php 
                        $img_path = $event['image'] ? '../assets/images/events/' . $event['image'] : 'https://via.placeholder.com/600x400/334155/94a3b8?text=No+Poster';
                    ?>
                    <img src="<?= $img_path ?>" class="event-image" alt="Event Image">
                    
                    <div class="event-content">
                        <span class="event-date">
                            <i class="far fa-calendar-alt"></i> 
                            <?= date('D, M j • h:i A', strtotime($event['event_time'])); ?>
                        </span>
                        <h3 class="event-title"><?= htmlspecialchars($event['title']); ?></h3>
                        
                        <div class="meta-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <span><?= htmlspecialchars($event['location']); ?> (<?= htmlspecialchars($event['room_number']); ?>)</span>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-user-edit"></i>
                            <span>Organized by <?= htmlspecialchars($event['creator']); ?></span>
                        </div>
                    </div>

                    <div class="event-footer">
                        <?php if ($event['is_joined']): ?>
                            <span class="btn-join btn-joined"><i class="fas fa-check"></i> Registered</span>
                        <?php else: ?>
                            <a href="?join=<?= $event['id']; ?>" class="btn-join">Join Event</a>
                        <?php endif; ?>
                        
                        <a href="view_details.php?id=<?= $event['id']; ?>" style="color: var(--text-dim); text-decoration: none; font-size: 0.85rem;">Details</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div style="text-align: center; margin-top: 50px;">
        <a href="dashboard.php" style="text-decoration: none; color: var(--text-dim); font-weight: 600;">
            <i class="fas fa-arrow-left"></i> Back to My Dashboard
        </a>
    </div>
</div>

</body>
</html>