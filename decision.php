<?php // approvals/decision.php
require_once __DIR__.'/../config.php';
require_once __DIR__.'/../helpers.php';
require_login();
$u = user();
require_role(['supervisor','hr']);

$id = (int)($_POST['id'] ?? 0);
$action = $_POST['action'] ?? '';
$comment = trim($_POST['comment'] ?? '');

$stmt = $pdo->prepare('SELECT * FROM leave_applications WHERE id=?');
$stmt->execute([$id]);
$app = $stmt->fetch();
if (!$app || $app['current_approver_id'] != $u['id']) { flash('error','Not allowed'); header('Location: ' . base_url('approvals/index.php')); exit; }

try {
  $pdo->beginTransaction();

  if ($action === 'approved') {
    if ($app['status'] === 'pending_supervisor') {
      // Move to HR
      $hr = $pdo->query("SELECT id FROM users WHERE role='hr' ORDER BY id ASC LIMIT 1")->fetch();
      $nextApprover = $hr ? $hr['id'] : null;
      $upd = $pdo->prepare('UPDATE leave_applications SET status="pending_hr", current_approver_id=? WHERE id=?');
      $upd->execute([$nextApprover,$id]);
    } elseif ($app['status'] === 'pending_hr') {
      // Final approve: deduct balance
      $bal = $pdo->prepare('UPDATE leave_balances SET balance_days = balance_days - ? WHERE user_id=? AND leave_type_id=?');
      $bal->execute([$app['days'],$app['user_id'],$app['leave_type_id']]);
      $upd = $pdo->prepare('UPDATE leave_applications SET status="approved", current_approver_id=NULL WHERE id=?');
      $upd->execute([$id]);
    }
  } elseif ($action === 'rejected') {
    $upd = $pdo->prepare('UPDATE leave_applications SET status="rejected", current_approver_id=NULL WHERE id=?');
    $upd->execute([$id]);
  }

  $log = $pdo->prepare('INSERT INTO approval_logs (application_id,actor_id,action,comment) VALUES (?,?,?,?)');
  $log->execute([$id,$u['id'],$action,$comment]);

  $pdo->commit();
  flash('success','Decision recorded');
} catch (Throwable $e) {
  $pdo->rollBack();
  flash('error','Error: '.$e->getMessage());
}
header('Location: ' . base_url('approvals/index.php'));
