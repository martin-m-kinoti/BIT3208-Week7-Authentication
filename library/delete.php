<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

$id = (int)($_GET['id'] ?? 0);

if ($id) {
    $info = $conn->prepare('SELECT title FROM books WHERE id = ?');
    $info->bind_param('i', $id);
    $info->execute();
    $row = $info->get_result()->fetch_assoc();
    $info->close();

    $stmt = $conn->prepare('DELETE FROM books WHERE id = ?');
    $stmt->bind_param('i', $id);
    if ($stmt->execute() && $stmt->affected_rows > 0) {
        $title = $row['title'] ?? 'Book';
        setFlash('success', "Book \"$title\" deleted from catalogue.");
    } else {
        setFlash('danger', 'Book not found or could not be deleted.');
    }
    $stmt->close();
} else {
    setFlash('danger', 'Invalid request.');
}

header('Location: ' . BASE_URL . '/library/index.php');
exit;
