<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

$page_title  = 'Edit Employee';
$active      = 'employees';
$departments = ['Information Technology','Finance','Human Resources','Marketing','Operations','Sales','Customer Service','Legal','Administration','Other'];

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: ' . BASE_URL . '/employees/index.php'); exit; }

$stmt = $conn->prepare('SELECT * FROM employees WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$employee = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$employee) {
    setFlash('danger', 'Employee record not found.');
    header('Location: ' . BASE_URL . '/employees/index.php');
    exit;
}

$errors = [];
$data   = $employee;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'emp_id'     => trim($_POST['emp_id']     ?? ''),
        'first_name' => trim($_POST['first_name'] ?? ''),
        'last_name'  => trim($_POST['last_name']  ?? ''),
        'email'      => trim($_POST['email']      ?? ''),
        'phone'      => trim($_POST['phone']      ?? ''),
        'department' => trim($_POST['department'] ?? ''),
        'position'   => trim($_POST['position']   ?? ''),
        'salary'     => trim($_POST['salary']     ?? ''),
    ];

    if ($data['emp_id']     === '') $errors[] = 'Employee ID is required.';
    if ($data['first_name'] === '') $errors[] = 'First name is required.';
    if ($data['last_name']  === '') $errors[] = 'Last name is required.';
    if ($data['email']      === '') $errors[] = 'Email address is required.';
    elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
    if ($data['department'] === '') $errors[] = 'Department is required.';
    if ($data['position']   === '') $errors[] = 'Position / job title is required.';
    if ($data['salary'] !== '' && (!is_numeric($data['salary']) || (float)$data['salary'] < 0)) {
        $errors[] = 'Salary must be a positive number.';
    }

    if (empty($errors)) {
        $ck = $conn->prepare('SELECT id FROM employees WHERE emp_id = ? AND id != ?');
        $ck->bind_param('si', $data['emp_id'], $id);
        $ck->execute();
        if ($ck->get_result()->num_rows > 0) $errors[] = 'Another employee already uses that Employee ID.';
        $ck->close();
    }

    if (empty($errors)) {
        $salary = $data['salary'] !== '' ? (float)$data['salary'] : null;
        $stmt = $conn->prepare(
            'UPDATE employees
             SET emp_id=?, first_name=?, last_name=?, email=?, phone=?, department=?, position=?, salary=?
             WHERE id=?'
        );
        $stmt->bind_param('sssssssdi',
            $data['emp_id'], $data['first_name'], $data['last_name'],
            $data['email'], $data['phone'], $data['department'], $data['position'], $salary, $id
        );
        if ($stmt->execute()) {
            setFlash('success', 'Employee record for "' . $data['first_name'] . ' ' . $data['last_name'] . '" updated successfully!');
            header('Location: ' . BASE_URL . '/employees/index.php');
            exit;
        } else {
            $errors[] = 'Database error. Please try again.';
        }
        $stmt->close();
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <div>
        <h2 class="fw-bold mb-1"><i class="fas fa-user-edit me-2 text-warning"></i>Edit Employee</h2>
        <p class="text-muted mb-0">
            <a href="<?= BASE_URL ?>/employees/index.php">Employees</a> / Updating:
            <strong><?= htmlspecialchars($employee['first_name'] . ' ' . $employee['last_name']) ?></strong>
        </p>
    </div>
    <a href="<?= BASE_URL ?>/employees/index.php" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i>Back to Records
    </a>
</div>

<?php if ($errors): ?>
<div class="alert alert-danger">
    <i class="fas fa-exclamation-triangle me-2"></i><strong>Please fix:</strong>
    <ul class="mb-0 mt-2 ps-3">
        <?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

<div class="card">
    <div class="card-header bg-warning text-dark">
        <i class="fas fa-id-card me-2"></i>
        Updating: <?= htmlspecialchars($employee['first_name'] . ' ' . $employee['last_name']) ?>
        <span class="badge bg-dark ms-2"><?= htmlspecialchars($employee['emp_id']) ?></span>
    </div>
    <div class="card-body p-4">
        <form method="POST" class="needs-validation" novalidate>

            <h6 class="text-muted text-uppercase small fw-bold mb-3 border-bottom pb-2">Personal Details</h6>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Employee ID <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="emp_id"
                           value="<?= htmlspecialchars($data['emp_id']) ?>" maxlength="20" required>
                    <div class="invalid-feedback">Employee ID is required.</div>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">First Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="first_name"
                           value="<?= htmlspecialchars($data['first_name']) ?>" maxlength="50" required>
                    <div class="invalid-feedback">First name is required.</div>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Last Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="last_name"
                           value="<?= htmlspecialchars($data['last_name']) ?>" maxlength="50" required>
                    <div class="invalid-feedback">Last name is required.</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Email Address <span class="text-danger">*</span></label>
                    <input type="email" class="form-control" name="email"
                           value="<?= htmlspecialchars($data['email']) ?>" required>
                    <div class="invalid-feedback">A valid email address is required.</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Phone Number</label>
                    <input type="tel" class="form-control" name="phone"
                           value="<?= htmlspecialchars($data['phone'] ?? '') ?>" maxlength="20">
                </div>
            </div>

            <h6 class="text-muted text-uppercase small fw-bold mt-4 mb-3 border-bottom pb-2">Job Details</h6>
            <div class="row g-3">
                <div class="col-md-5">
                    <label class="form-label fw-semibold">Department <span class="text-danger">*</span></label>
                    <select class="form-select" name="department" required>
                        <option value="">— Select department —</option>
                        <?php foreach ($departments as $dept): ?>
                        <option value="<?= $dept ?>" <?= $data['department'] === $dept ? 'selected' : '' ?>><?= $dept ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback">Please select a department.</div>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Position / Job Title <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="position"
                           value="<?= htmlspecialchars($data['position']) ?>" maxlength="100" required>
                    <div class="invalid-feedback">Position is required.</div>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Monthly Salary (KES)</label>
                    <input type="number" class="form-control" name="salary"
                           value="<?= htmlspecialchars($data['salary'] ?? '') ?>"
                           placeholder="0.00" min="0" step="0.01">
                </div>
            </div>

            <hr class="my-4">
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-warning px-4">
                    <i class="fas fa-save me-2"></i>Update Record
                </button>
                <a href="<?= BASE_URL ?>/employees/index.php" class="btn btn-outline-secondary">
                    <i class="fas fa-times me-2"></i>Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
