<?php
require_once __DIR__ . '/config.php';

function sessionBoot(): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

function flash(string $key, ?string $message = null): ?string {
    sessionBoot();
    if ($message !== null) {
        $_SESSION['_flash'][$key] = $message;
        return null;
    }
    $msg = $_SESSION['_flash'][$key] ?? null;
    unset($_SESSION['_flash'][$key]);
    return $msg;
}

function isLoggedIn(string $ctx): bool {
    sessionBoot();
    return !empty($_SESSION['_user_' . $ctx]);
}

function getUser(string $ctx): ?array {
    sessionBoot();
    return $_SESSION['_user_' . $ctx] ?? null;
}

function setUser(string $ctx, array $user): void {
    sessionBoot();
    $_SESSION['_user_' . $ctx] = $user;
}

function requireLogin(string $ctx, string $loginUrl): void {
    if (!isLoggedIn($ctx)) {
        header('Location: ' . $loginUrl);
        exit;
    }
}

function doLogout(string $ctx, string $redirect): void {
    sessionBoot();
    unset($_SESSION['_user_' . $ctx]);
    header('Location: ' . $redirect);
    exit;
}
