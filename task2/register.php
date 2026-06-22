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

$errors = [];
$old    = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old = [
        'name'       => trim($_POST['name']       ?? ''),
        'email'      => trim($_POST['email']       ?? ''),
        'department' => trim($_POST['department']  ?? ''),
        'position'   => trim($_POST['position']    ?? ''),
    ];
    $password  = $_POST['password']         ?? '';
    $password2 = $_POST['password_confirm'] ?? '';

    if (empty($old['name']))        $errors[] = 'Full name is required.';
    if (empty($old['email']))       $errors[] = 'Email is required.';
    elseif (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email.';
    if (empty($old['department']))  $errors[] = 'Department is required.';
    if (strlen($password) < 6)     $errors[] = 'Password must be at least 6 characters.';
    if ($password !== $password2)   $errors[] = 'Passwords do not match.';

    if (empty($errors)) {
        try {
            $chk = db()->prepare('SELECT id FROM employees WHERE email = ? LIMIT 1');
            $chk->execute([$old['email']]);
            if ($chk->fetch()) {
                $errors[] = 'That email is already registered. <a href="login.php">Login?</a>';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $ins  = db()->prepare(
                    'INSERT INTO employees (name, email, department, position, password)
                     VALUES (?, ?, ?, ?, ?)'
                );
                $ins->execute([
                    $old['name'],
                    $old['email'],
                    $old['department'],
                    $old['position'] ?: null,
                    $hash,
                ]);
                flash('auth_success', 'Account created! Please log in.');
                header('Location: ' . BASE_URL . '/task2/login.php');
                exit;
            }
        } catch (PDOException $e) {
            $errors[] = 'Database error: ' . htmlspecialchars($e->getMessage());
        }
    }
}

$departments = ['ICT', 'Finance', 'Human Resources', 'Operations', 'Marketing', 'Administration'];

$pageTitle   = 'Employee Registration — Task 2';
$bodyClass   = 'task2';
$loginUrl    = BASE_URL . '/task2/login.php';
require $root . '/includes/header.php';
?>

<div class="auth-wrapper">
    <div class="auth-card" style="max-width:480px;">
        <div class="card">
            <div class="card-title">Employee Registration</div>
            <div class="card-subtitle">Task 2 &mdash; Employee Portal &mdash; Create your account</div>

            <?php if ($errors): ?>
                <div class="alert alert-error"><?= implode('<br>', $errors) ?></div>
            <?php endif; ?>

            <form method="POST" novalidate>
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name"
                           value="<?= htmlspecialchars($old['name'] ?? '') ?>"
                           placeholder="e.g. John Kamau" required>
                </div>

                <div class="form-group">
                    <label for="email">Work Email</label>
                    <input type="email" id="email" name="email"
                           value="<?= htmlspecialchars($old['email'] ?? '') ?>"
                           placeholder="john@company.co.ke" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="department">Department</label>
                        <select id="department" name="department" required>
                            <option value="">— Select —</option>
                            <?php foreach ($departments as $dept): ?>
                                <option value="<?= $dept ?>"
                                    <?= ($old['department'] ?? '') === $dept ? 'selected' : '' ?>>
                                    <?= $dept ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="position">Position <span class="text-muted">(opt.)</span></label>
                        <input type="text" id="position" name="position"
                               value="<?= htmlspecialchars($old['position'] ?? '') ?>"
                               placeholder="e.g. Software Engineer">
                    </div>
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
                Already registered? <a href="<?= BASE_URL ?>/task2/login.php">Login here</a>
            </p>
        </div>
    </div>
</div>

<?php require $root . '/includes/footer.php'; ?>
