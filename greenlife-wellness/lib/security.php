<?php
declare(strict_types=1);

function ensure_csrf_token(): string {
  if (empty($_SESSION['csrf_token'])) { $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); }
  return $_SESSION['csrf_token'];
}
function csrf_input(): string {
  return '<input type="hidden" name="csrf_token" value="'.htmlspecialchars(ensure_csrf_token(), ENT_QUOTES, 'UTF-8').'">';
}
function verify_csrf(): void {
  if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $t = $_POST['csrf_token'] ?? '';
    if (!$t || !hash_equals($_SESSION['csrf_token'] ?? '', $t)) {
      http_response_code(419); echo "Invalid CSRF"; exit;
    }
  }
}
function e(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }

function get_current_user_id(): int {
  foreach (['user_id','id','uid','client_id'] as $k) {
    if (!empty($_SESSION[$k]) && is_numeric($_SESSION[$k])) return (int)$_SESSION[$k];
  }
  return 0;
}
function get_current_role(): ?string {
  foreach (['role','user_role','type'] as $k) { if (!empty($_SESSION[$k])) return (string)$_SESSION[$k]; }
  return null;
}
function require_login(): void {
  if (get_current_user_id() <= 0) { header("Location: /login.php"); exit; }
}
?>