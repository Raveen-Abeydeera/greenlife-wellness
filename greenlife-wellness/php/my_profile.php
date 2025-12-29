<?php
declare(strict_types=1);
require __DIR__ . '/config/pdo.php';
require __DIR__ . '/lib/security.php';
require_login();

$user_id = get_current_user_id();
$success = $error = '';

// Determine which columns exist in users
$columns = [];
try {
  $cols = $pdo->query("SHOW COLUMNS FROM users")->fetchAll();
  foreach ($cols as $c) { $columns[$c['Field']] = true; }
} catch (Throwable $e) {
  $error = "Users table not accessible."; // Still render form for password change
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
  verify_csrf();
  $fields = [];
  $params = [];

  $map = [
    'name' => 'name',
    'email' => 'email',
    'phone' => 'phone',
    'dob' => 'dob',
    'gender' => 'gender',
    'address' => 'address',
    'health_condition' => 'health_condition',
  ];
  foreach ($map as $postKey => $col) {
    if (!empty($columns[$col])) {
      $val = trim($_POST[$postKey] ?? '');
      // basic normalization
      if ($col === 'dob' && $val !== '') { $val = date('Y-m-d', strtotime($val)); }
      $fields[] = "`$col` = ?";
      $params[] = $val;
    }
  }

  try {
    $pdo->beginTransaction();
    if ($fields) {
      $sql = "UPDATE users SET " . implode(", ", $fields) . " WHERE id = ?";
      $params2 = $params; $params2[] = $user_id;
      $pdo->prepare($sql)->execute($params2);
    }
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    if ($password !== '') {
      if ($password !== $confirm) { throw new Exception("Passwords do not match."); }
      $hash = password_hash($password, PASSWORD_BCRYPT);
      $pdo->prepare("UPDATE users SET password = ? WHERE id = ?")->execute([$hash, $user_id]);
    }
    $pdo->commit();
    $success = "Profile updated successfully.";
  } catch (Throwable $e) {
    $pdo->rollBack();
    $error = "Failed to update profile.";
    error_log("Profile update error: " . $e->getMessage());
  }
}

// Fetch current
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch() ?: [];
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>My Profile</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    body { font-family: Arial, sans-serif; margin: 2rem; }
    .card { max-width: 720px; margin: auto; border: 1px solid #ddd; padding: 1rem; border-radius: 8px; }
    .grid { display:grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
    .row { margin-bottom: .75rem; }
    label { display:block; font-weight: bold; margin-bottom: .25rem; }
    input, select, textarea { width:100%; padding:.5rem; }
    .btn { padding:.6rem 1rem; border:0; background:#0a7; color:#fff; border-radius:6px; cursor:pointer; }
    .msg { margin:.5rem 0; }
    .error { color:#b00; }
    .success { color:#070; }
  </style>
</head>
<body>
  <div class="card">
    <h2>My Profile</h2>
    <?php if ($error): ?><div class="msg error"><?=e($error)?></div><?php endif; ?>
    <?php if ($success): ?><div class="msg success"><?=e($success)?></div><?php endif; ?>
    \1
<?= csrf_input() ?>
      <?= csrf_input() ?>
      <div class="grid">
        <div class="row">
          <label>Name</label>
          <input type="text" name="name" required value="<?= e($user['name'] ?? '') ?>">
        </div>
        <div class="row">
          <label>Email</label>
          <input type="email" name="email" required value="<?= e($user['email'] ?? '') ?>">
        </div>
        <div class="row">
          <label>Phone</label>
          <input type="text" name="phone" value="<?= e($user['phone'] ?? '') ?>">
        </div>
        <?php if (!empty($columns['dob'])): ?>
        <div class="row">
          <label>Date of Birth</label>
          <input type="date" name="dob" value="<?= e($user['dob'] ?? '') ?>">
        </div>
        <?php endif; ?>
        <?php if (!empty($columns['gender'])): ?>
        <div class="row">
          <label>Gender</label>
          <select name="gender">
            <?php $g = strtolower((string)($user['gender'] ?? '')); ?>
            <option value="" <?= $g===''?'selected':''; ?>>-- Select --</option>
            <option value="male" <?= $g==='male'?'selected':''; ?>>Male</option>
            <option value="female" <?= $g==='female'?'selected':''; ?>>Female</option>
            <option value="other" <?= $g==='other'?'selected':''; ?>>Other</option>
          </select>
        </div>
        <?php endif; ?>
        <?php if (!empty($columns['address'])): ?>
        <div class="row" style="grid-column: span 2;">
          <label>Address</label>
          <input type="text" name="address" value="<?= e($user['address'] ?? '') ?>">
        </div>
        <?php endif; ?>
        <?php if (!empty($columns['health_condition'])): ?>
        <div class="row" style="grid-column: span 2;">
          <label>Health Condition</label>
          <textarea name="health_condition" rows="3"><?= e($user['health_condition'] ?? '') ?></textarea>
        </div>
        <?php endif; ?>
      </div>

      <h3>Change Password</h3>
      <div class="row">
        <label>New Password (leave blank to keep)</label>
        <input type="password" name="password" autocomplete="new-password">
      </div>
      <div class="row">
        <label>Confirm New Password</label>
        <input type="password" name="confirm_password" autocomplete="new-password">
      </div>
      <button class="btn" type="submit">Save Changes</button>
    </form>
  </div>
</body>
</html>
