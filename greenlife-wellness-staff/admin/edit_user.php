<?php
session_start();
include_once '../php/config.php';
if (!isset($_SESSION['admin_id'])) { header('Location: login.php'); exit; }
include 'includes/sidebar.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$user = null;
if ($id>0) {
    $stmt = $conn->prepare('SELECT * FROM users WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $res = $stmt->get_result();
    $user = $res->fetch_assoc();
}
?>
<h1>Edit User</h1>
<?php if(!$user): ?>
<p class="alert alert-warning">User not found.</p>
<?php else: ?>
<form method="POST" action="../php/update_user.php">
<input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
<input type="hidden" name="id" value="<?= $user['id'] ?>">
<div class="mb-3"><label class="form-label">Full name</label><input class="form-control" name="fullname" value="<?= htmlspecialchars($user['fullname']) ?>"></div>
<div class="mb-3"><label class="form-label">Email</label><input class="form-control" name="email" value="<?= htmlspecialchars($user['email']) ?>"></div>
<div class="mb-3"><label class="form-label">Phone</label><input class="form-control" name="phone" value="<?= htmlspecialchars($user['phone']) ?>"></div>
<div class="mb-3"><label class="form-label">Role</label><select name="role" class="form-control"><option value="client" <?= $user['role']=='client'?'selected':'' ?>>Client</option><option value="therapist" <?= $user['role']=='therapist'?'selected':'' ?>>Therapist</option><option value="admin" <?= $user['role']=='admin'?'selected':'' ?>>Admin</option></select></div>
<button class="btn btn-primary" type="submit">Save</button>
<a class="btn btn-secondary" href="users.php">Cancel</a>
</form>
<?php endif; ?>
<?php include 'includes/footer.php'; ?>
