<?php
require_once 'db_connect.php';
if (!empty($_SESSION['uid'])) { header("Location: admin_dashboard.php"); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = trim($_POST['username'] ?? '');
    $p = $_POST['password'] ?? '';
    $s = $conn->prepare("SELECT * FROM users WHERE username=?");
    if (!$s) {
        error_log('Login query prepare failed: ' . $conn->error);
        $error = "Login is unavailable because the user table is missing. Import the Scholarship Manager database in phpMyAdmin.";
    } else {
        $s->bind_param("s", $u); $s->execute();
        $row = $s->get_result()->fetch_assoc();
        if ($row && password_verify($p, $row['password'])) {
            session_regenerate_id(true);
            $_SESSION['uid'] = $row['id'];
            $_SESSION['name'] = $row['full_name'];
            header("Location: admin_dashboard.php"); exit;
        }
        $error = "Wrong username or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Log in | Scholarship Manager</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background:#14342b; min-height:100vh; display:flex; align-items:center; }
    .btn-primary { background:#1f6f54; border-color:#1f6f54; }
  </style>
</head>
<body>
<div class="container"><div class="row justify-content-center"><div class="col-11 col-sm-8 col-md-5 col-lg-4">
  <div class="card shadow border-0 p-4">
    <h1 class="h4 mb-1">Scholarship Manager</h1>
    <p class="text-muted mb-3">Log in to manage applications.</p>
    <?php if ($error): ?><div class="alert alert-danger py-2"><?= e($error) ?></div><?php endif; ?>
    <form method="post">
      <div class="mb-3"><label class="form-label">Username</label>
        <input class="form-control" name="username" autofocus required></div>
      <div class="mb-3"><label class="form-label">Password</label>
        <input type="password" class="form-control" name="password" required></div>
      <button class="btn btn-primary w-100">Log in</button>
    </form>
  </div>
</div></div></div>
</body>
</html>
