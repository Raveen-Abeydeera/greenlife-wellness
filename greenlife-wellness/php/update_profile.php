<?php
session_start();
require_once __DIR__ . '/error_handler.php';
require 'config.php';

header('Content-Type: application/json');

if (!isset($_SESSION["user_id"])) {
    echo json_encode(["status" => "error", "message" => "Not logged in"]);
    exit;
}

$user_id = (int)$_SESSION["user_id"];

// Correctly read 'fullname' from the POST data, not 'name'
$fullname          = trim($_POST["fullname"] ?? "");
$phone             = trim($_POST["phone"] ?? "");
$address           = trim($_POST["address"] ?? "");
$gender            = trim($_POST["gender"] ?? "");
$date_of_birth     = trim($_POST["date_of_birth"] ?? "");
$health_conditions = trim($_POST["health_conditions"] ?? "");

// Basic validation for fullname
if ($fullname === "") {
    echo json_encode(["status" => "error", "message" => "Fullname cannot be empty"]);
    exit;
}

// Removed password logic as it is handled in change_password.php
// Removed email validation as email is not editable

// Prepare the update statement
$stmt = $conn->prepare("
    UPDATE users
    SET fullname = ?, phone = ?, address = ?, gender = ?, date_of_birth = ?, health_conditions = ?
    WHERE id = ?
");

if (!$stmt) {
    echo json_encode(["status" => "error", "message" => "Prepare failed: " . $conn->error]);
    exit;
}

// Bind the parameters, using the correct variable for the name
$stmt->bind_param("ssssssi", $fullname, $phone, $address, $gender, $date_of_birth, $health_conditions, $user_id);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Profile updated successfully."]);
} else {
    echo json_encode(["status" => "error", "message" => "Update failed: " . $stmt->error]);
}

$stmt->close();
$conn->close();
?>
