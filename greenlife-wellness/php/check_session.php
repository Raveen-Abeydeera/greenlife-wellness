<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
header('Content-Type: application/json');
if (isset($_SESSION['user_id'])) {
    echo json_encode([
        'status' => 'logged_in',
        'user_id' => $_SESSION['user_id'],
        'user_role' => $_SESSION['user_role'] ?? null,
        'email' => $_SESSION['user_email'] ?? null
    ]);
} else {
    echo json_encode(['status' => 'logged_out']);
}
