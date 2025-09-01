<?php
require_once __DIR__.'/config.php';

$email = 'admin@mopse.gov.zw';
$exists = $pdo->prepare('SELECT id FROM users WHERE email=?');
$exists->execute([$email]);
if (!$exists->fetch()) {
  $stmt = $pdo->prepare('INSERT INTO users (name,email,password_hash,role,department) VALUES (?,?,?,?,?)');
  $stmt->execute(['HR Admin',$email,password_hash('Password@123', PASSWORD_DEFAULT),'hr','Human Resources']);
  $user_id = (int)$pdo->lastInsertId();
  // Seed balances for the seeded admin
  $types = $pdo->query('SELECT id, default_days FROM leave_types')->fetchAll();
  $ins = $pdo->prepare('INSERT INTO leave_balances (user_id,leave_type_id,balance_days) VALUES (?,?,?)');
  foreach ($types as $t) {
    $ins->execute([$user_id, $t['id'], $t['default_days']]);
  }
}
echo 'Seeded HR admin: '.$email.' / Password@123';