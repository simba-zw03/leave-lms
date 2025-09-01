<?php // users/store.php
require_once __DIR__.'/../config.php';
require_once __DIR__.'/../helpers.php';
require_login();
require_role('hr');

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? 'Password@123';
$role = $_POST['role'] ?? 'employee';
$department = trim($_POST['department'] ?? '');
$supervisor_id = !empty($_POST['supervisor_id']) ? (int)$_POST['supervisor_id'] : null;

try {
  $pdo->beginTransaction();
  $stmt = $pdo->prepare('INSERT INTO users (name,email,password_hash,role,department,supervisor_id) VALUES (?,?,?,?,?,?)');
  $stmt->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT),$role,$department,$supervisor_id]);
  $user_id = (int)$pdo->lastInsertId();

  // Seed leave balances for all types
  $types = $pdo->query('SELECT id, default_days FROM leave_types')->fetchAll();
  $ins = $pdo->prepare('INSERT INTO leave_balances (user_id,leave_type_id,balance_days) VALUES (?,?,?)');
  foreach ($types as $t) {
    $ins->execute([$user_id, $t['id'], $t['default_days']]);
  }
  $pdo->commit();
  session_start();
  $_SESSION['flash']['success'] = 'User created';
} catch (Throwable $e) {
  $pdo->rollBack();
  session_start();
  $_SESSION['flash']['error'] = 'Error: '.$e->getMessage();
}
header('Location: ' . base_url('users/index.php')); exit;