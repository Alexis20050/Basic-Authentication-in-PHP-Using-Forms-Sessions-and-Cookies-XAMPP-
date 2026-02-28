<?php
session_start();

// Clear all session variables
$_SESSION = [];

// If the session uses cookies, delete the session cookie
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Destroy the session
session_destroy();

// Delete the custom cookie 'username' by setting its expiration to the past
setcookie('username', '', time() - 3600, '/');

// Redirect back to the login form
header('Location: form.php');
exit();