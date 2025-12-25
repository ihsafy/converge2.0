<?php
// Your existing PHP logic remains at the top
ini_set('display_errors', 1);
error_reporting(E_ALL);
require_once __DIR__ . '/includes/auth.php';

$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';

    if ($email === '' || $pass === '') {
        $message = "Email and password are required.";
    } else {
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($pass, $user['password'])) {
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];

            switch ($user['role']) {
                case 'super_admin': header("Location: admin/dashboard.php"); break;
                case 'member_manager': header("Location: member_manager/dashboard.php"); break;
                case 'event_manager': header("Location: event_manager/dashboard.php"); break;
                default: header("Location: member/dashboard.php"); break;
            }
            exit;
        } else {
            $message = "Invalid email or password.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | CONVERGE</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        :root {
            --primary-color: #6366f1;
            --accent-color: #a855f7;
            --glass-bg: rgba(255, 255, 255, 0.1);
        }

        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%);
            overflow: hidden;
        }

        /* Animated Background Shapes */
        .shape {
            position: absolute;
            z-index: -1;
            filter: blur(80px);
            border-radius: 50%;
            animation: float 10s infinite alternate;
        }
        .shape-1 { width: 300px; height: 300px; background: var(--primary-color); top: -100px; left: -50px; }
        .shape-2 { width: 400px; height: 400px; background: var(--accent-color); bottom: -150px; right: -50px; opacity: 0.6; }

        @keyframes float {
            0% { transform: translateY(0); }
            100% { transform: translateY(40px); }
        }

        /* Login Card */
        .login-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 40px;
            width: 100%;
            max-width: 400px;
            border-radius: 20px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            text-align: center;
            color: white;
        }

        h2 { font-size: 2rem; margin-bottom: 30px; letter-spacing: 2px; }

        .form-group { margin-bottom: 20px; text-align: left; }

        input {
            width: 100%;
            padding: 12px 15px;
            margin-top: 8px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            color: white;
            box-sizing: border-box;
            transition: all 0.3s ease;
        }

        input:focus {
            outline: none;
            border-color: var(--primary-color);
            background: rgba(255, 255, 255, 0.15);
            box-shadow: 0 0 10px rgba(99, 102, 241, 0.3);
        }

        button {
            width: 100%;
            padding: 12px;
            background: var(--primary-color);
            border: none;
            border-radius: 10px;
            color: white;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.2s ease, background 0.3s ease;
            margin-top: 20px;
        }

        button:hover {
            background: #4f46e5;
            transform: translateY(-2px);
        }

        button:active { transform: translateY(0); }

        .error-msg {
            background: rgba(239, 68, 68, 0.2);
            border-left: 4px solid #ef4444;
            padding: 10px;
            margin-bottom: 20px;
            font-size: 0.9rem;
        }

        a { color: var(--primary-color); text-decoration: none; font-weight: 500; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="shape shape-1"></div>
<div class="shape shape-2"></div>

<div class="login-card animate__animated animate__fadeInUp">
    <h2>CONVERGE</h2>

    <?php if ($message): ?>
        <div class="error-msg animate__animated animate__shakeX">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <input type="email" name="email" placeholder="Email Address" required>
        </div>
        <div class="form-group">
            <input type="password" name="password" placeholder="Password" required>
        </div>

        <button type="submit">Log In</button>

        <p style="margin-top:25px; font-size: 0.9rem; opacity: 0.8;">
            Don’t have an account? <a href="register.php">Register</a>
        </p>
    </form>
</div>

<script src="assets/js/auth.js"></script>
</body>
</html>