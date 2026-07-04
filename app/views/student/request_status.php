<?php require __DIR__ . '/../layout/header.php'; ?>

<div class="top-actions">
  <div>
    <h1>Clearance Request <span class="clearance-id"><?= htmlspecialchars($request['clearance_id']) ?></span></h1>
    <p class="muted">Session: <?= htmlspecialchars($request['session'] ?: '-') ?> &middot; Submitted <?= htmlspecialchars(date('M d, Y g:i A', strtotime($request['created_at']))) ?></p>
  </div>
  <span class="badge badge-<?= htmlspecialchars($request['status']) ?>" style="font-size:14px;padding:6px 16px;"><?= htmlspecialchars($request['status']) ?></span>
</div>

<div class="card">
  <h2>Unit-by-Unit Status</h2>
  <ul class="unit-list">
    <?php foreach ($units as $u): ?>
      <li>
        <div>
          <strong><?= htmlspecialchars($u['unit_name']) ?></strong>
          <?php if (!empty($u['remark'])): ?>
            <div class="muted"><?= htmlspecialchars($u['remark']) ?></div>
          <?php endif; ?>
        </div>
        <span class="badge badge-<?= htmlspecialchars($u['unit_status']) ?>"><?= htmlspecialchars($u['unit_status']) ?></span>
      </li>
    <?php endforeach; ?>
  </ul>
</div>

<?php if ($request['status'] === 'Pending'): ?>
<div class="card">
  <form method="POST" action="<?= $BASE_URL ?>/student/requests/<?= (int)$request['request_id'] ?>/delete"
        onsubmit="return confirm('Withdraw this clearance request?');">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Auth::csrfToken()) ?>">
    <button class="btn btn-danger" type="submit">Withdraw Request</button>
  </form>
</div>
<?php endif; ?>

<a href="<?= $BASE_URL ?>/student/dashboard">&larr; Back to dashboard</a>

<?php require __DIR__ . '/../layout/footer.php'; ?>
