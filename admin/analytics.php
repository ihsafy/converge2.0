<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/config.php';

// Super Admin, Member Manager, Event Manager only
require_role(['super_admin', 'member_manager', 'event_manager']);

/* ===================== DATA AGGREGATION ===================== */
$totalUsers = $conn->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalMembers = $conn->query("SELECT COUNT(*) FROM users WHERE role='member'")->fetchColumn();
$memberRatio = $totalUsers ? round(($totalMembers / $totalUsers) * 100) : 0;
$staffCount = $totalUsers - $totalMembers;

$totalEvents = $conn->query("SELECT COUNT(*) FROM events")->fetchColumn();
$upcomingEvents = $conn->query("SELECT COUNT(*) FROM events WHERE event_time >= NOW()")->fetchColumn();
$pastEvents = $totalEvents - $upcomingEvents;

$totalRegistrations = $conn->query("SELECT COUNT(*) FROM event_registrations")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analytics | CONVERGE Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        :root {
            --bg-dark: #0f172a;
            --card-bg: rgba(255, 255, 255, 0.03);
            --accent: #6366f1;
            --accent-glow: rgba(99, 102, 241, 0.2);
            --text-main: #f8fafc;
            --text-dim: #94a3b8;
            --glass-border: rgba(255, 255, 255, 0.1);
            --success: #10b981;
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
            margin-bottom: 40px;
            border-bottom: 1px solid var(--glass-border);
            padding-bottom: 20px;
        }

        .header h1 { font-size: 1.8rem; margin: 0; letter-spacing: -1px; }

        /* KPI Cards */
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .kpi-card {
            background: var(--card-bg);
            border: 1px solid var(--glass-border);
            padding: 30px;
            border-radius: 24px;
            backdrop-filter: blur(10px);
            transition: 0.3s;
        }

        .kpi-card:hover {
            border-color: var(--accent);
            transform: translateY(-5px);
            box-shadow: 0 10px 30px -10px var(--accent-glow);
        }

        .kpi-card i { font-size: 1.5rem; color: var(--accent); margin-bottom: 15px; display: block; }
        .kpi-label { color: var(--text-dim); font-size: 0.85rem; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; }
        .kpi-value { font-size: 2.5rem; font-weight: 800; margin-top: 5px; display: block; }

        /* Detail Blocks */
        .charts-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 25px;
        }

        .chart-box {
            background: var(--card-bg);
            border: 1px solid var(--glass-border);
            padding: 30px;
            border-radius: 24px;
        }

        .chart-box h3 { margin-top: 0; font-size: 1.1rem; color: var(--text-dim); display: flex; align-items: center; gap: 10px; }

        /* Progress Bar */
        .progress-wrapper { margin-top: 25px; }
        .progress-track {
            height: 12px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
            overflow: hidden;
            margin: 12px 0;
        }
        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--accent), #8b5cf6);
            width: 0%; /* Initial state */
            transition: width 1.5s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .legend { display: flex; justify-content: space-between; font-size: 0.9rem; }

        .back-link {
            text-decoration: none;
            color: var(--text-dim);
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: 0.3s;
        }
        .back-link:hover { color: var(--accent); }

        @media (max-width: 600px) { .charts-row { grid-template-columns: 1fr; } }
    </style>
</head>
<body>

<div class="container animate__animated animate__fadeIn">
    <div class="header">
        <h1><i class="fas fa-chart-line" style="color: var(--accent); margin-right: 10px;"></i> System Analytics</h1>
        <a href="dashboard.php" class="back-link"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
    </div>

    <div class="kpi-grid">
        <div class="kpi-card">
            <i class="fas fa-users"></i>
            <span class="kpi-label">Total Platform Users</span>
            <span class="kpi-value"><?= number_format($totalUsers) ?></span>
        </div>
        <div class="kpi-card">
            <i class="fas fa-calendar-check"></i>
            <span class="kpi-label">Active Events</span>
            <span class="kpi-value"><?= $upcomingEvents ?></span>
        </div>
        <div class="kpi-card">
            <i class="fas fa-user-check"></i>
            <span class="kpi-label">Total Participations</span>
            <span class="kpi-value"><?= number_format($totalRegistrations) ?></span>
        </div>
    </div>

    <div class="charts-row">
        <div class="chart-box">
            <h3><i class="fas fa-pie-chart"></i> User Composition</h3>
            <div class="progress-wrapper">
                <div class="legend">
                    <span>General Members</span>
                    <span style="color: var(--accent);"><?= $memberRatio ?>%</span>
                </div>
                <div class="progress-track">
                    <div class="progress-fill" style="width: <?= $memberRatio ?>%;"></div>
                </div>
                <div class="legend" style="margin-top: 10px; opacity: 0.6; font-size: 0.8rem;">
                    <span>Privileged Accounts (Admins/Managers)</span>
                    <span><?= $staffCount ?> Accounts</span>
                </div>
            </div>
        </div>

        <div class="chart-box">
            <h3><i class="fas fa-history"></i> Event Lifecycle</h3>
            <div style="margin-top: 20px;">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 15px;">
                    <span style="color: var(--success);"><i class="fas fa-circle" style="font-size: 0.6rem; margin-right: 10px;"></i> Upcoming</span>
                    <span style="font-weight: 700;"><?= $upcomingEvents ?></span>
                </div>
                <div style="display: flex; align-items: center; justify-content: space-between; opacity: 0.5;">
                    <span><i class="fas fa-circle" style="font-size: 0.6rem; margin-right: 10px;"></i> Completed</span>
                    <span style="font-weight: 700;"><?= $pastEvents ?></span>
                </div>
                <div style="margin-top: 25px; padding-top: 15px; border-top: 1px solid var(--glass-border); font-size: 0.85rem; color: var(--text-dim);">
                    Engagement Rate: <span style="color: var(--text-main); font-weight: 700;">
                        <?= $totalEvents > 0 ? round($totalRegistrations / $totalEvents, 1) : 0 ?>
                    </span> users per event
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Smooth progress bar animation on page load
    window.addEventListener('load', () => {
        setTimeout(() => {
            document.querySelectorAll('.progress-fill').forEach(el => {
                const target = el.style.width;
                el.style.width = target;
            });
        }, 100);
    });
</script>

</body>
</html>