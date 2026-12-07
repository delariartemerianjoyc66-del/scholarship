<?php
require_once 'db_connect.php';
require_login();

$q = trim($_GET['q'] ?? '');
$status = $_GET['status'] ?? '';
$sid = (int)($_GET['sid'] ?? 0);
$like = "%$q%";
$where = "WHERE (a.full_name LIKE ? OR a.student_id LIKE ? OR a.course LIKE ?)";
$types = "sss"; $params = [$like, $like, $like];
if (in_array($status, ['Pending','Approved','Rejected'], true)) { $where .= " AND a.status = ?"; $types .= "s"; $params[] = $status; }
if ($sid) { $where .= " AND a.scholarship_id = ?"; $types .= "i"; $params[] = $sid; }

$st = $conn->prepare("SELECT a.student_id, a.full_name, a.email, a.contact, a.course, a.year_level, a.gpa, s.name, a.status, a.remarks, a.date_applied
    FROM applications a JOIN scholarships s ON s.id=a.scholarship_id $where ORDER BY a.date_applied DESC");
$st->bind_param($types, ...$params); $st->execute();
$res = $st->get_result();

ob_end_clean();
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="applications_' . date('Ymd') . '.csv"');
$out = fopen('php://output', 'w');
fwrite($out, "\xEF\xBB\xBF");
fputcsv($out, ['Student ID','Name','Email','Contact','Course','Year','GPA','Scholarship','Status','Remarks','Date applied']);
while ($r = $res->fetch_assoc()) fputcsv($out, array_values($r));
fclose($out);
exit;
