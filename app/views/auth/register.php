<?php require __DIR__ . '/../layout/header.php'; ?>
<div class="card auth-card">
  <h1>Student Registration</h1>
  <p class="muted">Create an account to submit and track clearance requests.</p>
  <form method="POST" action="<?= $BASE_URL ?>/register">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Auth::csrfToken()) ?>">
    <div class="form-group">
      <label>Full Name</label>
      <input type="text" name="full_name" required autofocus>
    </div>
    <div class="form-group">
      <label>Email</label>
      <input type="email" name="email" required>
    </div>
    <div class="form-group">
      <label>Matric Number</label>
      <input type="text" name="matric_no" required>
    </div>
    <div class="form-row">
      <div class="form-group">
        <label>Department</label>
        <input type="text" name="department">
      </div>
      <div class="form-group">
        <label>Level</label>
        <input type="text" name="level" placeholder="e.g. 400L">
      </div>
    </div>
    <div class="form-row">
      <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" required minlength="6">
      </div>
      <div class="form-group">
        <label>Confirm Password</label>
        <input type="password" name="confirm_password" required minlength="6">
      </div>
    </div>
    <button class="btn" type="submit" style="width:100%;">Create Account</button>
  </form>
  <p class="muted" style="margin-top:16px;">
    Already have an account? <a href="<?= $BASE_URL ?>/login">Log in</a>
  </p>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>
