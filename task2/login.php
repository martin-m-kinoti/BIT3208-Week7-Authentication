<?php
$root = dirname(__DIR__);
require_once $root . '/includes/config.php';
require_once $root . '/includes/db.php';
require_once $root . '/includes/auth.php';

sessionBoot();

if (isLoggedIn('t2')) {
    header('Location: ' . BASE_URL . '/task2/dashboard.php');
    exit;
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']    ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Please fill in all fields.';
    } else {
        try {
            $stmt = db()->prepare('SELECT * FROM employees WHERE email = ? LIMIT 1');
            $stmt->execute([$email]);
            $emp = $stmt->fetch();

            if ($emp && password_verify($password, $emp['password'])) {
                setUser('t2', [
                    'id'         => $emp['id'],
                    'name'       => $emp['name'],
                    'email'      => $emp['email'],
                    'department' => $emp['department'],
                    'position'   => $emp['position'],
                    'created_at' => $emp['created_at'],
                ]);
                header('Location: ' . BASE_URL . '/task2/dashboard.php');
                exit;
            } else {
                $error = 'Invalid email or password.';
            }
        } catch (PDOException $e) {
            $error = 'Database error: ' . htmlspecialchars($e->getMessage());
        }
    }
}

$success     = flash('auth_success');
$pageTitle   = 'Employee Login — Task 2';
$bodyClass   = 'task2';
$registerUrl = BASE_URL . '/task2/register.php';
require $root . '/includes/header.php';
?>

<div class="auth-wrapper">
    <div class="auth-card">
        <div class="card">
            <div class="card-title">Employee Login</div>
            <div class="card-subtitle">Task 2 &mdash; Employee Portal</div>

            <?php if ($success): ?>
                <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-error"><?= $error ?></div>
            <?php endif; ?>

            <form method="POST" novalidate>
                <div class="form-group">
                    <label for="email">Work Email</label>
                    <input type="email" id="email" name="email"
                           value="<?= htmlspecialchars($email) ?>"
                           placeholder="employee@company.co.ke" required autofocus>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password"
                           placeholder="Your password" required>
                </div>
                <button type="submit" class="btn btn-primary">Login</button>
            </form>

            <p class="auth-footer">
                New employee? <a href="<?= BASE_URL ?>/task2/register.php">Register here</a>
            </p>
        </div>
    </div>
</div>

<?php require $root . '/includes/footer.php'; ?>
