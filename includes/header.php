<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle ?? 'Job Tracker') ?> | Job Application Tracker</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <?= $extraHead ?? '' ?>
</head>
<body>
<nav class="navbar">
    <a class="brand" href="dashboard.php">Job Tracker</a>
    <div class="nav-links">
        <?php if (!empty($_SESSION['user_id'])): ?>
            <a href="dashboard.php">Dashboard</a>
            <a href="applications.php">Applications</a>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="index.php">Login</a>
            <a href="register.php">Register</a>
        <?php endif; ?>
    </div>
</nav>
<main class="container">