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
<h1>View User</h1>
<?php if(!$user): ?>
<p class="alert alert-warning">User not found.</p>
<?php else: ?>
<table class="table">
<tr><th>Full name</th><td><?= htmlspecialchars($user['fullname']) ?></td></tr>
<tr><th>Email</th><td><?= htmlspecialchars($user['email']) ?></td></tr>
<tr><th>Role</th><td><?= htmlspecialchars($user['role']) ?></td></tr>
<tr><th>Phone</th><td><?= htmlspecialchars($user['phone']) ?></td></tr>
</table>
<a class="btn btn-primary" href="edit_user.php?id=<?= $user['id'] ?>">Edit</a>
<a class="btn btn-secondary" href="users.php">Back</a>
<?php endif; ?>
<?php include 'includes/footer.php'; ?>
