<?php
require_once __DIR__ . '/config.php';

$type = $_GET['type'] ?? '';

if (!in_array($type, ['appointments', 'revenue', 'clients', 'therapists'])) {
    die('Invalid report type');
}

// Set headers for download
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="' . $type . '_report_' . date('Y-m-d') . '.csv"');

// Create output stream
$output = fopen('php://output', 'w');

switch ($type) {
    case 'appointments':
        fputcsv($output, ['ID', 'Client', 'Therapist', 'Service', 'Date', 'Status', 'Notes']);
        $q = $conn->query("SELECT a.id, uc.fullname as client, ut.fullname as therapist, 
                          s.name as service, a.date, a.status, a.notes
                   FROM appointments a
                   JOIN users uc ON a.client_id = uc.id
                   JOIN users ut ON a.therapist_id = ut.id
                   JOIN services s ON a.service_id = s.id
                   ORDER BY a.date DESC");
        break;
        
    case 'revenue':
        fputcsv($output, ['Service', 'Total Revenue', 'Appointments Count']);
        $q = $conn->query("SELECT s.name as service, SUM(s.price) as revenue, COUNT(a.id) as count
                   FROM appointments a
                   JOIN services s ON a.service_id = s.id
                   WHERE a.status = 'completed'
                   GROUP BY s.id
                   ORDER BY revenue DESC");
        break;
        
    case 'clients':
        fputcsv($output, ['ID', 'Name', 'Email', 'Phone', 'Appointments', 'Last Appointment']);
        $q = $conn->query("SELECT u.id, u.fullname, u.email, u.phone, 
                          COUNT(a.id) as appointments, MAX(a.date) as last_appointment
                   FROM users u
                   LEFT JOIN appointments a ON u.id = a.client_id
                   WHERE u.role = 'client'
                   GROUP BY u.id
                   ORDER BY appointments DESC");
        break;
        
    case 'therapists':
        fputcsv($output, ['ID', 'Name', 'Email', 'Specialization', 'Sessions', 'Clients']);
        $q = $conn->query("SELECT u.id, u.fullname, u.email, t.specialization,
                          COUNT(a.id) as sessions, COUNT(DISTINCT a.client_id) as clients
                   FROM users u
                   JOIN therapists t ON u.id = t.user_id
                   LEFT JOIN appointments a ON a.therapist_id = t.id
                   GROUP BY u.id
                   ORDER BY sessions DESC");
        break;
}

while ($row = $q->fetch_assoc()) {
    fputcsv($output, $row);
}

fclose($output);
?>