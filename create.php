<?php // users/create.php
require_once __DIR__.'/../header.php';
require_login();
require_role('hr');

$supervisors = $pdo->query("SELECT id,name FROM users WHERE role IN ('supervisor','hr') ORDER BY name")->fetchAll();
?>
<h4>Create User</h4>
<form method="post" action="store.php" class="row g-3">
  <div class="col-md-6"><label class="form-label">Name</label><input name="name" class="form-control" required></div>
  <div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required></div>
  <div class="col-md-6"><label class="form-label">Password</label><input type="text" name="password" class="form-control" value="Password@123" required></div>
  <div class="col-md-6"><label class="form-label">Department</label><input name="department" class="form-control"></div>
  <div class="col-md-6">
    <label class="form-label">Role</label>
    <select name="role" class="form-select" required>
      <option value="employee">Employee</option>
      <option value="supervisor">Supervisor</option>
      <option value="hr">HR</option>
    </select>
  </div>
  <div class="col-md-6">
    <label class="form-label">Supervisor</label>
    <select name="supervisor_id" class="form-select">
      <option value="">None</option>
      <?php foreach ($supervisors as $s): ?>
        <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['name']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-12"><button class="btn btn-primary">Save</button></div>
</form>
<?php require_once __DIR__.'/../footer.php';