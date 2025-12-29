<?php
require_once __DIR__ . '/error_handler.php';
require 'config.php';
session_start();

header('Content-Type: application/json');

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if (empty($email) || empty($password)) {
    echo json_encode(['status' => 'error', 'message' => 'Email and password are required.']);
    exit;
}

$stmt = $conn->prepare("SELECT id, fullname, email, password, role FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($user = $result->fetch_assoc()) {
    if (password_verify($password, $user['password'])) {
        session_regenerate_id();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['last_activity'] = time();

        // Remember Me functionality (set cookie only after successful login)
        if (isset($_POST['remember_me']) && $_POST['remember_me'] === '1') {
            $cookie_value = $_SESSION['user_id'] . ':' . $_SESSION['user_email'];
            $cookie_value_hash = password_hash($cookie_value, PASSWORD_DEFAULT);
            setcookie('remember_me', $cookie_value_hash, time() + (30 * 24 * 60 * 60), '/');
        }

        echo json_encode([
            'status' => 'success',
            'message' => 'Login successful!',
            'role' => $user['role']
        ]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Invalid password.']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'User not found.']);
}

$stmt->close();
$conn->close();
?>
