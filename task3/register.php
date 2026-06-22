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

$errors = [];
$old    = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old = [
        'name'  => trim($_POST['name']  ?? ''),
        'email' => trim($_POST['email'] ?? ''),
        'role'  => $_POST['role'] ?? 'student',
    ];
    $password  = $_POST['password']         ?? '';
    $password2 = $_POST['password_confirm'] ?? '';

    if (empty($old['name']))      $errors[] = 'Full name is required.';
    if (empty($old['email']))     $errors[] = 'Email is required.';
    elseif (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email.';
    if (!in_array($old['role'], ['student', 'lecturer'], true)) $errors[] = 'Select a valid role.';
    if (strlen($password) < 6)   $errors[] = 'Password must be at least 6 characters.';
    if ($password !== $password2) $errors[] = 'Passwords do not match.';

    if (empty($errors)) {
        try {
            $chk = db()->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
            $chk->execute([$old['email']]);
            if ($chk->fetch()) {
                $errors[] = 'That email is already registered. <a href="login.php">Login?</a>';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $ins  = db()->prepare(
                    'INSERT INTO users (name, email, role, password) VALUES (?, ?, ?, ?)'
                );
                $ins->execute([$old['name'], $old['email'], $old['role'], $hash]);
                flash('auth_success', 'Account created! Please log in.');
                header('Location: ' . BASE_URL . '/task3/login.php');
                exit;
            }
        } catch (PDOException $e) {
            $errors[] = 'Database error: ' . htmlspecialchars($e->getMessage());
        }
    }
}

$pageTitle  = 'Register — Multi-User Auth';
$bodyClass  = 'task3';
$loginUrl   = BASE_URL . '/task3/login.php';
require $root . '/includes/header.php';
?>

<div class="auth-wrapper">
    <div class="auth-card">
        <div class="card">
            <div class="card-title">Create Account</div>
            <div class="card-subtitle">Task 3 &mdash; Multi-User Auth &mdash; Choose your role</div>

            <?php if ($errors): ?>
                <div class="alert alert-error"><?= implode('<br>', $errors) ?></div>
            <?php endif; ?>

            <form method="POST" novalidate>
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name"
                           value="<?= htmlspecialchars($old['name'] ?? '') ?>"
                           placeholder="e.g. Alice Wanjiku" required>
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email"
                           value="<?= htmlspecialchars($old['email'] ?? '') ?>"
                           placeholder="user@university.ac.ke" required>
                </div>

                <div class="form-group">
                    <label for="role">Role</label>
                    <select id="role" name="role" required>
                        <option value="student"  <?= ($old['role'] ?? 'student') === 'student'  ? 'selected' : '' ?>>Student</option>
                        <option value="lecturer" <?= ($old['role'] ?? '') === 'lecturer' ? 'selected' : '' ?>>Lecturer</option>
                    </select>
                </div>

                <div class="alert alert-info" style="font-size:.8rem;padding:.6rem .875rem;margin-bottom:1.125rem;">
                    Admin accounts are pre-seeded. Use <strong>admin@bit3208.ac.ke</strong> / <strong>Admin@1234</strong> to login as admin.
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password"
                               placeholder="Min. 6 characters" required>
                    </div>
                    <div class="form-group">
                        <label for="password_confirm">Confirm Password</label>
                        <input type="password" id="password_confirm" name="password_confirm"
                               placeholder="Repeat password" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">Register</button>
            </form>

            <p class="auth-footer">
                Already have an account? <a href="<?= BASE_URL ?>/task3/login.php">Login here</a>
            </p>
        </div>
    </div>
</div>

<?php require $root . '/includes/footer.php'; ?>
