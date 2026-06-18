<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

$id = (int)($_GET['id'] ?? 0);

if ($id) {
    // Fetch name for the flash message
    $info = $conn->prepare('SELECT first_name, last_name FROM students WHERE id = ?');
    $info->bind_param('i', $id);
    $info->execute();
    $row = $info->get_result()->fetch_assoc();
    $info->close();

    $stmt = $conn->prepare('DELETE FROM students WHERE id = ?');
    $stmt->bind_param('i', $id);
    if ($stmt->execute() && $stmt->affected_rows > 0) {
        $name = $row ? $row['first_name'] . ' ' . $row['last_name'] : 'Student';
        setFlash('success', "Student \"$name\" deleted successfully.");
    } else {
        setFlash('danger', 'Student not found or could not be deleted.');
    }
    $stmt->close();
} else {
    setFlash('danger', 'Invalid request.');
}

header('Location: ' . BASE_URL . '/students/index.php');
exit;
