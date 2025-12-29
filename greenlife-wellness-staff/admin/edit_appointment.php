<?php
session_start();
include_once '../php/config.php';
if (!isset($_SESSION['admin_id'])) { header('Location: login.php'); exit; }
include 'includes/sidebar.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$appt = null;
if ($id>0) {
    $stmt = $conn->prepare('SELECT * FROM appointments WHERE id=?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $res = $stmt->get_result();
    $appt = $res->fetch_assoc();
}
?>
<h1>Edit Appointment</h1>
<?php if(!$appt): ?>
<p class="alert alert-warning">Appointment not found.</p>
<?php else: ?>
<form method="POST" action="../php/update_appointment.php">
<input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
<input type="hidden" name="id" value="<?= $appt['id'] ?>">
<div class="mb-3"><label class="form-label">Date & Time</label><input class="form-control" name="date" value="<?= htmlspecialchars($appt['date']) ?>"></div>
<div class="mb-3"><label class="form-label">Status</label><select name="status" class="form-control"><option value="scheduled" <?= $appt['status']=='scheduled'?'selected':'' ?>>Scheduled</option><option value="completed" <?= $appt['status']=='completed'?'selected':'' ?>>Completed</option><option value="cancelled" <?= $appt['status']=='cancelled'?'selected':'' ?>>Cancelled</option></select></div>
<div class="mb-3"><label class="form-label">Notes</label><textarea class="form-control" name="notes"><?= htmlspecialchars($appt['notes'] ?? '') ?></textarea></div>
<button class="btn btn-primary" type="submit">Save</button>
<a class="btn btn-secondary" href="appointments.php">Cancel</a>
</form>
<?php endif; ?>
<?php include 'includes/footer.php'; ?>
