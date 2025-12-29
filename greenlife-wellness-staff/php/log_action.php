<?php
// Safe logging helper: ensure config is loaded only once and avoid redeclaration
require_once __DIR__ . '/config.php';

// Primary logging function used across project
if (!function_exists('logAction')) {
    function logAction($action, $details = null) {
        global $conn;
        $user_id = $_SESSION['user_id'] ?? null;
        $ip = $_SERVER['REMOTE_ADDR'] ?? null;
        $stmt = $conn->prepare("INSERT INTO audit_logs (user_id, action, details, ip_address) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isss", $user_id, $action, $details, $ip);
        $stmt->execute();
    }
}

// Backwards-compatible alias if old code calls glw_log_action
if (!function_exists('glw_log_action')) {
    function glw_log_action($user_id, $action, $details = null) {
        // The original signature expected a user_id; we use session stored user_id where appropriate.
        logAction($action, $details);
    }
}
?>