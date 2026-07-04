<?php require __DIR__ . '/../layout/header.php'; ?>

<h1>Activity Logs</h1>
<div class="card">
  <?php if (empty($logs)): ?>
    <p class="muted">No activity recorded yet.</p>
  <?php else: ?>
    <table>
      <thead><tr><th>User</th><th>Action</th><th>Timestamp</th></tr></thead>
      <tbody>
        <?php foreach ($logs as $l): ?>
          <tr>
            <td><?= htmlspecialchars($l['full_name'] ?? 'System') ?></td>
            <td><?= htmlspecialchars($l['action']) ?></td>
            <td><?= htmlspecialchars(date('M d, Y g:i A', strtotime($l['timestamp']))) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
