<?php
// ==================================
// CONVERGE - Authentication Helpers
// ==================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database connection
require_once __DIR__ . '/config.php';

/**
 * Check if user is logged in
 */
function require_login() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: /converge/login.php");
        exit;
    }
}

/**
 * Get current logged-in user info
 */
function current_user() {
    return [
        'id'   => $_SESSION['user_id']   ?? null,
        'name' => $_SESSION['user_name'] ?? null,
        'role' => $_SESSION['user_role'] ?? null,
    ];
}

/**
 * Require specific roles
 */
function require_role(array $roles) {
    require_login();

    if (!in_array($_SESSION['user_role'], $roles)) {
        die("Access denied.");
    }
}
