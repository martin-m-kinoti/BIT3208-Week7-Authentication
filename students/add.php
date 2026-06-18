<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

$page_title = 'Add Student';
$active     = 'students';
$errors     = [];
$data       = ['student_id'=>'','first_name'=>'','last_name'=>'','email'=>'','phone'=>'','course'=>'','year_of_study'=>''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'student_id'    => trim($_POST['student_id']    ?? ''),
        'first_name'    => trim($_POST['first_name']    ?? ''),
        'last_name'     => trim($_POST['last_name']     ?? ''),
        'email'         => trim($_POST['email']         ?? ''),
        'phone'         => trim($_POST['phone']         ?? ''),
        'course'        => trim($_POST['course']        ?? ''),
        'year_of_study' => (int)($_POST['year_of_study'] ?? 0),
    ];

    // Server-side validation
    if ($data['student_id'] === '')  $errors[] = 'Student ID is required.';
    if ($data['first_name'] === '')  $errors[] = 'First name is required.';
    if ($data['last_name']  === '')  $errors[] = 'Last name is required.';
    if ($data['email']      === '')  $errors[] = 'Email address is required.';
    elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
    if ($data['course']     === '')  $errors[] = 'Course is required.';
    if ($data['year_of_study'] < 1 || $data['year_of_study'] > 6) $errors[] = 'Year of study must be between 1 and 6.';

    if (empty($errors)) {
        $ck = $conn->prepare('SELECT id FROM students WHERE student_id = ?');
        $ck->bind_param('s', $data['student_id']);
        $ck->execute();
        if ($ck->get_result()->num_rows > 0) $errors[] = 'Student ID already exists. Choose a unique ID.';
        $ck->close();
    }

    if (empty($errors)) {
        $stmt = $conn->prepare(
            'INSERT INTO students (student_id, first_name, last_name, email, phone, course, year_of_study)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->bind_param('ssssssi',
            $data['student_id'], $data['first_name'], $data['last_name'],
            $data['email'], $data['phone'], $data['course'], $data['year_of_study']
        );
        if ($stmt->execute()) {
            setFlash('success', 'Student "' . $data['first_name'] . ' ' . $data['last_name'] . '" added successfully!');
            header('Location: ' . BASE_URL . '/students/index.php');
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
        <h2 class="fw-bold mb-1"><i class="fas fa-user-plus me-2 text-primary"></i>Add Student</h2>
        <p class="text-muted mb-0"><a href="<?= BASE_URL ?>/students/index.php">Students</a> / Add New Student</p>
    </div>
    <a href="<?= BASE_URL ?>/students/index.php" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i>Back to List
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
    <div class="card-header bg-primary text-white">
        <i class="fas fa-user-graduate me-2"></i>Student Information
    </div>
    <div class="card-body p-4">
        <form method="POST" class="needs-validation" novalidate>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Student ID <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="student_id"
                           value="<?= htmlspecialchars($data['student_id']) ?>"
                           placeholder="e.g. STU001" maxlength="20" required>
                    <div class="form-text">Unique identifier for the student.</div>
                    <div class="invalid-feedback">Student ID is required.</div>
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
                           placeholder="student@email.com" required>
                    <div class="invalid-feedback">A valid email address is required.</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Phone Number</label>
                    <input type="tel" class="form-control" name="phone"
                           value="<?= htmlspecialchars($data['phone']) ?>"
                           placeholder="+254 700 000 000" maxlength="20">
                </div>
                <div class="col-md-8">
                    <label class="form-label fw-semibold">Course / Programme <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="course"
                           value="<?= htmlspecialchars($data['course']) ?>"
                           placeholder="e.g. Bachelor of Science in Computer Science" maxlength="150" required>
                    <div class="invalid-feedback">Course name is required.</div>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Year of Study <span class="text-danger">*</span></label>
                    <select class="form-select" name="year_of_study" required>
                        <option value="">— Select year —</option>
                        <?php for ($y = 1; $y <= 6; $y++): ?>
                        <option value="<?= $y ?>" <?= (int)$data['year_of_study'] === $y ? 'selected' : '' ?>>Year <?= $y ?></option>
                        <?php endfor; ?>
                    </select>
                    <div class="invalid-feedback">Please select year of study.</div>
                </div>
            </div>
            <hr class="my-4">
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="fas fa-save me-2"></i>Save Student
                </button>
                <a href="<?= BASE_URL ?>/students/index.php" class="btn btn-outline-secondary">
                    <i class="fas fa-times me-2"></i>Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
