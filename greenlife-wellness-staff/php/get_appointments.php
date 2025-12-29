<?php
// Returns events for FullCalendar
require_once __DIR__ . '/config.php';
header('Content-Type: application/json');

$events = [];
$q = $conn->query("
    SELECT a.id, a.service_id, a.date, a.status, 
           u.fullname AS client_name, 
           t_user.fullname AS therapist_name,
           s.name AS service_name
    FROM appointments a
    LEFT JOIN users u ON u.id = a.client_id
    LEFT JOIN therapists t ON t.id = a.therapist_id
    LEFT JOIN users t_user ON t_user.id = t.user_id
    LEFT JOIN services s ON s.id = a.service_id
    ORDER BY a.date DESC
    LIMIT 1000
");

while ($r = $q->fetch_assoc()) {
    $events[] = [
        "id" => (int)$r['id'],
        "title" => $r['service_name'] . " - " . ($r['client_name'] ?? "Client"),
        "start" => $r['date'],
        "end" => date('Y-m-d H:i:s', strtotime($r['date'] . ' +1 hour')),
        "extendedProps" => [
            "status" => $r['status'],
            "therapist" => $r['therapist_name']
        ]
    ];
}
echo json_encode($events);
?>