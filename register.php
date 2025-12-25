<?php
// auth.php already starts session safely
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/config.php';

$message = "";
$status = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name       = trim($_POST['name'] ?? '');
    $email      = trim($_POST['email'] ?? '');
    $password   = $_POST['password'] ?? '';
    $student_id = trim($_POST['student_id'] ?? '');

    if ($name === '' || $email === '' || $password === '') {
        $message = "Name, email and password are required.";
        $status = "error";
    } else {
        // Check duplicate email
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute([$email]);

        if ($check->rowCount() > 0) {
            $message = "This email is already registered.";
            $status = "error";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            // Insert General Member
            $stmt = $conn->prepare("
                INSERT INTO users (name, email, password, role, student_id)
                VALUES (?, ?, ?, 'member', ?)
            ");
            
            if ($stmt->execute([$name, $email, $hash, $student_id ?: null])) {
                $message = "Registration successful! You can now log in.";
                $status = "success";
            } else {
                $message = "An error occurred. Please try again.";
                $status = "error";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | CONVERGE</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        :root {
            --bg-dark: #0f172a;
            --sidebar-grad: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
            --accent: #6366f1;
            --text-main: #1e293b;
            --text-dim: #64748b;
        }

        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: var(--bg-dark);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .auth-container {
            display: flex;
            width: 900px;
            max-width: 95%;
            background: white;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        /* Branding Side */
        .auth-sidebar {
            flex: 1;
            background: var(--sidebar-grad);
            padding: 50px;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .auth-sidebar h1 { font-size: 2.5rem; font-weight: 800; margin: 0; }
        .auth-sidebar p { opacity: 0.8; line-height: 1.6; margin-top: 15px; }

        /* Form Side */
        .auth-content {
            flex: 1.2;
            padding: 50px;
            color: var(--text-main);
        }

        .auth-content h2 { margin-top: 0; font-size: 1.8rem; }

        .form-group { margin-bottom: 20px; position: relative; }
        .form-group i { position: absolute; left: 15px; top: 42px; color: var(--text-dim); }

        label { display: block; font-size: 0.85rem; font-weight: 600; margin-bottom: 8px; color: var(--text-dim); }

        input {
            width: 100%;
            padding: 12px 15px 12px 42px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            font-size: 1rem;
            transition: 0.3s;
            box-sizing: border-box;
        }

        input:focus { border-color: var(--accent); outline: none; box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1); }

        .btn-reg {
            width: 100%;
            padding: 14px;
            background: var(--accent);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-reg:hover { background: #4f46e5; transform: translateY(-1px); }

        .alert {
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .alert-error { background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; }
        .alert-success { background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }

        .footer-text { text-align: center; margin-top: 20px; font-size: 0.9rem; color: var(--text-dim); }
        .footer-text a { color: var(--accent); font-weight: 600; text-decoration: none; }

        @media (max-width: 768px) {
            .auth-sidebar { display: none; }
        }
    </style>
</head>
<body>

<div class="auth-container animate__animated animate__fadeInUp">
    <div class="auth-sidebar">
        <h1>CONVERGE</h1>
        <p>Join the community. Sign up to stay updated on upcoming campus events and manage your event participation effortlessly.</p>
    </div>

    <div class="auth-content">
        <h2>Create Account</h2>

        <?php if ($message): ?>
            <div class="alert alert-<?= $status; ?> animate__animated animate__headShake">
                <i class="fas <?= $status === 'success' ? 'fa-check-circle' : 'fa-circle-exclamation'; ?>"></i>
                <?= htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Full Name</label>
                <i class="fas fa-user"></i>
                <input type="text" name="name" placeholder="Enter your name" required>
            </div>

            <div class="form-group">
                <label>Email Address</label>
                <i class="fas fa-envelope"></i>
                <input type="email" name="email" placeholder="name@email.com" required>
            </div>

            <div class="form-group">
                <label>Student ID (Optional)</label>
                <i class="fas fa-id-badge"></i>
                <input type="text" name="student_id" placeholder="e.g. 24-00123">
            </div>

            <div class="form-group">
                <label>Password</label>
                <i class="fas fa-lock"></i>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>

            <button type="submit" class="btn-reg">Register</button>
        </form>

        <p class="footer-text">
            Already have an account? <a href="login.php">Login here</a>
        </p>
    </div>
</div>

<script src="assets/js/auth.js"></script>
</body>
</html>