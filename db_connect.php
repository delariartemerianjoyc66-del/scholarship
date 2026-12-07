<?php
ob_start();
session_start();

// Local XAMPP settings. On InfinityFree, replace these 4 values with the
// credentials shown in Control Panel > MySQL Databases.
$host = "sql308.infinityfree.com";
$user = "if0_43523308";
$pass = "meriannn";
$db   = "scholarship_db";

mysqli_report(MYSQLI_REPORT_OFF);
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Database connection failed: " . htmlspecialchars($conn->connect_error));
}
$conn->set_charset("utf8mb4");

function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
require_once __DIR__ . '/partials/status_badge.php';

function require_login() {
    if (empty($_SESSION['uid'])) { header("Location: login.php"); exit; }
}
function flash($type, $msg) { $_SESSION['flash'] = [$type, $msg]; }

function csrf() {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
    return $_SESSION['csrf'];
}
function csrf_field() { return '<input type="hidden" name="csrf" value="' . csrf() . '">'; }
function csrf_check() {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(400);
        die("Invalid request. Go back, refresh the page, and try again.");
    }
}

function badge($s) {
    return render_status_badge($s);
}
// Philippine grading: 1.00 is the best, 5.00 the lowest. Eligible when GPA is at or below the limit.
function eligible($gpa, $max) { return (float)$gpa <= (float)$max; }
function peso($n) { return '₱' . number_format((float)$n, 2); }
