<?php
require_once __DIR__ . '/error_handler.php';
require 'config.php';
session_start();

header('Content-Type: application/json');

// Get form data
$fullname = trim($_POST['fullname'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';
$role = 'client'; // force client role for public registration

// Validate fields
if (empty($fullname) || empty($email) || empty($password) || empty($confirm_password) ) {
    echo json_encode(['status' => 'error', 'message' => 'All fields are required.']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid email format.']);
    exit;
}
if ($password !== $confirm_password) {
    echo json_encode(['status' => 'error', 'message' => 'Passwords do not match.']);
    exit;
}

// Add password complexity validation
if (strlen($password) < 8) {
    echo json_encode(['status'=>'error','message'=>'Password must be at least 8 characters long']);
    exit;
}
if (!preg_match('/[A-Z]/', $password)) {
    echo json_encode(['status'=>'error','message'=>'Password must contain at least one uppercase letter']);
    exit;
}
if (!preg_match('/[a-z]/', $password)) {
    echo json_encode(['status'=>'error','message'=>'Password must contain at least one lowercase letter']);
    exit;
}
if (!preg_match('/[0-9]/', $password)) {
    echo json_encode(['status'=>'error','message'=>'Password must contain at least one number']);
    exit;
}
if (!preg_match('/[^A-Za-z0-9]/', $password)) {
    echo json_encode(['status'=>'error','message'=>'Password must contain at least one special character']);
    exit;
}


// Check if email already exists
$stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    echo json_encode(['status' => 'error', 'message' => 'Email is already registered.']);
    $stmt->close();
    exit;
}
$stmt->close();

// Hash password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Insert new user
$stmt = $conn->prepare("INSERT INTO users (fullname, email, password, role) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $fullname, $email, $hashed_password, $role);

if ($stmt->execute()) {
    echo json_encode(['status' => 'success', 'message' => 'Registration successful!']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Registration failed. Please try again.']);
}
$stmt->close();
$conn->close();
?>