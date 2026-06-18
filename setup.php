<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Setup | BIT3208</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #f0f2f5; }
        .log-item { padding: 6px 12px; border-radius: 6px; margin-bottom: 6px; font-family: monospace; font-size: 0.9rem; }
        .log-ok   { background: #d1e7dd; color: #0a3622; }
        .log-warn { background: #fff3cd; color: #664d03; }
        .log-err  { background: #f8d7da; color: #58151c; }
    </style>
</head>
<body>
<div class="container mt-5" style="max-width: 700px;">
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            <h4 class="mb-0"><i class="fas fa-database me-2"></i>BIT3208 Database Setup</h4>
        </div>
        <div class="card-body">
<?php
$log = [];

function logOk(string $msg)  { global $log; $log[] = ['ok',   $msg]; }
function logWarn(string $msg) { global $log; $log[] = ['warn', $msg]; }
function logErr(string $msg)  { global $log; $log[] = ['err',  $msg]; }

$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'bit3208_week6';

// 1. Connect without selecting a database
$conn = new mysqli($host, $user, $pass);
if ($conn->connect_error) {
    logErr('MySQL connection failed: ' . $conn->connect_error);
} else {
    logOk('Connected to MySQL server.');

    // 2. Create database
    if ($conn->query("CREATE DATABASE IF NOT EXISTS `$db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci")) {
        logOk("Database <strong>$db</strong> created / already exists.");
    } else {
        logErr("Failed to create database: " . $conn->error);
    }

    $conn->select_db($db);
    $conn->set_charset('utf8mb4');

    // 3. Create tables
    $tables = [
        'users' => "CREATE TABLE IF NOT EXISTS `users` (
            `id`            INT AUTO_INCREMENT PRIMARY KEY,
            `username`      VARCHAR(50)  NOT NULL UNIQUE,
            `password_hash` VARCHAR(255) NOT NULL,
            `created_at`    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB",

        'students' => "CREATE TABLE IF NOT EXISTS `students` (
            `id`            INT AUTO_INCREMENT PRIMARY KEY,
            `student_id`    VARCHAR(20)  NOT NULL UNIQUE,
            `first_name`    VARCHAR(50)  NOT NULL,
            `last_name`     VARCHAR(50)  NOT NULL,
            `email`         VARCHAR(100) NOT NULL,
            `phone`         VARCHAR(20)  DEFAULT NULL,
            `course`        VARCHAR(150) NOT NULL,
            `year_of_study` TINYINT      NOT NULL,
            `created_at`    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB",

        'books' => "CREATE TABLE IF NOT EXISTS `books` (
            `id`         INT AUTO_INCREMENT PRIMARY KEY,
            `book_id`    VARCHAR(20)  NOT NULL UNIQUE,
            `title`      VARCHAR(200) NOT NULL,
            `author`     VARCHAR(100) NOT NULL,
            `category`   VARCHAR(50)  NOT NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB",

        'employees' => "CREATE TABLE IF NOT EXISTS `employees` (
            `id`         INT AUTO_INCREMENT PRIMARY KEY,
            `emp_id`     VARCHAR(20)  NOT NULL UNIQUE,
            `first_name` VARCHAR(50)  NOT NULL,
            `last_name`  VARCHAR(50)  NOT NULL,
            `email`      VARCHAR(100) NOT NULL,
            `phone`      VARCHAR(20)  DEFAULT NULL,
            `department` VARCHAR(100) NOT NULL,
            `position`   VARCHAR(100) NOT NULL,
            `salary`     DECIMAL(12,2) DEFAULT NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB",
    ];

    foreach ($tables as $name => $sql) {
        if ($conn->query($sql)) {
            logOk("Table <strong>$name</strong> created / already exists.");
        } else {
            logErr("Failed to create table <strong>$name</strong>: " . $conn->error);
        }
    }

    // 4. Admin user
    $check = $conn->query("SELECT id FROM users WHERE username = 'admin'");
    if ($check && $check->num_rows === 0) {
        $hash = password_hash('admin123', PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (username, password_hash) VALUES ('admin', ?)");
        $stmt->bind_param('s', $hash);
        if ($stmt->execute()) {
            logOk("Admin user created — username: <strong>admin</strong> / password: <strong>admin123</strong>");
        } else {
            logErr("Failed to create admin user: " . $stmt->error);
        }
        $stmt->close();
    } else {
        logWarn("Admin user already exists (skipped).");
    }

    // 5. Sample data
    $sample_students = [
        ['STU001','Alice','Kamau','alice@example.com','0712345678','BSc Computer Science',2],
        ['STU002','Brian','Otieno','brian@example.com','0723456789','BEd Mathematics',3],
        ['STU003','Carol','Wambui','carol@example.com','0734567890','BCom Accounting',1],
    ];
    $ck = $conn->query("SELECT COUNT(*) FROM students")->fetch_row()[0];
    if ((int)$ck === 0) {
        $st = $conn->prepare("INSERT INTO students (student_id,first_name,last_name,email,phone,course,year_of_study) VALUES (?,?,?,?,?,?,?)");
        foreach ($sample_students as $s) {
            $st->bind_param('ssssssi', $s[0],$s[1],$s[2],$s[3],$s[4],$s[5],$s[6]);
            $st->execute();
        }
        $st->close();
        logOk("Sample students inserted (3 records).");
    } else {
        logWarn("Students table already has data — sample data skipped.");
    }

    $sample_books = [
        ['BK001','Introduction to Algorithms','Thomas H. Cormen','Technology'],
        ['BK002','To Kill a Mockingbird','Harper Lee','Fiction'],
        ['BK003','Sapiens: A Brief History','Yuval Noah Harari','History'],
    ];
    $ck = $conn->query("SELECT COUNT(*) FROM books")->fetch_row()[0];
    if ((int)$ck === 0) {
        $st = $conn->prepare("INSERT INTO books (book_id,title,author,category) VALUES (?,?,?,?)");
        foreach ($sample_books as $b) {
            $st->bind_param('ssss', $b[0],$b[1],$b[2],$b[3]);
            $st->execute();
        }
        $st->close();
        logOk("Sample books inserted (3 records).");
    } else {
        logWarn("Books table already has data — sample data skipped.");
    }

    $sample_employees = [
        ['EMP001','James','Mwangi','james@company.co.ke','0745678901','Information Technology','Software Engineer',95000.00],
        ['EMP002','Fatuma','Hassan','fatuma@company.co.ke','0756789012','Finance','Accountant',78000.00],
        ['EMP003','Peter','Njoroge','peter@company.co.ke','0767890123','Human Resources','HR Manager',105000.00],
    ];
    $ck = $conn->query("SELECT COUNT(*) FROM employees")->fetch_row()[0];
    if ((int)$ck === 0) {
        $st = $conn->prepare("INSERT INTO employees (emp_id,first_name,last_name,email,phone,department,position,salary) VALUES (?,?,?,?,?,?,?,?)");
        foreach ($sample_employees as $e) {
            $st->bind_param('ssssssd', $e[0],$e[1],$e[2],$e[3],$e[4],$e[5],$e[6]);
            $st->execute();
        }
        $st->close();
        logOk("Sample employees inserted (3 records).");
    } else {
        logWarn("Employees table already has data — sample data skipped.");
    }

    $conn->close();
}

// Render log
$allOk = !array_filter($log, fn($l) => $l[0] === 'err');
?>
            <?php foreach ($log as $item): ?>
            <div class="log-item log-<?= $item[0] ?>">
                <i class="fas fa-<?= $item[0]==='ok'?'check-circle':($item[0]==='warn'?'exclamation-triangle':'times-circle') ?> me-2"></i>
                <?= $item[1] ?>
            </div>
            <?php endforeach; ?>

            <hr>
            <?php if ($allOk): ?>
            <div class="alert alert-success mb-3">
                <i class="fas fa-check-circle me-2"></i><strong>Setup complete!</strong> You can now use the system.
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <a href="/BIT3208-Week6-CRUD/auth/login.php" class="btn btn-primary">
                    <i class="fas fa-sign-in-alt me-2"></i>Go to Login
                </a>
                <a href="/BIT3208-Week6-CRUD/index.php" class="btn btn-outline-secondary">
                    <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                </a>
            </div>
            <?php else: ?>
            <div class="alert alert-danger">
                <i class="fas fa-times-circle me-2"></i>Setup encountered errors. Check XAMPP MySQL is running and credentials are correct in <code>includes/config.php</code>.
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>
