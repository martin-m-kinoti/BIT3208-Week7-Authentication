<?php
require_once __DIR__ . '/includes/config.php';
$pageTitle = APP_NAME . ' — Home';
$bodyClass = '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<nav class="navbar" style="--accent:#1e293b;">
    <div class="container nav-inner">
        <a class="brand" href="<?= BASE_URL ?>"><?= APP_NAME ?></a>
        <div class="nav-links">
            <a href="<?= BASE_URL ?>/setup.php" class="btn btn-sm btn-outline">Run Setup</a>
        </div>
    </div>
</nav>
<div class="main">
<div class="container">
    <div class="hero">
        <h1>BIT3208 &mdash; Week 7</h1>
        <p>PHP Authentication Systems &mdash; Practical Tasks 1, 2 &amp; 3</p>
    </div>

    <div class="tasks-grid">

        <!-- TASK 1 -->
        <div class="task-card task1">
            <div class="task-number">Practical Task 1</div>
            <h3>Student Portal Login</h3>
            <ul>
                <li>User Registration</li>
                <li>Login &amp; Authentication</li>
                <li>Student Dashboard</li>
                <li>Logout &amp; Session Clear</li>
            </ul>
            <div class="task-actions">
                <a href="<?= BASE_URL ?>/task1/login.php" class="btn-task">Login</a>
                <a href="<?= BASE_URL ?>/task1/register.php" class="btn-task outline">Register</a>
            </div>
        </div>

        <!-- TASK 2 -->
        <div class="task-card task2">
            <div class="task-number">Practical Task 2</div>
            <h3>Employee Portal</h3>
            <ul>
                <li>Employee Registration</li>
                <li>Authentication</li>
                <li>Protected Dashboard</li>
                <li>Session Management</li>
            </ul>
            <div class="task-actions">
                <a href="<?= BASE_URL ?>/task2/login.php" class="btn-task">Login</a>
                <a href="<?= BASE_URL ?>/task2/register.php" class="btn-task outline">Register</a>
            </div>
        </div>

        <!-- TASK 3 -->
        <div class="task-card task3">
            <div class="task-number">Practical Task 3 — Challenge</div>
            <h3>Multi-User Auth System</h3>
            <ul>
                <li>Roles: Student, Lecturer, Admin</li>
                <li>Role-based Login &amp; Dashboards</li>
                <li>Session Management</li>
                <li>Access Restrictions</li>
            </ul>
            <div class="task-actions">
                <a href="<?= BASE_URL ?>/task3/login.php" class="btn-task">Login</a>
                <a href="<?= BASE_URL ?>/task3/register.php" class="btn-task outline">Register</a>
            </div>
        </div>

    </div>

    <div class="card mt-3" style="max-width:520px;margin-left:auto;margin-right:auto;">
        <div class="card-title" style="font-size:1rem;">Quick Start</div>
        <ol style="padding-left:1.25rem;font-size:.875rem;color:#475569;line-height:2;">
            <li>Start Apache &amp; MySQL in XAMPP.</li>
            <li>Visit <a href="<?= BASE_URL ?>/setup.php" style="color:#2563eb;font-weight:600;">setup.php</a> to create the database &amp; tables.</li>
            <li>Use the task cards above to register and log in.</li>
            <li>Task 3 admin: <strong>admin@bit3208.ac.ke</strong> / <strong>Admin@1234</strong>.</li>
        </ol>
    </div>
</div>
</div>
<footer class="footer">
    <div class="container">
        <p>&copy; <?= date('Y') ?> BIT3208 &mdash; Week 7: Authentication Systems</p>
    </div>
</footer>
</body>
</html>
