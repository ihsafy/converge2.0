<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>CONVERGE</title>

    <!-- Global styles -->
    <link rel="stylesheet" href="/converge/assets/css/main.css">
    <link rel="stylesheet" href="/converge/assets/css/dashboard.css">
</head>
<body>

<header style="margin-bottom:20px;">
    <h2 style="color:#4f46e5;">CONVERGE</h2>

    <?php if (isset($_SESSION['user_name'])): ?>
        <p>
            Logged in as:
            <strong><?php echo htmlspecialchars($_SESSION['user_name']); ?></strong>
            (<?php echo htmlspecialchars($_SESSION['user_role']); ?>)
            |
            <a href="/converge/logout.php">Logout</a>
        </p>
    <?php endif; ?>
</header>

<hr>
