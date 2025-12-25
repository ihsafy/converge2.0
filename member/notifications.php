<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/config.php';

// Only General Members
require_role(['member']);

$user = current_user();

// Mark as read
if (isset($_GET['read'])) {
    $id = (int) $_GET['read'];
    $stmt = $conn->prepare("
        UPDATE notifications 
        SET is_read = 1 
        WHERE id = ? AND user_id = ?
    ");
    $stmt->execute([$id, $user['id']]);
}

$notifications = $conn->prepare("
    SELECT * FROM notifications 
    WHERE user_id = ? 
    ORDER BY created_at DESC
");
$notifications->execute([$user['id']]);
$data = $notifications->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Notifications</title>
    <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>
<body>

<h1>My Notifications</h1>

<?php if (empty($data)): ?>
    <p>No notifications.</p>
<?php else: ?>
    <ul>
        <?php foreach ($data as $n): ?>
            <li style="<?= $n['is_read'] ? '' : 'font-weight:bold;' ?>">
                <?= htmlspecialchars($n['message']) ?>
                <small>(<?= $n['created_at'] ?>)</small>

                <?php if (!$n['is_read']): ?>
                    <a href="?read=<?= $n['id'] ?>">Mark as read</a>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<br>
<a href="dashboard.php">⬅ Back to Dashboard</a>

</body>
</html>
