<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

$page_title = 'Dashboard';
$active     = 'dashboard';

// Stat counts
$student_count  = (int) $conn->query('SELECT COUNT(*) FROM students')->fetch_row()[0];
$book_count     = (int) $conn->query('SELECT COUNT(*) FROM books')->fetch_row()[0];
$employee_count = (int) $conn->query('SELECT COUNT(*) FROM employees')->fetch_row()[0];

require_once __DIR__ . '/includes/header.php';
?>

<div class="row mb-4">
    <div class="col-12">
        <h2 class="fw-bold mb-1"><i class="fas fa-tachometer-alt me-2 text-primary"></i>Dashboard</h2>
        <p class="text-muted mb-0">Welcome back, <strong><?= htmlspecialchars(getCurrentUser()) ?></strong>! Here is a live overview of all systems.</p>
    </div>
</div>

<!-- Stat cards -->
<div class="row g-4 mb-5">
    <div class="col-sm-6 col-lg-4">
        <a href="<?= BASE_URL ?>/students/index.php" class="text-decoration-none dashboard-card d-block">
            <div class="card border-0 h-100" style="background:linear-gradient(135deg,#0d6efd,#0a58ca)">
                <div class="card-body text-white p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-white-50 mb-1 small fw-semibold text-uppercase ls-wide">Total Students</p>
                            <div class="stat-number"><?= $student_count ?></div>
                        </div>
                        <div class="card-icon"><i class="fas fa-user-graduate"></i></div>
                    </div>
                    <div class="mt-3">
                        <span class="badge bg-white bg-opacity-25 fw-normal">Manage Students <i class="fas fa-arrow-right ms-1"></i></span>
                    </div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-sm-6 col-lg-4">
        <a href="<?= BASE_URL ?>/library/index.php" class="text-decoration-none dashboard-card d-block">
            <div class="card border-0 h-100" style="background:linear-gradient(135deg,#198754,#146c43)">
                <div class="card-body text-white p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-white-50 mb-1 small fw-semibold text-uppercase">Total Books</p>
                            <div class="stat-number"><?= $book_count ?></div>
                        </div>
                        <div class="card-icon"><i class="fas fa-book"></i></div>
                    </div>
                    <div class="mt-3">
                        <span class="badge bg-white bg-opacity-25 fw-normal">Manage Library <i class="fas fa-arrow-right ms-1"></i></span>
                    </div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-sm-6 col-lg-4">
        <a href="<?= BASE_URL ?>/employees/index.php" class="text-decoration-none dashboard-card d-block">
            <div class="card border-0 h-100" style="background:linear-gradient(135deg,#6f42c1,#59359a)">
                <div class="card-body text-white p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-white-50 mb-1 small fw-semibold text-uppercase">Total Employees</p>
                            <div class="stat-number"><?= $employee_count ?></div>
                        </div>
                        <div class="card-icon"><i class="fas fa-users"></i></div>
                    </div>
                    <div class="mt-3">
                        <span class="badge bg-white bg-opacity-25 fw-normal">Manage Employees <i class="fas fa-arrow-right ms-1"></i></span>
                    </div>
                </div>
            </div>
        </a>
    </div>
</div>

<!-- Recent records -->
<div class="row g-4">
    <!-- Recent Students -->
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <span><i class="fas fa-user-graduate me-2"></i>Recent Students</span>
                <a href="<?= BASE_URL ?>/students/index.php" class="btn btn-sm btn-light btn-outline-light text-white">View All</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr><th>ID</th><th>Name</th><th>Course</th><th>Year</th></tr>
                        </thead>
                        <tbody>
                        <?php
                        $rows = $conn->query('SELECT student_id, first_name, last_name, course, year_of_study FROM students ORDER BY id DESC LIMIT 5');
                        if ($rows && $rows->num_rows):
                            while ($r = $rows->fetch_assoc()): ?>
                        <tr>
                            <td><span class="badge bg-primary"><?= htmlspecialchars($r['student_id']) ?></span></td>
                            <td><?= htmlspecialchars($r['first_name'] . ' ' . $r['last_name']) ?></td>
                            <td class="text-truncate" style="max-width:130px"><?= htmlspecialchars($r['course']) ?></td>
                            <td><span class="badge bg-info text-dark">Yr <?= $r['year_of_study'] ?></span></td>
                        </tr>
                        <?php endwhile; else: ?>
                        <tr><td colspan="4" class="empty-state py-3"><i class="fas fa-inbox d-block"></i>No students yet</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Books -->
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                <span><i class="fas fa-book me-2"></i>Recent Books</span>
                <a href="<?= BASE_URL ?>/library/index.php" class="btn btn-sm btn-outline-light text-white">View All</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr><th>ID</th><th>Title</th><th>Author</th><th>Category</th></tr>
                        </thead>
                        <tbody>
                        <?php
                        $rows = $conn->query('SELECT book_id, title, author, category FROM books ORDER BY id DESC LIMIT 5');
                        if ($rows && $rows->num_rows):
                            while ($r = $rows->fetch_assoc()): ?>
                        <tr>
                            <td><span class="badge bg-success"><?= htmlspecialchars($r['book_id']) ?></span></td>
                            <td class="text-truncate" style="max-width:130px"><?= htmlspecialchars($r['title']) ?></td>
                            <td><?= htmlspecialchars($r['author']) ?></td>
                            <td><span class="badge bg-secondary"><?= htmlspecialchars($r['category']) ?></span></td>
                        </tr>
                        <?php endwhile; else: ?>
                        <tr><td colspan="4" class="empty-state py-3"><i class="fas fa-book-open d-block"></i>No books yet</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Employees -->
    <div class="col-12">
        <div class="card">
            <div class="card-header text-white d-flex justify-content-between align-items-center" style="background:#6f42c1">
                <span><i class="fas fa-users me-2"></i>Recent Employees</span>
                <a href="<?= BASE_URL ?>/employees/index.php" class="btn btn-sm btn-outline-light text-white">View All</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr><th>ID</th><th>Name</th><th>Department</th><th>Position</th><th>Email</th></tr>
                        </thead>
                        <tbody>
                        <?php
                        $rows = $conn->query('SELECT emp_id, first_name, last_name, department, position, email FROM employees ORDER BY id DESC LIMIT 5');
                        if ($rows && $rows->num_rows):
                            while ($r = $rows->fetch_assoc()): ?>
                        <tr>
                            <td><span class="badge" style="background:#6f42c1"><?= htmlspecialchars($r['emp_id']) ?></span></td>
                            <td class="fw-semibold"><?= htmlspecialchars($r['first_name'] . ' ' . $r['last_name']) ?></td>
                            <td><?= htmlspecialchars($r['department']) ?></td>
                            <td><?= htmlspecialchars($r['position']) ?></td>
                            <td><?= htmlspecialchars($r['email']) ?></td>
                        </tr>
                        <?php endwhile; else: ?>
                        <tr><td colspan="5" class="empty-state py-3"><i class="fas fa-users d-block"></i>No employees yet</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
