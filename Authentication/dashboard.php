<?php
session_start();

// protect the page
if (!isset($_SESSION['name']) || !isset($_SESSION['email'])) {
    header('Location: form.php');
    exit();
}

// fetch cookie if present
$cookieName = isset($_COOKIE['name']) ? $_COOKIE['name'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
</head>
<body>
    <h1>Dashboard</h1>
    <p>Welcome, <strong><?php echo htmlspecialchars($_SESSION['name']); ?></strong>!</p>
    <p>Your email is <strong><?php echo htmlspecialchars($_SESSION['email']); ?></strong>.</p>
    <?php if ($cookieName !== ''): ?>
        <p>Cookie value: <strong><?php echo htmlspecialchars($cookieName); ?></strong></p>
    <?php endif; ?>
    <p><a href="logout.php">Logout</a></p>
</body>
</html>