<?php
require_once __DIR__ . '/config.php';
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? APP_NAME) ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body class="<?= htmlspecialchars($bodyClass ?? '') ?>">
<nav class="navbar">
    <div class="container nav-inner">
        <a class="brand" href="<?= BASE_URL ?>"><?= APP_NAME ?></a>
        <div class="nav-links">
            <?php if (!empty($navUser)): ?>
                <span class="nav-user">Welcome, <?= htmlspecialchars($navUser) ?></span>
                <?php if (!empty($logoutUrl)): ?>
                    <a href="<?= htmlspecialchars($logoutUrl) ?>" class="btn btn-sm btn-outline">Logout</a>
                <?php endif; ?>
            <?php else: ?>
                <?php if (!empty($loginUrl)): ?>
                    <a href="<?= htmlspecialchars($loginUrl) ?>" class="btn btn-sm btn-outline">Login</a>
                <?php endif; ?>
                <?php if (!empty($registerUrl)): ?>
                    <a href="<?= htmlspecialchars($registerUrl) ?>" class="btn btn-sm btn-outline">Register</a>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</nav>
<div class="main">
