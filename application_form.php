<?php
require_once 'db_connect.php';
require_login();

$id = (int)($_GET['id'] ?? 0);
$levels = ['1st Year','2nd Year','3rd Year','4th Year','5th Year'];
$d = ['student_id'=>'','full_name'=>'','email'=>'','contact'=>'','course'=>'','year_level'=>'','gpa'=>'','scholarship_id'=>(int)($_GET['sid'] ?? 0),'reason'=>''];
$errors = [];

if ($id) {
    $s = $conn->prepare("SELECT * FROM applications WHERE id=?");
    $s->bind_param("i", $id); $s->execute();
    $found = $s->get_result()->fetch_assoc();
    if (!$found) { flash('danger', 'Application not found.'); header("Location: applications.php"); exit; }
    $d = $found;
}

$ps = $conn->prepare("SELECT * FROM scholarships WHERE status='Open' OR id=? ORDER BY name");
$cur = (int)$d['scholarship_id'];
$ps->bind_param("i", $cur); $ps->execute();
$progs = $ps->get_result()->fetch_all(MYSQLI_ASSOC);
$progIds = array_column($progs, 'id');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    foreach (['student_id','full_name','email','contact','course','year_level','gpa','reason'] as $f) $d[$f] = trim($_POST[$f] ?? '');
    $d['scholarship_id'] = (int)($_POST['scholarship_id'] ?? 0);

    if ($d['student_id']==='' || $d['full_name']==='' || $d['course']==='') $errors[] = "Student ID, name, and course are required.";
    if (!filter_var($d['email'], FILTER_VALIDATE_EMAIL)) $errors[] = "Enter a valid email address.";
    if (!preg_match('/^[0-9+\- ]{7,20}$/', $d['contact'])) $errors[] = "Enter a valid contact number.";
    if (!in_array($d['year_level'], $levels, true)) $errors[] = "Choose a year level.";
    if (!is_numeric($d['gpa']) || $d['gpa'] < 1 || $d['gpa'] > 5) $errors[] = "GPA must be a number from 1.00 to 5.00.";
    if (!in_array($d['scholarship_id'], array_map('intval', $progIds), true)) $errors[] = "Choose an open scholarship.";

    if (!$errors) {
        $dup = $conn->prepare("SELECT id FROM applications WHERE student_id=? AND scholarship_id=? AND id<>?");
        $dup->bind_param("sii", $d['student_id'], $d['scholarship_id'], $id); $dup->execute();
        if ($dup->get_result()->num_rows) $errors[] = "This student already applied for that scholarship.";
    }

    if (!$errors) {
        if ($id) {
            $q = $conn->prepare("UPDATE applications SET student_id=?, full_name=?, email=?, contact=?, course=?, year_level=?, gpa=?, scholarship_id=?, reason=? WHERE id=?");
            $q->bind_param("ssssssdisi", $d['student_id'],$d['full_name'],$d['email'],$d['contact'],$d['course'],$d['year_level'],$d['gpa'],$d['scholarship_id'],$d['reason'],$id);
            $msg = "Application updated.";
        } else {
            $q = $conn->prepare("INSERT INTO applications (student_id,full_name,email,contact,course,year_level,gpa,scholarship_id,reason) VALUES (?,?,?,?,?,?,?,?,?)");
            $q->bind_param("ssssssdis", $d['student_id'],$d['full_name'],$d['email'],$d['contact'],$d['course'],$d['year_level'],$d['gpa'],$d['scholarship_id'],$d['reason']);
            $msg = "Application submitted. It is now pending review.";
        }
        if ($q->execute()) { flash('success', $msg); header("Location: applications.php"); exit; }
        $errors[] = "Could not save: " . $conn->error;
    }
}
include 'header.php';
?>
<div class="row justify-content-center"><div class="col-lg-9"><div class="card p-4">
  <h1 class="h4 mb-3"><?= $id ? 'Edit application' : 'New application' ?></h1>
  <?php foreach ($errors as $er): ?><div class="alert alert-danger py-2"><?= e($er) ?></div><?php endforeach; ?>
  <?php if (!$progs): ?><div class="alert alert-warning">No scholarship is open. <a href="scholarship_form.php">Create a program</a> first.</div><?php endif; ?>
  <form method="post" class="row g-3">
    <?= csrf_field() ?>
    <div class="col-md-4"><label class="form-label">Student ID</label><input class="form-control" name="student_id" value="<?= e($d['student_id']) ?>" required></div>
    <div class="col-md-8"><label class="form-label">Full name</label><input class="form-control" name="full_name" value="<?= e($d['full_name']) ?>" required></div>
    <div class="col-md-6"><label class="form-label">Email</label><input type="email" class="form-control" name="email" value="<?= e($d['email']) ?>" required></div>
    <div class="col-md-6"><label class="form-label">Contact number</label><input class="form-control" name="contact" value="<?= e($d['contact']) ?>" required></div>
    <div class="col-md-6"><label class="form-label">Course</label><input class="form-control" name="course" value="<?= e($d['course']) ?>" required></div>
    <div class="col-md-3"><label class="form-label">Year level</label><select class="form-select" name="year_level" required>
      <option value="">Choose...</option>
      <?php foreach ($levels as $l): ?><option <?= $d['year_level']===$l?'selected':'' ?>><?= e($l) ?></option><?php endforeach; ?></select></div>
    <div class="col-md-3"><label class="form-label">GPA (1.00 is best)</label><input type="number" step="0.01" min="1" max="5" class="form-control" name="gpa" value="<?= e($d['gpa']) ?>" required></div>
    <div class="col-12"><label class="form-label">Scholarship</label><select class="form-select" name="scholarship_id" required>
      <option value="">Choose...</option>
      <?php foreach ($progs as $p): ?><option value="<?= (int)$p['id'] ?>" <?= $d['scholarship_id']==$p['id']?'selected':'' ?>>
        <?= e($p['name']) ?> (GPA <?= e($p['max_gpa']) ?> or better, <?= e(peso($p['amount'])) ?>)</option><?php endforeach; ?></select></div>
    <div class="col-12"><label class="form-label">Why do you deserve this scholarship?</label><textarea class="form-control" name="reason" rows="3"><?= e($d['reason']) ?></textarea></div>
    <div class="col-12 d-flex gap-2">
      <button class="btn btn-primary"><?= $id ? 'Save changes' : 'Submit application' ?></button>
      <a class="btn btn-outline-secondary" href="applications.php">Cancel</a>
    </div>
  </form>
</div></div></div>
<?php include 'footer.php'; ?>
