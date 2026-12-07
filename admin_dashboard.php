<?php
require_once 'db_connect.php';
require_login();

$t = $conn->query("SELECT COUNT(*) total, SUM(status='Pending') p, SUM(status='Approved') a, SUM(status='Rejected') r FROM applications")->fetch_assoc();
$awarded = $conn->query("SELECT COALESCE(SUM(s.amount),0) t FROM applications a JOIN scholarships s ON s.id=a.scholarship_id WHERE a.status='Approved'")->fetch_assoc()['t'];
$programs = $conn->query("SELECT s.*,
    (SELECT COUNT(*) FROM applications WHERE scholarship_id=s.id) apps,
    (SELECT COUNT(*) FROM applications WHERE scholarship_id=s.id AND status='Approved') approved
    FROM scholarships s ORDER BY s.deadline");
$recent = $conn->query("SELECT a.*, s.name sname FROM applications a JOIN scholarships s ON s.id=a.scholarship_id ORDER BY a.date_applied DESC, a.id DESC LIMIT 6");
$deadlines = $conn->query("SELECT id,name,deadline,status FROM scholarships WHERE status='Open' AND deadline BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 14 DAY) ORDER BY deadline LIMIT 5");

include 'header.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3"><div><p class="text-muted small mb-1">ADMIN WORKSPACE</p><h1 class="h3 mb-0">Dashboard</h1></div><a class="btn btn-primary" href="applications.php?status=Pending">Review pending applications</a></div>

<div class="row g-3 mb-4">
  <div class="col-6 col-lg"><a class="stat-link" href="applications.php"><div class="card stat p-3 h-100"><div class="text-muted small">Applications</div><div class="fs-3 fw-bold"><?= (int)$t['total'] ?></div><span class="small text-primary">View all →</span></div></a></div>
  <div class="col-6 col-lg"><a class="stat-link" href="applications.php?status=Pending"><div class="card stat p-3 h-100"><div class="text-muted small">Pending review</div><div class="fs-3 fw-bold"><?= (int)$t['p'] ?></div><span class="small text-primary">Review queue →</span></div></a></div>
  <div class="col-6 col-lg"><a class="stat-link" href="applications.php?status=Approved"><div class="card stat p-3 h-100"><div class="text-muted small">Approved</div><div class="fs-3 fw-bold"><?= (int)$t['a'] ?></div><span class="small text-primary">View approved →</span></div></a></div>
  <div class="col-6 col-lg"><a class="stat-link" href="applications.php?status=Rejected"><div class="card stat p-3 h-100"><div class="text-muted small">Rejected</div><div class="fs-3 fw-bold"><?= (int)$t['r'] ?></div><span class="small text-primary">View rejected →</span></div></a></div>
  <div class="col-12 col-lg-3"><div class="card stat p-3 h-100"><div class="text-muted small">Total awarded</div><div class="fs-3 fw-bold"><?= peso($awarded) ?></div><span class="small text-muted">Based on approved applications</span></div></div>
</div>

<div class="row g-4">
  <div class="col-lg-8">
    <div class="card p-3">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <h2 class="h6 mb-0">Scholarship programs</h2>
        <a href="scholarship_form.php" class="btn btn-sm btn-outline-primary">+ New program</a>
      </div>
      <div class="table-responsive"><table class="table align-middle mb-0">
        <thead><tr><th>Program</th><th>Deadline</th><th style="min-width:150px">Slots filled</th><th>Status</th></tr></thead>
        <tbody>
        <?php if ($programs->num_rows === 0): ?><tr><td colspan="4" class="text-muted text-center py-3">No programs yet.</td></tr><?php endif; ?>
        <?php while ($p = $programs->fetch_assoc()):
          $pct = $p['slots'] > 0 ? min(100, round($p['approved'] / $p['slots'] * 100)) : 0; ?>
          <tr>
            <td><a class="text-decoration-none fw-semibold" href="applications.php?sid=<?= (int)$p['id'] ?>"><?= e($p['name']) ?></a>
              <div class="small text-muted"><?= (int)$p['apps'] ?> applicant(s)</div></td>
            <td><?= e(date('M d, Y', strtotime($p['deadline']))) ?></td>
            <td><div class="progress" style="height:8px"><div class="progress-bar bg-success" style="width:<?= $pct ?>%"></div></div>
              <div class="small text-muted"><?= (int)$p['approved'] ?> of <?= (int)$p['slots'] ?></div></td>
            <td><?= badge($p['status']) ?></td>
          </tr>
        <?php endwhile; ?>
        </tbody></table></div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="card p-3 mb-4">
      <h2 class="h6 mb-1">Deadlines coming up</h2><p class="text-muted small">Open programs due within 14 days</p>
      <?php if (!$deadlines || $deadlines->num_rows===0): ?><p class="small mb-0">No upcoming deadlines.</p><?php else: ?><ul class="list-group list-group-flush">
        <?php while($d=$deadlines->fetch_assoc()): $days=(int)floor((strtotime($d['deadline'])-strtotime(date('Y-m-d')))/86400); ?>
          <li class="list-group-item px-0 d-flex justify-content-between gap-2"><a href="scholarship_form.php?id=<?= (int)$d['id'] ?>" class="text-decoration-none"><?= e($d['name']) ?></a><span class="badge <?= $days<=3?'text-bg-warning':'text-bg-light' ?>"><?= $days===0?'Today':$days.'d' ?></span></li>
        <?php endwhile; ?></ul><?php endif; ?>
    </div>
    <div class="card p-3">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <h2 class="h6 mb-0">Recent applications</h2>
        <a href="applications.php" class="btn btn-sm btn-outline-secondary">View all</a>
      </div>
      <ul class="list-group list-group-flush">
        <?php while ($r = $recent->fetch_assoc()): ?>
        <li class="list-group-item px-0 d-flex justify-content-between align-items-start">
          <div><a class="text-decoration-none fw-semibold" href="application_view.php?id=<?= (int)$r['id'] ?>"><?= e($r['full_name']) ?></a>
            <div class="small text-muted"><?= e($r['sname']) ?></div></div>
          <?= badge($r['status']) ?>
        </li>
        <?php endwhile; ?>
      </ul>
    </div>
  </div>
</div>
<?php include 'footer.php'; ?>
