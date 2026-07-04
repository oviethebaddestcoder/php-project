<?php require __DIR__ . '/../layout/header.php'; ?>

<h1>Admin Dashboard</h1>

<div class="stats">
  <div class="stat"><div class="num"><?= $total ?></div><div class="label">Total Requests</div></div>
  <div class="stat"><div class="num"><?= $pending ?></div><div class="label">Pending</div></div>
  <div class="stat"><div class="num"><?= $approved ?></div><div class="label">Approved</div></div>
  <div class="stat"><div class="num"><?= $rejected ?></div><div class="label">Rejected</div></div>
</div>

<div class="card">
  <div class="top-actions">
    <h2 style="margin:0;">All Clearance Requests</h2>
    <a href="<?= $BASE_URL ?>/admin/search">Search by ID / Name / Matric</a>
  </div>
  <?php if (empty($requests)): ?>
    <p class="muted">No clearance requests submitted yet.</p>
  <?php else: ?>
    <table>
      <thead>
        <tr>
          <th>Clearance ID</th>
          <th>Student</th>
          <th>Matric No</th>
          <th>Status</th>
          <th>Submitted</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($requests as $r): ?>
          <tr>
            <td class="clearance-id"><?= htmlspecialchars($r['clearance_id']) ?></td>
            <td><?= htmlspecialchars($r['full_name']) ?></td>
            <td><?= htmlspecialchars($r['matric_no']) ?></td>
            <td><span class="badge badge-<?= htmlspecialchars($r['status']) ?>"><?= htmlspecialchars($r['status']) ?></span></td>
            <td><?= htmlspecialchars(date('M d, Y', strtotime($r['created_at']))) ?></td>
            <td><a href="<?= $BASE_URL ?>/admin/requests/<?= (int)$r['request_id'] ?>">Review</a></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
