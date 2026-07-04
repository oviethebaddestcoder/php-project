<?php require __DIR__ . '/../layout/header.php'; ?>

<div class="top-actions">
  <div>
    <h1>Request <span class="clearance-id"><?= htmlspecialchars($request['clearance_id']) ?></span></h1>
    <p class="muted">
      <?= htmlspecialchars($request['full_name']) ?> &middot;
      <?= htmlspecialchars($request['matric_no']) ?> &middot;
      <?= htmlspecialchars($request['department'] ?: 'No department') ?> &middot;
      Session <?= htmlspecialchars($request['session'] ?: '-') ?>
    </p>
  </div>
  <span class="badge badge-<?= htmlspecialchars($request['status']) ?>" style="font-size:14px;padding:6px 16px;"><?= htmlspecialchars($request['status']) ?></span>
</div>

<div class="card">
  <h2>Clearance Units</h2>
  <ul class="unit-list">
    <?php foreach ($units as $u): ?>
      <li>
        <div style="flex:1;min-width:200px;">
          <strong><?= htmlspecialchars($u['unit_name']) ?></strong>
          <span class="badge badge-<?= htmlspecialchars($u['unit_status']) ?>"><?= htmlspecialchars($u['unit_status']) ?></span>
          <?php if (!empty($u['remark'])): ?>
            <div class="muted"><?= htmlspecialchars($u['remark']) ?></div>
          <?php endif; ?>
        </div>
        <form method="POST" action="<?= $BASE_URL ?>/admin/units/<?= (int)$u['unit_id'] ?>" style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
          <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
          <select name="unit_status">
            <option value="Pending" <?= $u['unit_status'] === 'Pending' ? 'selected' : '' ?>>Pending</option>
            <option value="Approved" <?= $u['unit_status'] === 'Approved' ? 'selected' : '' ?>>Approved</option>
            <option value="Rejected" <?= $u['unit_status'] === 'Rejected' ? 'selected' : '' ?>>Rejected</option>
          </select>
          <input type="text" name="remark" placeholder="Remark (optional)" value="<?= htmlspecialchars($u['remark'] ?? '') ?>" style="width:180px;">
          <button class="btn btn-sm" type="submit">Update</button>
        </form>
        <form method="POST" action="<?= $BASE_URL ?>/admin/units/<?= (int)$u['unit_id'] ?>/delete"
              onsubmit="return confirm('Remove this clearance unit?');">
          <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
          <button class="btn btn-sm btn-danger" type="submit">Remove</button>
        </form>
      </li>
    <?php endforeach; ?>
  </ul>

  <form method="POST" action="<?= $BASE_URL ?>/admin/requests/<?= (int)$request['request_id'] ?>/units"
        style="margin-top:16px;display:flex;gap:8px;">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
    <input type="text" name="unit_name" placeholder="Add another unit (e.g. Sports Complex)" style="flex:1;" required>
    <button class="btn btn-sm btn-secondary" type="submit">+ Add Unit</button>
  </form>
</div>

<div class="card">
  <h2>Override Overall Status</h2>
  <p class="muted">Overall status is normally computed automatically from the units above.</p>
  <form method="POST" action="<?= $BASE_URL ?>/admin/requests/<?= (int)$request['request_id'] ?>/status" style="display:flex;gap:8px;">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
    <select name="status">
      <option value="Pending" <?= $request['status'] === 'Pending' ? 'selected' : '' ?>>Pending</option>
      <option value="Approved" <?= $request['status'] === 'Approved' ? 'selected' : '' ?>>Approved</option>
      <option value="Rejected" <?= $request['status'] === 'Rejected' ? 'selected' : '' ?>>Rejected</option>
    </select>
    <button class="btn btn-sm" type="submit">Set Status</button>
  </form>
</div>

<?php if (!empty($approvals)): ?>
<div class="card">
  <h2>Approval History</h2>
  <table>
    <thead><tr><th>Admin</th><th>Action</th><th>Note</th><th>Date</th></tr></thead>
    <tbody>
      <?php foreach ($approvals as $a): ?>
        <tr>
          <td><?= htmlspecialchars($a['admin_name']) ?></td>
          <td><span class="badge badge-<?= htmlspecialchars($a['action']) ?>"><?= htmlspecialchars($a['action']) ?></span></td>
          <td><?= htmlspecialchars($a['note'] ?? '-') ?></td>
          <td><?= htmlspecialchars(date('M d, Y g:i A', strtotime($a['date']))) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php endif; ?>

<div class="card">
  <form method="POST" action="<?= $BASE_URL ?>/admin/requests/<?= (int)$request['request_id'] ?>/delete"
        onsubmit="return confirm('Permanently delete this clearance request and all its units?');">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
    <button class="btn btn-danger" type="submit">Delete Request</button>
  </form>
</div>

<a href="<?= $BASE_URL ?>/admin/dashboard">&larr; Back to dashboard</a>

<?php require __DIR__ . '/../layout/footer.php'; ?>
