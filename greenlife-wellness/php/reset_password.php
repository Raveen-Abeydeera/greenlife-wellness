<?php
require_once __DIR__ . '/error_handler.php';
require 'config.php';
session_start();

header('Content-Type: application/json');

// Get form data
$email = trim($_POST['email'] ?? '');
$reset_code = trim($_POST['reset_code'] ?? '');
$new_password = $_POST['new_password'] ?? '';

// Log incoming data for debugging
error_log("Reset Password Request - Email: $email, Reset Code: $reset_code");

// Validate inputs
if (empty($email) || empty($reset_code) || empty($new_password)) {
    echo json_encode(['status' => 'error', 'message' => 'All fields are required.']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid email format.']);
    exit;
}

// Check if reset code is valid and not expired
$stmt = $conn->prepare("SELECT user_id, expires_at FROM password_resets WHERE email = ? AND reset_code = ?");
$stmt->bind_param("ss", $email, $reset_code);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    // Log the query failure for debugging
    error_log("No matching reset code found for email: $email, code: $reset_code");
    echo json_encode(['status' => 'error', 'message' => 'Invalid or expired reset code.']);
    $stmt->close();
    exit;
}

$row = $result->fetch_assoc();
$user_id = $row['user_id'];
$expires_at = strtotime($row['expires_at']);
$current_time = time();

// Log expiration check
error_log("Reset code found. Expires at: " . $row['expires_at'] . ", Current time: " . date('Y-m-d H:i:s', $current_time));

if ($expires_at < $current_time) {
    echo json_encode(['status' => 'error', 'message' => 'Reset code has expired.']);
    $stmt->close();
    exit;
}

$stmt->close();

// Hash new password
$hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

// Update password in users table
$stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
$stmt->bind_param("si", $hashed_password, $user_id);

if ($stmt->execute()) {
    // Delete used reset code
    $stmt_delete = $conn->prepare("DELETE FROM password_resets WHERE email = ?");
    $stmt_delete->bind_param("s", $email);
    $stmt_delete->execute();
    $stmt_delete->close();

    echo json_encode(['status' => 'success', 'message' => 'Password reset successful! You can now log in with your new password.']);
} else {
    // Log update failure
    error_log("Failed to update password for user_id: $user_id");
    echo json_encode(['status' => 'error', 'message' => 'Failed to reset password. Please try again.']);
}

$stmt->close();
$conn->close();
?>