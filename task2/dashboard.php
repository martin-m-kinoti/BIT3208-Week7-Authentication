<?php
$root = dirname(__DIR__);
require_once $root . '/includes/config.php';
require_once $root . '/includes/db.php';
require_once $root . '/includes/auth.php';

requireLogin('t2', BASE_URL . '/task2/login.php');
$user = getUser('t2');

// Fetch current record
try {
    $stmt = db()->prepare('SELECT * FROM employees WHERE id = ? LIMIT 1');
    $stmt->execute([$user['id']]);
    $emp = $stmt->fetch() ?: $user;
} catch (PDOException $e) {
    $emp = $user;
}

// Protected: all employees listing (requires session)
try {
    $allEmp = db()->query(
        'SELECT id, name, department, position, created_at FROM employees ORDER BY name'
    )->fetchAll();
    $totalEmp = count($allEmp);
} catch (PDOException $e) {
    $allEmp   = [];
    $totalEmp = 0;
}

// Count departments
$depts = [];
foreach ($allEmp as $e) {
    $depts[$e['department']] = true;
}
$totalDepts = count($depts);

$pageTitle = 'Dashboard — Employee Portal';
$bodyClass = 'task2';
$navUser   = $emp['name'];
$logoutUrl = BASE_URL . '/task2/logout.php';
require $root . '/includes/header.php';
?>

<div class="container">

    <div class="dashboard-header">
        <h2>Hello, <?= htmlspecialchars($emp['name']) ?>!</h2>
        <p>Employee Portal &mdash; Task 2 &mdash; <?= htmlspecialchars($emp['department']) ?>
            <?= $emp['position'] ? '&mdash; ' . htmlspecialchars($emp['position']) : '' ?>
        </p>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-value"><?= htmlspecialchars($emp['department']) ?></div>
            <div class="stat-label">Department</div>
        </div>
        <div class="stat-card">
            <div class="stat-value"><?= htmlspecialchars($emp['position'] ?? '—') ?></div>
            <div class="stat-label">Position</div>
        </div>
        <div class="stat-card">
            <div class="stat-value"><?= (int)$totalEmp ?></div>
            <div class="stat-label">Total Employees</div>
        </div>
        <div class="stat-card">
            <div class="stat-value"><?= (int)$totalDepts ?></div>
            <div class="stat-label">Departments</div>
        </div>
    </div>

    <h3 class="section-title">My Profile</h3>
    <div class="profile-grid" style="margin-bottom:1.5rem;">
        <div class="profile-field">
            <div class="field-label">Full Name</div>
            <div class="field-value"><?= htmlspecialchars($emp['name']) ?></div>
        </div>
        <div class="profile-field">
            <div class="field-label">Email</div>
            <div class="field-value"><?= htmlspecialchars($emp['email']) ?></div>
        </div>
        <div class="profile-field">
            <div class="field-label">Department</div>
            <div class="field-value"><?= htmlspecialchars($emp['department']) ?></div>
        </div>
        <div class="profile-field">
            <div class="field-label">Position</div>
            <div class="field-value"><?= htmlspecialchars($emp['position'] ?? 'Not set') ?></div>
        </div>
        <div class="profile-field">
            <div class="field-label">Joined</div>
            <div class="field-value"><?= date('d M Y', strtotime($emp['created_at'])) ?></div>
        </div>
    </div>

    <!-- Protected Page: Employee Directory -->
    <h3 class="section-title">Employee Directory <small style="font-weight:400;color:#64748b;">(Protected &mdash; login required)</small></h3>

    <?php if (empty($allEmp)): ?>
        <div class="alert alert-info">No employees registered yet.</div>
    <?php else: ?>
        <div class="table-wrapper">
            <div class="table-header">All Employees &mdash; <?= $totalEmp ?> record(s)</div>
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Department</th>
                        <th>Position</th>
                        <th>Joined</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($allEmp as $i => $e): ?>
                        <tr <?= $e['id'] === $emp['id'] ? 'style="background:#f0fdf4;"' : '' ?>>
                            <td><?= $i + 1 ?></td>
                            <td>
                                <?= htmlspecialchars($e['name']) ?>
                                <?php if ($e['id'] === $emp['id']): ?>
                                    <span class="badge badge-student" style="margin-left:.4rem;">You</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($e['department']) ?></td>
                            <td><?= htmlspecialchars($e['position'] ?? '—') ?></td>
                            <td><?= date('d M Y', strtotime($e['created_at'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <div class="text-center mt-2">
        <a href="<?= BASE_URL ?>/task2/logout.php" class="btn btn-danger">Logout</a>
    </div>

</div>

<?php require $root . '/includes/footer.php'; ?>
