<?php require __DIR__ . '/../layout/header.php'; ?>

<h1>My Profile</h1>
<div class="card" style="max-width:520px;">
  <p><strong>Name:</strong> <?= htmlspecialchars($_SESSION['full_name']) ?></p>
  <p><strong>Email:</strong> <?= htmlspecialchars($_SESSION['email']) ?></p>
  <p><strong>Matric No:</strong> <?= htmlspecialchars($student['matric_no']) ?></p>
  <hr style="border:none;border-top:1px solid var(--border);margin:18px 0;">
  <form method="POST" action="<?= $BASE_URL ?>/student/profile">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
    <div class="form-group">
      <label>Department</label>
      <input type="text" name="department" value="<?= htmlspecialchars($student['department'] ?? '') ?>">
    </div>
    <div class="form-group">
      <label>Level</label>
      <input type="text" name="level" value="<?= htmlspecialchars($student['level'] ?? '') ?>">
    </div>
    <button class="btn" type="submit">Save Changes</button>
  </form>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
