<?php // auth/login.php
require_once __DIR__.'/../header.php';
if (is_logged_in()) { header('Location: ' . base_url('index.php')); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = trim($_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';

  $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
  $stmt->execute([$email]);
  $u = $stmt->fetch();

  if ($u && password_verify($password, $u['password_hash'])) {
    $_SESSION['user'] = [
      'id' => $u['id'], 'name' => $u['name'], 'email' => $u['email'],
      'role' => $u['role'], 'department' => $u['department'], 'supervisor_id' => $u['supervisor_id']
    ];
    header('Location: ' . base_url('index.php')); exit;
  }
  flash('error','Invalid credentials');
}
?>
<div class="row justify-content-center">
  <div class="col-md-5">
    <div class="card shadow-sm">
      <div class="card-body">
        <h4 class="mb-3">Sign in</h4>
        <form method="post" action="<?= base_url('auth/login.php') ?>">
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
          </div>
          <button class="btn btn-primary w-100">Login</button>
        </form>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__.'/../footer.php';