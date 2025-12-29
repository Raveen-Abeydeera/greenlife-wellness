<?php
require_once __DIR__ . '/error_handler.php';
require 'config.php';
session_start();

header('Content-Type: application/json');

// Get form data
$email = trim($_POST['email'] ?? '');

// Validate email
if (empty($email)) {
    echo json_encode(['status' => 'error', 'message' => 'Email is required.']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid email format.']);
    exit;
}

// Check if email exists
$stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows === 0) {
    echo json_encode(['status' => 'error', 'message' => 'We are sorry, you don\'t have a profile for this email. Please register!']);
    $stmt->close();
    exit;
}
$stmt->bind_result($user_id);
$stmt->fetch();
$stmt->close();

// Generate 4-digit reset code
$reset_code = sprintf("%04d", rand(0, 9999));

// Store reset code in password_resets table with expiration (1 hour)
$expires_at = date('Y-m-d H:i:s', strtotime('+1 hour'));
$stmt = $conn->prepare("INSERT INTO password_resets (user_id, email, reset_code, expires_at) VALUES (?, ?, ?, ?)");
$stmt->bind_param("isss", $user_id, $email, $reset_code, $expires_at);

if ($stmt->execute()) {
    echo json_encode(['status' => 'success', 'message' => "Your reset code is: $reset_code"]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Failed to generate reset code. Please try again.']);
}

$stmt->close();
$conn->close();
?>