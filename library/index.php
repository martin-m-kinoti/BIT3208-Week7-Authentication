<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
$page_title = 'Library Management';
$active     = 'library';
require_once __DIR__ . '/../includes/header.php';

$result = $conn->query('SELECT * FROM books ORDER BY id DESC');

$cat_badges = [
    'Fiction'     => 'primary',
    'Non-Fiction' => 'secondary',
    'Science'     => 'info',
    'History'     => 'warning',
    'Technology'  => 'dark',
    'Arts'        => 'danger',
    'Other'       => 'light',
];
?>

<div class="page-header">
    <div>
        <h2 class="fw-bold mb-1"><i class="fas fa-book me-2 text-success"></i>Library Book Management</h2>
        <p class="text-muted mb-0">Manage the library's book catalogue</p>
    </div>
    <a href="<?= BASE_URL ?>/library/add.php" class="btn btn-success">
        <i class="fas fa-plus me-2"></i>Add Book
    </a>
</div>

<div class="card">
    <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
        <span><i class="fas fa-list me-2"></i>Book Catalogue</span>
        <span class="badge bg-white text-success"><?= $result ? $result->num_rows : 0 ?> books</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Book ID</th>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Category</th>
                        <th>Date Added</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php if ($result && $result->num_rows > 0):
                    $i = 1;
                    while ($row = $result->fetch_assoc()):
                        $badge = $cat_badges[$row['category']] ?? 'secondary';
                ?>
                <tr>
                    <td class="text-muted small"><?= $i++ ?></td>
                    <td><span class="badge bg-success"><?= htmlspecialchars($row['book_id']) ?></span></td>
                    <td class="fw-semibold text-truncate" style="max-width:200px"
                        title="<?= htmlspecialchars($row['title']) ?>"><?= htmlspecialchars($row['title']) ?></td>
                    <td><?= htmlspecialchars($row['author']) ?></td>
                    <td>
                        <span class="badge bg-<?= $badge ?><?= $badge === 'light' ? ' text-dark' : '' ?>">
                            <?= htmlspecialchars($row['category']) ?>
                        </span>
                    </td>
                    <td class="small text-muted"><?= date('d M Y', strtotime($row['created_at'])) ?></td>
                    <td class="action-btns">
                        <a href="<?= BASE_URL ?>/library/edit.php?id=<?= $row['id'] ?>"
                           class="btn btn-sm btn-warning" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="<?= BASE_URL ?>/library/delete.php?id=<?= $row['id'] ?>"
                           class="btn btn-sm btn-danger" title="Delete"
                           onclick="return confirm('Delete book: <?= htmlspecialchars(addslashes($row['title'])) ?>?')">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endwhile; else: ?>
                <tr>
                    <td colspan="7">
                        <div class="empty-state">
                            <i class="fas fa-book-open"></i>
                            No books in catalogue. <a href="<?= BASE_URL ?>/library/add.php">Add the first book</a>.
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
