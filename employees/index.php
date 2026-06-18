<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
$page_title = 'Employee Records';
$active     = 'employees';
require_once __DIR__ . '/../includes/header.php';

// Search functionality (Bonus Feature)
$search = trim($_GET['search'] ?? '');

if ($search !== '') {
    $like = '%' . $search . '%';
    $stmt = $conn->prepare(
        'SELECT * FROM employees
         WHERE first_name LIKE ? OR last_name LIKE ? OR email LIKE ?
            OR department LIKE ? OR position LIKE ? OR emp_id LIKE ?
         ORDER BY id DESC'
    );
    $stmt->bind_param('ssssss', $like, $like, $like, $like, $like, $like);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query('SELECT * FROM employees ORDER BY id DESC');
}
?>

<div class="page-header">
    <div>
        <h2 class="fw-bold mb-1"><i class="fas fa-users me-2" style="color:#6f42c1"></i>Employee Records</h2>
        <p class="text-muted mb-0">Register, view, update and delete employee records</p>
    </div>
    <a href="<?= BASE_URL ?>/employees/add.php" class="btn text-white" style="background:#6f42c1">
        <i class="fas fa-user-plus me-2"></i>Register Employee
    </a>
</div>

<!-- Search bar (Bonus Feature) -->
<div class="card mb-3">
    <div class="card-body py-3">
        <form method="GET" class="d-flex gap-2 align-items-center flex-wrap">
            <div class="input-group search-box">
                <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                <input type="text" class="form-control" name="search"
                       value="<?= htmlspecialchars($search) ?>"
                       placeholder="Search by name, ID, department, position…">
            </div>
            <button type="submit" class="btn btn-outline-secondary">Search</button>
            <?php if ($search): ?>
            <a href="<?= BASE_URL ?>/employees/index.php" class="btn btn-outline-danger">
                <i class="fas fa-times me-1"></i>Clear
            </a>
            <?php endif; ?>
        </form>
        <?php if ($search): ?>
        <p class="text-muted small mt-2 mb-0">
            Showing results for "<strong><?= htmlspecialchars($search) ?></strong>" —
            <?= $result ? $result->num_rows : 0 ?> record(s) found.
        </p>
        <?php endif; ?>
    </div>
</div>

<div class="card">
    <div class="card-header text-white d-flex justify-content-between align-items-center" style="background:#6f42c1">
        <span><i class="fas fa-list me-2"></i>Employee List</span>
        <span class="badge bg-white" style="color:#6f42c1"><?= $result ? $result->num_rows : 0 ?> records</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Emp ID</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Department</th>
                        <th>Position</th>
                        <th>Salary (KES)</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php if ($result && $result->num_rows > 0):
                    $i = 1;
                    while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td class="text-muted small"><?= $i++ ?></td>
                    <td><span class="badge" style="background:#6f42c1"><?= htmlspecialchars($row['emp_id']) ?></span></td>
                    <td class="fw-semibold"><?= htmlspecialchars($row['first_name']) ?></td>
                    <td class="fw-semibold"><?= htmlspecialchars($row['last_name']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td><?= htmlspecialchars($row['phone'] ?: '—') ?></td>
                    <td><span class="badge bg-secondary"><?= htmlspecialchars($row['department']) ?></span></td>
                    <td><?= htmlspecialchars($row['position']) ?></td>
                    <td>
                        <?php if ($row['salary'] !== null): ?>
                            <span class="text-success fw-semibold"><?= number_format((float)$row['salary'], 2) ?></span>
                        <?php else: ?>
                            <span class="text-muted">—</span>
                        <?php endif; ?>
                    </td>
                    <td class="action-btns">
                        <a href="<?= BASE_URL ?>/employees/edit.php?id=<?= $row['id'] ?>"
                           class="btn btn-sm btn-warning" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="<?= BASE_URL ?>/employees/delete.php?id=<?= $row['id'] ?>"
                           class="btn btn-sm btn-danger" title="Delete"
                           onclick="return confirm('Delete employee <?= htmlspecialchars(addslashes($row['first_name'] . ' ' . $row['last_name'])) ?>?')">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endwhile; else: ?>
                <tr>
                    <td colspan="10">
                        <div class="empty-state">
                            <i class="fas fa-users"></i>
                            <?= $search ? 'No employees match your search.' : 'No employee records yet.' ?>
                            <?php if (!$search): ?>
                            <br><a href="<?= BASE_URL ?>/employees/add.php">Register the first employee</a>.
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
