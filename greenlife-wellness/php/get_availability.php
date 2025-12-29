<?php
require_once __DIR__ . '/error_handler.php';
require 'config.php';
header('Content-Type: application/json');

if (!isset($_GET['therapist_id']) || !isset($_GET['date'])) {
    echo json_encode([]);
    exit;
}

$therapist_id = (int)$_GET['therapist_id'];
$date = $_GET['date'];

// Validate date
if (!strtotime($date)) {
    echo json_encode([]);
    exit;
}

// Get therapist's schedule
$stmt = $conn->prepare("
    SELECT day_of_week, start_time, end_time 
    FROM therapist_schedules 
    WHERE therapist_id = ?
");
$stmt->bind_param("i", $therapist_id);
$stmt->execute();
$schedule = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Get day of week (0=Sunday, 1=Monday, etc.)
$day_of_week = date('w', strtotime($date));

// Check if therapist works on this day
$works_today = false;
$work_hours = [];
foreach ($schedule as $day) {
    if ($day['day_of_week'] == $day_of_week) {
        $works_today = true;
        $work_hours = [
            'start' => $day['start_time'],
            'end' => $day['end_time']
        ];
        break;
    }
}

if (
    !$works_today ||
    empty($work_hours['start']) ||
    empty($work_hours['end'])
) {
    echo json_encode([]);
    exit;
}

// Get existing appointments for this therapist on this date
$stmt = $conn->prepare("
    SELECT DATE_FORMAT(date, '%H:%i') as time 
    FROM appointments 
    WHERE therapist_id = ? AND DATE(date) = ? AND status != 'cancelled'
");
$stmt->bind_param("is", $therapist_id, $date);
$stmt->execute();
$booked_times = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Convert booked times to simple array
$booked_slots = array_map(function($time) {
    return $time['time'];
}, $booked_times);

// Generate available time slots (every 30 minutes)
$start_time = strtotime($work_hours['start']);
$end_time = strtotime($work_hours['end']);
$current_time = $start_time;
$available_slots = [];

// Prevent booking in the past for today
$is_today = (date('Y-m-d') === $date);
$now = strtotime(date('H:i'));

while ($current_time < $end_time) {
    $time_slot = date('H:i', $current_time);

    // Skip past slots if booking for today
    if ($is_today && $current_time <= $now) {
        $current_time = strtotime('+30 minutes', $current_time);
        continue;
    }

    // Check if this time slot is not booked
    if (!in_array($time_slot, $booked_slots)) {
        $available_slots[] = $time_slot;
    }

    $current_time = strtotime('+30 minutes', $current_time);
}

echo json_encode($available_slots);
?>