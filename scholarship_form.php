<?php
require_once 'db_connect.php';
require_login();

$id = (int)($_GET['id'] ?? 0);
$d = ['name'=>'','sponsor'=>'','amount'=>'','slots'=>'','max_gpa'=>'','deadline'=>'','status'=>'Open','description'=>''];
$errors = [];

if ($id) {
    $s = $conn->prepare("SELECT * FROM scholarships WHERE id=?");
    $s->bind_param("i", $id); $s->execute();
    $found = $s->get_result()->fetch_assoc();
    if (!$found) { flash('danger', 'Program not found.'); header("Location: scholarships.php"); exit; }
    $d = $found;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    foreach (array_keys($d) as $f) $d[$f] = trim($_POST[$f] ?? '');

    if ($d['name']==='' || $d['sponsor']==='') $errors[] = "Program name and sponsor are required.";
    if (!is_numeric($d['amount']) || $d['amount'] < 0) $errors[] = "Enter a valid award amount.";
    if (!ctype_digit($d['slots']) || (int)$d['slots'] < 1) $errors[] = "Slots must be at least 1.";
    if (!is_numeric($d['max_gpa']) || $d['max_gpa'] < 1 || $d['max_gpa'] > 5) $errors[] = "Required GPA must be from 1.00 to 5.00.";
    $dt = DateTime::createFromFormat('Y-m-d', $d['deadline']);
    if (!$dt || $dt->format('Y-m-d') !== $d['deadline']) $errors[] = "Enter a valid deadline.";
    if (!in_array($d['status'], ['Open','Closed'], true)) $errors[] = "Choose a status.";

    if (!$errors) {
        if ($id) {
            $q = $conn->prepare("UPDATE scholarships SET name=?, sponsor=?, amount=?, slots=?, max_gpa=?, deadline=?, status=?, description=? WHERE id=?");
            $q->bind_param("ssdidsssi", $d['name'],$d['sponsor'],$d['amount'],$d['slots'],$d['max_gpa'],$d['deadline'],$d['status'],$d['description'],$id);
            $msg = "Program updated.";
        } else {
            $q = $conn->prepare("INSERT INTO scholarships (name,sponsor,amount,slots,max_gpa,deadline,status,description) VALUES (?,?,?,?,?,?,?,?)");
            $q->bind_param("ssdidsss", $d['name'],$d['sponsor'],$d['amount'],$d['slots'],$d['max_gpa'],$d['deadline'],$d['status'],$d['description']);
            $msg = "Program added.";
        }
        if ($q->execute()) { flash('success', $msg); header("Location: scholarships.php"); exit; }
        $errors[] = "Could not save: " . $conn->error;
    }
}
include 'header.php';
?>
<div class="row justify-content-center"><div class="col-lg-8"><div class="card p-4">
  <h1 class="h4 mb-3"><?= $id ? 'Edit program' : 'New scholarship program' ?></h1>
  <?php foreach ($errors as $er): ?><div class="alert alert-danger py-2"><?= e($er) ?></div><?php endforeach; ?>
  <form method="post" class="row g-3">
    <?= csrf_field() ?>
    <div class="col-md-7"><label class="form-label">Program name</label><input class="form-control" name="name" value="<?= e($d['name']) ?>" required></div>
    <div class="col-md-5"><label class="form-label">Sponsor</label><input class="form-control" name="sponsor" value="<?= e($d['sponsor']) ?>" required></div>
    <div class="col-md-4"><label class="form-label">Award amount (₱)</label><input type="number" step="0.01" min="0" class="form-control" name="amount" value="<?= e($d['amount']) ?>" required></div>
    <div class="col-md-4"><label class="form-label">Available slots</label><input type="number" min="1" class="form-control" name="slots" value="<?= e($d['slots']) ?>" required></div>
    <div class="col-md-4"><label class="form-label">Required GPA (or better)</label><input type="number" step="0.01" min="1" max="5" class="form-control" name="max_gpa" value="<?= e($d['max_gpa']) ?>" required></div>
    <div class="col-md-6"><label class="form-label">Deadline</label><input type="date" class="form-control" name="deadline" value="<?= e($d['deadline']) ?>" required></div>
    <div class="col-md-6"><label class="form-label">Status</label><select class="form-select" name="status">
      <?php foreach (['Open','Closed'] as $s): ?><option <?= $d['status']===$s?'selected':'' ?>><?= $s ?></option><?php endforeach; ?></select></div>
    <div class="col-12"><label class="form-label">Description</label><textarea class="form-control" name="description" rows="3"><?= e($d['description']) ?></textarea></div>
    <div class="col-12 d-flex gap-2">
      <button class="btn btn-primary"><?= $id ? 'Save changes' : 'Add program' ?></button>
      <a class="btn btn-outline-secondary" href="scholarships.php">Cancel</a>
    </div>
  </form>
</div></div></div>
<?php include 'footer.php'; ?>
