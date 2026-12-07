<?php
require_once 'db_connect.php';
require_login();

$q = trim($_GET['q'] ?? '');
$status = $_GET['status'] ?? '';
$sid = (int)($_GET['sid'] ?? 0);
$sortKey = $_GET['sort'] ?? 'date';
$sortColumns = ['date'=>'a.date_applied','name'=>'a.full_name','gpa'=>'a.gpa'];
if (!isset($sortColumns[$sortKey])) $sortKey = 'date';
$direction = strtolower($_GET['dir'] ?? 'desc') === 'asc' ? 'ASC' : 'DESC';
$orderBy = $sortColumns[$sortKey] . ' ' . $direction . ', a.id DESC';
$like = "%$q%";
$where = "WHERE (a.full_name LIKE ? OR a.student_id LIKE ? OR a.course LIKE ?)";
$types = "sss"; $params = [$like, $like, $like];
if (in_array($status, ['Pending','Approved','Rejected'], true)) { $where .= " AND a.status = ?"; $types .= "s"; $params[] = $status; }
if ($sid) { $where .= " AND a.scholarship_id = ?"; $types .= "i"; $params[] = $sid; }

$perPage = 8;
$cs = $conn->prepare("SELECT COUNT(*) c FROM applications a $where");
$cs->bind_param($types, ...$params); $cs->execute();
$total = (int)$cs->get_result()->fetch_assoc()['c'];
$pages = max(1, (int)ceil($total / $perPage));
$pg = min($pages, max(1, (int)($_GET['page'] ?? 1)));
$offset = ($pg - 1) * $perPage;

$st = $conn->prepare("SELECT a.*, s.name sname, s.max_gpa FROM applications a JOIN scholarships s ON s.id=a.scholarship_id $where ORDER BY $orderBy LIMIT $perPage OFFSET $offset");
$st->bind_param($types, ...$params); $st->execute();
$rows = $st->get_result();
$progs = $conn->query("SELECT id, name FROM scholarships ORDER BY name");
$qs = http_build_query(['q'=>$q, 'status'=>$status, 'sid'=>$sid, 'sort'=>$sortKey, 'dir'=>strtolower($direction)]);

include 'header.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
  <h1 class="h4 mb-0">Applications <span class="text-muted fs-6">(<?= $total ?>)</span></h1>
  <div class="d-flex gap-2 page-actions no-print">
    <button class="btn btn-outline-secondary btn-sm" onclick="window.print()">Print</button>
    <a class="btn btn-outline-secondary btn-sm" href="export.php?<?= e($qs) ?>">Export CSV</a>
    <a class="btn btn-primary btn-sm" href="application_form.php">+ New application</a>
  </div>
</div>

<div class="card p-3">
  <form class="row g-2 mb-3 no-print" method="get" data-auto-filter>
    <input type="hidden" name="sort" value="<?= e($sortKey) ?>"><input type="hidden" name="dir" value="<?= e(strtolower($direction)) ?>">
    <div class="col-12 col-md-4"><label class="visually-hidden" for="applicationSearch">Search applications</label><input id="applicationSearch" class="form-control" name="q" value="<?= e($q) ?>" placeholder="Search name, student ID, or course" data-filter-search></div>
    <div class="col-6 col-md-3"><label class="visually-hidden" for="scholarshipFilter">Filter by scholarship</label><select id="scholarshipFilter" class="form-select" name="sid" data-filter-submit>
      <option value="0">All scholarships</option>
      <?php while ($p = $progs->fetch_assoc()): ?><option value="<?= (int)$p['id'] ?>" <?= $sid==$p['id']?'selected':'' ?>><?= e($p['name']) ?></option><?php endwhile; ?>
    </select></div>
    <div class="col-6 col-md-3"><label class="visually-hidden" for="statusFilter">Filter by status</label><select id="statusFilter" class="form-select" name="status" data-filter-submit>
      <option value="">All statuses</option>
      <?php foreach (['Pending','Approved','Rejected'] as $s): ?><option <?= $status===$s?'selected':'' ?>><?= $s ?></option><?php endforeach; ?>
    </select></div>
    <div class="col-12 col-md-2 d-flex gap-2"><button class="btn btn-primary flex-fill">Apply</button><a class="btn btn-outline-secondary" href="applications.php">Reset</a></div>
  </form>

  <div class="table-responsive"><table class="table table-hover align-middle">
    <thead><tr>
      <?php $nextDir = $sortKey==='name' && $direction==='ASC' ? 'desc' : 'asc'; ?><th><a class="link-secondary" href="?<?= e(http_build_query(['q'=>$q,'status'=>$status,'sid'=>$sid,'sort'=>'name','dir'=>$nextDir])) ?>">Applicant<?= $sortKey==='name' ? ($direction==='ASC'?' ↑':' ↓') : '' ?></a></th>
      <th>Course</th><th><a class="link-secondary" href="?<?= e(http_build_query(['q'=>$q,'status'=>$status,'sid'=>$sid,'sort'=>'gpa','dir'=>$sortKey==='gpa' && $direction==='ASC'?'desc':'asc'])) ?>">GPA<?= $sortKey==='gpa' ? ($direction==='ASC'?' ↑':' ↓') : '' ?></a></th><th>Scholarship</th><th><a class="link-secondary" href="?<?= e(http_build_query(['q'=>$q,'status'=>$status,'sid'=>$sid,'sort'=>'date','dir'=>$sortKey==='date' && $direction==='ASC'?'desc':'asc'])) ?>">Applied<?= $sortKey==='date' ? ($direction==='ASC'?' ↑':' ↓') : '' ?></a></th><th>Status</th><th class="text-end no-print">Actions</th></tr></thead>
    <tbody>
    <?php if ($rows->num_rows === 0): ?><tr><td colspan="7" class="text-center text-muted py-4">No applications match your filters.</td></tr><?php endif; ?>
    <?php while ($r = $rows->fetch_assoc()): ?>
      <tr>
        <td><a class="text-decoration-none fw-semibold" href="application_view.php?id=<?= (int)$r['id'] ?>"><?= e($r['full_name']) ?></a>
          <div class="small text-muted"><?= e($r['student_id']) ?></div></td>
        <td><?= e($r['course']) ?><div class="small text-muted"><?= e($r['year_level']) ?></div></td>
        <td><?= e($r['gpa']) ?><div><?= eligible($r['gpa'], $r['max_gpa']) ? badge('Eligible') : badge('Not eligible') ?></div></td>
        <td><?= e($r['sname']) ?></td>
        <td><?= e(date('M d, Y', strtotime($r['date_applied']))) ?></td>
        <td><?= badge($r['status']) ?></td>
        <td class="text-end text-nowrap no-print">
          <div class="dropdown"><button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Actions for <?= e($r['full_name']) ?>">Actions</button>
            <ul class="dropdown-menu dropdown-menu-end"><li><a class="dropdown-item" href="application_view.php?id=<?= (int)$r['id'] ?>">Review application</a></li><li><a class="dropdown-item" href="application_form.php?id=<?= (int)$r['id'] ?>">Edit details</a></li><li><hr class="dropdown-divider"></li><li><form method="post" action="application_delete.php" data-confirm="Delete <?= e($r['full_name']) ?>’s application? This cannot be undone." class="px-2">
              <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="dropdown-item text-danger">Delete application</button>
            </form></li></ul>
          </div>
        </td>
      </tr>
    <?php endwhile; ?>
    </tbody></table></div>

  <?php if ($pages > 1): ?>
  <nav class="no-print"><ul class="pagination pagination-sm mb-0">
    <?php for ($i = 1; $i <= $pages; $i++): ?>
      <li class="page-item <?= $i==$pg?'active':'' ?>"><a class="page-link" href="?<?= e($qs) ?>&page=<?= $i ?>"><?= $i ?></a></li>
    <?php endfor; ?>
  </ul></nav>
  <?php endif; ?>
</div>
<?php include 'footer.php'; ?>
