<?php
/**
 * CONVERGE - Middleware
 * Central place for access control
 * (No new logic, only reuse)
 */

// Stop direct access if not logged in
function must_be_logged_in() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: /converge/login.php");
        exit;
    }
}

// Allow only specific roles
function allow_roles(array $roles) {
    must_be_logged_in();

    if (!in_array($_SESSION['user_role'], $roles)) {
        die("Access Denied");
    }
}

// Shortcut helpers
function super_admin_only() {
    allow_roles(['super_admin']);
}

function member_manager_only() {
    allow_roles(['member_manager']);
}

function event_manager_only() {
    allow_roles(['event_manager']);
}

function member_only() {
    allow_roles(['member']);
}
