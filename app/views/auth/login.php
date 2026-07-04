<?php require __DIR__ . '/../layout/header.php'; ?>
<div class="card auth-card">
  <h1>Log In</h1>
  <p class="muted">Access your clearance dashboard.</p>
  <form method="POST" action="<?= $BASE_URL ?>/login">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
    <div class="form-group">
      <label>Email</label>
      <input type="email" name="email" required autofocus>
    </div>
    <div class="form-group">
      <label>Password</label>
      <input type="password" name="password" required>
    </div>
    <button class="btn" type="submit" style="width:100%;">Log In</button>
  </form>
  <p class="muted" style="margin-top:16px;">
    No account? <a href="<?= $BASE_URL ?>/register">Register as a student</a>
  </p>
  <p class="muted" style="font-size:12px;">
    Admin demo login: admin@clearance.edu / Admin@123
  </p>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>
