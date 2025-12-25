<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/config.php';

// Only Member Managers
require_role(['member_manager']);

// Fetch user info for personalization
$user = $_SESSION['user_name'] ?? 'Manager';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member Manager Dashboard | CONVERGE</title>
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

        /* Main Content */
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
            display: block;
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
        <i class="fas fa-users-cog"></i> CONVERGE
    </div>

    <div class="nav-group">
        <span class="nav-label">Core Management</span>
        <a href="dashboard.php" class="nav-link active">
            <i class="fas fa-th-large"></i> Dashboard
        </a>
        <a href="add_member.php" class="nav-link">
            <i class="fas fa-user-plus"></i> Add Member
        </a>
        <a href="manage_members.php" class="nav-link">
            <i class="fas fa-users"></i> Manage Members
        </a>
    </div>

    <div class="nav-group">
        <span class="nav-label">System</span>
        <a href="../admin/analytics.php" class="nav-link">
            <i class="fas fa-chart-line"></i> Analytics
        </a>
    </div>

    <div class="nav-group" style="margin-top: auto;">
        <a href="../profile/view.php" class="nav-link">
            <i class="fas fa-id-badge"></i> My Profile
        </a>
        <a href="../logout.php" class="nav-link logout-btn">
            <i class="fas fa-power-off"></i> Logout
        </a>
    </div>
</nav>

<main class="main-content animate__animated animate__fadeIn">
    <div class="header-section">
        <h1>Welcome, <?= htmlspecialchars($user) ?></h1>
        <p>Member Manager Dashboard • Community growth starts here.</p>
    </div>

    <div class="action-grid">
        <a href="add_member.php" class="action-card">
            <i class="fas fa-user-plus"></i>
            <h3>Registration</h3>
            <p>Onboard new members to the platform and assign their initial roles.</p>
        </a>

        <a href="manage_members.php" class="action-card">
            <i class="fas fa-user-shield"></i>
            <h3>Member Directory</h3>
            <p>Update user information, reset passwords, or modify account permissions.</p>
        </a>

        <a href="../admin/analytics.php" class="action-card">
            <i class="fas fa-database"></i>
            <h3>Usage Analytics</h3>
            <p>Monitor member growth trends and platform participation levels.</p>
        </a>
    </div>
</main>

</body>
</html>