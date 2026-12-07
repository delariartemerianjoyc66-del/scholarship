<?php
require_once 'db_connect.php';
require_login();
$rows = $conn->query("SELECT s.*,
    (SELECT COUNT(*) FROM applications WHERE scholarship_id=s.id) apps,
    (SELECT COUNT(*) FROM applications WHERE scholarship_id=s.id AND status='Approved') approved
    FROM scholarships s ORDER BY s.deadline");
include 'header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h4 mb-0">Scholarship programs</h1>
  <a class="btn btn-primary btn-sm" href="scholarship_form.php">+ New program</a>
</div>
<div class="card p-3"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
  <thead><tr><th>Program</th><th>Award</th><th>Required GPA</th><th>Slots</th><th>Applicants</th><th>Deadline</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
  <tbody>
  <?php if ($rows->num_rows === 0): ?><tr><td colspan="8" class="text-center text-muted py-4">No programs yet. Add the first one.</td></tr><?php endif; ?>
  <?php while ($r = $rows->fetch_assoc()):
    $expired = strtotime($r['deadline']) < strtotime('today'); ?>
    <tr>
      <td class="fw-semibold"><?= e($r['name']) ?><div class="small text-muted fw-normal"><?= e($r['sponsor']) ?></div></td>
      <td><?= e(peso($r['amount'])) ?></td>
      <td><?= e($r['max_gpa']) ?> or better</td>
      <td><?= (int)$r['approved'] ?> / <?= (int)$r['slots'] ?></td>
      <td><a href="applications.php?sid=<?= (int)$r['id'] ?>"><?= (int)$r['apps'] ?></a></td>
      <td><?= e(date('M d, Y', strtotime($r['deadline']))) ?><?= $expired ? ' <span class="badge bg-secondary">Passed</span>' : '' ?></td>
      <td><?= badge($r['status']) ?></td>
      <td class="text-end text-nowrap">
        <a class="btn btn-sm btn-outline-primary" href="scholarship_form.php?id=<?= (int)$r['id'] ?>">Edit</a>
        <form method="post" action="scholarship_delete.php" class="d-inline" data-confirm="Delete this program? If it has applications, it will be preserved and deletion will be blocked.">
          <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
          <button class="btn btn-sm btn-outline-danger">Delete</button>
        </form>
      </td>
    </tr>
  <?php endwhile; ?>
  </tbody></table></div></div>
<?php include 'footer.php'; ?>
