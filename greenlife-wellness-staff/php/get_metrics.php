<?php
// Returns overall metrics and chart datasets for the admin dashboard
require_once __DIR__ . '/config.php';
header('Content-Type: application/json');

$resp = [
    "total_appointments" => 0,
    "active_clients" => 0,
    "revenue_total" => 0,
    "therapist_sessions" => 0,
    "revenue_by_service" => [],
    "appointments_trend" => []
];

// Total appointments, upcoming + completed
$q = $conn->query('SELECT COUNT(*) AS c FROM appointments');
$resp['total_appointments'] = (int)($q->fetch_assoc()["c"] ?? 0);

// Active clients: clients with at least 1 appointment in last 90 days
$q = $conn->query('SELECT COUNT(DISTINCT client_id) AS c FROM appointments WHERE date >= NOW() - INTERVAL 90 DAY');
$resp['active_clients'] = (int)($q->fetch_assoc()["c"] ?? 0);

// Therapist sessions (last 30 days)
$q = $conn->query('SELECT COUNT(*) AS c FROM appointments WHERE date >= NOW() - INTERVAL 30 DAY');
$resp['therapist_sessions'] = (int)($q->fetch_assoc()["c"] ?? 0);

// Revenue by service
$q = $conn->query('
    SELECT s.name AS service, COALESCE(SUM(s.price), 0) AS total
    FROM appointments a
    LEFT JOIN services s ON s.id = a.service_id
    WHERE a.status = "completed"
    GROUP BY a.service_id
    ORDER BY total DESC
');

$resp['revenue_by_service'] = [];
while ($r = $q->fetch_assoc()) { 
    $resp['revenue_by_service'][] = ["service"=>$r['service'], "total"=>$r['total']];
}
$resp['revenue_total'] = array_sum(array_column($resp['revenue_by_service'], "total"));

// Appointment trend (last 30 days)
$q = $conn->query('
    SELECT DATE(date) as d, COUNT(*) as c
    FROM appointments
    WHERE date >= NOW() - INTERVAL 30 DAY
    GROUP BY DATE(date)
    ORDER BY d ASC
');

$resp['appointments_trend'] = [];
while ($r = $q->fetch_assoc()) { 
    $resp['appointments_trend'][] = ["date"=>$r['d'], "count"=>(int)$r['c']];
}

echo json_encode($resp);
?>