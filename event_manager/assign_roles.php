<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/config.php';

// Only Super Admin & Event Manager
require_role(['super_admin', 'event_manager']);

$message = "";
$status = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $registration_id = (int)($_POST['registration_id'] ?? 0);
    $event_role = $_POST['event_role'] ?? '';

    if ($registration_id && in_array($event_role, ['anchor','volunteer','crafting'])) {
        $stmt = $conn->prepare("UPDATE event_registrations SET event_role = ? WHERE id = ?");
        $stmt->execute([$event_role, $registration_id]);
        $message = "Role updated successfully!";
        $status = "success";
    }
}

$registrations = $conn->query("
    SELECT r.id AS reg_id, u.name, u.email, e.title, r.event_role
    FROM event_registrations r
    JOIN users u ON r.user_id = u.id
    JOIN events e ON r.event_id = e.id
    ORDER BY e.event_time ASC
")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assign Roles | CONVERGE</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        :root {
            --bg-dark: #0f172a;
            --card-bg: rgba(255, 255, 255, 0.03);
            --accent: #6366f1;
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

        .header-flex {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
        }

        .alert {
            background: rgba(16, 185, 129, 0.15);
            border: 1px solid #10b981;
            color: #34d399;
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 25px;
            text-align: center;
        }

        /* Management Table */
        .table-wrapper {
            background: var(--card-bg);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            overflow: hidden;
            backdrop-filter: blur(10px);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: rgba(255, 255, 255, 0.05);
            padding: 20px;
            text-align: left;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--text-dim);
        }

        td {
            padding: 20px;
            border-bottom: 1px solid var(--glass-border);
            vertical-align: middle;
        }

        .event-tag {
            background: rgba(99, 102, 241, 0.1);
            color: var(--accent);
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        /* Custom Select & Button */
        .role-form {
            display: flex;
            gap: 10px;
        }

        select {
            background: #1e293b;
            color: white;
            border: 1px solid var(--glass-border);
            padding: 8px 12px;
            border-radius: 8px;
            font-size: 0.9rem;
            outline: none;
        }

        select:focus { border-color: var(--accent); }

        .btn-assign {
            background: var(--accent);
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-assign:hover { background: #4f46e5; transform: translateY(-1px); }

        .current-role {
            font-size: 0.75rem;
            font-weight: 800;
            text-transform: uppercase;
            padding: 3px 8px;
            border-radius: 4px;
        }
        .role-none { color: var(--text-dim); background: rgba(255,255,255,0.05); }
        .role-active { color: #fbbf24; background: rgba(245, 158, 11, 0.1); border: 1px solid rgba(245, 158, 11, 0.2); }

        .back-btn {
            text-decoration: none;
            color: var(--text-dim);
            font-size: 0.9rem;
            transition: 0.3s;
        }
        .back-btn:hover { color: var(--accent); }
    </style>
</head>
<body>

<div class="container animate__animated animate__fadeIn">
    <div class="header-flex">
        <h1><i class="fas fa-user-tag" style="color: var(--accent); margin-right: 15px;"></i>Assign Event Roles</h1>
        <a href="dashboard.php" class="back-btn"><i class="fas fa-chevron-left"></i> Dashboard</a>
    </div>

    <?php if ($message): ?>
        <div class="alert animate__animated animate__slideInDown">
            <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <div class="table-wrapper">
        <?php if (count($registrations) === 0): ?>
            <div style="padding: 50px; text-align: center; color: var(--text-dim);">
                <i class="fas fa-clipboard-list" style="font-size: 3rem; margin-bottom: 20px; opacity: 0.3;"></i>
                <p>No active event registrations to manage.</p>
            </div>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Event</th>
                        <th>Participant</th>
                        <th>Current Assignment</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($registrations as $row): ?>
                        <tr>
                            <td><span class="event-tag"><?php echo htmlspecialchars($row['title']); ?></span></td>
                            <td>
                                <div style="font-weight: 600;"><?php echo htmlspecialchars($row['name']); ?></div>
                                <div style="font-size: 0.8rem; color: var(--text-dim);"><?php echo htmlspecialchars($row['email']); ?></div>
                            </td>
                            <td>
                                <?php if($row['event_role']): ?>
                                    <span class="current-role role-active"><?php echo htmlspecialchars($row['event_role']); ?></span>
                                <?php else: ?>
                                    <span class="current-role role-none">Not Assigned</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <form method="POST" class="role-form">
                                    <input type="hidden" name="registration_id" value="<?php echo $row['reg_id']; ?>">
                                    <select name="event_role" required>
                                        <option value="">Choose...</option>
                                        <option value="anchor" <?php echo $row['event_role'] == 'anchor' ? 'selected' : ''; ?>>Anchor</option>
                                        <option value="volunteer" <?php echo $row['event_role'] == 'volunteer' ? 'selected' : ''; ?>>Volunteer</option>
                                        <option value="crafting" <?php echo $row['event_role'] == 'crafting' ? 'selected' : ''; ?>>Crafting</option>
                                    </select>
                                    <button type="submit" class="btn-assign">Assign</button>
                                </form>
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