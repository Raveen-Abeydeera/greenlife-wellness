<?php
session_start();
include_once '../php/config.php';
if (!isset($_SESSION['admin_id'])) { header('Location: login.php'); exit; }
include 'includes/sidebar.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$program = null;
if ($id>0) {
    $stmt = $conn->prepare('SELECT * FROM wellness_programs WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $res = $stmt->get_result();
    $program = $res->fetch_assoc();
}
?>
<h1>Edit Program</h1>
<?php if(!$program): ?>
<p class="alert alert-warning">Program not found.</p>
<?php else: ?>
<form method="POST" action="../php/update_program.php">
<input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
<input type="hidden" name="id" value="<?= $program['id'] ?>">
<div class="mb-3">
<label class="form-label">Name</label>
<input class="form-control" name="name" value="<?= htmlspecialchars($program['name']) ?>">
</div>
<div class="mb-3">
<label class="form-label">Duration (weeks)</label>
<input class="form-control" name="duration_weeks" value="<?= htmlspecialchars($program['duration_weeks']) ?>">
</div>
<div class="mb-3">
<label class="form-label">Price</label>
<input class="form-control" name="price" value="<?= htmlspecialchars($program['price']) ?>">
</div>
<div class="mb-3">
<label class="form-label">Description</label>
<textarea class="form-control" name="description"><?= htmlspecialchars($program['description'] ?? '') ?></textarea>
</div>
<button class="btn btn-primary" type="submit">Save</button>
<a class="btn btn-secondary" href="programs.php">Cancel</a>
</form>
<?php endif; ?>
<?php include 'includes/footer.php'; ?>
