<?php
session_start();
include_once '../php/config.php';
if (!isset($_SESSION['admin_id'])) { header('Location: login.php'); exit; }
include 'includes/sidebar.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$appt = null;
if ($id>0) {
    $stmt = $conn->prepare('SELECT a.*, cu.fullname AS client_name, tu.fullname AS therapist_name FROM appointments a LEFT JOIN users cu ON cu.id=a.client_id LEFT JOIN therapists t ON t.id=a.therapist_id LEFT JOIN users tu ON tu.id=t.user_id WHERE a.id=?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $res = $stmt->get_result();
    $appt = $res->fetch_assoc();
}
?>
<h1>View Appointment</h1>
<?php if(!$appt): ?>
<p class="alert alert-warning">Appointment not found.</p>
<?php else: ?>
<table class="table">
<tr><th>Client</th><td><?= htmlspecialchars($appt['client_name']) ?></td></tr>
<tr><th>Therapist</th><td><?= htmlspecialchars($appt['therapist_name']) ?></td></tr>
<tr><th>Date</th><td><?= htmlspecialchars($appt['date']) ?></td></tr>
<tr><th>Status</th><td><?= htmlspecialchars($appt['status']) ?></td></tr>
<tr><th>Notes</th><td><?= nl2br(htmlspecialchars($appt['notes'] ?? '')) ?></td></tr>
</table>
<a class="btn btn-primary" href="edit_appointment.php?id=<?= $appt['id'] ?>">Edit</a>
<a class="btn btn-secondary" href="appointments.php">Back</a>
<?php endif; ?>
<?php include 'includes/footer.php'; ?>
