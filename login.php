<?php
// login.php

session_start();

// Clear old data on fresh load
if (empty($_SESSION['errors'])) {
    unset($_SESSION['old']);
}

$remembered_username = $_COOKIE['remember_username'] ?? '';
$theme_cookie        = $_COOKIE['user_theme'] ?? 'light';

$valid_themes = ['light', 'dark', 'warm'];
$theme        = in_array($theme_cookie, $valid_themes) ? $theme_cookie : 'light';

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
    <title>Sign In</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { min-height: 100vh; }
        .login-container { max-width: 420px; margin: 10vh auto; }
        .card { border: none; border-radius: 1rem; box-shadow: 0 10px 30px rgba(0,0,0,0.15); }
    </style>
</head>
<body class="<?= $theme_class ?>">

<div class="container login-container">
    <div class="card p-4 p-md-5">
        <h3 class="text-center mb-4 fw-bold">Sign In</h3>

        <?php if (!empty($_SESSION['errors'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php foreach ($_SESSION['errors'] as $err): ?>
                    <div>● <?= htmlspecialchars($err) ?></div>
                <?php endforeach; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <form action="auth.php" method="POST" novalidate>
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" id="username" name="username"
                       value="<?= htmlspecialchars($remembered_username ?: ($_SESSION['old']['username'] ?? '')) ?>"
                       required autofocus>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email"
                       value="<?= htmlspecialchars($_SESSION['old']['email'] ?? '') ?>"
                       required>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
                <div class="form-text text-muted mt-2" style="font-size: 0.875rem;">
                    At least 8 characters, uppercase & lowercase letter, number, special character
                </div>
            </div>

            <div class="mb-4 form-check">
                <input type="checkbox" class="form-check-input" id="remember" name="remember"
                       <?= $remembered_username ? 'checked' : '' ?>>
                <label class="form-check-label" for="remember">Remember me (7 days)</label>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">Sign In</button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
unset($_SESSION['errors']);
unset($_SESSION['old']);
?>