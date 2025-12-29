<?php
require_once __DIR__ . '/error_handler.php';
require 'config.php';
session_start();

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Not logged in']);
    exit;
}

$appointment_id = $_POST['appointment_id'] ?? 0;
$user_id = $_SESSION['user_id'];

// Verify that the appointment belongs to the user
$stmt = $conn->prepare("SELECT id FROM appointments WHERE id = ? AND client_id = ?");
$stmt->bind_param("ii", $appointment_id, $user_id);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows === 0) {
    echo json_encode(['status' => 'error', 'message' => 'Appointment not found or access denied']);
    $stmt->close();
    exit;
}
$stmt->close();

// Update appointment status to cancelled
$stmt = $conn->prepare("UPDATE appointments SET status = 'cancelled' WHERE id = ?");
$stmt->bind_param("i", $appointment_id);

if ($stmt->execute()) {
    echo json_encode(['status' => 'success', 'message' => 'Appointment cancelled successfully']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Error cancelling appointment: ' . $stmt->error]);
}

$stmt->close();
$conn->close();
?>