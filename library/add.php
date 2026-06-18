<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

$page_title = 'Add Book';
$active     = 'library';
$errors     = [];
$data       = ['book_id'=>'','title'=>'','author'=>'','category'=>''];
$categories = ['Fiction','Non-Fiction','Science','History','Technology','Arts','Other'];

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
        $ck = $conn->prepare('SELECT id FROM books WHERE book_id = ?');
        $ck->bind_param('s', $data['book_id']);
        $ck->execute();
        if ($ck->get_result()->num_rows > 0) $errors[] = 'Book ID already exists. Choose a unique ID.';
        $ck->close();
    }

    if (empty($errors)) {
        $stmt = $conn->prepare('INSERT INTO books (book_id, title, author, category) VALUES (?, ?, ?, ?)');
        $stmt->bind_param('ssss', $data['book_id'], $data['title'], $data['author'], $data['category']);
        if ($stmt->execute()) {
            setFlash('success', 'Book "' . $data['title'] . '" added to the catalogue!');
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
        <h2 class="fw-bold mb-1"><i class="fas fa-book-medical me-2 text-success"></i>Add Book</h2>
        <p class="text-muted mb-0"><a href="<?= BASE_URL ?>/library/index.php">Library</a> / Add New Book</p>
    </div>
    <a href="<?= BASE_URL ?>/library/index.php" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i>Back to Catalogue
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
    <div class="card-header bg-success text-white">
        <i class="fas fa-book me-2"></i>Book Details
    </div>
    <div class="card-body p-4">
        <form method="POST" class="needs-validation" novalidate>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Book ID <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="book_id"
                           value="<?= htmlspecialchars($data['book_id']) ?>"
                           placeholder="e.g. BK001" maxlength="20" required>
                    <div class="form-text">Unique identifier for the book.</div>
                    <div class="invalid-feedback">Book ID is required.</div>
                </div>
                <div class="col-md-8">
                    <label class="form-label fw-semibold">Book Title <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="title"
                           value="<?= htmlspecialchars($data['title']) ?>"
                           placeholder="Full title of the book" maxlength="200" required>
                    <div class="invalid-feedback">Title is required.</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Author <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="author"
                           value="<?= htmlspecialchars($data['author']) ?>"
                           placeholder="Author's full name" maxlength="100" required>
                    <div class="invalid-feedback">Author name is required.</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Category <span class="text-danger">*</span></label>
                    <select class="form-select" name="category" required>
                        <option value="">— Select category —</option>
                        <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat ?>" <?= $data['category'] === $cat ? 'selected' : '' ?>><?= $cat ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback">Please select a category.</div>
                </div>
            </div>
            <hr class="my-4">
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-success px-4">
                    <i class="fas fa-save me-2"></i>Save Book
                </button>
                <a href="<?= BASE_URL ?>/library/index.php" class="btn btn-outline-secondary">
                    <i class="fas fa-times me-2"></i>Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
