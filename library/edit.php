<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

$page_title = 'Edit Book';
$active     = 'library';
$categories = ['Fiction','Non-Fiction','Science','History','Technology','Arts','Other'];

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: ' . BASE_URL . '/library/index.php'); exit; }

$stmt = $conn->prepare('SELECT * FROM books WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$book = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$book) {
    setFlash('danger', 'Book not found.');
    header('Location: ' . BASE_URL . '/library/index.php');
    exit;
}

$errors = [];
$data   = $book;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'book_id'  => trim($_POST['book_id']   ?? ''),
        'title'    => trim($_POST['title']     ?? ''),
        'author'   => trim($_POST['author']    ?? ''),
        'category' => trim($_POST['category']  ?? ''),
    ];

    if ($data['book_id'] === '')   $errors[] = 'Book ID is required.';
    if ($data['title']   === '')   $errors[] = 'Book title is required.';
    if ($data['author']  === '')   $errors[] = 'Author name is required.';
    if (!in_array($data['category'], $categories, true)) $errors[] = 'Please select a valid category.';

    if (empty($errors)) {
        $ck = $conn->prepare('SELECT id FROM books WHERE book_id = ? AND id != ?');
        $ck->bind_param('si', $data['book_id'], $id);
        $ck->execute();
        if ($ck->get_result()->num_rows > 0) $errors[] = 'Another book already uses that Book ID.';
        $ck->close();
    }

    if (empty($errors)) {
        $stmt = $conn->prepare('UPDATE books SET book_id=?, title=?, author=?, category=? WHERE id=?');
        $stmt->bind_param('ssssi', $data['book_id'], $data['title'], $data['author'], $data['category'], $id);
        if ($stmt->execute()) {
            setFlash('success', 'Book "' . $data['title'] . '" updated successfully!');
            header('Location: ' . BASE_URL . '/library/index.php');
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
        <h2 class="fw-bold mb-1"><i class="fas fa-book me-2 text-warning"></i>Edit Book</h2>
        <p class="text-muted mb-0">
            <a href="<?= BASE_URL ?>/library/index.php">Library</a> / Editing:
            <strong><?= htmlspecialchars($book['title']) ?></strong>
        </p>
    </div>
    <a href="<?= BASE_URL ?>/library/index.php" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i>Back to Catalogue
    </a>
</div>

<?php if ($errors): ?>
<div class="alert alert-danger">
    <ul class="mb-0 ps-3"><?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul>
</div>
<?php endif; ?>

<div class="card">
    <div class="card-header bg-warning text-dark">
        <i class="fas fa-book me-2"></i>Editing: <?= htmlspecialchars($book['title']) ?>
    </div>
    <div class="card-body p-4">
        <form method="POST" class="needs-validation" novalidate>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Book ID <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="book_id"
                           value="<?= htmlspecialchars($data['book_id']) ?>" maxlength="20" required>
                    <div class="invalid-feedback">Book ID is required.</div>
                </div>
                <div class="col-md-8">
                    <label class="form-label fw-semibold">Book Title <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="title"
                           value="<?= htmlspecialchars($data['title']) ?>" maxlength="200" required>
                    <div class="invalid-feedback">Title is required.</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Author <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="author"
                           value="<?= htmlspecialchars($data['author']) ?>" maxlength="100" required>
                    <div class="invalid-feedback">Author name is required.</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Category <span class="text-danger">*</span></label>
                    <select class="form-select" name="category" required>
                        <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat ?>" <?= $data['category'] === $cat ? 'selected' : '' ?>><?= $cat ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback">Please select a category.</div>
                </div>
            </div>
            <hr class="my-4">
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-warning px-4">
                    <i class="fas fa-save me-2"></i>Update Book
                </button>
                <a href="<?= BASE_URL ?>/library/index.php" class="btn btn-outline-secondary">
                    <i class="fas fa-times me-2"></i>Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
