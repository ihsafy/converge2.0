<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/config.php';

// Only General Members
require_role(['member']);

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];

// Fetch quick stats for the member
$myEventsCount = $conn->prepare("SELECT COUNT(*) FROM event_registrations WHERE user_id = ?");
$myEventsCount->execute([$user_id]);
$regCount = $myEventsCount->fetchColumn();

$availableEvents = $conn->query("SELECT COUNT(*) FROM events WHERE event_time >= NOW()")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member Home | CONVERGE</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        :root {
            /* DARK THEME PALETTE */
            --bg-body: #0f172a;   /* Very dark slate */
            --surface: #1e293b;   /* Slightly lighter slate for cards */
            --accent: #818cf8;    /* Lighter Indigo for better contrast */
            --text-main: #f8fafc; /* Almost white */
            --text-sub: #94a3b8;  /* Muted grey */
            --border: #334155;    /* Dark border color */
            --shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.3);
        }

        body {
            margin: 0;
            font-family: 'Inter', system-ui, sans-serif;
            background-color: var(--bg-body);
            color: var(--text-main);
        }

        /* Top Navigation */
        .navbar {
            background: var(--surface);
            padding: 15px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .brand { font-size: 1.5rem; font-weight: 800; color: var(--accent); letter-spacing: -1px; }

        .container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 0 20px;
        }

        /* Welcome Header */
        .welcome-box {
            margin-bottom: 40px;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
        }

        .welcome-box h1 { font-size: 2.2rem; margin: 0; font-weight: 800; letter-spacing: -1px; color: var(--text-main); }
        .welcome-box p { color: var(--text-sub); margin: 5px 0 0; }

        /* Stats Row */
        .stats-bar {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 40px;
        }

        .stat-item {
            background: var(--surface);
            padding: 20px;
            border-radius: 16px;
            box-shadow: var(--shadow);
            display: flex;
            align-items: center;
            gap: 15px;
            border: 1px solid var(--border);
        }

        .stat-item i { 
            width: 45px; 
            height: 45px; 
            background: rgba(129, 140, 248, 0.15); /* Adjusted opacity for dark mode */
            color: var(--accent); 
            border-radius: 12px; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            font-size: 1.2rem; 
        }

        /* Grid Menu */
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 25px;
        }

        .menu-card {
            background: var(--surface);
            padding: 30px;
            border-radius: 24px;
            text-decoration: none;
            color: var(--text-main);
            box-shadow: var(--shadow);
            transition: all 0.3s ease;
            text-align: center;
            border: 1px solid var(--border);
        }

        .menu-card:hover {
            transform: translateY(-8px);
            border-color: var(--accent);
            background: #27354f; /* Slightly lighter on hover */
            box-shadow: 0 20px 30px -10px rgba(0, 0, 0, 0.4);
        }

        .menu-card i { font-size: 2.2rem; color: var(--accent); margin-bottom: 20px; display: block; }
        .menu-card span { font-weight: 700; font-size: 1.1rem; display: block; margin-bottom: 8px; }
        .menu-card p { font-size: 0.85rem; color: var(--text-sub); margin: 0; }

        .logout-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #f87171; /* Lighter red for dark mode */
            font-weight: 600;
            text-decoration: none;
            font-size: 0.9rem;
            padding: 8px 16px;
            border-radius: 10px;
            transition: background 0.2s;
        }

        .logout-link:hover { background: rgba(239, 68, 68, 0.15); }

        @media (max-width: 600px) {
            .stats-bar { grid-template-columns: 1fr; }
            .navbar { padding: 15px 20px; }
        }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="brand">CONVERGE.</div>
    <a href="../logout.php" class="logout-link">
        <i class="fas fa-power-off"></i> Logout
    </a>
</nav>

<div class="container animate__animated animate__fadeIn">
    <div class="welcome-box">
        <div>
            <p>Happy Wednesday,</p>
            <h1>Hello, <?= explode(' ', htmlspecialchars($user_name))[0] ?>! 👋</h1>
        </div>
    </div>

    <div class="stats-bar">
        <div class="stat-item">
            <i class="fas fa-calendar-day"></i>
            <div>
                <div style="font-weight: 800; font-size: 1.2rem; color: var(--text-main);"><?= $availableEvents ?></div>
                <div style="font-size: 0.8rem; color: var(--text-sub);">Upcoming Events</div>
            </div>
        </div>
        <div class="stat-item">
            <i class="fas fa-star"></i>
            <div>
                <div style="font-weight: 800; font-size: 1.2rem; color: var(--text-main);"><?= $regCount ?></div>
                <div style="font-size: 0.8rem; color: var(--text-sub);">My Registrations</div>
            </div>
        </div>
    </div>

    <div class="menu-grid">
        <a href="events.php" class="menu-card">
            <i class="fas fa-search"></i>
            <span>Browse Events</span>
            <p>Explore workshops, seminars, and campus meetups.</p>
        </a>

        <a href="my_events.php" class="menu-card">
            <i class="fas fa-bookmark"></i>
            <span>My Schedule</span>
            <p>View the events you've joined and get details.</p>
        </a>

        <a href="messages.php" class="menu-card">
            <i class="fas fa-comment-alt"></i>
            <span>Inbox</span>
            <p>Check messages from event organizers and staff.</p>
        </a>

        <a href="../profile/view.php" class="menu-card">
            <i class="fas fa-user-circle"></i>
            <span>My Profile</span>
            <p>Update your photo, ID, and account settings.</p>
        </a>
    </div>
</div>

</body>
</html>