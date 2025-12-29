<?php
declare(strict_types=1);
require __DIR__ . '/../config/pdo.php';
require __DIR__ . '/../lib/security.php';
require_login();
verify_csrf();

$user_id = get_current_user_id();

// Accept multiple aliases for incoming fields
function pick(...$keys) {
  foreach ($keys as $k) { if (isset($_POST[$k]) && $_POST[$k] !== '') return $_POST[$k]; }
  return null;
}
$service_id   = (int) (pick('service_id','service','serviceId') ?? 0);
$therapist_id = (int) (pick('therapist_id','therapist','staff_id','therapistId') ?? 0);
$date_raw     = (string) (pick('date','appointment_date','date_picker') ?? '');
$time_raw     = (string) (pick('time','appointment_time','time_picker') ?? '');
$dt_raw       = (string) (pick('datetime','appointment_datetime') ?? '');
$notes        = (string) (pick('notes','note','message','comments') ?? '');

if ($dt_raw) {
  $dt = date('Y-m-d H:i:s', strtotime($dt_raw));
} else {
  if (!$date_raw or !$time_raw) {
    http_response_code(400); echo "Missing date/time."; exit;
  }
  $dt = date('Y-m-d H:i:s', strtotime($date_raw . ' ' . $time_raw));
}

if (!$service_id || !$therapist_id) {
  http_response_code(400); echo "Missing service or therapist."; exit;
}

try {
  $pdo->beginTransaction();
  // Check conflict
  $q = "SELECT COUNT(*) AS c FROM appointments 
        WHERE therapist_id = ? AND appointment_time = ? AND status IN ('booked','confirmed')";
  $stmt = $pdo->prepare($q);
  $stmt->execute([$therapist_id, $dt]);
  $row = $stmt->fetch();
  if (($row['c'] ?? 0) > 0) {
    $pdo->rollBack(); http_response_code(409); echo "Slot not available."; exit;
  }
  // Insert, with notes if column exists
  $hasNotes = false;
  try {
    $col = $pdo->query("SHOW COLUMNS FROM appointments LIKE 'notes'")->fetch();
    $hasNotes = (bool)$col;
  } catch (Throwable $e) {}

  if ($hasNotes) {
    $ins = $pdo->prepare("INSERT INTO appointments (user_id, therapist_id, service_id, appointment_time, notes, status) VALUES (?,?,?,?,?, 'booked')");
    $ins->execute([$user_id, $therapist_id, $service_id, $dt, $notes]);
  } else {
    $ins = $pdo->prepare("INSERT INTO appointments (user_id, therapist_id, service_id, appointment_time, status) VALUES (?,?,?,?, 'booked')");
    $ins->execute([$user_id, $therapist_id, $service_id, $dt]);
  }

  $pdo->commit();
  header("Location: /booking_success.php");
  exit;
} catch (Throwable $e) {
  $pdo->rollBack();
  error_log("Booking error: " . $e->getMessage());
  http_response_code(500);
  echo "Failed to book appointment.";
  exit;
}
