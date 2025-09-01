<?php // leaves/apply.php
require_once __DIR__.'/../header.php';
require_login();
$types = $pdo->query('SELECT lt.id, lt.name, lt.code, lb.balance_days FROM leave_types lt JOIN leave_balances lb ON lb.leave_type_id=lt.id AND lb.user_id='. (int)user()['id'] .' ORDER BY lt.name')->fetchAll();
?>
<h4>Apply for Leave</h4>
<form class="row g-3" method="post" action="<?= base_url('leaves/store.php') ?>">
  <div class="col-md-6">
    <label class="form-label">Leave Type</label>
    <select name="leave_type_id" class="form-select" required>
      <?php foreach ($types as $t): ?>
        <option value="<?= $t['id'] ?>"><?= htmlspecialchars($t['name']) ?> (Balance: <?= $t['balance_days'] ?> days)</option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-md-3"><label class="form-label">Start Date</label><input type="date" name="start_date" class="form-control" required></div>
  <div class="col-md-3"><label class="form-label">End Date</label><input type="date" name="end_date" class="form-control" required></div>
  <div class="col-12"><label class="form-label">Reason</label><textarea name="reason" class="form-control" rows="3"></textarea></div>
  <div class="col-12"><button class="btn btn-primary">Submit</button></div>
</form>
<?php require_once __DIR__.'/../footer.php';