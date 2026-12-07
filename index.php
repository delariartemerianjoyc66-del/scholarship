<?php
require_once __DIR__ . '/db_connect.php';
$programs = $conn->query("SELECT s.*, (SELECT COUNT(*) FROM applications a WHERE a.scholarship_id=s.id AND a.status='Approved') awarded FROM scholarships s WHERE s.status='Open' AND s.deadline>=CURDATE() ORDER BY s.deadline");
include __DIR__ . '/student/header.php';
?>
<section class="p-4 p-lg-5 mb-4 rounded-4 text-white" style="background:linear-gradient(120deg,#14342b,#1f6f54)">
  <div class="row align-items-center g-3"><div class="col-lg-8">
    <p class="text-uppercase small fw-semibold mb-2">Student portal</p>
    <h1 class="display-6 fw-bold">Find support for your studies.</h1>
    <p class="lead mb-0">Browse available scholarships and submit your application online.</p>
  </div><div class="col-lg-4 text-lg-end"><a class="btn btn-light btn-lg" href="student/track.php">Check application status</a></div></div>
</section>
<div class="d-flex justify-content-between align-items-center mb-3"><div><h2 class="h4 mb-1">Open scholarships</h2><p class="text-muted mb-0">Review the requirements before applying.</p></div></div>
<div class="mb-3"><label class="form-label" for="scholarshipSearch">Search scholarships</label><input id="scholarshipSearch" class="form-control" type="search" placeholder="Search by program or sponsor" data-live-filter data-target="[data-scholarship-card]" data-empty="#scholarshipEmpty"></div>
<div class="row g-3">
<?php if (!$programs || $programs->num_rows === 0): ?><div class="col-12"><div class="alert alert-info">There are no open scholarships at the moment. Please check again later.</div></div><?php endif; ?>
<?php if ($programs): while ($p = $programs->fetch_assoc()): $remaining=max(0,(int)$p['slots']-(int)$p['awarded']); ?>
  <div class="col-md-6 col-xl-4" data-scholarship-card data-search="<?= e(strtolower($p['name'].' '.$p['sponsor'])) ?>"><article class="card h-100 p-4">
    <div class="d-flex justify-content-between gap-2"><h3 class="h5"><?= e($p['name']) ?></h3><span class="badge bg-success-subtle text-success-emphasis align-self-start">Open</span></div>
    <p class="text-muted small mb-2">Sponsored by <?= e($p['sponsor']) ?></p>
    <p class="mb-2"><?= nl2br(e($p['description'] ?: 'See the eligibility details and submit an application.')) ?></p>
    <ul class="list-unstyled small mt-auto mb-3"><li><strong>Award:</strong> <?= e(peso($p['amount'])) ?></li><li><strong>Required GPA:</strong> <?= e($p['max_gpa']) ?> or better (1.00 is best)</li><li><strong>Slots available:</strong> <?= $remaining ?></li><li><strong>Deadline:</strong> <?= e(date('M d, Y', strtotime($p['deadline']))) ?> <span class="text-muted" data-countdown="<?= e($p['deadline']) ?>"></span></li></ul>
    <div class="d-flex gap-2"><a class="btn btn-outline-primary flex-fill" href="student/scholarship.php?id=<?= (int)$p['id'] ?>">View details</a><?php if ($remaining > 0): ?><a class="btn btn-primary flex-fill" href="student/apply.php?sid=<?= (int)$p['id'] ?>">Apply</a><?php else: ?><button class="btn btn-secondary flex-fill" disabled>Slots filled</button><?php endif; ?></div>
  </article></div>
<?php endwhile; endif; ?>
<div class="col-12" id="scholarshipEmpty" data-filter-empty hidden><div class="alert alert-info mb-0">No scholarships match your search.</div></div>
</div>
<div class="text-center mt-5 pt-3 border-top"><span class="text-muted">Scholarship staff?</span> <a href="login.php">Go to the admin portal</a></div>
<?php include __DIR__ . '/student/footer.php'; ?>
