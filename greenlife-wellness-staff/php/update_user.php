<?php
session_start();
// No JSON header, this script redirects
include_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../admin/users.php?update=error');
    exit;
}

if (empty($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'])) {
    header('Location: ../admin/users.php?update=error&reason=csrf');
    exit;
}

$id = intval($_POST['id'] ?? 0);
$fullname = $_POST['fullname'] ?? '';
$email = $_POST['email'] ?? '';
$phone = $_POST['phone'] ?? '';
$role = $_POST['role'] ?? '';

if ($id <= 0) {
    header('Location: ../admin/users.php?update=error&reason=invalid_id');
    exit;
}

$stmt = $conn->prepare('UPDATE users SET fullname=?, email=?, phone=?, role=? WHERE id=?');
$stmt->bind_param('ssssi', $fullname, $email, $phone, $role, $id);
$ok = $stmt->execute();

if ($ok) {
    header('Location: ../admin/users.php?update=success');
    exit;
} else {
    // Pass a generic error, specific SQL errors shouldn't be shown to user.
    header('Location: ../admin/users.php?update=error&reason=db_error');
    exit;
}

