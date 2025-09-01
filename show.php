<?php // leaves/show.php
require_once __DIR__.'/../header.php';
require_login();
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT la.*, lt.name type_name, u.name emp_name FROM leave_applications la JOIN leave_types lt ON lt.id=la.leave_type_id JOIN users u ON u.id=la.user_id WHERE la.id=?');
$stmt->execute([$id]);
$la = $stmt->fetch();
if (!$la) { echo '<div class="alert alert-danger">Not found</div>'; require_once __DIR__.'/../footer.php'; exit; }

$logs = $pdo->prepare('SELECT al.*, actor.name actor_name FROM approval_logs al JOIN users actor ON actor.id=al.actor_id WHERE application_id=? ORDER BY al.created_at ASC');
$logs->execute([$id]);
$logs = $logs->fetchAll();
?>
<h4>Application #<?= $la['id'] ?> — <?= htmlspecialchars($la['emp_name']) ?></h4>
<div class="card mb-3"><div class="card-body">
  <div><strong>Type:</strong> <?= htmlspecialchars($la['type_name']) ?></div>
  <div><strong>Dates:</strong> <?= $la['start_date'] ?> → <?= $la['end_date'] ?> (<?= $la['days'] ?> working days)</div>
  <div><strong>Status:</strong> <?= $la['status'] ?></div>
  <div><strong>Reason:</strong><br><?= nl2br(htmlspecialchars($la['reason'])) ?></div>
</div></div>
<h5>History</h5>
<ul class="list-group">
  <?php foreach ($logs as $log): ?>
    <li class="list-group-item">
      <strong><?= htmlspecialchars($log['actor_name']) ?></strong> — <?= $log['action'] ?>
      <div class="small text-muted"><?= $log['created_at'] ?></div>
      <?php if ($log['comment']): ?><div><?= nl2br(htmlspecialchars($log['comment'])) ?></div><?php endif; ?>
    </li>
  <?php endforeach; ?>
</ul>
<?php require_once __DIR__.'/../footer.php';