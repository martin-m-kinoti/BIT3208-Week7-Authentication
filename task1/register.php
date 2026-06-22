<?php
$root = dirname(__DIR__);
require_once $root . '/includes/config.php';
require_once $root . '/includes/db.php';
require_once $root . '/includes/auth.php';

sessionBoot();

// Already logged in → go to dashboard
if (isLoggedIn('t1')) {
    header('Location: ' . BASE_URL . '/task1/dashboard.php');
    exit;
}

$errors = [];
$old    = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old = [
        'name'       => trim($_POST['name']       ?? ''),
        'email'      => trim($_POST['email']       ?? ''),
        'student_id' => trim($_POST['student_id']  ?? ''),
        'course'     => trim($_POST['course']      ?? ''),
    ];
    $password  = $_POST['password']         ?? '';
    $password2 = $_POST['password_confirm'] ?? '';

    if (empty($old['name']))       $errors[] = 'Full name is required.';
    if (empty($old['email']))      $errors[] = 'Email address is required.';
    elseif (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
    if (strlen($password) < 6)    $errors[] = 'Password must be at least 6 characters.';
    if ($password !== $password2)  $errors[] = 'Passwords do not match.';

    if (empty($errors)) {
        try {
            $stmt = db()->prepare('SELECT id FROM students WHERE email = ? LIMIT 1');
            $stmt->execute([$old['email']]);
            if ($stmt->fetch()) {
                $errors[] = 'That email is already registered. <a href="login.php">Login instead?</a>';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $ins  = db()->prepare(
                    'INSERT INTO students (name, email, student_id, course, password)
                     VALUES (?, ?, ?, ?, ?)'
                );
                $ins->execute([
                    $old['name'],
                    $old['email'],
                    $old['student_id'] ?: null,
                    $old['course']     ?: null,
                    $hash,
                ]);
                flash('auth_success', 'Registration successful! Please log in.');
                header('Location: ' . BASE_URL . '/task1/login.php');
                exit;
            }
        } catch (PDOException $e) {
            $errors[] = 'Database error: ' . htmlspecialchars($e->getMessage());
        }
    }
}

$pageTitle  = 'Student Registration — Task 1';
$bodyClass  = 'task1';
$loginUrl   = BASE_URL . '/task1/login.php';
require $root . '/includes/header.php';
?>

<div class="auth-wrapper">
    <div class="auth-card">
        <div class="card">
            <div class="card-title">Student Registration</div>
            <div class="card-subtitle">Task 1 &mdash; Student Portal &mdash; Create your account</div>

            <?php if ($errors): ?>
                <div class="alert alert-error">
                    <?= implode('<br>', $errors) ?>
                </div>
            <?php endif; ?>

            <form method="POST" novalidate>
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name"
                           value="<?= htmlspecialchars($old['name'] ?? '') ?>"
                           placeholder="e.g. Jane Doe" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="student_id">Student ID <span class="text-muted">(optional)</span></label>
                        <input type="text" id="student_id" name="student_id"
                               value="<?= htmlspecialchars($old['student_id'] ?? '') ?>"
                               placeholder="e.g. STD/2024/001">
                    </div>
                    <div class="form-group">
                        <label for="course">Course <span class="text-muted">(optional)</span></label>
                        <input type="text" id="course" name="course"
                               value="<?= htmlspecialchars($old['course'] ?? '') ?>"
                               placeholder="e.g. BSc. IT">
                    </div>
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email"
                           value="<?= htmlspecialchars($old['email'] ?? '') ?>"
                           placeholder="student@university.ac.ke" required>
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

                <button type="submit" class="btn btn-primary">Create Account</button>
            </form>

            <p class="auth-footer">
                Already have an account? <a href="<?= BASE_URL ?>/task1/login.php">Login here</a>
            </p>
        </div>
    </div>
</div>

<?php require $root . '/includes/footer.php'; ?>
