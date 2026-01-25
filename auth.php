<?php
// auth.php

session_start();
require_once 'includes/validation.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

$username = trim($_POST['username'] ?? '');
$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$remember = !empty($_POST['remember']);

// ── 1. Basic format validation ──────────────────────────────────────
$errors = [];

$u = validate_username($username);
$e = validate_email($email);
$p = validate_password($password);

if (!$u['valid']) $errors[] = $u['message'];
if (!$e['valid']) $errors[] = $e['message'];
if (!$p['valid']) $errors[] = $p['message'];

if ($errors) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old']    = ['username' => $username, 'email' => $email];
    header('Location: login.php');
    exit;
}

// ── 2. Dummy users ───────────────────────────────────────────────────
$users = [
    'gokul' => [
        'email'    => 'gokul@example.com',
        'password' => 'Gokul@123',
        'theme'    => 'light'
    ],
    'user1' => [
        'email'    => 'user1@example.com',
        'password' => 'User1@123',
        'theme'    => 'dark'
    ],
    'user2' => [
        'email'    => 'user2@example.com',
        'password' => 'User2@123',
        'theme'    => 'warm'
    ]
];

// ── 3. Specific field-by-field authentication ────────────────────────
if (!array_key_exists($username, $users)) {
    $_SESSION['errors'] = ["Username '$username' not found."];
    $_SESSION['old']    = ['username' => $username, 'email' => $email];
    header('Location: login.php');
    exit;
}

$user = $users[$username];

if ($user['email'] !== $email) {
    $_SESSION['errors'] = ["Email does not match the username '$username'."];
    $_SESSION['old']    = ['username' => $username, 'email' => $email];
    header('Location: login.php');
    exit;
}

if ($user['password'] !== $password) {
    $_SESSION['errors'] = ["Password is incorrect."];
    $_SESSION['old']    = ['username' => $username, 'email' => $email];
    header('Location: login.php');
    exit;
}

// ── SUCCESS ──────────────────────────────────────────────────────────

$_SESSION['username'] = $username;
$_SESSION['email']    = $email;
$_SESSION['theme']    = $user['theme'];

// 7 days
$expiry = time() + 7 * 24 * 3600;

$cookie_base = [
    'expires'  => $expiry,
    'path'     => '/',
    'secure'   => !empty($_SERVER['HTTPS']),
    'samesite' => 'Lax'
];

if ($remember) {
    setcookie('remember_username', $username, $cookie_base + ['httponly' => true]);
    setcookie('user_theme', $user['theme'], $cookie_base + ['httponly' => false]);
} else {
    setcookie('remember_username', '', time() - 3600, '/');
    setcookie('user_theme', $user['theme'], $cookie_base + ['httponly' => false]);
}

header('Location: dashboard.php');
exit;