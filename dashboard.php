<?php
// dashboard.php

session_start();

if (empty($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

$username = $_SESSION['username'];
$email    = $_SESSION['email'];
$theme    = $_SESSION['theme'] ?? 'light';

$theme_class = match($theme) {
    'dark'  => 'bg-dark text-white',
    'warm'  => 'bg-warning-subtle text-dark',
    default => ''
};
?>

<!DOCTYPE html>
<html lang="en" data-bs-theme="<?= htmlspecialchars($theme) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard – <?= htmlspecialchars($username) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="<?= $theme_class ?> min-vh-100 d-flex flex-column">

<nav class="navbar navbar-expand-lg <?= $theme === 'dark' ? 'navbar-dark bg-dark' : 'navbar-light bg-light' ?>">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">SecureApp</a>
        <div class="ms-auto">
            <a href="logout.php" class="btn btn-outline-danger">Sign Out</a>
        </div>
    </div>
</nav>

<div class="container my-5 flex-grow-1">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow border-0">
                <div class="card-body p-5 text-center">
                    <h1 class="display-5 fw-bold mb-4">Welcome, <?= htmlspecialchars($username) ?>!</h1>
                    <p class="lead text-muted mb-5">You are logged in successfully.</p>

                    <div class="card bg-light-subtle p-4 text-start">
                        <h5>Session Info</h5>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item"><strong>Username:</strong> <?= htmlspecialchars($username) ?></li>
                            <li class="list-group-item"><strong>Email:</strong> <?= htmlspecialchars($email) ?></li>
                            <li class="list-group-item"><strong>Theme:</strong> <?= ucfirst($theme) ?></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>