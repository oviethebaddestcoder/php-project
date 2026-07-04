<?php
/** Expects: $BASE_URL, $APP available (global) */
global $BASE_URL, $APP;
$user = Auth::user();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($APP['app_name']) ?></title>
  <link rel="stylesheet" href="<?= $BASE_URL ?>/assets/css/style.css">
</head>
<body>
<div class="navbar">
  <div class="brand">Student <span>Clearance</span> System</div>
  <nav>
    <?php if ($user): ?>
      <?php if ($user['role'] === 'admin'): ?>
        <a href="<?= $BASE_URL ?>/admin/dashboard">Dashboard</a>
        <a href="<?= $BASE_URL ?>/admin/search">Search</a>
        <a href="<?= $BASE_URL ?>/admin/logs">Activity Logs</a>
      <?php else: ?>
        <a href="<?= $BASE_URL ?>/student/dashboard">Dashboard</a>
        <a href="<?= $BASE_URL ?>/student/search">Find by Clearance ID</a>
        <a href="<?= $BASE_URL ?>/student/profile">Profile</a>
      <?php endif; ?>
      <a href="<?= $BASE_URL ?>/logout">Logout (<?= htmlspecialchars($user['full_name']) ?>)</a>
    <?php else: ?>
      <a href="<?= $BASE_URL ?>/login">Login</a>
      <a href="<?= $BASE_URL ?>/register">Register</a>
    <?php endif; ?>
  </nav>
</div>
<div class="container">
  <?php if ($msg = Flash::get('error')): ?>
    <div class="alert alert-error"><?= htmlspecialchars($msg) ?></div>
  <?php endif; ?>
  <?php if ($msg = Flash::get('success')): ?>
    <div class="alert alert-success"><?= htmlspecialchars($msg) ?></div>
  <?php endif; ?>
