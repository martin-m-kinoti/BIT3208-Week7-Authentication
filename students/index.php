<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
$page_title = 'Student Management';
$active     = 'students';
require_once __DIR__ . '/../includes/header.php';

$result = $conn->query('SELECT * FROM students ORDER BY id DESC');
?>

<div class="page-header">
    <div>
        <h2 class="fw-bold mb-1"><i class="fas fa-user-graduate me-2 text-primary"></i>Student Management</h2>
        <p class="text-muted mb-0">Add, view, edit and delete student records</p>
    </div>
    <a href="<?= BASE_URL ?>/students/add.php" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Add Student
    </a>
</div>

<div class="card">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <span><i class="fas fa-list me-2"></i>All Students</span>
        <span class="badge bg-white text-primary"><?= $result ? $result->num_rows : 0 ?> records</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Student ID</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Course</th>
                        <th>Year</th>
                        <th>Enrolled</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php if ($result && $result->num_rows > 0):
                    $i = 1;
                    while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td class="text-muted small"><?= $i++ ?></td>
                    <td><span class="badge bg-primary"><?= htmlspecialchars($row['student_id']) ?></span></td>
                    <td class="fw-semibold"><?= htmlspecialchars($row['first_name']) ?></td>
                    <td class="fw-semibold"><?= htmlspecialchars($row['last_name']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td><?= htmlspecialchars($row['phone'] ?: '—') ?></td>
                    <td class="text-truncate" style="max-width:160px" title="<?= htmlspecialchars($row['course']) ?>"><?= htmlspecialchars($row['course']) ?></td>
                    <td><span class="badge bg-info text-dark">Year <?= (int)$row['year_of_study'] ?></span></td>
                    <td class="small text-muted"><?= date('d M Y', strtotime($row['created_at'])) ?></td>
                    <td class="action-btns">
                        <a href="<?= BASE_URL ?>/students/edit.php?id=<?= $row['id'] ?>"
                           class="btn btn-sm btn-warning" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="<?= BASE_URL ?>/students/delete.php?id=<?= $row['id'] ?>"
                           class="btn btn-sm btn-danger" title="Delete"
                           onclick="return confirm('Delete student <?= htmlspecialchars(addslashes($row['first_name'] . ' ' . $row['last_name'])) ?>?')">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endwhile; else: ?>
                <tr>
                    <td colspan="10">
                        <div class="empty-state">
                            <i class="fas fa-user-graduate"></i>
                            No students found. <a href="<?= BASE_URL ?>/students/add.php">Add the first student</a>.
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
