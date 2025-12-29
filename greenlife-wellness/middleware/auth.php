<?php
declare(strict_types=1);
require_once __DIR__ . '/../lib/security.php';

function require_role(string $role): void {
  if (get_current_role() !== $role) { http_response_code(403); echo "Forbidden"; exit; }
}
function require_any_role(array $roles): void {
  $r = get_current_role();
  if ($r === null || !in_array($r, $roles, true)) { http_response_code(403); echo "Forbidden"; exit; }
}
?>