<?php // users/index.php
require_once __DIR__.'/../header.php';
require_login();
require_role('hr');
$rows = $pdo->query('SELECT u.id,u.name,u.email,u.role,u.department,(SELECT name FROM users s WHERE s.id=u.supervisor_id) supervisor FROM users u ORDER BY u.created_at DESC')->fetchAll();
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4>Users</h4>
  <a class="btn btn-primary" href="create.php">Add User</a>
</div>
<div class="table-responsive">
  <table class="table table-striped table-bordered align-middle">
    <thead><tr><th>#</th><th>Name</th><th>Email</th><th>Role</th><th>Department</th><th>Supervisor</th></tr></thead>
    <tbody>
      <?php foreach ($rows as $i=>$r): ?>
        <tr>
          <td><?= $i+1 ?></td>
          <td><?= htmlspecialchars($r['name']) ?></td>
          <td><?= htmlspecialchars($r['email']) ?></td>
          <td><span class="badge text-bg-secondary"><?= $r['role'] ?></span></td>
          <td><?= htmlspecialchars($r['department']) ?></td>
          <td><?= htmlspecialchars($r['supervisor'] ?? '-') ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php require_once __DIR__.'/../footer.php';