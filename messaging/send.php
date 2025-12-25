<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/config.php';

require_login();

$user = current_user();
$message = "";

// Role-based logic remains the same
switch ($user['role']) {
    case 'member':
        $allowedRoles = ['super_admin','member_manager','event_manager'];
        break;
    case 'member_manager':
        $allowedRoles = ['super_admin','event_manager','member'];
        break;
    case 'event_manager':
        $allowedRoles = ['super_admin','member_manager','member'];
        break;
    default:
        $allowedRoles = ['super_admin','member_manager','event_manager','member'];
        break;
}

$placeholders = implode(',', array_fill(0, count($allowedRoles), '?'));
$stmt = $conn->prepare("SELECT id, name, role FROM users WHERE role IN ($placeholders) AND id != ? ORDER BY name ASC");
$stmt->execute(array_merge($allowedRoles, [$user['id']]));
$receivers = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $receiver_id = (int) ($_POST['receiver_id'] ?? 0);
    $text = trim($_POST['message'] ?? '');

    if ($receiver_id && $text !== '') {
        $send = $conn->prepare("INSERT INTO messages (sender_id, receiver_id, message) VALUES (?, ?, ?)");
        $send->execute([$user['id'], $receiver_id, $text]);
        $message = "Message sent successfully.";
    } else {
        $message = "Please select a receiver and write a message.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Compose Message | CONVERGE</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        :root {
            --bg-dark: #0f172a;
            --card-bg: rgba(255, 255, 255, 0.05);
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
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .compose-card {
            background: var(--card-bg);
            backdrop-filter: blur(15px);
            border: 1px solid var(--glass-border);
            padding: 40px;
            width: 100%;
            max-width: 550px;
            border-radius: 24px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        h2 {
            font-size: 1.8rem;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        h2 i { color: var(--accent); }

        .form-group { margin-bottom: 20px; }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 0.9rem;
            color: var(--text-dim);
            font-weight: 500;
        }

        select, textarea {
            width: 100%;
            background: rgba(255, 255, 255, 0.07);
            border: 1px solid var(--glass-border);
            border-radius: 12px;
            color: white;
            padding: 12px 15px;
            font-size: 1rem;
            transition: all 0.3s;
            box-sizing: border-box;
        }

        select:focus, textarea:focus {
            outline: none;
            border-color: var(--accent);
            background: rgba(255, 255, 255, 0.12);
        }

        select option { background: #1e293b; color: white; }

        .btn-send {
            width: 100%;
            padding: 14px;
            background: var(--accent);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            transition: 0.3s;
        }

        .btn-send:hover {
            background: #4f46e5;
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(99, 102, 241, 0.4);
        }

        .alert {
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 0.9rem;
            text-align: center;
            background: rgba(16, 185, 129, 0.15);
            border: 1px solid #10b981;
            color: #34d399;
        }

        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: var(--text-dim);
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.3s;
        }

        .back-link:hover { color: var(--accent); }
    </style>
</head>
<body>

<div class="compose-card animate__animated animate__zoomIn">
    <h2><i class="fas fa-pen-nib"></i> Compose</h2>

    <?php if ($message): ?>
        <div class="alert animate__animated animate__fadeInDown">
            <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label for="receiver">Send To</label>
            <select name="receiver_id" id="receiver" required>
                <option value="">-- Choose Recipient --</option>
                <?php foreach ($receivers as $r): ?>
                    <option value="<?php echo $r['id']; ?>">
                        <?php echo htmlspecialchars($r['name']); ?> 
                        (<?php echo ucwords(str_replace('_', ' ', $r['role'])); ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="msg_text">Your Message</label>
            <textarea name="message" id="msg_text" rows="6" placeholder="Type your message here..." required></textarea>
        </div>

        <button type="submit" class="btn-send">
            <i class="fas fa-paper-plane"></i> Send Message
        </button>
    </form>

    <center>
        <a href="inbox.php" class="back-link">
            <i class="fas fa-arrow-left"></i> Back to Inbox
        </a>
    </center>
</div>

</body>
</html>