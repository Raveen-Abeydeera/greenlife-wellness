<?php
require_once __DIR__ . '/error_handler.php';
require 'config.php';
session_start();

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Not logged in']);
    exit;
}

$user_id = $_SESSION['user_id'];
$filter = $_GET['filter'] ?? 'all';

$sql = "SELECT a.id, a.date, a.status, a.notes, 
               s.name as service_name, 
               u.fullname as therapist_name 
        FROM appointments a 
        JOIN services s ON a.service_id = s.id 
        JOIN users u ON a.therapist_id = u.id 
        WHERE a.client_id = ?";

// Add filter conditions
switch ($filter) {
    case 'upcoming':
        $sql .= " AND a.date > NOW() AND a.status = 'scheduled'";
        break;
    case 'past':
        $sql .= " AND a.date < NOW() AND a.status = 'completed'";
        break;
    case 'cancelled':
        $sql .= " AND a.status = 'cancelled'";
        break;
    default:
        // Show all appointments
        break;
}

$sql .= " ORDER BY a.date DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$appointments = [];
while ($row = $result->fetch_assoc()) {
    $appointments[] = $row;
}

echo json_encode(['status' => 'success', 'appointments' => $appointments]);

$stmt->close();
$conn->close();
?>