<?php
require_once __DIR__ . '/../includes/auth.php';
// Only Super Admin
require_role(['super_admin']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Super Admin Dashboard | CONVERGE</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        :root {
            --primary-bg: #0f172a;
            --sidebar-bg: rgba(255, 255, 255, 0.03);
            --accent-color: #6366f1;
            --text-main: #f8fafc;
            --glass-border: rgba(255, 255, 255, 0.1);
        }

        body {
            margin: 0;
            padding: 0;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background: var(--primary-bg);
            color: var(--text-main);
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 260px;
            background: var(--sidebar-bg);
            backdrop-filter: blur(10px);
            border-right: 1px solid var(--glass-border);
            padding: 30px 20px;
            display: flex;
            flex-direction: column;
        }

        .sidebar h2 {
            font-size: 1.5rem;
            color: var(--accent-color);
            margin-bottom: 40px;
            text-align: center;
            letter-spacing: 1px;
        }

        .nav-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .nav-item {
            margin-bottom: 10px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            color: #94a3b8;
            text-decoration: none;
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .nav-link i {
            margin-right: 12px;
            width: 20px;
            text-align: center;
        }

        .nav-link:hover {
            background: rgba(99, 102, 241, 0.1);
            color: var(--accent-color);
            transform: translateX(5px);
        }

        .nav-link.logout {
            margin-top: 50px;
            color: #ef4444;
        }

        .nav-link.logout:hover {
            background: rgba(239, 68, 68, 0.1);
            color: #f87171;
        }

        .main-content {
            flex: 1;
            padding: 40px;
            background: radial-gradient(circle at top right, rgba(99, 102, 241, 0.05), transparent);
        }

        .header-section {
            margin-bottom: 40px;
        }

        .header-section h1 {
            font-size: 2rem;
            margin-bottom: 10px;
        }

        .welcome-badge {
            display: inline-block;
            padding: 5px 15px;
            background: rgba(99, 102, 241, 0.2);
            border: 1px solid var(--accent-color);
            border-radius: 20px;
            font-size: 0.85rem;
            color: var(--accent-color);
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .card {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid var(--glass-border);
            padding: 25px;
            border-radius: 20px;
            text-align: left;
            transition: transform 0.3s ease, border-color 0.3s ease;
            cursor: pointer;
            text-decoration: none;
            color: inherit;
        }

        .card:hover {
            transform: translateY(-5px);
            border-color: var(--accent-color);
            background: rgba(255, 255, 255, 0.05);
        }

        .card i {
            font-size: 2rem;
            color: var(--accent-color);
            margin-bottom: 15px;
        }

        .card h3 {
            margin: 0 0 10px 0;
            font-size: 1.1rem;
        }

        .card p {
            font-size: 0.85rem;
            color: #64748b;
            margin: 0;
        }
    </style>
</head>
<body>

<aside class="sidebar">
    <h2>CONVERGE</h2>
    <ul class="nav-list">
        <li class="nav-item"><a href="manage_users.php" class="nav-link"><i class="fas fa-users"></i> Users</a></li>
        <li class="nav-item"><a href="manage_events.php" class="nav-link"><i class="fas fa-calendar-alt"></i> Events</a></li>

        <!-- ADDED: Analytics -->
        <li class="nav-item"><a href="analytics.php" class="nav-link"><i class="fas fa-chart-line"></i> Analytics</a></li>

        <li class="nav-item"><a href="../messaging/inbox.php" class="nav-link"><i class="fas fa-envelope"></i> Messages</a></li>
        <li class="nav-item"><a href="../profile/view.php" class="nav-link"><i class="fas fa-user-circle"></i> Profile</a></li>
        <li class="nav-item"><a href="../logout.php" class="nav-link logout"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
</aside>

<main class="main-content animate__animated animate__fadeIn">
    <div class="header-section">
        <h1>Super Admin Dashboard</h1>
        <div class="welcome-badge">
            Logged in as: <strong><?php echo htmlspecialchars($_SESSION['user_name']); ?></strong>
        </div>
    </div>

    <div class="dashboard-grid">
        <a href="add_user.php" class="card">
            <i class="fas fa-user-plus"></i>
            <h3>Add User</h3>
            <p>Create a new individual user account.</p>
        </a>

        <a href="upload_csv.php" class="card">
            <i class="fas fa-file-csv"></i>
            <h3>CSV Upload</h3>
            <p>Import multiple users via spreadsheet.</p>
        </a>

        <a href="manage_users.php" class="card">
            <i class="fas fa-user-gear"></i>
            <h3>Manage Users</h3>
            <p>Edit, delete, or change user roles.</p>
        </a>

        <a href="create_event.php" class="card">
            <i class="fas fa-plus-circle"></i>
            <h3>Create Event</h3>
            <p>Launch a new event or program.</p>
        </a>

        <a href="manage_events.php" class="card">
            <i class="fas fa-tasks"></i>
            <h3>Manage Events</h3>
            <p>View and edit all ongoing events.</p>
        </a>

        <a href="analytics.php" class="card">
            <i class="fas fa-chart-line"></i>
            <h3>Analytics</h3>
            <p>Users & events statistics.</p>
        </a>

        <a href="../event_manager/assign_roles.php" class="card">
            <i class="fas fa-user-tag"></i>
            <h3>Assign Roles</h3>
            <p>Assign managers to specific events.</p>
        </a>
    </div>
</main>

</body>
</html>
