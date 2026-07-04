<?php require __DIR__ . '/../layout/header.php'; ?>

<h1>New Clearance Request</h1>
<div class="card" style="max-width:520px;">
  <form method="POST" action="<?= $BASE_URL ?>/student/requests">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
    <div class="form-group">
      <label>Academic Session</label>
      <input type="text" name="session" placeholder="e.g. 2025/2026" required autofocus>
    </div>
    <p class="muted">
      Submitting will create a unique Clearance ID and automatically open clearance
      units for: <?= htmlspecialchars(implode(', ', $GLOBALS['APP']['clearance_units'])) ?>.
    </p>
    <button class="btn" type="submit">Submit Request</button>
    <a class="btn btn-secondary" href="<?= $BASE_URL ?>/student/dashboard">Cancel</a>
  </form>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
