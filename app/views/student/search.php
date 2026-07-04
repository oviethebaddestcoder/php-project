<?php require __DIR__ . '/../layout/header.php'; ?>

<h1>Find a Clearance Request</h1>
<div class="card" style="max-width:520px;">
  <form method="GET" action="<?= $BASE_URL ?>/student/search/results">
    <div class="form-group">
      <label>Clearance ID</label>
      <input type="text" name="clearance_id" placeholder="e.g. CLR-2026-4F82K1" required autofocus>
    </div>
    <button class="btn" type="submit">Search</button>
  </form>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
