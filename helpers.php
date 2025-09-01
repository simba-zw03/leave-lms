<?php
// helpers.php

function is_logged_in(): bool { return isset($_SESSION['user']); }
function user() { return $_SESSION['user'] ?? null; }

function require_login() {
  if (!is_logged_in()) { header('Location: ' . base_url('auth/login.php')); exit; }
}

function require_role($roles) {
  $u = user();
  $roles = (array)$roles;
  if (!$u || !in_array($u['role'], $roles)) {
    http_response_code(403);
    echo '<h3>Forbidden</h3>';
    exit;
  }
}

function flash($key, $msg = null) {
  if ($msg === null) { $m = $_SESSION['flash'][$key] ?? null; unset($_SESSION['flash'][$key]); return $m; }
  $_SESSION['flash'][$key] = $msg;
}

function working_days($start, $end): float {
  // Inclusive working days (Mon-Fri)
  $s = new DateTime($start); $e = new DateTime($end);
  if ($e < $s) return 0;
  $days = 0;
  while ($s <= $e) {
    $dow = (int)$s->format('N'); // 1..7
    if ($dow <= 5) $days++;
    $s->modify('+1 day');
  }
  return (float)$days;
}

function user_subordinates($pdo, $user_id) {
  $stmt = $pdo->prepare('SELECT * FROM users WHERE supervisor_id = ?');
  $stmt->execute([$user_id]);
  return $stmt->fetchAll();
}