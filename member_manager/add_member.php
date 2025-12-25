<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/csrf.php';

// Only Member Manager & Super Admin can add members
require_role(['member_manager', 'super_admin']);

$message = "";
$status_class = "";

// Helper to log activity
function log_activity($action) {
    global $conn; // Access connection if needed, or session
    $log = "[" . date('Y-m-d H:i:s') . "] $action by " . ($_SESSION['user_role'] ?? 'system') . PHP_EOL;
    @file_put_contents(__DIR__ . '/../logs/activity_log.txt', $log, FILE_APPEND);
}

/* ===================== CSV UPLOAD HANDLING ===================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['csv_file'])) {

    if (!csrf_validate($_POST['csrf_token'] ?? '')) {
        die('Invalid CSRF token');
    }

    if ($_FILES['csv_file']['error'] === 0) {
        $file = fopen($_FILES['csv_file']['tmp_name'], 'r');
        $row_count = 0;
        $imported = 0;
        $skipped = 0;

        // Default password hash for imports
        $default_hash = password_hash('123456', PASSWORD_DEFAULT); 

        // Prepare statements once outside the loop for performance
        $check_stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $insert_stmt = $conn->prepare("INSERT INTO users (name, email, password, role, student_id) VALUES (?, ?, ?, 'member', ?)");

        while (($data = fgetcsv($file)) !== false) {
            // Skip header row
            if ($row_count === 0) { $row_count++; continue; }

            // Clean data (remove spaces)
            $data = array_map('trim', $data);
            
            $name  = $data[0] ?? '';
            $email = $data[1] ?? '';
            $sid   = $data[2] ?? '';

            if ($name && $email) {
                $check_stmt->execute([$email]);

                if ($check_stmt->rowCount() === 0) {
                    $insert_stmt->execute([$name, $email, $default_hash, $sid ?: null]);
                    $imported++;
                } else {
                    $skipped++;
                }
            }
            $row_count++;
        }

        fclose($file);
        
        if ($imported > 0) {
            log_activity("Bulk Import: $imported users added, $skipped skipped");
            $message = "Success: $imported new members imported. ($skipped duplicates skipped)";
            $status_class = "success";
        } else {
            $message = "No new members imported. ($skipped duplicates found)";
            $status_class = "error";
        }

    } else {
        $message = "Error uploading file. Error Code: " . $_FILES['csv_file']['error'];
        $status_class = "error";
    }
}

/* ===================== MANUAL FORM HANDLING ===================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_FILES['csv_file'])) {

    if (!csrf_validate($_POST['csrf_token'] ?? '')) {
        die('Invalid CSRF token');
    }

    $name       = trim($_POST['name'] ?? '');
    $email      = trim($_POST['email'] ?? '');
    $password   = $_POST['password'] ?? '';
    $student_id = trim($_POST['student_id'] ?? '');

    if ($name === '' || $email === '' || $password === '') {
        $message = "Please fill all required fields.";
        $status_class = "error";
    } else {
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute([$email]);

        if ($check->rowCount() > 0) {
            $message = "This email is already registered.";
            $status_class = "error";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("
                INSERT INTO users (name, email, password, role, student_id)
                VALUES (?, ?, ?, 'member', ?)
            ");
            $stmt->execute([$name, $email, $hash, $student_id ?: null]);
            
            log_activity("Member added: $name ($email)");

            $message = "Member account created successfully!";
            $status_class = "success";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Member | CONVERGE</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        :root {
            --bg-dark: #0f172a;
            --card-bg: #1e293b;
            --accent: #6366f1;
            --accent-hover: #4f46e5;
            --text-main: #f8fafc;
            --text-dim: #94a3b8;
            --danger: #ef4444;
            --success: #10b981;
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
            padding: 40px 20px;
        }

        .form-card {
            background: var(--card-bg);
            border-radius: 24px;
            width: 100%;
            max-width: 480px;
            padding: 40px;
            border: 1px solid var(--glass-border);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        h1 { margin: 0 0 10px 0; font-size: 1.75rem; text-align: center; }
        .subtitle { text-align: center; color: var(--text-dim); margin-bottom: 30px; font-size: 0.9rem; }

        .msg {
            padding: 12px 16px;
            border-radius: 12px;
            font-size: 0.9rem;
            margin-bottom: 25px;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        .msg.error { background: rgba(239, 68, 68, 0.15); color: var(--danger); border: 1px solid var(--danger); }
        .msg.success { background: rgba(16, 185, 129, 0.15); color: var(--success); border: 1px solid var(--success); }

        /* Form Controls */
        input[type="text"], input[type="email"], input[type="password"] {
            width: 100%;
            padding: 12px 15px;
            margin-bottom: 15px;
            background: rgba(15, 23, 42, 0.6);
            border: 1px solid var(--glass-border);
            border-radius: 10px;
            color: white;
            box-sizing: border-box;
            transition: 0.3s;
        }

        input:focus {
            border-color: var(--accent);
            outline: none;
            box-shadow: 0 0 0 2px rgba(99, 102, 241, 0.2);
        }

        /* Custom File Upload Styling */
        .file-upload-wrapper {
            position: relative;
            margin-bottom: 10px;
        }
        
        .file-upload-input {
            display: none;
        }

        .file-upload-label {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            padding: 12px;
            background: rgba(15, 23, 42, 0.6);
            border: 1px dashed var(--text-dim);
            border-radius: 10px;
            color: var(--text-dim);
            cursor: pointer;
            transition: 0.3s;
            box-sizing: border-box;
        }

        .file-upload-label:hover {
            border-color: var(--accent);
            color: var(--accent);
            background: rgba(99, 102, 241, 0.05);
        }

        .file-name-display {
            font-size: 0.8rem;
            color: var(--text-main);
            margin-top: 5px;
            text-align: center;
            min-height: 1.2em;
        }

        button {
            width: 100%;
            padding: 14px;
            background: var(--accent);
            color: white;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
            margin-top: 10px;
        }

        button:hover { background: var(--accent-hover); transform: translateY(-1px); }

        button.btn-outline {
            background: transparent;
            border: 1px solid var(--accent);
            color: var(--accent);
        }
        button.btn-outline:hover {
            background: rgba(99, 102, 241, 0.1);
        }

        .divider {
            display: flex;
            align-items: center;
            text-align: center;
            margin: 30px 0;
            color: var(--text-dim);
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
        }

        .divider::before, .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid var(--glass-border);
        }

        .divider:not(:empty)::before { margin-right: 15px; }
        .divider:not(:empty)::after { margin-left: 15px; }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 25px;
            color: var(--text-dim);
            text-decoration: none;
            font-size: 0.85rem;
            transition: 0.2s;
        }
        .back-link:hover { color: var(--accent); }

        .section-label {
            font-size: 0.8rem;
            font-weight: 700;
            color: var(--accent);
            margin-bottom: 15px;
            display: block;
            text-transform: uppercase;
        }
        
        .sample-download {
            font-size: 0.75rem;
            color: var(--text-dim);
            text-decoration: none;
            float: right;
        }
        .sample-download:hover { text-decoration: underline; color: var(--accent); }
    </style>
</head>
<body>

<div class="form-card animate__animated animate__fadeIn">
    <h1>Add Members</h1>
    <p class="subtitle">Onboard users manually or via bulk upload.</p>

    <?php if ($message): ?>
        <div class="msg <?= $status_class ?>">
            <?php if($status_class == 'success'): ?>
                <i class="fas fa-check-circle"></i>
            <?php else: ?>
                <i class="fas fa-exclamation-circle"></i>
            <?php endif; ?>
            <?= htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <span class="section-label"><i class="fas fa-keyboard"></i> Manual Entry</span>
    <form method="POST">
        <?= csrf_field(); ?>
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="text" name="student_id" placeholder="Student ID (Optional)">
        <input type="password" name="password" placeholder="Set Password" required>
        <button type="submit">Create Account</button>
    </form>

    <div class="divider">OR</div>

    <span class="section-label">
        <i class="fas fa-file-csv"></i> Bulk Import
        <a href="data:text/csv;charset=utf-8,Name,Email,StudentID%0AJohn Doe,john@example.com,2023001%0AJane Smith,jane@example.com,2023002" download="sample_members.csv" class="sample-download">
            <i class="fas fa-download"></i> Template
        </a>
    </span>
    
    <form method="POST" enctype="multipart/form-data">
        <?= csrf_field(); ?>
        
        <div class="file-upload-wrapper">
            <input type="file" id="csv_file" name="csv_file" accept=".csv" class="file-upload-input" required>
            <label for="csv_file" class="file-upload-label">
                <i class="fas fa-cloud-upload-alt" style="margin-right: 8px;"></i> Choose CSV File
            </label>
            <div id="file-name" class="file-name-display"></div>
        </div>

        <button type="submit" class="btn-outline">
            <i class="fas fa-upload"></i> Process Import
        </button>
    </form>

    <a href="dashboard.php" class="back-link">
        <i class="fas fa-arrow-left"></i> Back to Dashboard
    </a>
</div>

<script>
    // Simple JS to update the filename when selected
    document.getElementById('csv_file').addEventListener('change', function(e) {
        var fileName = e.target.files[0] ? e.target.files[0].name : '';
        document.getElementById('file-name').textContent = fileName;
        
        // Visual feedback on label
        var label = document.querySelector('.file-upload-label');
        if(fileName) {
            label.style.borderColor = 'var(--success)';
            label.style.color = 'var(--success)';
            label.innerHTML = '<i class="fas fa-check"></i> File Selected';
        }
    });
</script>

</body>
</html>