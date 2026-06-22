<?php
$root = dirname(__DIR__);
require_once $root . '/includes/config.php';
require_once $root . '/includes/db.php';
require_once $root . '/includes/auth.php';

requireLogin('t3', BASE_URL . '/task3/login.php');
$user = getUser('t3');
$role = $user['role'];

// Refresh from DB
try {
    $stmt = db()->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
    $stmt->execute([$user['id']]);
    $usr = $stmt->fetch() ?: $user;
    $role = $usr['role'];
} catch (PDOException $e) {
    $usr = $user;
}

// Role-specific data
$stats = [];
$allUsers = [];

if ($role === 'admin') {
    // Admin sees ALL users
    try {
        $allUsers = db()->query(
            'SELECT id, name, email, role, created_at FROM users ORDER BY role, name'
        )->fetchAll();
        $counts = ['student' => 0, 'lecturer' => 0, 'admin' => 0];
        foreach ($allUsers as $u) $counts[$u['role']]++;
        $stats = $counts;
    } catch (PDOException $e) { /* skip */ }
} elseif ($role === 'lecturer') {
    // Lecturer sees student count
    try {
        $stats['students']  = db()->query("SELECT COUNT(*) FROM users WHERE role='student'")->fetchColumn();
        $stats['lecturers'] = db()->query("SELECT COUNT(*) FROM users WHERE role='lecturer'")->fetchColumn();
    } catch (PDOException $e) { /* skip */ }
} else {
    // Student: just their own info
    try {
        $stats['total'] = db()->query('SELECT COUNT(*) FROM users')->fetchColumn();
    } catch (PDOException $e) { /* skip */ }
}

$roleBadge = [
    'student'  => '<span class="badge badge-student">Student</span>',
    'lecturer' => '<span class="badge badge-lecturer">Lecturer</span>',
    'admin'    => '<span class="badge badge-admin">Admin</span>',
];

$roleClass = 'role-' . $role;

$pageTitle = ucfirst($role) . ' Dashboard — Task 3';
$bodyClass = 'task3 ' . $roleClass;
$navUser   = $usr['name'];
$logoutUrl = BASE_URL . '/task3/logout.php';
require $root . '/includes/header.php';
?>

<div class="container">

    <!-- Dashboard Header -->
    <div class="dashboard-header">
        <h2>
            <?= htmlspecialchars($usr['name']) ?>
            <?= $roleBadge[$role] ?? '' ?>
        </h2>
        <p>Task 3 &mdash; Multi-User Auth &mdash;
            <?php if ($role === 'admin'): ?>System Administration Panel
            <?php elseif ($role === 'lecturer'): ?>Lecturer Portal
            <?php else: ?>Student Portal
            <?php endif; ?>
        </p>
    </div>

    <!-- ===== ADMIN DASHBOARD ===== -->
    <?php if ($role === 'admin'): ?>

        <div class="alert alert-warning">
            You have <strong>Administrator</strong> access. You can view and manage all users.
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-value"><?= (int)($stats['student'] ?? 0) ?></div>
                <div class="stat-label">Students</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?= (int)($stats['lecturer'] ?? 0) ?></div>
                <div class="stat-label">Lecturers</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?= (int)($stats['admin'] ?? 0) ?></div>
                <div class="stat-label">Admins</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?= count($allUsers) ?></div>
                <div class="stat-label">Total Users</div>
            </div>
        </div>

        <h3 class="section-title">User Management <small style="font-weight:400;color:#64748b;">(Admin Only — Access Restricted)</small></h3>

        <?php if (empty($allUsers)): ?>
            <div class="alert alert-info">No users found.</div>
        <?php else: ?>
            <div class="table-wrapper">
                <div class="table-header">All Registered Users</div>
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Registered</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($allUsers as $i => $u): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td>
                                    <?= htmlspecialchars($u['name']) ?>
                                    <?php if ($u['id'] === $usr['id']): ?>
                                        <span class="badge badge-admin" style="margin-left:.4rem;">You</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($u['email']) ?></td>
                                <td><?= $roleBadge[$u['role']] ?? $u['role'] ?></td>
                                <td><?= date('d M Y', strtotime($u['created_at'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>

    <!-- ===== LECTURER DASHBOARD ===== -->
    <?php elseif ($role === 'lecturer'): ?>

        <div class="alert alert-warning">
            You are logged in as a <strong>Lecturer</strong>. Students and Admin pages are restricted from your view.
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-value"><?= (int)($stats['students'] ?? 0) ?></div>
                <div class="stat-label">Total Students</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?= (int)($stats['lecturers'] ?? 0) ?></div>
                <div class="stat-label">Total Lecturers</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?= date('D, d M Y') ?></div>
                <div class="stat-label">Today</div>
            </div>
        </div>

        <h3 class="section-title">My Profile</h3>
        <div class="profile-grid" style="margin-bottom:1.5rem;">
            <div class="profile-field">
                <div class="field-label">Full Name</div>
                <div class="field-value"><?= htmlspecialchars($usr['name']) ?></div>
            </div>
            <div class="profile-field">
                <div class="field-label">Email</div>
                <div class="field-value"><?= htmlspecialchars($usr['email']) ?></div>
            </div>
            <div class="profile-field">
                <div class="field-label">Role</div>
                <div class="field-value"><?= $roleBadge['lecturer'] ?></div>
            </div>
            <div class="profile-field">
                <div class="field-label">Joined</div>
                <div class="field-value"><?= date('d M Y', strtotime($usr['created_at'])) ?></div>
            </div>
        </div>

        <h3 class="section-title">My Classes</h3>
        <div class="card" style="margin-bottom:1.5rem;">
            <table>
                <thead>
                    <tr><th>#</th><th>Course Code</th><th>Course Name</th><th>Students</th><th>Status</th></tr>
                </thead>
                <tbody>
                    <tr><td>1</td><td>BIT3208</td><td>Web Application Security</td><td>32</td><td><span class="badge badge-student">Active</span></td></tr>
                    <tr><td>2</td><td>BIT3101</td><td>Database Systems</td><td>45</td><td><span class="badge badge-student">Active</span></td></tr>
                    <tr><td>3</td><td>BIT4001</td><td>Advanced Programming</td><td>28</td><td><span class="badge badge-lecturer">Upcoming</span></td></tr>
                </tbody>
            </table>
        </div>

    <!-- ===== STUDENT DASHBOARD ===== -->
    <?php else: ?>

        <div class="alert alert-info">
            You are logged in as a <strong>Student</strong>. Some areas require Lecturer or Admin access.
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-value">3</div>
                <div class="stat-label">Enrolled Courses</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?= date('Y') ?></div>
                <div class="stat-label">Academic Year</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?= (int)($stats['total'] ?? 0) ?></div>
                <div class="stat-label">Total Users</div>
            </div>
        </div>

        <h3 class="section-title">My Profile</h3>
        <div class="profile-grid" style="margin-bottom:1.5rem;">
            <div class="profile-field">
                <div class="field-label">Full Name</div>
                <div class="field-value"><?= htmlspecialchars($usr['name']) ?></div>
            </div>
            <div class="profile-field">
                <div class="field-label">Email</div>
                <div class="field-value"><?= htmlspecialchars($usr['email']) ?></div>
            </div>
            <div class="profile-field">
                <div class="field-label">Role</div>
                <div class="field-value"><?= $roleBadge['student'] ?></div>
            </div>
            <div class="profile-field">
                <div class="field-label">Joined</div>
                <div class="field-value"><?= date('d M Y', strtotime($usr['created_at'])) ?></div>
            </div>
        </div>

        <h3 class="section-title">My Courses</h3>
        <div class="card" style="margin-bottom:1.5rem;">
            <table>
                <thead>
                    <tr><th>#</th><th>Course Code</th><th>Course Name</th><th>Lecturer</th><th>Status</th></tr>
                </thead>
                <tbody>
                    <tr><td>1</td><td>BIT3208</td><td>Web Application Security</td><td>Dr. Ochieng</td><td><span class="badge badge-student">Enrolled</span></td></tr>
                    <tr><td>2</td><td>BIT3101</td><td>Database Systems</td><td>Ms. Njeri</td><td><span class="badge badge-student">Enrolled</span></td></tr>
                    <tr><td>3</td><td>BIT4001</td><td>Advanced Programming</td><td>Mr. Kimani</td><td><span class="badge badge-lecturer">Upcoming</span></td></tr>
                </tbody>
            </table>
        </div>

        <div class="alert alert-warning">
            <strong>Access Restriction:</strong> The User Management section is restricted to Administrators only. Contact your admin for account changes.
        </div>

    <?php endif; ?>

    <div class="text-center mt-2" style="margin-top:1.5rem;">
        <a href="<?= BASE_URL ?>/task3/logout.php" class="btn btn-danger">Logout</a>
    </div>

</div>

<?php require $root . '/includes/footer.php'; ?>
