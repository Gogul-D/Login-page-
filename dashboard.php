<?php
// dashboard.php

session_start();

if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

$theme = $_SESSION['theme'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
    <style>
        body.light { background-color: white; color: black; }
        body.dark { background-color: black; color: white; }
        body.warm { background-color: #ffd700; color: #8b4513; }
    </style>
</head>
<body class="<?php echo $theme; ?>">
    <div class="container mt-5">
        <h2>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></h2>
        <p>Your session details:</p>
        <ul>
            <li>User ID: <?php echo htmlspecialchars($_SESSION['user_id']); ?></li>
            <li>Username: <?php echo htmlspecialchars($_SESSION['username']); ?></li>
            <li>Email: <?php echo htmlspecialchars($_SESSION['email']); ?></li>
            <li>Theme: <?php echo htmlspecialchars($_SESSION['theme']); ?></li>
        </ul>
        <a href="logout.php" class="btn btn-danger">Logout</a>
    </div>
</body>
</html>