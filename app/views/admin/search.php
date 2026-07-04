<?php require __DIR__ . '/../layout/header.php'; ?>

<h1>Search Clearance Requests</h1>
<div class="card">
  <form method="GET" action="<?= $BASE_URL ?>/admin/search" style="display:flex;gap:8px;">
    <input type="text" name="q" placeholder="Clearance ID, matric number, or student name"
           value="<?= htmlspecialchars($_GET['q'] ?? '') ?>" style="flex:1;">
    <button class="btn" type="submit">Search</button>
  </form>
</div>

<?php if (!empty($results)): ?>
<div class="card">
  <table>
    <thead>
      <tr><th>Clearance ID</th><th>Student</th><th>Matric No</th><th>Status</th><th></th></tr>
    </thead>
    <tbody>
      <?php foreach ($results as $r): ?>
        <tr>
          <td class="clearance-id"><?= htmlspecialchars($r['clearance_id']) ?></td>
          <td><?= htmlspecialchars($r['full_name']) ?></td>
          <td><?= htmlspecialchars($r['matric_no']) ?></td>
          <td><span class="badge badge-<?= htmlspecialchars($r['status']) ?>"><?= htmlspecialchars($r['status']) ?></span></td>
          <td><a href="<?= $BASE_URL ?>/admin/requests/<?= (int)$r['request_id'] ?>">Review</a></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php elseif (isset($_GET['q']) && trim($_GET['q']) !== ''): ?>
  <p class="muted">No results found.</p>
<?php endif; ?>

<?php require __DIR__ . '/../layout/footer.php'; ?>
