<?php // header.php
require_once __DIR__.'/config.php';
require_once __DIR__.'/helpers.php';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>MoPSE Leave LMS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand" href="<?= base_url('index.php') ?>">MoPSE LMS</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarsExample" aria-controls="navbarsExample" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarsExample">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <?php if (is_logged_in()): $u = user(); ?>
          <li class="nav-item"><a class="nav-link" href="<?= base_url('leaves/apply.php') ?>">Apply Leave</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= base_url('leaves/my.php') ?>">My Applications</a></li>
          <?php if ($u['role'] === 'supervisor' || $u['role'] === 'hr'): ?>
            <li class="nav-item"><a class="nav-link" href="<?= base_url('approvals/index.php') ?>">Approvals</a></li>
          <?php endif; ?>
          <?php if ($u['role'] === 'hr'): ?>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Admin</a>
              <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="<?= base_url('users/index.php') ?>">Users</a></li>
                <li><a class="dropdown-item" href="<?= base_url('reports/index.php') ?>">Reports</a></li>
              </ul>
            </li>
          <?php endif; ?>
        <?php endif; ?>
      </ul>
      <ul class="navbar-nav ms-auto">
        <?php if (is_logged_in()): ?>
          <li class="nav-item"><span class="navbar-text me-3">Hello, <?= htmlspecialchars(user()['name']) ?></span></li>
          <li class="nav-item"><a class="nav-link" href="<?= base_url('auth/logout.php') ?>">Logout</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="<?= base_url('auth/login.php') ?>">Login</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
<div class="container py-4">
<?php if ($m = flash('success')): ?><div class="alert alert-success"><?= htmlspecialchars($m) ?></div><?php endif; ?>
<?php if ($m = flash('error')): ?><div class="alert alert-danger"><?= htmlspecialchars($m) ?></div><?php endif; ?>