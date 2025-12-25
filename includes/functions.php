<?php
/**
 * CONVERGE - Helper Functions
 * These functions do NOT change logic.
 * They only make code cleaner.
 */

// Escape output (XSS safety)
function e($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

// Redirect helper
function go($path) {
    header("Location: $path");
    exit;
}

// Check request method
function is_post() {
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

// Format date nicely
function format_date($datetime) {
    return date('d M Y, h:i A', strtotime($datetime));
}

// Write activity log safely
function write_log($text) {
    $logFile = __DIR__ . '/../logs/activity_log.txt';
    $line = '[' . date('Y-m-d H:i:s') . '] ' . $text . PHP_EOL;
    file_put_contents($logFile, $line, FILE_APPEND);
}
