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

    
    $users = [
        'gokul' => ['email' => 'gokul@gmail.com', 'password' => 'Gokul@123', 'theme' => 'dark'],
        'arun' => ['email' => 'arun@gmail.com', 'password' => 'Arun@123', 'theme' => 'warm'],
        'Ram3' => ['email' => 'ram@gmail.com', 'password' => 'Ram@123', 'theme' => 'light'],
        'admin' => ['email' => 'admin@gmail.com', 'password' => 'Admin@123', 'theme' => 'light'],
    ];

    if (isset($users[$username]) && $users[$username]['email'] === $email && $users[$username]['password'] === $password) {
        $_SESSION['user_id'] = $username; 
        $_SESSION['username'] = $username;
        $_SESSION['email'] = $email;
        $theme = $users[$username]['theme'];
        $_SESSION['theme'] = $theme;

   
        setcookie('user_theme', $theme, time() + 60);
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