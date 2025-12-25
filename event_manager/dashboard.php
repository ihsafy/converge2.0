<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/config.php'; // Ensure database access for quick stats if needed

// Only Event Managers
require_role(['event_manager']);

$user = current_user();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Manager Dashboard | CONVERGE</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        :root {
            --bg-dark: #0f172a;
            --sidebar-bg: #1e293b;
            --accent: #6366f1;
            --accent-hover: #818cf8;
            --card-bg: rgba(255, 255, 255, 0.05);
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
            min-height: 100vh;
        }

        /* Sidebar Navigation */
        .sidebar {
            width: 260px;
            background: var(--sidebar-bg);
            border-right: 1px solid var(--glass-border);
            display: flex;
            flex-direction: column;
            padding: 30px 20px;
            position: fixed;
            height: 100vh;
        }

        .sidebar-brand {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--accent);
            margin-bottom: 40px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .nav-group { margin-bottom: 30px; }
        .nav-label { 
            font-size: 0.75rem; 
            text-transform: uppercase; 
            color: var(--text-dim); 
            letter-spacing: 1px;
            margin-bottom: 15px;
            display: block;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            color: var(--text-dim);
            text-decoration: none;
            padding: 12px 15px;
            border-radius: 12px;
            margin-bottom: 5px;
            transition: 0.3s;
            font-weight: 500;
        }

        .nav-link:hover, .nav-link.active {
            background: var(--accent);
            color: white;
        }

        .nav-link i { width: 20px; text-align: center; }

        /* Main Content Area */
        .main-content {
            margin-left: 260px;
            flex-grow: 1;
            padding: 50px;
        }

        .header-section {
            margin-bottom: 40px;
        }

        .header-section h1 {
            font-size: 2rem;
            margin: 0;
            letter-spacing: -1px;
        }

        .header-section p {
            color: var(--text-dim);
            margin-top: 5px;
        }

        /* Action Grid */
        .action-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
        }

        .action-card {
            background: var(--card-bg);
            border: 1px solid var(--glass-border);
            padding: 30px;
            border-radius: 24px;
            text-decoration: none;
            color: white;
            transition: 0.3s;
            position: relative;
            overflow: hidden;
        }

        .action-card:hover {
            border-color: var(--accent);
            background: rgba(99, 102, 241, 0.1);
            transform: translateY(-5px);
        }

        .action-card i {
            font-size: 2rem;
            color: var(--accent);
            margin-bottom: 20px;
            display: block;
        }

        .action-card h3 {
            margin: 0 0 10px 0;
            font-size: 1.2rem;
        }

        .action-card p {
            margin: 0;
            font-size: 0.9rem;
            color: var(--text-dim);
            line-height: 1.5;
        }

        .logout-btn {
            margin-top: auto;
            color: #f87171;
            border: 1px solid rgba(248, 113, 113, 0.2);
        }

        .logout-btn:hover {
            background: #f87171;
            color: white;
        }
    </style>
</head>
<body>

<nav class="sidebar">
    <div class="sidebar-brand">
        <i class="fas fa-layer-group"></i> CONVERGE
    </div>

    <div class="nav-group">
        <span class="nav-label">Management</span>
        <a href="dashboard.php" class="nav-link active">
            <i class="fas fa-home"></i> Dashboard
        </a>
        <a href="create_event.php" class="nav-link">
            <i class="fas fa-calendar-plus"></i> Create Event
        </a>
        <a href="manage_events.php" class="nav-link">
            <i class="fas fa-tasks"></i> Manage Events
        </a>
    </div>

    <div class="nav-group">
        <span class="nav-label">Insights</span>
        <a href="../admin/analytics.php" class="nav-link">
            <i class="fas fa-chart-pie"></i> Analytics
        </a>
    </div>

    <div class="nav-group" style="margin-top: auto;">
        <a href="../profile/view.php" class="nav-link">
            <i class="fas fa-user-circle"></i> My Profile
        </a>
        <a href="../logout.php" class="nav-link logout-btn">
            <i class="fas fa-sign-out-alt"></i> Sign Out
        </a>
    </div>
</nav>

<main class="main-content animate__animated animate__fadeIn">
    <div class="header-section">
        <h1>Welcome, <?= htmlspecialchars($user['name']) ?></h1>
        <p>Event Manager Hub • Let's build something great today.</p>
    </div>

    <div class="action-grid">
        <a href="create_event.php" class="action-card">
            <i class="fas fa-plus-circle"></i>
            <h3>New Event</h3>
            <p>Launch a new event, set locations, and assign available rooms.</p>
        </a>

        <a href="manage_events.php" class="action-card">
            <i class="fas fa-edit"></i>
            <h3>Event Operations</h3>
            <p>Monitor registrations, update event timings, and manage attendee lists.</p>
        </a>

        <a href="../admin/analytics.php" class="action-card">
            <i class="fas fa-chart-bar"></i>
            <h3>Global Analytics</h3>
            <p>View registration trends and community engagement metrics.</p>
        </a>
    </div>
</main>

</body>
</html>