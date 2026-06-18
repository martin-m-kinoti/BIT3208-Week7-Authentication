<?php
require_once __DIR__ . '/config.php';

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die('<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Setup Required</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head><body class="bg-light"><div class="container mt-5" style="max-width:600px">
<div class="alert alert-danger shadow">
<h4 class="alert-heading"><i class="bi bi-exclamation-triangle-fill me-2"></i>Database Error</h4>
<p>Could not connect to the database: <strong>' . htmlspecialchars($conn->connect_error) . '</strong></p>
<hr>
<p class="mb-0">Please <a href="' . BASE_URL . '/setup.php" class="alert-link fw-bold">run setup.php</a> to initialise the database first.</p>
</div></div></body></html>');
}

$conn->set_charset('utf8mb4');
