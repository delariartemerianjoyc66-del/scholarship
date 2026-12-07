<?php
require_once 'db_connect.php';
require_login();

$id = (int)($_GET['id'] ?? 0);
$s = $conn->prepare("SELECT a.*, s.name sname, s.sponsor, s.amount, s.slots, s.max_gpa, s.deadline
    FROM applications a JOIN scholarships s ON s.id=a.scholarship_id WHERE a.id=?");
$s->bind_param("i", $id); $s->execute();
$a = $s->get_result()->fetch_assoc();
if (!$a) { flash('danger', 'Application not found.'); header("Location: applications.php"); exit; }

$c = $conn->prepare("SELECT COUNT(*) c FROM applications WHERE scholarship_id=? AND status='Approved' AND id<>?");
$c->bind_param("ii", $a['scholarship_id'], $id); $c->execute();
$slotsLeft = (int)$a['slots'] - (int)$c->get_result()->fetch_assoc()['c'];
$ok = eligible($a['gpa'], $a['max_gpa']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $decision = $_POST['decision'] ?? '';
    $remarks = trim($_POST['remarks'] ?? '');
    if (!in_array($decision, ['Pending','Approved','Rejected'], true)) {
        flash('danger', 'Choose a valid decision.');
    } elseif ($decision === 'Approved' && !$ok) {
        flash('danger', 'Cannot approve: GPA ' . $a['gpa'] . ' does not meet the requirement of ' . $a['max_gpa'] . ' or better.');
    } elseif ($decision === 'Approved' && $slotsLeft <= 0) {
        flash('danger', 'Cannot approve: all slots for this scholarship are filled.');
    } else {
        $u = $conn->prepare("UPDATE applications SET status=?, remarks=?, date_reviewed=IF(?='Pending', NULL, NOW()) WHERE id=?");
        $u->bind_param("sssi", $decision, $remarks, $decision, $id);
        $u->execute();
        flash('success', "Application marked as $decision.");
    }
    header("Location: application_view.php?id=$id"); exit;
}
include 'header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h4 mb-0">Application review</h1>
  <div class="d-flex gap-2 no-print">
    <button class="btn btn-outline-secondary btn-sm" onclick="window.print()">Print</button>
    <a class="btn btn-outline-primary btn-sm" href="application_form.php?id=<?= $id ?>">Edit</a>
    <a class="btn btn-outline-secondary btn-sm" href="applications.php">Back</a>
  </div>
</div>

<div class="row g-4">
  <div class="col-lg-7"><div class="card p-4">
    <div class="d-flex justify-content-between mb-3"><h2 class="h5 mb-0"><?= e($a['full_name']) ?></h2><?= badge($a['status']) ?></div>
    <dl class="row mb-0">
      <dt class="col-sm-4">Student ID</dt><dd class="col-sm-8"><?= e($a['student_id']) ?></dd>
      <dt class="col-sm-4">Email</dt><dd class="col-sm-8"><?= e($a['email']) ?></dd>
      <dt class="col-sm-4">Contact</dt><dd class="col-sm-8"><?= e($a['contact']) ?></dd>
      <dt class="col-sm-4">Course</dt><dd class="col-sm-8"><?= e($a['course']) ?>, <?= e($a['year_level']) ?></dd>
      <dt class="col-sm-4">GPA</dt><dd class="col-sm-8"><?= e($a['gpa']) ?></dd>
      <dt class="col-sm-4">Date applied</dt><dd class="col-sm-8"><?= e(date('M d, Y g:i A', strtotime($a['date_applied']))) ?></dd>
      <dt class="col-sm-4">Reviewed</dt><dd class="col-sm-8"><?= $a['date_reviewed'] ? e(date('M d, Y g:i A', strtotime($a['date_reviewed']))) : 'Not yet' ?></dd>
      <dt class="col-sm-4">Statement</dt><dd class="col-sm-8"><?= nl2br(e($a['reason'] ?: 'None provided.')) ?></dd>
      <dt class="col-sm-4">Remarks</dt><dd class="col-sm-8 mb-0"><?= e($a['remarks'] ?: 'None.') ?></dd>
    </dl>
  </div></div>

  <div class="col-lg-5">
    <div class="card p-4 mb-4">
      <h2 class="h6">Scholarship</h2>
      <div class="fw-semibold"><?= e($a['sname']) ?></div>
      <div class="small text-muted mb-2"><?= e($a['sponsor']) ?></div>
      <ul class="list-unstyled small mb-2">
        <li>Award: <?= e(peso($a['amount'])) ?></li>
        <li>Required GPA: <?= e($a['max_gpa']) ?> or better</li>
        <li>Deadline: <?= e(date('M d, Y', strtotime($a['deadline']))) ?></li>
        <li>Slots left: <?= max(0, $slotsLeft) ?> of <?= (int)$a['slots'] ?></li>
      </ul>
      <?= $ok ? '<span class="badge bg-success-subtle text-success-emphasis">Meets GPA requirement</span>'
              : '<span class="badge bg-danger-subtle text-danger-emphasis">Does not meet GPA requirement</span>' ?>
    </div>

    <div class="card p-4 no-print">
      <h2 class="h6">Decision</h2>
      <form method="post">
        <?= csrf_field() ?>
        <select class="form-select mb-2" name="decision">
          <?php foreach (['Pending','Approved','Rejected'] as $o): ?><option <?= $a['status']===$o?'selected':'' ?>><?= $o ?></option><?php endforeach; ?>
        </select>
        <textarea class="form-control mb-2" name="remarks" rows="2" maxlength="255" placeholder="Remarks (optional)"><?= e($a['remarks']) ?></textarea>
        <button class="btn btn-primary w-100">Save decision</button>
      </form>
    </div>
  </div>
</div>
<?php include 'footer.php'; ?>
