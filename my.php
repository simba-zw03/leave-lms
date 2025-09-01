<?php // leaves/my.php
require_once __DIR__.'/../header.php';
require_login();
$u = user();
$rows = $pdo->prepare('SELECT la.*, lt.name type_name FROM leave_applications la JOIN leave_types lt ON lt.id=la.leave_type_id WHERE la.user_id=? ORDER BY la.created_at DESC');
$rows->execute([$u['id']]);
$rows = $rows->fetchAll();
?>
<h4>My Leave Applications</h4>
<div class="table-responsive">
  <table class="table table-striped table-bordered align-middle">
    <thead><tr><th>#</th><th>Type</th><th>Dates</th><th>Days</th><th>Status</th><th>Action</th></tr></thead>
    <tbody>
      <?php foreach ($rows as $i=>$r): ?>
        <tr>
          <td><?= $i+1 ?></td>
          <td><?= htmlspecialchars($r['type_name']) ?></td>
          <td><?= htmlspecialchars($r['start_date']) ?> → <?= htmlspecialchars($r['end_date']) ?></td>
          <td><?= $r['days'] ?></td>
          <td>
            <?php $map=['pending_supervisor'=>'warning','pending_hr'=>'info','approved'=>'success','rejected'=>'danger']; ?>
            <span class="badge text-bg-<?= $map[$r['status']] ?? 'secondary' ?>"><?= $r['status'] ?></span>
          </td>
          <td><a class="btn btn-sm btn-outline-primary" href="show.php?id=<?= $r['id'] ?>">View</a></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php require_once __DIR__.'/../footer.php';