<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

$page_title = 'Edit Student';
$active     = 'students';

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: ' . BASE_URL . '/students/index.php'); exit; }

// Load existing record
$stmt = $conn->prepare('SELECT * FROM students WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$student) {
    setFlash('danger', 'Student record not found.');
    header('Location: ' . BASE_URL . '/students/index.php');
    exit;
}

$errors = [];
$data   = $student;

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

    if ($data['student_id'] === '')  $errors[] = 'Student ID is required.';
    if ($data['first_name'] === '')  $errors[] = 'First name is required.';
    if ($data['last_name']  === '')  $errors[] = 'Last name is required.';
    if ($data['email']      === '')  $errors[] = 'Email address is required.';
    elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
    if ($data['course']     === '')  $errors[] = 'Course is required.';
    if ($data['year_of_study'] < 1 || $data['year_of_study'] > 6) $errors[] = 'Year of study must be 1–6.';

    if (empty($errors)) {
        $ck = $conn->prepare('SELECT id FROM students WHERE student_id = ? AND id != ?');
        $ck->bind_param('si', $data['student_id'], $id);
        $ck->execute();
        if ($ck->get_result()->num_rows > 0) $errors[] = 'Another student already uses that Student ID.';
        $ck->close();
    }

    if (empty($errors)) {
        $stmt = $conn->prepare(
            'UPDATE students
             SET student_id=?, first_name=?, last_name=?, email=?, phone=?, course=?, year_of_study=?
             WHERE id=?'
        );
        $stmt->bind_param('ssssssii',
            $data['student_id'], $data['first_name'], $data['last_name'],
            $data['email'], $data['phone'], $data['course'], $data['year_of_study'], $id
        );
        if ($stmt->execute()) {
            setFlash('success', 'Student record updated successfully!');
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
        <h2 class="fw-bold mb-1"><i class="fas fa-user-edit me-2 text-warning"></i>Edit Student</h2>
        <p class="text-muted mb-0">
            <a href="<?= BASE_URL ?>/students/index.php">Students</a> / Editing:
            <strong><?= htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) ?></strong>
        </p>
    </div>
    <a href="<?= BASE_URL ?>/students/index.php" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i>Back to List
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
        <i class="fas fa-user-graduate me-2"></i>
        Editing: <?= htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) ?>
    </div>
    <div class="card-body p-4">
        <form method="POST" class="needs-validation" novalidate>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Student ID <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="student_id"
                           value="<?= htmlspecialchars($data['student_id']) ?>"
                           maxlength="20" required>
                    <div class="invalid-feedback">Student ID is required.</div>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">First Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="first_name"
                           value="<?= htmlspecialchars($data['first_name']) ?>"
                           maxlength="50" required>
                    <div class="invalid-feedback">First name is required.</div>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Last Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="last_name"
                           value="<?= htmlspecialchars($data['last_name']) ?>"
                           maxlength="50" required>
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
                           value="<?= htmlspecialchars($data['phone'] ?? '') ?>"
                           maxlength="20">
                </div>
                <div class="col-md-8">
                    <label class="form-label fw-semibold">Course / Programme <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="course"
                           value="<?= htmlspecialchars($data['course']) ?>"
                           maxlength="150" required>
                    <div class="invalid-feedback">Course is required.</div>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Year of Study <span class="text-danger">*</span></label>
                    <select class="form-select" name="year_of_study" required>
                        <?php for ($y = 1; $y <= 6; $y++): ?>
                        <option value="<?= $y ?>" <?= (int)$data['year_of_study'] === $y ? 'selected' : '' ?>>Year <?= $y ?></option>
                        <?php endfor; ?>
                    </select>
                    <div class="invalid-feedback">Please select year of study.</div>
                </div>
            </div>
            <hr class="my-4">
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-warning px-4">
                    <i class="fas fa-save me-2"></i>Update Student
                </button>
                <a href="<?= BASE_URL ?>/students/index.php" class="btn btn-outline-secondary">
                    <i class="fas fa-times me-2"></i>Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
