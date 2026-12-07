<?php
require_once __DIR__ . '/db_connect.php';
require_login();
$current = basename($_SERVER['PHP_SELF']);
function nav_active($files) { global $current; return in_array($current, $files) ? 'active' : ''; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Scholarship Application Management System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/css/sams.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-md navbar-dark mb-4 no-print">
  <div class="container">
    <a class="navbar-brand" href="admin_dashboard.php">Admin | Scholarship Manager</a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link <?= nav_active(['admin_dashboard.php']) ?>" href="admin_dashboard.php">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link <?= nav_active(['applications.php','application_form.php','application_view.php']) ?>" href="applications.php">Applications</a></li>
        <li class="nav-item"><a class="nav-link <?= nav_active(['scholarships.php','scholarship_form.php']) ?>" href="scholarships.php">Scholarships</a></li>
      </ul>
      <span class="navbar-text me-3">Signed in as <?= e($_SESSION['name'] ?? '') ?></span>
      <a class="btn btn-sm btn-outline-light me-2" href="index.php">Student portal</a>
      <a class="btn btn-sm btn-outline-light" href="logout.php">Log out</a>
    </div>
  </div>
</nav>
<div class="container pb-5">
<?php if (!empty($_SESSION['flash'])): list($ft, $fm) = $_SESSION['flash']; unset($_SESSION['flash']); ?>
  <div class="alert alert-<?= e($ft) ?> alert-dismissible fade show no-print"><?= e($fm) ?>
    <button class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; ?>
