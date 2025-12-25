<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/config.php';

require_login();

$user = current_user();
$message = "";
$status = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old_password     = $_POST['old_password'] ?? '';
    $new_password     = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if ($old_password === '' || $new_password === '' || $confirm_password === '') {
        $message = "All fields are required.";
        $status = "error";
    } elseif ($new_password !== $confirm_password) {
        $message = "New passwords do not match.";
        $status = "error";
    } elseif (strlen($new_password) < 8) {
        $message = "New password must be at least 8 characters.";
        $status = "error";
    } else {
        $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
        $stmt->execute([$user['id']]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row || !password_verify($old_password, $row['password'])) {
            $message = "Old password is incorrect.";
            $status = "error";
        } else {
            $new_hash = password_hash($new_password, PASSWORD_DEFAULT);
            $update = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
            $update->execute([$new_hash, $user['id']]);

            $message = "Password changed successfully!";
            $status = "success";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Security | CONVERGE</title>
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
            --success: #10b981;
            --error: #ef4444;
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

        .security-card {
            background: var(--card-bg);
            backdrop-filter: blur(15px);
            border: 1px solid var(--glass-border);
            padding: 40px;
            width: 100%;
            max-width: 450px;
            border-radius: 28px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        .header { text-align: center; margin-bottom: 30px; }
        .header i { font-size: 2.5rem; color: var(--accent); margin-bottom: 10px; }
        .header h1 { font-size: 1.5rem; margin: 0; }

        .form-group { margin-bottom: 20px; position: relative; }
        
        label {
            display: block;
            font-size: 0.85rem;
            color: var(--text-dim);
            margin-bottom: 8px;
            font-weight: 600;
        }

        input {
            width: 100%;
            padding: 12px 16px;
            background: rgba(255, 255, 255, 0.07);
            border: 1px solid var(--glass-border);
            border-radius: 12px;
            color: white;
            font-size: 1rem;
            box-sizing: border-box;
            transition: 0.3s;
        }

        input:focus {
            outline: none;
            border-color: var(--accent);
            background: rgba(255, 255, 255, 0.12);
        }

        /* Strength Meter */
        .strength-meter {
            height: 4px;
            width: 100%;
            background: rgba(255, 255, 255, 0.1);
            margin-top: 8px;
            border-radius: 2px;
            overflow: hidden;
        }

        .strength-bar {
            height: 100%;
            width: 0%;
            transition: all 0.4s ease;
        }

        .btn-update {
            width: 100%;
            padding: 14px;
            background: var(--accent);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            margin-top: 10px;
            transition: 0.3s;
        }

        .btn-update:hover { background: #4f46e5; transform: translateY(-2px); }

        .alert {
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 0.9rem;
            text-align: center;
            border: 1px solid transparent;
        }

        .alert-success { background: rgba(16, 185, 129, 0.1); color: var(--success); border-color: var(--success); }
        .alert-error { background: rgba(239, 68, 68, 0.1); color: var(--error); border-color: var(--error); }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 25px;
            color: var(--text-dim);
            text-decoration: none;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>

<div class="security-card animate__animated animate__fadeIn">
    <div class="header">
        <i class="fas fa-shield-halved"></i>
        <h1>Update Password</h1>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-<?php echo $status; ?> animate__animated animate__pulse">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>Current Password</label>
            <input type="password" name="old_password" required>
        </div>

        <div class="form-group">
            <label>New Password</label>
            <input type="password" name="new_password" id="new_password" required>
            <div class="strength-meter">
                <div id="strength-bar" class="strength-bar"></div>
            </div>
        </div>

        <div class="form-group">
            <label>Confirm New Password</label>
            <input type="password" name="confirm_password" required>
        </div>

        <button type="submit" class="btn-update">
            <i class="fas fa-lock-open"></i> Update Password
        </button>
    </form>

    <a href="view.php" class="back-link">
        <i class="fas fa-arrow-left"></i> Back to Profile
    </a>
</div>

<script>
    const passInput = document.getElementById('new_password');
    const bar = document.getElementById('strength-bar');

    passInput.addEventListener('input', () => {
        const val = passInput.value;
        let strength = 0;

        if (val.length >= 8) strength += 25;
        if (val.match(/[A-Z]/)) strength += 25;
        if (val.match(/[0-9]/)) strength += 25;
        if (val.match(/[^A-Za-z0-9]/)) strength += 25;

        bar.style.width = strength + '%';
        
        if (strength <= 25) bar.style.backgroundColor = '#ef4444';
        else if (strength <= 50) bar.style.backgroundColor = '#f59e0b';
        else if (strength <= 75) bar.style.backgroundColor = '#3b82f6';
        else bar.style.backgroundColor = '#10b981';
    });
</script>

</body>
</html>