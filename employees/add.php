<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

$page_title  = 'Register Employee';
$active      = 'employees';
$errors      = [];
$departments = ['Information Technology','Finance','Human Resources','Marketing','Operations','Sales','Customer Service','Legal','Administration','Other'];
$data = ['emp_id'=>'','first_name'=>'','last_name'=>'','email'=>'','phone'=>'','department'=>'','position'=>'','salary'=>''];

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

    // Server-side validation (Bonus Feature)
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
        $ck = $conn->prepare('SELECT id FROM employees WHERE emp_id = ?');
        $ck->bind_param('s', $data['emp_id']);
        $ck->execute();
        if ($ck->get_result()->num_rows > 0) $errors[] = 'Employee ID already exists. Choose a unique ID.';
        $ck->close();
    }

    if (empty($errors)) {
        $salary = $data['salary'] !== '' ? (float)$data['salary'] : null;
        $stmt = $conn->prepare(
            'INSERT INTO employees (emp_id, first_name, last_name, email, phone, department, position, salary)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->bind_param('sssssssd',
            $data['emp_id'], $data['first_name'], $data['last_name'],
            $data['email'], $data['phone'], $data['department'], $data['position'], $salary
        );
        if ($stmt->execute()) {
            setFlash('success', 'Employee "' . $data['first_name'] . ' ' . $data['last_name'] . '" registered successfully!');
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
        <h2 class="fw-bold mb-1"><i class="fas fa-user-plus me-2" style="color:#6f42c1"></i>Register Employee</h2>
        <p class="text-muted mb-0"><a href="<?= BASE_URL ?>/employees/index.php">Employees</a> / Register New Employee</p>
    </div>
    <a href="<?= BASE_URL ?>/employees/index.php" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i>Back to Records
    </a>
</div>

<?php if ($errors): ?>
<div class="alert alert-danger">
    <i class="fas fa-exclamation-triangle me-2"></i><strong>Please fix the following errors:</strong>
    <ul class="mb-0 mt-2 ps-3">
        <?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

<div class="card">
    <div class="card-header text-white" style="background:#6f42c1">
        <i class="fas fa-id-card me-2"></i>Employee Information
    </div>
    <div class="card-body p-4">
        <form method="POST" class="needs-validation" novalidate>

            <h6 class="text-muted text-uppercase small fw-bold mb-3 border-bottom pb-2">Personal Details</h6>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Employee ID <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="emp_id"
                           value="<?= htmlspecialchars($data['emp_id']) ?>"
                           placeholder="e.g. EMP001" maxlength="20" required>
                    <div class="form-text">Unique identifier for this employee.</div>
                    <div class="invalid-feedback">Employee ID is required.</div>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">First Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="first_name"
                           value="<?= htmlspecialchars($data['first_name']) ?>"
                           placeholder="First name" maxlength="50" required>
                    <div class="invalid-feedback">First name is required.</div>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Last Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="last_name"
                           value="<?= htmlspecialchars($data['last_name']) ?>"
                           placeholder="Last name" maxlength="50" required>
                    <div class="invalid-feedback">Last name is required.</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Email Address <span class="text-danger">*</span></label>
                    <input type="email" class="form-control" name="email"
                           value="<?= htmlspecialchars($data['email']) ?>"
                           placeholder="employee@company.co.ke" required>
                    <div class="invalid-feedback">A valid email address is required.</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Phone Number</label>
                    <input type="tel" class="form-control" name="phone"
                           value="<?= htmlspecialchars($data['phone']) ?>"
                           placeholder="+254 700 000 000" maxlength="20">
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
                           value="<?= htmlspecialchars($data['position']) ?>"
                           placeholder="e.g. Software Engineer" maxlength="100" required>
                    <div class="invalid-feedback">Position is required.</div>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Monthly Salary (KES)</label>
                    <input type="number" class="form-control" name="salary"
                           value="<?= htmlspecialchars($data['salary']) ?>"
                           placeholder="0.00" min="0" step="0.01">
                    <div class="invalid-feedback">Enter a valid salary amount.</div>
                </div>
            </div>

            <hr class="my-4">
            <div class="d-flex gap-2">
                <button type="submit" class="btn text-white px-4" style="background:#6f42c1">
                    <i class="fas fa-save me-2"></i>Register Employee
                </button>
                <a href="<?= BASE_URL ?>/employees/index.php" class="btn btn-outline-secondary">
                    <i class="fas fa-times me-2"></i>Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
