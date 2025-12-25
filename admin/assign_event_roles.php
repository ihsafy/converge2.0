<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/config.php';

// Only Super Admin
require_role(['super_admin']);

$message = "";

// Handle role assignment
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $registration_id = (int) ($_POST['registration_id'] ?? 0);
    $event_role = $_POST['event_role'] ?? '';

    if ($registration_id && in_array($event_role, ['anchor','volunteer','crafting'])) {
        $stmt = $conn->prepare("
            UPDATE event_registrations
            SET event_role = ?
            WHERE id = ?
        ");
        $stmt->execute([$event_role, $registration_id]);
        $message = "Event role assigned successfully.";
    }
}

// Fetch all event registrations
$registrations = $conn->query("
    SELECT 
        r.id AS reg_id,
        u.name AS member_name,
        u.email,
        e.title AS event_title,
        r.event_role
    FROM event_registrations r
    JOIN users u ON r.user_id = u.id
    JOIN events e ON r.event_id = e.id
    ORDER BY e.event_time DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Assign Event Roles | CONVERGE</title>
    <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>
<body>

<h1>Assign Event Roles (Admin)</h1>

<?php if ($message): ?>
    <p><?php echo htmlspecialchars($message); ?></p>
<?php endif; ?>

<?php if (count($registrations) === 0): ?>
    <p>No event registrations found.</p>
<?php else: ?>
    <ul>
        <?php foreach ($registrations as $r): ?>
            <li>
                <strong>Event:</strong> <?php echo htmlspecialchars($r['event_title']); ?><br>
                <strong>Member:</strong> <?php echo htmlspecialchars($r['member_name']); ?>
                (<?php echo htmlspecialchars($r['email']); ?>)<br>
                <strong>Current Role:</strong>
                <?php echo $r['event_role'] ? htmlspecialchars($r['event_role']) : 'Not assigned'; ?>

                <form method="POST" style="margin-top:10px;">
                    <input type="hidden" name="registration_id" value="<?php echo $r['reg_id']; ?>">

                    <select name="event_role" required>
                        <option value="">Select Role</option>
                        <option value="anchor">Anchor</option>
                        <option value="volunteer">Volunteer</option>
                        <option value="crafting">Crafting</option>
                    </select>

                    <button type="submit">Assign Role</button>
                </form>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<br>
<a href="dashboard.php">⬅ Back to Admin Dashboard</a>

</body>
</html>
