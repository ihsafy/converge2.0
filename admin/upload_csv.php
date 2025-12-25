<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/config.php';

require_role(['super_admin']);

$message = "";
$status = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['csv_file'])) {
    if ($_FILES['csv_file']['error'] === 0) {
        $file = fopen($_FILES['csv_file']['tmp_name'], 'r');
        $added = 0;
        $skipped = 0;

        // Skip header row if your CSV has one (optional)
        // fgetcsv($file); 

        while (($data = fgetcsv($file)) !== false) {
            if (count($data) < 4) { $skipped++; continue; }

            $name       = trim($data[0]);
            $email      = trim($data[1]);
            $password   = $data[2];
            $role       = trim($data[3]);
            $student_id = trim($data[4] ?? '');

            if ($name === '' || $email === '' || $password === '' || $role === '') { $skipped++; continue; }
            if (!in_array($role, ['super_admin','member_manager','event_manager','member'])) { $skipped++; continue; }

            $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
            $check->execute([$email]);
            if ($check->rowCount() > 0) { $skipped++; continue; }

            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (name, email, password, role, student_id) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$name, $email, $hash, $role, $student_id]);

            $log = "[" . date('Y-m-d H:i:s') . "] BULK ADD: $name ($email) via CSV" . PHP_EOL;
            file_put_contents(__DIR__ . '/../logs/activity_log.txt', $log, FILE_APPEND);

            $added++;
        }

        fclose($file);
        $message = "Import Complete: $added users added." . ($skipped > 0 ? " ($skipped rows skipped)." : "");
        $status = "success";
    } else {
        $message = "Upload error. Please check the file format.";
        $status = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CSV Import | CONVERGE</title>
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

        .import-card {
            background: var(--card-bg);
            backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            width: 100%;
            max-width: 600px;
            border-radius: 28px;
            padding: 40px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        .header { text-align: center; margin-bottom: 30px; }
        .header i { font-size: 3rem; color: var(--accent); margin-bottom: 15px; }
        .header h1 { font-size: 1.8rem; margin: 0; }

        /* Format Guide */
        .format-guide {
            background: rgba(0, 0, 0, 0.2);
            padding: 20px;
            border-radius: 16px;
            margin-bottom: 30px;
            border-left: 4px solid var(--accent);
        }
        .format-guide h3 { margin: 0 0 10px; font-size: 0.9rem; color: var(--accent); text-transform: uppercase; }
        .format-guide code { color: #34d399; font-family: 'Fira Code', monospace; display: block; background: #000; padding: 8px; border-radius: 6px; font-size: 0.85rem; }

        /* Drop Zone */
        .drop-zone {
            border: 2px dashed var(--glass-border);
            border-radius: 20px;
            padding: 40px 20px;
            text-align: center;
            position: relative;
            transition: 0.3s;
            background: rgba(255, 255, 255, 0.02);
        }
        .drop-zone:hover { border-color: var(--accent); background: rgba(99, 102, 241, 0.05); }
        .drop-zone input[type="file"] {
            position: absolute; width: 100%; height: 100%; top: 0; left: 0; opacity: 0; cursor: pointer;
        }
        .drop-zone i { font-size: 2.5rem; color: var(--text-dim); margin-bottom: 15px; }

        .btn-upload {
            width: 100%;
            padding: 16px;
            background: var(--accent);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            margin-top: 25px;
            transition: 0.3s;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
        }
        .btn-upload:hover { background: #4f46e5; transform: translateY(-2px); }

        .alert {
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 25px;
            text-align: center;
            border: 1px solid transparent;
        }
        .alert-success { background: rgba(16, 185, 129, 0.1); color: #10b981; border-color: #10b981; }
        .alert-error { background: rgba(239, 68, 68, 0.1); color: #ef4444; border-color: #ef4444; }

        .back-btn { display: block; text-align: center; margin-top: 20px; color: var(--text-dim); text-decoration: none; font-size: 0.9rem; }
    </style>
</head>
<body>

<div class="import-card animate__animated animate__fadeInUp">
    <div class="header">
        <i class="fas fa-file-csv"></i>
        <h1>Bulk User Import</h1>
        <p style="color: var(--text-dim)">Upload your member database in seconds.</p>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-<?= $status; ?> animate__animated animate__shakeX">
            <i class="fas <?= $status === 'success' ? 'fa-check-double' : 'fa-exclamation-circle'; ?>"></i>
            <?= htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <div class="format-guide">
        <h3><i class="fas fa-info-circle"></i> CSV Structure</h3>
        <code>name, email, password, role, student_id</code>
        <p style="font-size: 0.75rem; color: var(--text-dim); margin: 8px 0 0;">Roles: member, super_admin, event_manager, member_manager</p>
    </div>

    <form method="POST" enctype="multipart/form-data">
        <div class="drop-zone">
            <i class="fas fa-cloud-arrow-up"></i>
            <p id="file-name">Drag and drop your CSV here or click to browse</p>
            <input type="file" name="csv_file" accept=".csv" required id="csv-input">
        </div>

        <button type="submit" class="btn-upload">
            <i class="fas fa-bolt"></i> Start Processing
        </button>
    </form>

    <a href="dashboard.php" class="back-link">
        <i class="fas fa-arrow-left"></i> Return to Dashboard
    </a>
</div>

<script>
    const input = document.getElementById('csv-input');
    const fileName = document.getElementById('file-name');

    input.addEventListener('change', (e) => {
        if (e.target.files.length > 0) {
            fileName.textContent = "Selected: " + e.target.files[0].name;
            fileName.style.color = "#6366f1";
            fileName.style.fontWeight = "bold";
        }
    });
</script>

</body>
</html>