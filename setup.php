<?php
require_once __DIR__ . '/includes/config.php';

$steps = [];
$errors = [];

try {
    // Connect without DB to create it
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';charset=utf8mb4',
        DB_USER, DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    $pdo->exec("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `" . DB_NAME . "`");
    $steps[] = 'Database <strong>' . DB_NAME . '</strong> ready.';

    // Task 1: students
    $pdo->exec("CREATE TABLE IF NOT EXISTS students (
        id         INT AUTO_INCREMENT PRIMARY KEY,
        name       VARCHAR(100) NOT NULL,
        email      VARCHAR(150) NOT NULL UNIQUE,
        student_id VARCHAR(20)  UNIQUE,
        course     VARCHAR(100) DEFAULT NULL,
        password   VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $steps[] = 'Table <strong>students</strong> ready.';

    // Task 2: employees
    $pdo->exec("CREATE TABLE IF NOT EXISTS employees (
        id         INT AUTO_INCREMENT PRIMARY KEY,
        name       VARCHAR(100) NOT NULL,
        email      VARCHAR(150) NOT NULL UNIQUE,
        department VARCHAR(100) NOT NULL,
        position   VARCHAR(100) DEFAULT NULL,
        password   VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $steps[] = 'Table <strong>employees</strong> ready.';

    // Task 3: users (multi-role)
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id         INT AUTO_INCREMENT PRIMARY KEY,
        name       VARCHAR(100) NOT NULL,
        email      VARCHAR(150) NOT NULL UNIQUE,
        role       ENUM('student','lecturer','admin') NOT NULL DEFAULT 'student',
        password   VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $steps[] = 'Table <strong>users</strong> ready.';

    // Seed admin user
    $adminHash = password_hash('Admin@1234', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare(
        "INSERT INTO users (name, email, role, password)
         VALUES ('System Administrator','admin@bit3208.ac.ke','admin',?)
         ON DUPLICATE KEY UPDATE id=id"
    );
    $stmt->execute([$adminHash]);
    $steps[] = 'Admin user seeded &mdash; <strong>admin@bit3208.ac.ke</strong> / <strong>Admin@1234</strong>.';

} catch (PDOException $e) {
    $errors[] = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup &mdash; <?= APP_NAME ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<nav class="navbar" style="--accent:#1e293b;">
    <div class="container nav-inner">
        <span class="brand"><?= APP_NAME ?> &mdash; Setup</span>
    </div>
</nav>
<div class="main">
<div class="container" style="max-width:600px;margin-top:2rem;">
    <div class="card">
        <div class="card-title">Database Setup</div>
        <div class="card-subtitle">Initialises tables and seeds the admin account.</div>

        <?php if ($errors): ?>
            <div class="alert alert-error">
                <strong>Error:</strong><br>
                <?= implode('<br>', array_map('htmlspecialchars', $errors)) ?>
            </div>
        <?php endif; ?>

        <?php if ($steps): ?>
            <div class="alert alert-success">
                <?php foreach ($steps as $s): ?>
                    &#10003; <?= $s ?><br>
                <?php endforeach; ?>
            </div>
            <div class="alert alert-info" style="margin-top:.5rem;">
                Setup complete! You can now use the system.<br>
                <strong>Delete or protect this file (setup.php) before deploying.</strong>
            </div>
            <a href="<?= BASE_URL ?>" class="btn btn-primary" style="--accent:#1e293b;margin-top:1rem;">
                Go to Home Page
            </a>
        <?php endif; ?>
    </div>
</div>
</div>
<footer class="footer"><div class="container"><p>&copy; <?= date('Y') ?> BIT3208</p></div></footer>
</body>
</html>
