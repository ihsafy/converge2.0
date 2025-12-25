<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/config.php';

// Only Super Admin
require_role(['super_admin']);

$message = "";
$status = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $role  = $_POST['role'] ?? '';
    $pass  = $_POST['password'] ?? '';

    if ($name === '' || $email === '' || $role === '' || $pass === '') {
        $message = "All fields are required.";
        $status = "error";
    } else {
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute([$email]);

        if ($check->rowCount() > 0) {
            $message = "This email is already registered.";
            $status = "error";
        } else {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $email, $hash, $role]);

            // Enhanced Logging
            $logDate = date('Y-m-d H:i:s');
            $adminEmail = $_SESSION['user_email'] ?? 'Unknown Admin';
            $log = "[$logDate] CREATED: $name ($email) ROLE: $role BY: $adminEmail" . PHP_EOL;
            
            if (!is_dir(__DIR__ . '/../logs')) { mkdir(__DIR__ . '/../logs'); }
            file_put_contents(__DIR__ . '/../logs/activity_log.txt', $log, FILE_APPEND);

            $message = "User $name has been onboarded successfully.";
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
    <title>Add User | CONVERGE</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        :root {
            --bg-dark: #0f172a;
            --card-bg: rgba(255, 255, 255, 0.04);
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

        .admin-card {
            background: var(--card-bg);
            backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            width: 100%;
            max-width: 500px;
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        .header { text-align: center; margin-bottom: 30px; }
        .header i { font-size: 2.5rem; color: var(--accent); margin-bottom: 10px; }
        .header h1 { font-size: 1.6rem; margin: 0; letter-spacing: -0.5px; }

        .form-group { margin-bottom: 20px; position: relative; }
        label { display: block; font-size: 0.8rem; color: var(--text-dim); margin-bottom: 8px; font-weight: 600; text-transform: uppercase; }

        input, select {
            width: 100%;
            padding: 12px 16px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid var(--glass-border);
            border-radius: 12px;
            color: white;
            font-size: 1rem;
            box-sizing: border-box;
            transition: 0.3s;
        }

        input:focus, select:focus { border-color: var(--accent); outline: none; background: rgba(255, 255, 255, 0.1); }

        .pass-toggle {
            position: absolute;
            right: 15px;
            top: 38px;
            cursor: pointer;
            color: var(--text-dim);
        }

        .btn-submit {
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
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            transition: 0.3s;
        }

        .btn-submit:hover { background: #4f46e5; transform: translateY(-2px); }

        .alert {
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 25px;
            text-align: center;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        .alert-success { background: rgba(16, 185, 129, 0.1); color: #10b981; border: 1px solid #10b981; }
        .alert-error { background: rgba(239, 68, 68, 0.1); color: #ef4444; border: 1px solid #ef4444; }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 25px;
            color: var(--text-dim);
            text-decoration: none;
            font-size: 0.9rem;
        }
        .back-link:hover { color: var(--accent); }

        select option { background: #1e293b; color: white; }
    </style>
</head>
<body>

<div class="admin-card animate__animated animate__zoomIn">
    <div class="header">
        <i class="fas fa-user-plus"></i>
        <h1>Add New User</h1>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-<?= $status; ?> animate__animated animate__fadeIn">
            <i class="fas <?= $status === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle'; ?>"></i>
            <?= htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="name" placeholder="John Doe" required>
        </div>

        <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email" placeholder="john@converge.com" required>
        </div>

        <div class="form-group">
            <label>System Role</label>
            <select name="role" required>
                <option value="">Select a privilege level</option>
                <option value="super_admin">Super Admin</option>
                <option value="member_manager">Member Manager</option>
                <option value="event_manager">Event Manager</option>
                <option value="member">General Member</option>
            </select>
        </div>

        <div class="form-group">
            <label>Temporary Password</label>
            <input type="password" name="password" id="passInput" placeholder="••••••••" required>
            <i class="fas fa-eye pass-toggle" id="togglePass"></i>
        </div>

        <button type="submit" class="btn-submit">
            <i class="fas fa-user-shield"></i> Create Account
        </button>
    </form>

    <a href="dashboard.php" class="back-link">
        <i class="fas fa-chevron-left"></i> Return to Dashboard
    </a>
</div>

<script>
    const toggleBtn = document.getElementById('togglePass');
    const passInput = document.getElementById('passInput');

    toggleBtn.addEventListener('click', () => {
        const type = passInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passInput.setAttribute('type', type);
        toggleBtn.classList.toggle('fa-eye-slash');
    });
</script>

</body>
</html>