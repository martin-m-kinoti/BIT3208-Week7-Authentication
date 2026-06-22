<?php
$root = dirname(__DIR__);
require_once $root . '/includes/config.php';
require_once $root . '/includes/db.php';
require_once $root . '/includes/auth.php';

sessionBoot();

if (isLoggedIn('t3')) {
    header('Location: ' . BASE_URL . '/task3/dashboard.php');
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
            $stmt = db()->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
            $stmt->execute([$email]);
            $usr = $stmt->fetch();

            if ($usr && password_verify($password, $usr['password'])) {
                setUser('t3', [
                    'id'         => $usr['id'],
                    'name'       => $usr['name'],
                    'email'      => $usr['email'],
                    'role'       => $usr['role'],
                    'created_at' => $usr['created_at'],
                ]);
                header('Location: ' . BASE_URL . '/task3/dashboard.php');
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
$pageTitle   = 'Login — Multi-User Auth';
$bodyClass   = 'task3';
$registerUrl = BASE_URL . '/task3/register.php';
require $root . '/includes/header.php';
?>

<div class="auth-wrapper">
    <div class="auth-card">
        <div class="card">
            <div class="card-title">Login</div>
            <div class="card-subtitle">Task 3 &mdash; Multi-User Auth &mdash; All roles login here</div>

            <?php if ($success): ?>
                <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-error"><?= $error ?></div>
            <?php endif; ?>

            <form method="POST" novalidate>
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email"
                           value="<?= htmlspecialchars($email) ?>"
                           placeholder="user@university.ac.ke" required autofocus>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password"
                           placeholder="Your password" required>
                </div>
                <button type="submit" class="btn btn-primary">Login</button>
            </form>

            <div class="alert alert-info" style="margin-top:1rem;font-size:.8rem;padding:.6rem .875rem;">
                <strong>Quick access:</strong><br>
                Admin &mdash; <strong>admin@bit3208.ac.ke</strong> / <strong>Admin@1234</strong><br>
                (Register as Student or Lecturer above)
            </div>

            <p class="auth-footer">
                No account? <a href="<?= BASE_URL ?>/task3/register.php">Register here</a>
            </p>
        </div>
    </div>
</div>

<?php require $root . '/includes/footer.php'; ?>
