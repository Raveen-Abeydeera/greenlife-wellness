<?php
session_start();
header('Content-Type: application/json');
include_once '../php/config.php';
if (!isset($_SESSION['therapist_id'])) { echo json_encode([]); exit; }

$therapist_user_id = (int)$_SESSION['therapist_id'];

$q = $conn->prepare("SELECT a.id, a.date, a.status, u.fullname AS client_name, s.name AS service_name
                     FROM appointments a
                     JOIN users u ON u.id = a.client_id
                     JOIN services s ON s.id = a.service_id
                     WHERE a.therapist_id = ?");
$q->bind_param("i", $therapist_user_id);
$q->execute();
$res = $q->get_result();
$events = [];
while ($row = $res->fetch_assoc()) {
  $events[] = [
    'id' => $row['id'],
    'title' => $row['client_name'] . ' - ' . $row['service_name'],
    'start' => $row['date'],
    'color' => ($row['status']==='completed' ? '#198754' : ($row['status']==='cancelled' ? '#dc3545' : null))
  ];
}
echo json_encode($events);
?>
