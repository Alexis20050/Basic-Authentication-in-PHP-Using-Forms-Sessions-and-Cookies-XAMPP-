<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($name !== '' && $email !== '') {
        $_SESSION['name'] = $name;
        $_SESSION['email'] = $email;
        setcookie('username', $name, time() + (7 * 24 * 60 * 60), '/');
        header('Location: dashboard.php');
        exit();
    } else {
        $error = "Both name and email are required.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | PHP Auth Demo</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Welcome Back</h2>
        <p style="margin-bottom: 20px; color: #666;">Please enter your details to continue.</p>
        <?php if (isset($error)) echo "<div class='error'>$error</div>"; ?>
        <form method="post" action="">
            <label for="name">Full Name</label>
            <input type="text" name="name" id="name" placeholder="John Doe" required>

            <label for="email">Email Address</label>
            <input type="email" name="email" id="email" placeholder="john@example.com" required>

            <input type="submit" value="Log In">
        </form>
        <p class="note">After login you'll be redirected to your dashboard.</p>
    </div>
</body>
</html>