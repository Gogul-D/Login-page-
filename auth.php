<?php
// auth.php

session_start();
include 'includes/validation.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $remember_me = isset($_POST['remember_me']);

    $errors = [];
    $err = validate_username($username);
    if ($err) $errors[] = $err;
    $err = validate_email($email);
    if ($err) $errors[] = $err;
    $err = validate_password($password);
    if ($err) $errors[] = $err;

    if (!empty($errors)) {
        $_SESSION['error'] = implode("\n", $errors);
        header('Location: login.php');
        exit;
    }

    // Dummy users with themes
    $users = [
        'user1' => ['email' => 'user1@example.com', 'password' => 'User1@123', 'theme' => 'dark'],
        'user2' => ['email' => 'user2@example.com', 'password' => 'User2@123', 'theme' => 'warm'],
        'user3' => ['email' => 'user3@example.com', 'password' => 'User3@123', 'theme' => 'light'],
        'admin' => ['email' => 'admin@example.com', 'password' => 'Admin@123', 'theme' => 'light'],
    ];

    if (isset($users[$username]) && $users[$username]['email'] === $email && $users[$username]['password'] === $password) {
        $_SESSION['user_id'] = $username; // Using username as user_id for simplicity
        $_SESSION['username'] = $username;
        $_SESSION['email'] = $email;
        $theme = $users[$username]['theme'];
        $_SESSION['theme'] = $theme;

        // Always set theme cookie for persistence
        setcookie('user_theme', $theme, time() + 60); // 60 seconds for testing; change to 7*24*60*60 for 7 days

        if ($remember_me) {
            setcookie('remember_username', $username, time() + 60);
        } else {
            setcookie('remember_username', '', time() - 3600);
        }

        header('Location: dashboard.php');
        exit;
    } else {
        $_SESSION['error'] = 'Invalid credentials.';
        header('Location: login.php');
        exit;
    }
} else {
    header('Location: login.php');
    exit;
}