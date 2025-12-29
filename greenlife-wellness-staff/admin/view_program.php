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
<h1>View Program</h1>
<?php if(!$program): ?>
<p class="alert alert-warning">Program not found.</p>
<?php else: ?>
<table class="table">
<tr><th>Name</th><td><?= htmlspecialchars($program['name']) ?></td></tr>
<tr><th>Duration (weeks)</th><td><?= htmlspecialchars($program['duration_weeks']) ?></td></tr>
<tr><th>Price</th><td><?= htmlspecialchars($program['price']) ?></td></tr>
<tr><th>Description</th><td><?= nl2br(htmlspecialchars($program['description'] ?? '')) ?></td></tr>
</table>
<a class="btn btn-primary" href="edit_program.php?id=<?= $program['id'] ?>">Edit</a>
<a class="btn btn-secondary" href="programs.php">Back</a>
<?php endif; ?>
<?php include 'includes/footer.php'; ?>
