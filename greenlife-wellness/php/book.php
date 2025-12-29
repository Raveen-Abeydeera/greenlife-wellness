<?php
require_once __DIR__ . '/error_handler.php';
require 'config.php';

session_start();
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Please log in']);
    exit;
}

if (isset($_POST['book'])) {
    $service_id = $_POST['service_id'];
    $therapist_id = $_POST['therapist_id'];
    $date = $_POST['date'];
    $notes = $_POST['notes'] ?? '';

    if (!$service_id || !$therapist_id || !$date) {
        echo json_encode(['status' => 'error', 'message' => 'All fields required']);
        exit;
    }

    $client_id = $_SESSION['user_id'];

    $sql = "INSERT INTO appointments (client_id, therapist_id, service_id, date, notes) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iiiss", $client_id, $therapist_id, $service_id, $date, $notes);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Appointment booked']);
        error_log("Appointment booked for client $client_id on $date");
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Error: ' . $stmt->error]);
    }
    $stmt->close();
}
$conn->close();
?>