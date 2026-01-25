<?php
// logout.php

session_start();

// Clear session
$_SESSION = [];

// Destroy session
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

session_destroy();

// Do NOT delete remember_username or user_theme cookies — this is intentional UX

header('Location: login.php');
exit;