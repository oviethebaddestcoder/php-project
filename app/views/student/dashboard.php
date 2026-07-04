<?php require __DIR__ . '/../layout/header.php'; ?>

<div class="top-actions">
  <div>
    <h1>My Clearance Requests</h1>
    <p class="muted">Matric No: <?= htmlspecialchars($student['matric_no']) ?> &middot; <?= htmlspecialchars($student['department'] ?: 'No department set') ?></p>
  </div>
  <a class="btn" href="<?= $BASE_URL ?>/student/requests/new">+ New Clearance Request</a>
</div>

<div class="card">
  <?php if (empty($requests)): ?>
    <p class="muted">You have not submitted any clearance requests yet.</p>
  <?php else: ?>
    <table>
      <thead>
        <tr>
          <th>Clearance ID</th>
          <th>Session</th>
          <th>Status</th>
          <th>Submitted</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($requests as $r): ?>
          <tr>
            <td class="clearance-id"><?= htmlspecialchars($r['clearance_id']) ?></td>
            <td><?= htmlspecialchars($r['session'] ?: '-') ?></td>
            <td><span class="badge badge-<?= htmlspecialchars($r['status']) ?>"><?= htmlspecialchars($r['status']) ?></span></td>
            <td><?= htmlspecialchars(date('M d, Y', strtotime($r['created_at']))) ?></td>
            <td><a href="<?= $BASE_URL ?>/student/requests/<?= (int)$r['request_id'] ?>">View</a></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
