<?php
session_start();

if (!isset($_SESSION['name']) || !isset($_SESSION['email'])) {
    header('Location: form.php');
    exit();
}

$name = $_SESSION['name'];
$email = $_SESSION['email'];
$cookieName = $_COOKIE['username'] ?? 'not set';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | PHP Auth Demo</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Dashboard</h2>
        <div class="dashboard-info">
            <p><strong>Welcome,</strong> <?php echo htmlspecialchars($name); ?>!</p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>
            <p><strong>Cookie (username):</strong> <?php echo htmlspecialchars($cookieName); ?></p>
        </div>
        <div class="logout-link">
            <a href="logout.php">Logout</a>
        </div>
        <p class="note">You are securely logged in.</p>
    </div>
</body>
</html>