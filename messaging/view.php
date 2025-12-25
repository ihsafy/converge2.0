<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/config.php';

// Any logged-in user
require_login();

$user = current_user();

$id = (int) ($_GET['id'] ?? 0);
if (!$id) {
    die("Invalid message.");
}

// Fetch message (only if sender or receiver)
$stmt = $conn->prepare("
    SELECT m.message, m.sent_at,
           u1.name AS sender_name,
           u2.name AS receiver_name
    FROM messages m
    JOIN users u1 ON m.sender_id = u1.id
    JOIN users u2 ON m.receiver_id = u2.id
    WHERE m.id = ?
      AND (m.sender_id = ? OR m.receiver_id = ?)
");
$stmt->execute([$id, $user['id'], $user['id']]);
$msg = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$msg) {
    die("Message not found or access denied.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Message | CONVERGE</title>
    <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>
<body>

<h1>View Message</h1>

<p><strong>From:</strong> <?php echo htmlspecialchars($msg['sender_name']); ?></p>
<p><strong>To:</strong> <?php echo htmlspecialchars($msg['receiver_name']); ?></p>
<p><strong>Sent:</strong> <?php echo date('d M Y, h:i A', strtotime($msg['sent_at'])); ?></p>

<hr>

<p><?php echo nl2br(htmlspecialchars($msg['message'])); ?></p>

<br>
<a href="inbox.php">⬅ Back to Inbox</a>

</body>
</html>
