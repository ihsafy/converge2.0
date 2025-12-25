<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/csrf.php';

// Only Member Manager & Super Admin
require_role(['member_manager', 'super_admin']);

$message = "";

/*
CSV FORMAT:
name,email,password,student_id
*/

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['csv_file'])) {

    // CSRF validation
    if (!csrf_validate($_POST['csrf_token'] ?? '')) {
        die('Invalid CSRF token');
    }

    if ($_FILES['csv_file']['error'] === 0) {

        $file = fopen($_FILES['csv_file']['tmp_name'], 'r');
        $added = 0;

        while (($data = fgetcsv($file)) !== false) {

            if (count($data) < 3) continue;

            $name       = trim($data[0]);
            $email      = trim($data[1]);
            $password   = $data[2];
            $student_id = $data[3] ?? null;

            if ($name === '' || $email === '' || $password === '') continue;

            // Check duplicate email
            $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
            $check->execute([$email]);
            if ($check->rowCount() > 0) continue;

            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("
                INSERT INTO users (name, email, password, role, student_id)
                VALUES (?, ?, ?, 'member', ?)
            ");
            $stmt->execute([$name, $email, $hash, $student_id]);

            // Log
            $log = "[" . date('Y-m-d H:i:s') . "] Member added via CSV: $name ($email) by " . $_SESSION['user_role'] . PHP_EOL;
            file_put_contents(__DIR__ . '/../logs/activity_log.txt', $log, FILE_APPEND);

            $added++;
        }

        fclose($file);
        $message = "$added members added successfully.";
    } else {
        $message = "Failed to upload CSV file.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Upload CSV | CONVERGE</title>
    <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>
<body>

<h1>Upload Members via CSV</h1>

<?php if ($message): ?>
    <p><?php echo htmlspecialchars($message); ?></p>
<?php endif; ?>

<p>CSV format: <code>name,email,password,student_id</code></p>

<form method="POST" enctype="multipart/form-data">
    <?= csrf_field(); ?>

    <input type="file" name="csv_file" accept=".csv" required><br><br>
    <button type="submit">Upload CSV</button>
</form>

<br>
<a href="dashboard.php">⬅ Back to Dashboard</a>

</body>
</html>
