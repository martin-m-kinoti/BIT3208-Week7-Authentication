<?php
$root = dirname(__DIR__);
require_once $root . '/includes/config.php';
require_once $root . '/includes/db.php';
require_once $root . '/includes/auth.php';

requireLogin('t1', BASE_URL . '/task1/login.php');
$user = getUser('t1');

// Fetch latest data from DB
try {
    $stmt = db()->prepare('SELECT * FROM students WHERE id = ? LIMIT 1');
    $stmt->execute([$user['id']]);
    $student = $stmt->fetch() ?: $user;
} catch (PDOException $e) {
    $student = $user;
}

// Total students count
try {
    $count = db()->query('SELECT COUNT(*) FROM students')->fetchColumn();
} catch (PDOException $e) {
    $count = '—';
}

$pageTitle = 'Dashboard — Student Portal';
$bodyClass = 'task1';
$navUser   = $student['name'];
$logoutUrl = BASE_URL . '/task1/logout.php';
require $root . '/includes/header.php';
?>

<div class="container">

    <div class="dashboard-header">
        <h2>Welcome back, <?= htmlspecialchars($student['name']) ?>!</h2>
        <p>Student Portal &mdash; Task 1 &mdash; You are logged in.</p>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-value"><?= htmlspecialchars($student['student_id'] ?? '—') ?></div>
            <div class="stat-label">Student ID</div>
        </div>
        <div class="stat-card">
            <div class="stat-value"><?= htmlspecialchars($student['course'] ?? '—') ?></div>
            <div class="stat-label">Enrolled Course</div>
        </div>
        <div class="stat-card">
            <div class="stat-value"><?= (int)$count ?></div>
            <div class="stat-label">Registered Students</div>
        </div>
        <div class="stat-card">
            <div class="stat-value"><?= date('d M Y', strtotime($student['created_at'])) ?></div>
            <div class="stat-label">Account Created</div>
        </div>
    </div>

    <h3 class="section-title">My Profile</h3>
    <div class="profile-grid">
        <div class="profile-field">
            <div class="field-label">Full Name</div>
            <div class="field-value"><?= htmlspecialchars($student['name']) ?></div>
        </div>
        <div class="profile-field">
            <div class="field-label">Email Address</div>
            <div class="field-value"><?= htmlspecialchars($student['email']) ?></div>
        </div>
        <div class="profile-field">
            <div class="field-label">Student ID</div>
            <div class="field-value"><?= htmlspecialchars($student['student_id'] ?? 'Not set') ?></div>
        </div>
        <div class="profile-field">
            <div class="field-label">Course</div>
            <div class="field-value"><?= htmlspecialchars($student['course'] ?? 'Not set') ?></div>
        </div>
    </div>

    <h3 class="section-title">My Courses</h3>
    <div class="card" style="margin-bottom:1.5rem;">
        <div class="alert alert-info" style="margin:0;">
            Course enrolment data will appear here. This area is only visible to authenticated students.
        </div>
        <table style="margin-top:1rem;">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Course Code</th>
                    <th>Course Name</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>BIT3208</td>
                    <td>Web Application Security</td>
                    <td><span class="badge badge-student">Enrolled</span></td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>BIT3101</td>
                    <td>Database Systems</td>
                    <td><span class="badge badge-student">Enrolled</span></td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="text-center mt-2">
        <a href="<?= BASE_URL ?>/task1/logout.php" class="btn btn-danger">Logout</a>
    </div>

</div>

<?php require $root . '/includes/footer.php'; ?>
